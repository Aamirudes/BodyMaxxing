<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Exercise;
use App\Models\GymWorkoutPlan;
use App\Models\Member;
use App\Models\Product;
use App\Models\Setting;
use App\Models\StoreOrder;
use App\Services\GymAnalyticsService;
use App\Services\LocalUploadService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OwnerWebController extends Controller
{
    public function __construct(
        private LocalUploadService $uploads,
        private GymAnalyticsService $analytics
    ) {
    }

    public function dashboard(Request $request): View
    {
        $owner = $request->attributes->get('web_user');
        $stats = $this->analytics->forGym($owner->id);
        $recentMembers = Member::query()->where('gym_id', $owner->id)->latest()->limit(6)->get();

        return view('owner.dashboard', [
            'owner' => $owner,
            'stats' => $stats,
            'recentMembers' => $recentMembers,
        ]);
    }

    public function renew(Request $request): View
    {
        $owner = $request->attributes->get('web_user');
        $settings = Setting::current();
        $baseFee = (int) $settings->monthly_fee;
        $discount = $owner->referralDiscountPercent();
        $finalFee = $owner->renewalFeeFor($baseFee);

        return view('owner.renew', [
            'owner' => $owner,
            'settings' => $settings,
            'baseFee' => $baseFee,
            'discount' => $discount,
            'finalFee' => $finalFee,
            'upiLink' => $settings->buildUpiLink($finalFee, "BodyMaxxing Renewal - {$owner->gym_name}"),
        ]);
    }

    public function submitRenewal(Request $request): RedirectResponse
    {
        $owner = $request->attributes->get('web_user');
        $request->validate([
            'payment_proof' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:'.config('gymbuds.max_upload_kb', 5120),
        ]);

        $settings = Setting::current();
        $finalFee = $owner->renewalFeeFor((int) $settings->monthly_fee);

        $this->uploads->delete($owner->renewal_payment_proof_url);
        $owner->renewal_payment_proof_url = $this->uploads->store($request->file('payment_proof'), 'renewals');
        $owner->renewal_pending = true;
        $owner->renewal_expected_fee = $finalFee;
        $owner->renewal_requested_at = now();
        $owner->save();

        return back()->with('success', 'Renewal proof submitted! Please wait for admin approval.');
    }

    public function members(Request $request): View
    {
        $owner = $request->attributes->get('web_user');
        $search = trim((string) $request->query('q', ''));
        $filter = (string) $request->query('filter', 'all');

        $query = Member::query()->where('gym_id', $owner->id);
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('whatsapp_number', 'like', "%{$search}%")
                    ->orWhere('member_token', 'like', "%{$search}%");
            });
        }

        if ($filter === 'active') {
            $query->where('expiry_date', '>', now());
        } elseif ($filter === 'expired') {
            $query->where('expiry_date', '<=', now());
        }

        return view('owner.members.index', [
            'members' => $query->latest()->get(),
            'search' => $search,
            'filter' => $filter,
        ]);
    }

    public function createMember(): View
    {
        return view('owner.members.create');
    }

    public function storeMember(Request $request): RedirectResponse
    {
        $owner = $request->attributes->get('web_user');
        $request->validate([
            'name' => 'required|string|max:120',
            'whatsapp_number' => ['required', 'regex:/^\+91[0-9]{10}$/'],
            'duration_months' => 'nullable|integer|min:1|max:36',
            'exact_expiry_date' => 'nullable|date',
            'fee_paid' => 'required|numeric|min:0',
            'applied_referral_code' => 'nullable|string|max:40',
        ], [
            'whatsapp_number.regex' => 'WhatsApp number must be +91 followed by 10 digits.',
        ]);

        $whatsapp = trim($request->input('whatsapp_number'));
        if (Member::query()->where('gym_id', $owner->id)->where('whatsapp_number', $whatsapp)->exists()) {
            return back()->withInput()->with('error', 'A member with this WhatsApp number already exists in your gym.');
        }

        $joiningDate = now();
        $exactExpiry = $request->input('exact_expiry_date');
        $duration = (int) ($request->input('duration_months') ?: 1);
        $expiryDate = $exactExpiry ? Carbon::parse($exactExpiry) : $joiningDate->copy()->addMonths($duration);

        do {
            $memberToken = strtoupper(bin2hex(random_bytes(4)));
        } while (Member::query()->where('member_token', $memberToken)->exists());

        do {
            $referralCode = 'MEM-'.strtoupper(bin2hex(random_bytes(4)));
        } while (Member::query()->where('referral_code', $referralCode)->exists());

        $referrerId = null;
        $refCode = strtoupper(trim((string) $request->input('applied_referral_code', '')));
        if ($refCode !== '') {
            $referrer = Member::query()->where('gym_id', $owner->id)->where('referral_code', $refCode)->first();
            if (! $referrer) {
                return back()->withInput()->with('error', 'Invalid Member Referral Code.');
            }
            $referrerId = $referrer->id;
            $base = ($referrer->expiry_date && $referrer->expiry_date->isFuture()) ? $referrer->expiry_date->copy() : now();
            $referrer->expiry_date = $base->addDays(15);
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
            'name' => trim($request->input('name')),
            'whatsapp_number' => $whatsapp,
            'joining_date' => $joiningDate,
            'expiry_date' => $expiryDate,
            'member_token' => $memberToken,
            'referral_code' => $referralCode,
            'referred_by_member_id' => $referrerId,
            'history' => [[
                'duration' => $exactExpiry ? 0 : $duration,
                'amountPaid' => (float) $request->input('fee_paid'),
                'extendedOn' => $joiningDate->toISOString(),
                'deductedDays' => 0,
            ]],
            'pt_history' => [],
            'prs' => [],
        ]);

        return redirect()->route('owner.members.show', $member)->with('success', "Member added! Login Token: {$member->member_token}");
    }

    public function showMember(Request $request, Member $member): View
    {
        $owner = $request->attributes->get('web_user');
        abort_unless($member->gym_id === $owner->id, 404);

        $unpaidAttendances = Attendance::query()
            ->where('gym_id', $owner->id)
            ->where('member_id', $member->id)
            ->where('checked_in_at', '>', $member->expiry_date)
            ->count();

        return view('owner.members.show', [
            'owner' => $owner,
            'member' => $member,
            'unpaidAttendances' => $unpaidAttendances,
        ]);
    }

    public function extendMember(Request $request, Member $member): RedirectResponse
    {
        $owner = $request->attributes->get('web_user');
        abort_unless($member->gym_id === $owner->id, 404);

        $request->validate([
            'months' => 'required|integer|min:1|max:36',
            'amount_paid' => 'required|numeric|min:0',
            'deducted_days' => 'nullable|integer|min:0|max:365',
        ]);

        $now = now();
        $daysDeducted = 0;
        if ($member->expiry_date && $member->expiry_date->isPast()) {
            $daysDeducted = (int) ($request->input('deducted_days') ?: 0);
            $base = $now->copy()->subDays($daysDeducted);
        } else {
            $base = $member->expiry_date ? $member->expiry_date->copy() : $now->copy();
        }

        $member->expiry_date = $base->addMonths((int) $request->input('months'));
        $history = $member->history ?? [];
        $history[] = [
            'duration' => (int) $request->input('months'),
            'amountPaid' => (float) $request->input('amount_paid'),
            'extendedOn' => $now->toISOString(),
            'deductedDays' => $daysDeducted,
        ];
        $member->history = $history;
        $member->save();

        return back()->with('success', 'Membership extended until '.$member->expiry_date->format('d M Y').'.');
    }

    public function ptAction(Request $request, Member $member): RedirectResponse
    {
        $owner = $request->attributes->get('web_user');
        abort_unless($member->gym_id === $owner->id, 404);

        $action = (string) $request->input('action');
        $amount = max(0, (int) $request->input('amount', 1));
        $price = max(0, (float) $request->input('price', 0));
        $notes = trim((string) $request->input('notes', ''));
        $trainerName = trim((string) $request->input('trainer_name', ''));

        $ptHistory = $member->pt_history ?? [];

        if ($action === 'ADD') {
            $member->pt_balance += $amount;
            $ptHistory[] = [
                'date' => now()->toISOString(),
                'action' => 'ADD',
                'amount' => $amount,
                'price' => $price,
                'notes' => $notes ?: 'Sessions added',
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
            $msg = "Added {$amount} PT session(s).";
        } elseif ($action === 'DEDUCT') {
            if ($member->pt_balance < $amount) {
                return back()->with('error', 'Insufficient PT balance.');
            }
            $member->pt_balance -= $amount;
            $ptHistory[] = [
                'date' => now()->toISOString(),
                'action' => 'DEDUCT',
                'amount' => $amount,
                'price' => 0,
                'notes' => $notes ?: 'Session completed',
            ];
            $msg = "Deducted {$amount} PT session(s).";
        } elseif ($action === 'ASSIGN_TRAINER') {
            $member->assigned_trainer = $trainerName;
            $ptHistory[] = [
                'date' => now()->toISOString(),
                'action' => 'ASSIGN_TRAINER',
                'amount' => 0,
                'price' => 0,
                'notes' => "Trainer assigned: {$trainerName}",
            ];
            $msg = "Assigned trainer: {$trainerName}.";
        } else {
            return back()->with('error', 'Invalid PT action.');
        }

        $member->pt_history = $ptHistory;
        $member->save();

        return back()->with('success', $msg);
    }

    public function deleteMember(Request $request, Member $member): RedirectResponse
    {
        $owner = $request->attributes->get('web_user');
        abort_unless($member->gym_id === $owner->id, 404);
        $member->delete();

        return redirect()->route('owner.members.index')->with('success', 'Member removed.');
    }

    public function analytics(Request $request): View
    {
        $owner = $request->attributes->get('web_user');

        return view('owner.analytics', [
            'owner' => $owner,
            'stats' => $this->analytics->forGym($owner->id),
        ]);
    }

    public function qrPoster(Request $request): View
    {
        $owner = $request->attributes->get('web_user');

        return view('owner.qr', [
            'owner' => $owner,
        ]);
    }

    public function products(Request $request): View
    {
        $owner = $request->attributes->get('web_user');
        $orders = Schema::hasTable('store_orders')
            ? StoreOrder::query()->with('member:id,name,whatsapp_number')->where('gym_id', $owner->id)->latest()->get()
            : collect();

        return view('owner.products', [
            'owner' => $owner,
            'products' => Product::query()->where('gym_id', $owner->id)->latest()->get(),
            'orders' => $orders,
            'pendingOrdersCount' => $orders->whereIn('status', ['pending', 'ready'])->count(),
            'activeTab' => $request->query('tab', 'catalog') === 'orders' ? 'orders' : 'catalog',
        ]);
    }

    public function updateOnlineOffer(Request $request): RedirectResponse
    {
        $owner = $request->attributes->get('web_user');
        $request->validate([
            'online_discount_flat' => 'required|numeric|min:0|max:50000',
        ]);

        $owner->online_discount_flat = round((float) $request->input('online_discount_flat'), 2);
        $owner->save();

        return redirect()->route('owner.products.index', ['tab' => 'catalog'])
            ->with('success', $owner->online_discount_flat > 0
                ? 'Flat ₹'.number_format($owner->online_discount_flat).' online UPI discount activated!'
                : 'Online payment discount turned off.');
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $owner = $request->attributes->get('web_user');
        $request->validate([
            'name' => 'required|string|max:120',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'type' => 'required|in:ready-to-sell,prebooking,pt-package',
            'quantity' => 'nullable|integer|min:0',
            'pt_sessions' => 'nullable|integer|min:0',
            'image' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:'.config('gymbuds.max_upload_kb', 5120),
        ]);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $imageUrl = $this->uploads->store($request->file('image'), 'products');
        }

        $variants = [];
        $sizes = $request->input('variant_sizes', []);
        $prices = $request->input('variant_prices', []);
        if (is_array($sizes) && is_array($prices)) {
            foreach ($sizes as $idx => $size) {
                $size = trim((string) $size);
                if ($size !== '' && isset($prices[$idx]) && is_numeric($prices[$idx])) {
                    $variants[] = ['size' => $size, 'price' => (float) $prices[$idx]];
                }
            }
        }

        Product::query()->create([
            'gym_id' => $owner->id,
            'name' => trim($request->input('name')),
            'description' => trim((string) $request->input('description', '')) ?: null,
            'price' => (float) $request->input('price'),
            'type' => $request->input('type'),
            'quantity' => (int) ($request->input('quantity') ?: 0),
            'pt_sessions' => (int) ($request->input('pt_sessions') ?: 0),
            'variants' => $variants,
            'image_url' => $imageUrl,
        ]);

        return back()->with('success', 'Product added to store.');
    }

    public function updateOrderStatus(Request $request, StoreOrder $order): RedirectResponse
    {
        $owner = $request->attributes->get('web_user');
        abort_unless($order->gym_id === $owner->id, 404);

        $request->validate([
            'status' => 'required|in:pending,ready,completed,cancelled',
            'payment_status' => 'nullable|in:unpaid,verification_pending,paid',
        ]);

        $newStatus = (string) $request->input('status');
        $newPayment = $request->input('payment_status');

        DB::transaction(function () use ($order, $newStatus, $newPayment) {
            $locked = StoreOrder::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();
            $oldStatus = $locked->status;

            // Restore stock if cancelling a ready-to-sell order
            if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled' && $locked->product_type === 'ready-to-sell' && $locked->product_id) {
                $product = Product::query()->whereKey($locked->product_id)->lockForUpdate()->first();
                if ($product) {
                    $product->quantity += $locked->quantity;
                    $product->save();
                }
            }

            // Deduct stock back if re-opening a previously cancelled order
            if ($oldStatus === 'cancelled' && $newStatus !== 'cancelled' && $locked->product_type === 'ready-to-sell' && $locked->product_id) {
                $product = Product::query()->whereKey($locked->product_id)->lockForUpdate()->first();
                if ($product && $product->quantity >= $locked->quantity) {
                    $product->quantity -= $locked->quantity;
                    $product->save();
                }
            }

            $locked->status = $newStatus;
            if ($newPayment) {
                $locked->payment_status = $newPayment;
            }
            if ($newStatus === 'completed') {
                $locked->picked_up_at = $locked->picked_up_at ?: now();
                if (! $newPayment) {
                    $locked->payment_status = 'paid';
                }
                if ($locked->product_type === 'pt-package' && ! $locked->pt_credited && $locked->product_id) {
                    $product = Product::query()->find($locked->product_id);
                    $member = Member::query()->whereKey($locked->member_id)->lockForUpdate()->first();
                    if ($product && $member && $product->pt_sessions > 0) {
                        $credit = $product->pt_sessions * $locked->quantity;
                        $member->pt_balance += $credit;
                        $ptHistory = $member->pt_history ?? [];
                        $ptHistory[] = [
                            'date' => now()->toISOString(),
                            'action' => 'ADD',
                            'amount' => $credit,
                            'price' => (float) $locked->total_amount,
                            'notes' => "Store Order {$locked->order_code}",
                        ];
                        $member->pt_history = $ptHistory;
                        $member->save();
                        $locked->pt_credited = true;
                    }
                }
            }

            $locked->save();
        });

        return redirect()->route('owner.products.index', ['tab' => 'orders'])
            ->with('success', "Order {$order->order_code} updated to ".ucfirst($newStatus).'.');
    }

    public function updateProductStock(Request $request, Product $product): RedirectResponse
    {
        $owner = $request->attributes->get('web_user');
        abort_unless($product->gym_id === $owner->id, 404);

        $request->validate(['quantity' => 'required|integer|min:0']);
        $product->quantity = (int) $request->input('quantity');
        $product->save();

        return back()->with('success', 'Stock updated.');
    }

    public function deleteProduct(Request $request, Product $product): RedirectResponse
    {
        $owner = $request->attributes->get('web_user');
        abort_unless($product->gym_id === $owner->id, 404);

        $this->uploads->delete($product->image_url);
        $product->delete();

        return back()->with('success', 'Product deleted.');
    }

    public function paymentSettings(Request $request): View
    {
        return view('owner.payment-settings', [
            'owner' => $request->attributes->get('web_user'),
        ]);
    }

    public function updatePaymentSettings(Request $request): RedirectResponse
    {
        $owner = $request->attributes->get('web_user');
        $request->validate([
            'upi_id' => 'nullable|string|max:120',
            'upi_qr' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:'.config('gymbuds.max_upload_kb', 5120),
            'gym_address' => 'nullable|string|max:255',
            'gym_city' => 'nullable|string|max:100',
            'gym_pincode' => 'nullable|string|max:15',
            'gym_latitude' => 'nullable|numeric|between:-90,90',
            'gym_longitude' => 'nullable|numeric|between:-180,180',
            'monthly_membership_fee' => 'nullable|integer|min:0|max:100000',
        ]);

        $owner->upi_id = trim((string) $request->input('upi_id', ''));
        $owner->gym_address = trim((string) $request->input('gym_address', '')) ?: null;
        $owner->gym_city = trim((string) $request->input('gym_city', '')) ?: null;
        $owner->gym_pincode = trim((string) $request->input('gym_pincode', '')) ?: null;
        $owner->gym_latitude = $request->filled('gym_latitude') ? (float) $request->input('gym_latitude') : null;
        $owner->gym_longitude = $request->filled('gym_longitude') ? (float) $request->input('gym_longitude') : null;
        $owner->monthly_membership_fee = $request->filled('monthly_membership_fee') ? (int) $request->input('monthly_membership_fee') : null;

        if ($request->hasFile('upi_qr')) {
            $this->uploads->delete($owner->upi_qr_url);
            $owner->upi_qr_url = $this->uploads->store($request->file('upi_qr'), 'owner_qr');
        }
        $owner->save();

        return back()->with('success', 'Your gym UPI & location settings have been updated!');
    }

    public function workouts(Request $request): View
    {
        $owner = $request->attributes->get('web_user');
        $selectedDay = max(0, min(6, (int) $request->query('day', now()->dayOfWeek)));

        $plans = GymWorkoutPlan::query()
            ->where('gym_id', $owner->id)
            ->orderBy('day_of_week')
            ->get()
            ->keyBy('day_of_week');

        $exercises = Exercise::query()
            ->whereNull('created_by_gym_id')
            ->orderBy('muscle_group')
            ->orderBy('name')
            ->get();

        $muscleGroups = $exercises->pluck('muscle_group')->unique()->values();
        $activePlan = $plans->get($selectedDay);

        return view('owner.workouts', [
            'owner' => $owner,
            'plans' => $plans,
            'dayNames' => GymWorkoutPlan::DAY_NAMES,
            'selectedDay' => $selectedDay,
            'activePlan' => $activePlan,
            'presets' => GymWorkoutPlan::PRESET_SPLITS,
            'exercises' => $exercises,
            'exerciseMap' => $exercises->keyBy('name'),
            'muscleGroups' => $muscleGroups,
            'exercisesJson' => $exercises->map(fn (Exercise $e) => $e->toApiArray())->values(),
        ]);
    }

    public function applyPresetSplit(Request $request): RedirectResponse
    {
        $owner = $request->attributes->get('web_user');
        $split = (string) $request->input('split_name');
        $preset = GymWorkoutPlan::PRESET_SPLITS[$split] ?? null;

        if (! $preset) {
            return back()->with('error', 'Invalid split preset.');
        }

        $catalog = Exercise::query()
            ->whereNull('created_by_gym_id')
            ->get()
            ->keyBy('name');

        foreach ($preset as $day => [$title, $names]) {
            $items = [];
            foreach ($names as $name) {
                $ex = $catalog->get($name);
                $items[] = [
                    'exercise_id' => $ex?->id,
                    'name' => $name,
                    'sets' => 3,
                    'reps' => 10,
                    'rest' => 90,
                    'essential' => true,
                    'notes' => '',
                ];
            }

            GymWorkoutPlan::query()->updateOrCreate(
                ['gym_id' => $owner->id, 'day_of_week' => $day],
                ['split_name' => $split, 'day_title' => $title, 'exercises' => $items, 'is_active' => true]
            );
        }

        return redirect()->route('owner.workouts', ['day' => 1])
            ->with('success', "Loaded \"{$split}\" across all 7 days! Members now see it in their Workout tab.");
    }

    public function saveDayWorkout(Request $request): RedirectResponse
    {
        $owner = $request->attributes->get('web_user');
        $request->validate([
            'day_of_week' => 'required|integer|min:0|max:6',
            'day_title' => 'required|string|max:80',
            'split_name' => 'nullable|string|max:80',
            'exercises_json' => 'nullable|string',
        ]);

        $raw = json_decode((string) $request->input('exercises_json', '[]'), true);
        $clean = [];
        if (is_array($raw)) {
            foreach ($raw as $item) {
                $name = trim((string) ($item['name'] ?? ''));
                if ($name === '') {
                    continue;
                }
                $clean[] = [
                    'exercise_id' => isset($item['exercise_id']) ? (int) $item['exercise_id'] : null,
                    'name' => $name,
                    'sets' => max(1, min(20, (int) ($item['sets'] ?? 3))),
                    'reps' => max(1, min(100, (int) ($item['reps'] ?? 10))),
                    'rest' => max(15, min(600, (int) ($item['rest'] ?? 90))),
                    'essential' => ! empty($item['essential']),
                    'notes' => Str::limit(trim((string) ($item['notes'] ?? '')), 180, ''),
                ];
            }
        }

        $day = (int) $request->input('day_of_week');
        GymWorkoutPlan::query()->updateOrCreate(
            ['gym_id' => $owner->id, 'day_of_week' => $day],
            [
                'split_name' => trim((string) $request->input('split_name', 'Custom Split')) ?: 'Custom Split',
                'day_title' => trim((string) $request->input('day_title')),
                'exercises' => $clean,
                'is_active' => true,
            ]
        );

        return redirect()->route('owner.workouts', ['day' => $day])
            ->with('success', 'Saved '.GymWorkoutPlan::DAY_NAMES[$day].'\'s essential workout! Synced to all members.');
    }
}
