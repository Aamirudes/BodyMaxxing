<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdminCode;
use App\Models\Setting;
use App\Models\User;
use App\Services\LocalUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminApiController extends Controller
{
    public function __construct(private LocalUploadService $uploads)
    {
    }

    public function pending(): JsonResponse
    {
        $pendingOwners = User::query()
            ->where('role', 'owner')
            ->where('status', 'pending')
            ->latest()
            ->get()
            ->map(fn (User $u) => $u->toApiArray());

        return response()->json(['pendingOwners' => $pendingOwners]);
    }

    public function approve(Request $request): JsonResponse
    {
        $userId = $request->input('userId');
        $action = $request->input('action');

        if (! $userId || ! in_array($action, ['approve', 'reject'], true)) {
            return response()->json(['message' => 'Invalid payload'], 400);
        }

        $user = User::query()->where('role', 'owner')->find($userId);
        if (! $user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $wasPending = $user->status === 'pending';
        $newStatus = $action === 'approve' ? 'approved' : 'rejected';
        $user->status = $newStatus;

        if ($newStatus === 'approved') {
            $user->activation_date = now();
            $user->expiry_date = now()->addDays(30);
            $user->is_locked = false;
        }
        $user->save();

        if ($newStatus === 'approved' && $wasPending && $user->referred_by_owner_id) {
            User::query()->where('id', $user->referred_by_owner_id)->increment('successful_owner_referrals');
        }

        if ($newStatus === 'approved' && $user->is_free_trial && $user->applied_admin_code) {
            AdminCode::query()
                ->where('code', $user->applied_admin_code)
                ->update(['is_used' => true, 'used_by_user_id' => $user->id]);
        }

        return response()->json(['message' => "User successfully {$newStatus}"]);
    }

    public function profiles(Request $request): JsonResponse
    {
        $type = $request->query('type');
        $query = User::query()->where('role', 'owner');

        if ($type === 'pending') {
            $query->where('status', 'pending');
        } elseif ($type === 'approved') {
            $query->where('status', 'approved')->where('is_locked', false);
        } elseif ($type === 'locked') {
            $query->where('status', 'approved')->where('is_locked', true);
        } elseif ($type === 'renewals') {
            $query->where('renewal_pending', true);
        }

        $profiles = $query->latest()->get()->map(fn (User $u) => $u->toApiArray());

        return response()->json(['profiles' => $profiles]);
    }

    public function toggleLock(Request $request): JsonResponse
    {
        $userId = $request->input('userId');
        $isLocked = (bool) $request->input('isLocked');

        $user = User::query()->where('role', 'owner')->find($userId);
        if (! $user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $user->is_locked = $isLocked;
        $user->save();

        $label = $isLocked ? 'locked' : 'unlocked';

        return response()->json(['message' => "Profile {$label} successfully"]);
    }

    public function deleteProfile(Request $request): JsonResponse
    {
        $userId = $request->query('userId');
        $user = User::query()->where('role', 'owner')->find($userId);
        if (! $user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $this->uploads->delete($user->payment_proof_url);
        $this->uploads->delete($user->identity_proof_url);
        $this->uploads->delete($user->upi_qr_url);
        $this->uploads->delete($user->renewal_payment_proof_url);
        $user->delete();

        return response()->json(['message' => 'Profile deleted permanently']);
    }

    public function handleRenewal(Request $request): JsonResponse
    {
        $userId = $request->input('userId');
        $action = $request->input('action');

        if (! $userId || ! in_array($action, ['approve', 'reject'], true)) {
            return response()->json(['message' => 'Invalid payload'], 400);
        }

        $user = User::query()->where('role', 'owner')->find($userId);
        if (! $user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        if ($action === 'approve') {
            $base = ($user->expiry_date && $user->expiry_date->isFuture()) ? $user->expiry_date->copy() : now();
            $user->expiry_date = $base->addDays(30);
            $user->is_locked = false;
            $user->status = 'approved';
        }

        $user->renewal_pending = false;
        $user->renewal_payment_proof_url = null;
        $user->renewal_requested_at = null;
        $user->save();

        return response()->json(['message' => "Renewal request {$action}d successfully"]);
    }

    public function listCodes(): JsonResponse
    {
        $codes = AdminCode::query()->with('usedBy')->latest()->get()->map(fn (AdminCode $c) => $c->toApiArray());

        return response()->json(['codes' => $codes]);
    }

    public function createCode(Request $request): JsonResponse
    {
        $admin = $request->attributes->get('auth_user');
        $code = 'TRIAL-'.strtoupper(bin2hex(random_bytes(3)));

        $adminCode = AdminCode::query()->create([
            'code' => $code,
            'created_by_user_id' => $admin->id,
        ]);

        return response()->json(['success' => true, 'code' => $adminCode->toApiArray()], 201);
    }

    public function getSettings(): JsonResponse
    {
        return response()->json(Setting::current()->toApiArray());
    }

    public function updateSettings(Request $request): JsonResponse
    {
        $settings = Setting::current();

        if ($request->hasFile('globalQr')) {
            $request->validate([
                'globalQr' => 'file|mimes:jpg,jpeg,png,webp|max:'.config('gymbuds.max_upload_kb', 5120),
            ]);
            $this->uploads->delete($settings->global_qr_url);
            $settings->global_qr_url = $this->uploads->store($request->file('globalQr'), 'settings');
        }

        if ($request->has('adminUpiId')) {
            $settings->admin_upi_id = trim((string) $request->input('adminUpiId'));
        }
        if ($request->has('adminUpiName')) {
            $settings->admin_upi_name = trim((string) $request->input('adminUpiName')) ?: 'BodyMaxxing';
        }
        if ($request->has('monthlyFee') && is_numeric($request->input('monthlyFee'))) {
            $settings->monthly_fee = max(0, (int) $request->input('monthlyFee'));
        }
        if ($request->has('latestAppVersion')) {
            $settings->latest_app_version = trim((string) $request->input('latestAppVersion'));
        }
        if ($request->has('latestApkUrl')) {
            $settings->latest_apk_url = trim((string) $request->input('latestApkUrl'));
        }

        $settings->save();

        return response()->json([
            'message' => 'Settings updated successfully',
            'settings' => $settings->toApiArray(),
        ]);
    }
}
