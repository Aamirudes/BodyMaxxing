<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Member;
use App\Models\Product;
use App\Models\Setting;
use App\Services\GymAnalyticsService;
use App\Services\LocalUploadService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OwnerApiController extends Controller
{
    public function __construct(
        private LocalUploadService $uploads,
        private GymAnalyticsService $analytics
    ) {
    }

    public function profile(Request $request): JsonResponse
    {
        $owner = $request->attributes->get('auth_user');
        $owner->syncLockStatus();

        return response()->json(['user' => $owner->toApiArray()]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $owner = $request->attributes->get('auth_user');

        if ($request->filled('upiId')) {
            $owner->upi_id = trim((string) $request->input('upiId'));
        }

        if ($request->hasFile('upiQr')) {
            $request->validate([
                'upiQr' => 'file|mimes:jpg,jpeg,png,webp|max:'.config('gymbuds.max_upload_kb', 5120),
            ]);
            $this->uploads->delete($owner->upi_qr_url);
            $owner->upi_qr_url = $this->uploads->store($request->file('upiQr'), 'owner_qr');
        }

        $owner->save();

        return response()->json([
            'message' => 'Payment settings updated successfully',
            'user' => $owner->toApiArray(),
        ]);
    }

    public function renew(Request $request): JsonResponse
    {
        $owner = $request->attributes->get('auth_user');
        if (! $request->hasFile('paymentProof')) {
            return response()->json(['message' => 'Payment proof is required'], 400);
        }

        $request->validate([
            'paymentProof' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:'.config('gymbuds.max_upload_kb', 5120),
        ]);

        $this->uploads->delete($owner->renewal_payment_proof_url);
        $proofUrl = $this->uploads->store($request->file('paymentProof'), 'renewals');

        $baseFee = (int) Setting::current()->monthly_fee;
        $expectedFee = $request->filled('expectedFee')
            ? (int) $request->input('expectedFee')
            : $owner->renewalFeeFor($baseFee);

        $owner->renewal_pending = true;
        $owner->renewal_payment_proof_url = $proofUrl;
        $owner->renewal_expected_fee = $expectedFee;
        $owner->renewal_requested_at = now();
        $owner->save();

        return response()->json(['message' => 'Renewal request submitted successfully']);
    }

    public function analytics(Request $request): JsonResponse
    {
        $owner = $request->attributes->get('auth_user');

        return response()->json($this->analytics->forGym($owner->id));
    }

    public function listMembers(Request $request): JsonResponse
    {
        $owner = $request->attributes->get('auth_user');
        $members = Member::query()
            ->where('gym_id', $owner->id)
            ->latest()
            ->get()
            ->map(fn (Member $m) => $m->toApiArray(false));

        return response()->json(['members' => $members]);
    }

    public function createMember(Request $request): JsonResponse
    {
        $owner = $request->attributes->get('auth_user');

        $name = trim((string) $request->input('name', ''));
        $whatsappNumber = trim((string) $request->input('whatsappNumber', ''));
        $durationMonths = (int) $request->input('durationMonths', 1);
        $feePaid = (float) $request->input('feePaid', 0);
        $exactExpiryDate = $request->input('exactExpiryDate');
        $appliedReferralCode = strtoupper(trim((string) $request->input('appliedReferralCode', '')));

        if ($name === '') {
            return response()->json(['message' => 'Member name is required.'], 400);
        }

        if (! preg_match('/^\+91[0-9]{10}$/', $whatsappNumber)) {
            return response()->json(['message' => 'Invalid mobile number format. Must be +91 followed by 10 digits.'], 400);
        }

        if (Member::query()->where('gym_id', $owner->id)->where('whatsapp_number', $whatsappNumber)->exists()) {
            return response()->json(['message' => 'A member with this WhatsApp number already exists in your gym.'], 400);
        }

        $joiningDate = now();
        $expiryDate = $exactExpiryDate
            ? Carbon::parse($exactExpiryDate)
            : $joiningDate->copy()->addMonths(max(1, $durationMonths));

        $memberToken = $this->generateUniqueToken('member_token', '');
        $referralCode = $this->generateUniqueToken('referral_code', 'MEM-');

        $referrerId = null;
        if ($appliedReferralCode !== '') {
            $referrer = Member::query()
                ->where('referral_code', $appliedReferralCode)
                ->where('gym_id', $owner->id)
                ->first();
            if (! $referrer) {
                return response()->json(['message' => 'Invalid Referral Code.'], 400);
            }
            $referrerId = $referrer->id;

            $baseDate = ($referrer->expiry_date && $referrer->expiry_date->isFuture()) ? $referrer->expiry_date->copy() : now();
            $referrer->expiry_date = $baseDate->addDays(15);
            $history = $referrer->history ?? [];
            $history[] = [
                'duration' => 0.5,
                'amountPaid' => 0,
                'extendedOn' => now()->toISOString(),
                'deductedDays' => 0,
            ];
            $referrer->history = $history;
            $referrer->save();
        }

        $member = Member::query()->create([
            'gym_id' => $owner->id,
            'name' => $name,
            'whatsapp_number' => $whatsappNumber,
            'joining_date' => $joiningDate,
            'expiry_date' => $expiryDate,
            'member_token' => $memberToken,
            'referral_code' => $referralCode,
            'referred_by_member_id' => $referrerId,
            'history' => [[
                'duration' => $exactExpiryDate ? 0 : max(1, $durationMonths),
                'amountPaid' => $feePaid,
                'extendedOn' => $joiningDate->toISOString(),
                'deductedDays' => 0,
            ]],
            'pt_history' => [],
            'prs' => [],
        ]);

        return response()->json([
            'message' => 'Member added successfully',
            'member' => $member->toApiArray(),
        ], 201);
    }

    public function showMember(Request $request, string $id): JsonResponse
    {
        $owner = $request->attributes->get('auth_user');
        $member = Member::query()->where('gym_id', $owner->id)->find($id);
        if (! $member) {
            return response()->json(['message' => 'Member not found'], 404);
        }

        return response()->json(['member' => $member->toApiArray()]);
    }

    public function extendMember(Request $request): JsonResponse
    {
        $owner = $request->attributes->get('auth_user');
        $memberId = $request->input('memberId');
        $newDurationMonths = (int) $request->input('newDurationMonths', 1);
        $newAmountPaid = (float) $request->input('newAmountPaid', 0);
        $exactDeductedDays = (int) $request->input('exactDeductedDays', 0);

        $member = Member::query()->where('gym_id', $owner->id)->find($memberId);
        if (! $member) {
            return response()->json(['message' => 'Member not found'], 404);
        }

        $now = now();
        $daysDeducted = 0;
        if ($member->expiry_date && $member->expiry_date->isPast()) {
            $daysDeducted = max(0, $exactDeductedDays);
            $base = $now->copy()->subDays($daysDeducted);
        } else {
            $base = $member->expiry_date ? $member->expiry_date->copy() : $now->copy();
        }

        $member->expiry_date = $base->addMonths(max(1, $newDurationMonths));
        $history = $member->history ?? [];
        $history[] = [
            'duration' => max(1, $newDurationMonths),
            'amountPaid' => $newAmountPaid,
            'extendedOn' => $now->toISOString(),
            'deductedDays' => $daysDeducted,
        ];
        $member->history = $history;
        $member->save();

        return response()->json([
            'message' => 'Membership extended successfully',
            'member' => $member->toApiArray(),
        ]);
    }

    public function ptAction(Request $request): JsonResponse
    {
        $owner = $request->attributes->get('auth_user');
        $memberId = $request->input('memberId');
        $action = (string) $request->input('action', '');
        $amount = max(0, (int) $request->input('amount', 1));
        $price = max(0, (float) $request->input('price', 0));
        $notes = (string) $request->input('notes', '');
        $trainerName = (string) $request->input('trainerName', '');
        $transactionId = (string) $request->input('transactionId', '');

        $member = Member::query()->where('gym_id', $owner->id)->find($memberId);
        if (! $member) {
            return response()->json(['error' => 'Member not found'], 404);
        }

        $ptHistory = $member->pt_history ?? [];
        if ($transactionId !== '') {
            foreach ($ptHistory as $h) {
                if (($h['transactionId'] ?? '') === $transactionId) {
                    return response()->json(['success' => true, 'member' => $member->toApiArray(), 'message' => 'Idempotent replay ignored']);
                }
            }
        }

        if ($action === 'DEDUCT') {
            if ($member->pt_balance < $amount) {
                return response()->json(['error' => 'Insufficient PT balance or member not found'], 400);
            }
            $member->pt_balance -= $amount;
            $ptHistory[] = [
                'date' => now()->toISOString(),
                'action' => 'DEDUCT',
                'amount' => $amount,
                'price' => 0,
                'notes' => $notes !== '' ? $notes : 'Session completed',
                'transactionId' => $transactionId,
            ];
        } elseif ($action === 'ADD') {
            $member->pt_balance += $amount;
            $ptHistory[] = [
                'date' => now()->toISOString(),
                'action' => 'ADD',
                'amount' => $amount,
                'price' => $price,
                'notes' => $notes !== '' ? $notes : 'Sessions added',
                'transactionId' => $transactionId,
            ];
            if ($price > 0) {
                $history = $member->history ?? [];
                $history[] = [
                    'duration' => 0,
                    'amountPaid' => $price,
                    'extendedOn' => now()->toISOString(),
                    'deductedDays' => 0,
                ];
                $member->history = $history;
            }
        } elseif ($action === 'ASSIGN_TRAINER') {
            $member->assigned_trainer = $trainerName;
            $ptHistory[] = [
                'date' => now()->toISOString(),
                'action' => 'ASSIGN_TRAINER',
                'amount' => 0,
                'price' => 0,
                'notes' => "Trainer assigned: {$trainerName}",
                'transactionId' => $transactionId,
            ];
        } else {
            return response()->json(['error' => 'Invalid action'], 400);
        }

        $member->pt_history = $ptHistory;
        $member->save();

        return response()->json(['success' => true, 'member' => $member->toApiArray()]);
    }

    public function attendanceCount(Request $request): JsonResponse
    {
        $owner = $request->attributes->get('auth_user');
        $memberId = $request->query('memberId');
        if (! $memberId) {
            return response()->json(['message' => 'memberId is required'], 400);
        }

        $member = Member::query()->where('gym_id', $owner->id)->find($memberId);
        if (! $member) {
            return response()->json(['message' => 'Member not found'], 404);
        }

        $count = Attendance::query()
            ->where('member_id', $member->id)
            ->where('gym_id', $owner->id)
            ->where('checked_in_at', '>', $member->expiry_date)
            ->count();

        return response()->json(['count' => $count]);
    }

    public function listProducts(Request $request): JsonResponse
    {
        $owner = $request->attributes->get('auth_user');
        $products = Product::query()
            ->where('gym_id', $owner->id)
            ->latest()
            ->get()
            ->map(fn (Product $p) => $p->toApiArray());

        return response()->json(['products' => $products]);
    }

    public function createProduct(Request $request): JsonResponse
    {
        $owner = $request->attributes->get('auth_user');
        $type = (string) $request->input('type', 'ready-to-sell');
        if (! in_array($type, ['ready-to-sell', 'prebooking', 'pt-package'], true)) {
            return response()->json(['message' => 'Invalid product type'], 400);
        }

        $variants = [];
        $variantsStr = $request->input('variants');
        if (is_string($variantsStr) && $variantsStr !== '') {
            $decoded = json_decode($variantsStr, true);
            if (is_array($decoded)) {
                $variants = $decoded;
            }
        } elseif (is_array($variantsStr)) {
            $variants = $variantsStr;
        }

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $request->validate([
                'image' => 'file|mimes:jpg,jpeg,png,webp|max:'.config('gymbuds.max_upload_kb', 5120),
            ]);
            $imageUrl = $this->uploads->store($request->file('image'), 'products');
        }

        $product = Product::query()->create([
            'gym_id' => $owner->id,
            'name' => trim((string) $request->input('name', 'Product')),
            'price' => (float) $request->input('price', 0),
            'type' => $type,
            'pt_sessions' => (int) $request->input('ptSessions', 0),
            'quantity' => (int) $request->input('quantity', 0),
            'variants' => $variants,
            'image_url' => $imageUrl,
        ]);

        return response()->json([
            'message' => 'Product added successfully',
            'product' => $product->toApiArray(),
        ], 201);
    }

    public function updateProduct(Request $request, string $id): JsonResponse
    {
        $owner = $request->attributes->get('auth_user');
        $product = Product::query()->where('gym_id', $owner->id)->find($id);
        if (! $product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        if (! $request->has('quantity')) {
            return response()->json(['message' => 'No valid fields to update'], 400);
        }

        $product->quantity = (int) $request->input('quantity');
        $product->save();

        return response()->json(['message' => 'Product updated', 'product' => $product->toApiArray()]);
    }

    public function deleteProduct(Request $request, string $id): JsonResponse
    {
        $owner = $request->attributes->get('auth_user');
        $product = Product::query()->where('gym_id', $owner->id)->find($id);
        if (! $product) {
            return response()->json(['message' => 'Product not found or unauthorized'], 404);
        }

        $this->uploads->delete($product->image_url);
        $product->delete();

        return response()->json(['message' => 'Product deleted successfully']);
    }

    private function generateUniqueToken(string $column, string $prefix): string
    {
        for ($i = 0; $i < 10; $i++) {
            $value = $prefix.strtoupper(bin2hex(random_bytes(4)));
            if (! Member::query()->where($column, $value)->exists()) {
                return $value;
            }
        }

        return $prefix.strtoupper(bin2hex(random_bytes(6)));
    }
}
