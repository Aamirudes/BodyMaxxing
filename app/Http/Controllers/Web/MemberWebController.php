<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AdminMeal;
use App\Models\Attendance;
use App\Models\DailyFoodScan;
use App\Models\Exercise;
use App\Models\GymWorkoutPlan;
use App\Models\Member;
use App\Models\MemberTrackerState;
use App\Models\Product;
use App\Models\StoreOrder;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MemberWebController extends Controller
{
    private function buildGymContext(Member $member): array
    {
        $tz = config('gymbuds.timezone', 'Asia/Kolkata');
        $today = Carbon::now($tz)->format('Y-m-d');
        $monthString = Carbon::now($tz)->format('Y-m');

        $isSolo = $member->isSolo();

        if ($isSolo) {
            $checkedInToday = $member->streak_last_check_in
                ? $member->streak_last_check_in->copy()->timezone($tz)->format('Y-m-d') === $today
                : false;
            $recent = collect();
            $socialFeed = collect();
            $leaderboard = collect();
            $products = collect();
            $orders = collect();
            $gymPlan = $this->buildHomeWorkoutPlan();
        } else {
            $checkedInToday = Attendance::query()
                ->where('member_id', $member->id)
                ->where('gym_id', $member->gym_id)
                ->where('date_string', $today)
                ->exists();

            $recent = Attendance::query()
                ->with('member:id,name,ghost_mode')
                ->where('gym_id', $member->gym_id)
                ->where('created_at', '>=', now()->subMinutes(90))
                ->get();

            $socialFeed = $recent
                ->map(fn (Attendance $a) => $a->member)
                ->filter(fn (?Member $m) => $m && ! $m->ghost_mode && $m->id !== $member->id)
                ->pluck('name')
                ->unique()
                ->values();

            $rows = Attendance::query()
                ->selectRaw('member_id, COUNT(*) as checkin_count')
                ->where('gym_id', $member->gym_id)
                ->where('date_string', 'like', "{$monthString}%")
                ->groupBy('member_id')
                ->orderByDesc('checkin_count')
                ->limit(10)
                ->get();

            $names = Member::query()->whereIn('id', $rows->pluck('member_id'))->pluck('name', 'id');

            $leaderboard = $rows->map(fn ($r) => [
                'memberId' => (string) $r->member_id,
                'name' => $names[$r->member_id] ?? 'Member',
                'count' => (int) $r->checkin_count,
                'isYou' => $r->member_id === $member->id,
            ])->values();

            $products = Product::query()
                ->where('gym_id', $member->gym_id)
                ->latest()
                ->get()
                ->map(fn (Product $p) => $p->toApiArray())
                ->values();

            $orders = Schema::hasTable('store_orders')
                ? StoreOrder::query()
                    ->where('member_id', $member->id)
                    ->latest()
                    ->limit(30)
                    ->get()
                    ->map(fn (StoreOrder $o) => $o->toApiArray())
                    ->values()
                : collect();

            $gymPlan = [];
            if (Schema::hasTable('gym_workout_plans')) {
                $gymPlan = GymWorkoutPlan::query()
                    ->where('gym_id', $member->gym_id)
                    ->where('is_active', true)
                    ->orderBy('day_of_week')
                    ->get()
                    ->map(fn (GymWorkoutPlan $p) => [
                        'dayOfWeek' => $p->day_of_week,
                        'splitName' => $p->split_name,
                        'dayTitle' => $p->day_title,
                        'exercises' => $p->exercises ?? [],
                    ])
                    ->values()
                    ->all();
            }
        }

        $gym = $isSolo ? null : $member->gym;
        $tracker = Schema::hasTable('member_tracker_states')
            ? MemberTrackerState::query()->where('member_id', $member->id)->first()
            : null;

        $exerciseLibrary = [];
        if (Schema::hasTable('exercises')) {
            $exerciseLibrary = Exercise::query()
                ->whereNull('created_by_gym_id')
                ->orderBy('muscle_group')
                ->orderBy('name')
                ->get()
                ->map(fn (Exercise $ex) => $ex->toApiArray())
                ->values()
                ->all();
        }

        $nowHhmm = Carbon::now($tz)->format('H:i');
        $adminMeals = Schema::hasTable('admin_meals')
            ? AdminMeal::query()->where('is_active', true)->orderBy('category')->latest()->get()
                ->map(fn (AdminMeal $am) => $am->toApiArray($nowHhmm))
                ->values()
                ->all()
            : [];

        $scanUsed = (! $isSolo && Schema::hasTable('daily_food_scans')) ? DailyFoodScan::usedToday((int) $member->id) : 0;
        $scanLimit = $isSolo ? 0 : DailyFoodScan::DAILY_LIMIT;
        $nearbyGymsCount = $isSolo
            ? \App\Models\User::query()->where('role', 'owner')->where('status', 'approved')->where('is_locked', false)->count()
            : 0;

        return [
            'member' => [
                'id' => (string) $member->id,
                'name' => $member->name,
                'gymId' => $member->gym_id ? (string) $member->gym_id : null,
                'isSolo' => $isSolo,
                'email' => $member->email,
                'whatsappNumber' => $member->whatsapp_number,
                'memberToken' => $member->member_token,
                'referralCode' => $member->referral_code,
                'expiryDate' => $member->expiry_date?->format('d M Y'),
                'isActive' => $member->isActive(),
                'ptBalance' => (int) $member->pt_balance,
                'assignedTrainer' => $member->assigned_trainer ?? '',
                'streakCurrent' => (int) $member->streak_current,
                'streakMax' => (int) $member->streak_max,
                'ghostMode' => (bool) $member->ghost_mode,
                'stepsToday' => $member->steps_date === $today ? (int) $member->steps_today : 0,
        'weeklyXp' => (int) ($member->weekly_xp ?? 0),
        'totalXp' => (int) ($member->total_xp ?? 0),
        'leagueTier' => $member->league_tier ?: 'Bronze',
        'streakFreezes' => (int) ($member->streak_freezes ?? 1),
        'prs' => $member->prs ?? [],
            ],
            'gym' => $gym ? [
                'id' => (string) $gym->id,
                'gymName' => $gym->gym_name,
                'ownerName' => $gym->owner_name,
                'upiId' => $gym->upi_id,
                'upiQrUrl' => $gym->upi_qr_url ? url($gym->upi_qr_url) : null,
                'onlineDiscountFlat' => (float) ($gym->online_discount_flat ?? 0),
                'mobile' => $gym->mobile,
                'waPhone' => preg_replace('/[^0-9]/', '', (string) $gym->mobile),
            ] : null,
            'checkedInToday' => $checkedInToday,
            'activeCount' => $recent->count(),
            'socialFeed' => $socialFeed,
            'leaderboard' => $leaderboard,
            'monthLabel' => Carbon::now($tz)->format('F Y'),
            'products' => $products,
            'orders' => $orders,
            'adminMeals' => $adminMeals,
            'scanQuota' => [
                'used' => $scanUsed,
                'remaining' => $isSolo ? 0 : max(0, $scanLimit - $scanUsed),
                'limit' => $scanLimit,
            ],
            'nearbyGymsCount' => $nearbyGymsCount,
            'nowHhmm' => $nowHhmm,
            'exerciseLibrary' => $exerciseLibrary,
            'gymPlan' => $gymPlan,
            'tracker' => $tracker?->decodedData(),
            'syncedAt' => $tracker?->synced_at?->toISOString(),
        ];
    }

    public function dashboard(Request $request): View
    {
        $member = $request->attributes->get('web_member');

        return view('member.app', [
            'bootstrap' => $this->buildGymContext($member),
        ]);
    }

    private function buildHomeWorkoutPlan(): array
    {
        $bodyweight = Schema::hasTable('exercises')
            ? Exercise::query()
                ->whereNull('created_by_gym_id')
                ->where(function ($q) {
                    $q->whereRaw('LOWER(equipment) LIKE ?', ['%body weight%'])
                        ->orWhereRaw('LOWER(equipment) LIKE ?', ['%bodyweight%']);
                })
                ->orderBy('name')
                ->get()
            : collect();

        $pick = function (array $muscles, array $keywords, int $count = 5) use ($bodyweight): array {
            $selected = [];
            $used = [];

            foreach ($keywords as $kw) {
                if (count($selected) >= $count) {
                    break;
                }
                $hit = $bodyweight->first(function (Exercise $e) use ($kw, $used) {
                    return ! isset($used[$e->id]) && str_contains(strtolower($e->name), strtolower($kw));
                });
                if ($hit) {
                    $used[$hit->id] = true;
                    $selected[] = ['name' => $hit->name, 'sets' => 3, 'reps' => 12, 'rest' => 60, 'essential' => true];
                }
            }

            if (count($selected) < $count && ! empty($muscles)) {
                foreach ($bodyweight as $e) {
                    if (count($selected) >= $count) {
                        break;
                    }
                    if (! isset($used[$e->id]) && in_array(strtolower((string) $e->muscle_group), array_map('strtolower', $muscles), true)) {
                        $used[$e->id] = true;
                        $selected[] = ['name' => $e->name, 'sets' => 3, 'reps' => 12, 'rest' => 60, 'essential' => false];
                    }
                }
            }

            return $selected;
        };

        $fallbackDay = fn (array $names) => array_map(fn ($n) => ['name' => $n, 'sets' => 3, 'reps' => 12, 'rest' => 60, 'essential' => true], $names);

        return [
            ['dayOfWeek' => 0, 'splitName' => 'Home Workout', 'dayTitle' => 'Rest & Mobility', 'exercises' => []],
            ['dayOfWeek' => 1, 'splitName' => 'Home Workout', 'dayTitle' => 'Home Push', 'exercises' => $pick(['Chest', 'Shoulders', 'Triceps'], ['push-up', 'diamond push', 'pike', 'dip', 'incline push'], 5) ?: $fallbackDay(['Push-up', 'Diamond Push-up', 'Pike Push-up', 'Triceps Dip'])],
            ['dayOfWeek' => 2, 'splitName' => 'Home Workout', 'dayTitle' => 'Home Legs & Glutes', 'exercises' => $pick(['Legs', 'Quadriceps', 'Glutes', 'Hamstrings', 'Calves'], ['squat', 'lunge', 'glute bridge', 'calf raise', 'split squat'], 5) ?: $fallbackDay(['Bodyweight Squat', 'Walking Lunge', 'Glute Bridge', 'Calf Raise'])],
            ['dayOfWeek' => 3, 'splitName' => 'Home Workout', 'dayTitle' => 'Home Core & Cardio', 'exercises' => $pick(['Abs', 'Waist', 'Cardio'], ['plank', 'mountain climber', 'jumping jack', 'crunch', 'leg raise', 'burpee'], 5) ?: $fallbackDay(['Plank', 'Mountain Climber', 'Jumping Jack', 'Crunch', 'Leg Raise'])],
            ['dayOfWeek' => 4, 'splitName' => 'Home Workout', 'dayTitle' => 'Active Recovery', 'exercises' => []],
            ['dayOfWeek' => 5, 'splitName' => 'Home Workout', 'dayTitle' => 'Home Full Body', 'exercises' => $pick(['Chest', 'Legs', 'Back', 'Abs', 'Cardio'], ['burpee', 'push-up', 'jump squat', 'mountain climber', 'superman'], 5) ?: $fallbackDay(['Burpee', 'Push-up', 'Jump Squat', 'Mountain Climber', 'Plank'])],
            ['dayOfWeek' => 6, 'splitName' => 'Home Workout', 'dayTitle' => 'Home Pull & Arms', 'exercises' => $pick(['Back', 'Biceps', 'Shoulders'], ['pull-up', 'chin-up', 'inverted row', 'superman', 'chin up'], 4) ?: $fallbackDay(['Superman', 'Inverted Row', 'Wall Angel', 'Diamond Push-up'])],
        ];
    }

    public function nearbyGyms(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        $latRaw = $request->query('lat');
        $lngRaw = $request->query('lng');
        $hasGps = is_numeric($latRaw) && is_numeric($lngRaw)
            && (float) $latRaw >= -90 && (float) $latRaw <= 90
            && (float) $lngRaw >= -180 && (float) $lngRaw <= 180;
        $userLat = $hasGps ? (float) $latRaw : null;
        $userLng = $hasGps ? (float) $lngRaw : null;

        $query = \App\Models\User::query()
            ->where('role', 'owner')
            ->where('status', 'approved')
            ->where('is_locked', false)
            ->withCount('members');

        if ($q !== '') {
            $like = '%'.strtolower($q).'%';
            $query->where(function ($sub) use ($like) {
                $sub->whereRaw('LOWER(gym_name) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(COALESCE(gym_city, \'\')) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(COALESCE(gym_address, \'\')) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(COALESCE(gym_pincode, \'\')) LIKE ?', [$like]);
            });
        }

        $haversine = function (float $lat1, float $lon1, float $lat2, float $lon2): float {
            $r = 6371.0;
            $dLat = deg2rad($lat2 - $lat1);
            $dLon = deg2rad($lon2 - $lon1);
            $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

            return round($r * (2 * atan2(sqrt($a), sqrt(max(0.0, 1 - $a)))), 1);
        };

        $gyms = $query->get()->map(function (\App\Models\User $gym) use ($hasGps, $userLat, $userLng, $haversine) {
            $gLat = $gym->gym_latitude !== null ? (float) $gym->gym_latitude : null;
            $gLng = $gym->gym_longitude !== null ? (float) $gym->gym_longitude : null;
            $distanceKm = ($hasGps && $gLat !== null && $gLng !== null)
                ? $haversine($userLat, $userLng, $gLat, $gLng)
                : null;

            return [
                'id' => (string) $gym->id,
                'gymName' => $gym->gym_name,
                'ownerName' => $gym->owner_name,
                'address' => $gym->gym_address,
                'city' => $gym->gym_city,
                'pincode' => $gym->gym_pincode,
                'latitude' => $gLat,
                'longitude' => $gLng,
                'distanceKm' => $distanceKm,
                'monthlyFee' => $gym->monthly_membership_fee !== null ? (int) $gym->monthly_membership_fee : null,
                'dayPassPrice' => (int) ($gym->day_pass_price ?? 99),
                'dayPassEnabled' => (bool) ($gym->day_pass_enabled ?? true),
                'onlineDiscountFlat' => (float) ($gym->online_discount_flat ?? 0),
                'memberCount' => (int) ($gym->members_count ?? 0),
                'mobile' => $gym->mobile,
                'waPhone' => preg_replace('/[^0-9]/', '', (string) $gym->mobile),
            ];
        });

        if ($hasGps) {
            $gyms = $gyms->sortBy(fn ($g) => $g['distanceKm'] === null ? 999999 : $g['distanceKm'])->values();
        } else {
            $gyms = $gyms->sortByDesc('memberCount')->values();
        }

        return response()->json([
            'ok' => true,
            'hasGps' => $hasGps,
            'gyms' => $gyms->all(),
        ]);
    }

    public function bootstrap(Request $request): JsonResponse
    {
        $member = $request->attributes->get('web_member');

        return response()->json($this->buildGymContext($member));
    }

    public function syncTracker(Request $request): JsonResponse
    {
        $member = $request->attributes->get('web_member');
        $data = $request->input('data');
        if (! is_array($data)) {
            return response()->json(['message' => 'Invalid tracker payload'], 400);
        }

        $encoded = json_encode($data);
        if ($encoded === false || strlen($encoded) > 12 * 1024 * 1024) {
            return response()->json(['message' => 'Tracker data too large'], 413);
        }

        $state = MemberTrackerState::query()->updateOrCreate(
            ['member_id' => $member->id],
            ['tracker_data' => $encoded, 'synced_at' => now()]
        );

        return response()->json([
            'ok' => true,
            'syncedAt' => $state->synced_at->toISOString(),
        ]);
    }

    private function performCheckin(Member $member, string $scannedGymId = ''): array
    {
        $tz = config('gymbuds.timezone', 'Asia/Kolkata');
        $todayStr = Carbon::now($tz)->format('Y-m-d');

        // Solo / Home workout users check in without needing a gym QR code
        if ($member->isSolo()) {
            $lastStr = $member->streak_last_check_in?->copy()->timezone($tz)->format('Y-m-d');
            if ($lastStr === $todayStr) {
                return ['ok' => true, 'already' => true, 'message' => 'Already checked in today!'];
            }
            $today = Carbon::now($tz)->startOfDay();
            $currentStreak = (int) $member->streak_current;
            if ($member->streak_last_check_in) {
                $last = $member->streak_last_check_in->copy()->timezone($tz)->startOfDay();
                $diff = (int) $last->diffInDays($today);
                $currentStreak = $diff === 1 ? $currentStreak + 1 : ($diff > 1 ? 1 : max(1, $currentStreak));
            } else {
                $currentStreak = 1;
            }
            $member->streak_current = $currentStreak;
            $member->streak_max = max((int) $member->streak_max, $currentStreak);
            $member->streak_last_check_in = now();
            $member->save();
            EcosystemController::awardXp($member, 25);

            return ['ok' => true, 'already' => false, 'message' => "Home workout checked in! Streak: {$currentStreak} day(s) 🔥 (+25 XP)"];
        }

        if ($scannedGymId !== '' && (string) $member->gym_id !== $scannedGymId) {
            return ['ok' => false, 'message' => 'Invalid Gym QR Code for your membership.'];
        }

        $already = Attendance::query()
            ->where('member_id', $member->id)
            ->where('gym_id', $member->gym_id)
            ->where('date_string', $todayStr)
            ->exists();

        if ($already) {
            return ['ok' => true, 'already' => true, 'message' => 'Already checked in today!'];
        }

        Attendance::query()->create([
            'gym_id' => $member->gym_id,
            'member_id' => $member->id,
            'checked_in_at' => now(),
            'date_string' => $todayStr,
        ]);

        $today = Carbon::now($tz)->startOfDay();
        $currentStreak = (int) $member->streak_current;
        if ($member->streak_last_check_in) {
            $last = $member->streak_last_check_in->copy()->timezone($tz)->startOfDay();
            $diff = (int) $last->diffInDays($today);
            $currentStreak = $diff === 1 ? $currentStreak + 1 : ($diff > 1 ? 1 : max(1, $currentStreak));
        } else {
            $currentStreak = 1;
        }

        $member->streak_current = $currentStreak;
        $member->streak_max = max((int) $member->streak_max, $currentStreak);
        $member->streak_last_check_in = now();
        $member->save();
        EcosystemController::awardXp($member, 35);

        return ['ok' => true, 'already' => false, 'message' => "Checked in! Streak: {$currentStreak} day(s) 🔥"];
    }

    public function checkinJson(Request $request): JsonResponse
    {
        $member = $request->attributes->get('web_member');
        $res = $this->performCheckin($member, trim((string) $request->input('gym_id', '')));

        return response()->json([
            ...$res,
            'context' => $this->buildGymContext($member->fresh('gym')),
        ], $res['ok'] ? 200 : 400);
    }

    public function ghostModeJson(Request $request): JsonResponse
    {
        $member = $request->attributes->get('web_member');
        $member->ghost_mode = ! $member->ghost_mode;
        $member->save();

        return response()->json([
            'ok' => true,
            'ghostMode' => (bool) $member->ghost_mode,
            'message' => $member->ghost_mode ? 'Ghost mode enabled' : 'Ghost mode disabled',
        ]);
    }

    public function savePrJson(Request $request): JsonResponse
    {
        $member = $request->attributes->get('web_member');
        $request->validate([
            'exercise' => 'required|in:Bench Press,Squat,Deadlift',
            'weight' => 'required|numeric|min:1|max:1000',
        ]);

        $exercise = (string) $request->input('exercise');
        $weight = (float) $request->input('weight');
        $prs = $member->prs ?? [];
        $found = null;

        foreach ($prs as $i => $pr) {
            if (($pr['exercise'] ?? '') === $exercise) {
                $found = $i;
                break;
            }
        }

        $isNew = false;
        if ($found !== null) {
            if ($weight > (float) ($prs[$found]['weight'] ?? 0)) {
                $prs[$found]['weight'] = $weight;
                $prs[$found]['date'] = now()->toISOString();
                $isNew = true;
            }
        } else {
            $prs[] = ['exercise' => $exercise, 'weight' => $weight, 'date' => now()->toISOString()];
            $isNew = true;
        }

        $member->prs = $prs;
        $member->save();

        return response()->json([
            'ok' => true,
            'isNewRecord' => $isNew,
            'prs' => $prs,
            'message' => $isNew ? "NEW PR! {$exercise}: {$weight} kg 🎉" : "Logged. Best {$exercise} remains higher.",
        ]);
    }

    // Legacy direct Blade routes (kept so bookmarks/links still work)
    public function toggleGhostMode(Request $request): RedirectResponse
    {
        $member = $request->attributes->get('web_member');
        $member->ghost_mode = ! $member->ghost_mode;
        $member->save();

        return back()->with('success', $member->ghost_mode ? 'Ghost mode enabled.' : 'Ghost mode disabled.');
    }

    public function checkinPage(Request $request): View
    {
        $member = $request->attributes->get('web_member');

        return view('member.checkin', [
            'member' => $member,
            'gym' => $member->gym,
        ]);
    }

    public function submitCheckin(Request $request): RedirectResponse
    {
        $member = $request->attributes->get('web_member');
        $res = $this->performCheckin($member, trim((string) $request->input('gym_id', '')));

        if (! $res['ok']) {
            return back()->with('error', $res['message']);
        }

        return redirect()->route('member.dashboard')->with('success', $res['message']);
    }

    public function prs(Request $request): View
    {
        return view('member.prs', [
            'member' => $request->attributes->get('web_member'),
        ]);
    }

    public function savePr(Request $request): RedirectResponse
    {
        $this->savePrJson($request);

        return back()->with('success', 'PR updated!');
    }

    public function leaderboard(Request $request): View
    {
        $member = $request->attributes->get('web_member');
        $ctx = $this->buildGymContext($member);

        return view('member.leaderboard', [
            'member' => $member,
            'leaderboard' => collect($ctx['leaderboard'])->map(fn ($r) => [
                'member_id' => (int) $r['memberId'],
                'name' => $r['name'],
                'count' => $r['count'],
            ]),
            'monthLabel' => $ctx['monthLabel'],
        ]);
    }

    public function products(Request $request): View
    {
        $member = $request->attributes->get('web_member');
        $products = Product::query()->where('gym_id', $member->gym_id)->latest()->get();
        $orders = Schema::hasTable('store_orders')
            ? StoreOrder::query()->where('member_id', $member->id)->latest()->limit(30)->get()
            : collect();

        return view('member.products', [
            'member' => $member,
            'gym' => $member->gym,
            'products' => $products,
            'productsJson' => $products->map(fn (Product $p) => $p->toApiArray())->values(),
            'orders' => $orders,
            'ordersJson' => $orders->map(fn (StoreOrder $o) => $o->toApiArray())->values(),
        ]);
    }

    public function listOrders(Request $request): JsonResponse
    {
        $member = $request->attributes->get('web_member');
        $orders = StoreOrder::query()
            ->where('member_id', $member->id)
            ->latest()
            ->limit(30)
            ->get()
            ->map(fn (StoreOrder $o) => $o->toApiArray())
            ->values();

        return response()->json(['ok' => true, 'orders' => $orders]);
    }

    public function placeOrder(Request $request): JsonResponse
    {
        $member = $request->attributes->get('web_member');
        if ($member->isSolo()) {
            return response()->json(['message' => 'Link a partner gym token to shop from a Gym Store.'], 422);
        }
        $validated = $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'nullable|integer|min:1|max:50',
            'variant_label' => 'nullable|string|max:80',
            'payment_method' => 'required|in:upi,pay_at_gym',
            'utr_number' => 'nullable|string|max:80',
            'notes' => 'nullable|string|max:300',
        ]);

        try {
            $order = DB::transaction(function () use ($member, $validated) {
                $product = Product::query()
                    ->where('id', $validated['product_id'])
                    ->where('gym_id', $member->gym_id)
                    ->lockForUpdate()
                    ->first();

                if (! $product) {
                    abort(response()->json(['message' => 'Product not found in your gym store.'], 404));
                }

                $qty = max(1, (int) ($validated['quantity'] ?? 1));
                if ($product->type === 'ready-to-sell') {
                    if ($product->quantity <= 0) {
                        abort(response()->json(['message' => 'This item is currently out of stock.'], 422));
                    }
                    if ($qty > $product->quantity) {
                        abort(response()->json(['message' => "Only {$product->quantity} unit(s) available in stock."], 422));
                    }
                    $product->quantity -= $qty;
                    $product->save();
                }

                $unitPrice = (float) $product->price;
                $variantLabel = trim((string) ($validated['variant_label'] ?? ''));
                if ($variantLabel !== '' && is_array($product->variants)) {
                    foreach ($product->variants as $v) {
                        if (isset($v['size']) && strcasecmp((string) $v['size'], $variantLabel) === 0 && isset($v['price']) && is_numeric($v['price'])) {
                            $unitPrice = (float) $v['price'];
                            $variantLabel = (string) $v['size'];
                            break;
                        }
                    }
                } else {
                    $variantLabel = '';
                }

                $paymentMethod = $validated['payment_method'];
                $subtotal = round($unitPrice * $qty, 2);
                $onlineOffer = max(0, (float) ($member->gym?->online_discount_flat ?? 0));
                $discount = $paymentMethod === 'upi' ? round(min($subtotal, $onlineOffer), 2) : 0.0;
                $totalAmount = round($subtotal - $discount, 2);

                $utr = trim((string) ($validated['utr_number'] ?? ''));
                $paymentStatus = ($paymentMethod === 'upi' && $utr !== '') ? 'verification_pending' : ($paymentMethod === 'upi' ? 'initiated' : 'unpaid');

                do {
                    $code = 'PK-'.strtoupper(Str::random(6));
                } while (StoreOrder::query()->where('order_code', $code)->exists());

                return StoreOrder::query()->create([
                    'order_code' => $code,
                    'gym_id' => $member->gym_id,
                    'member_id' => $member->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_type' => $product->type,
                    'product_image_url' => $product->image_url,
                    'variant_label' => $variantLabel !== '' ? $variantLabel : null,
                    'unit_price' => $unitPrice,
                    'discount_amount' => $discount,
                    'quantity' => $qty,
                    'total_amount' => $totalAmount,
                    'fulfillment' => 'self_pickup',
                    'payment_method' => $paymentMethod,
                    'payment_status' => $paymentStatus,
                    'utr_number' => $utr !== '' ? $utr : null,
                    'notes' => trim((string) ($validated['notes'] ?? '')) ?: null,
                    'status' => 'pending',
                ]);
            });
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            throw $e;
        }

        $gym = $member->gym;
        $upiLink = null;
        if ($gym && $gym->upi_id) {
            $upiLink = 'upi://pay?'.http_build_query([
                'pa' => $gym->upi_id,
                'pn' => $gym->gym_name,
                'am' => number_format((float) $order->total_amount, 2, '.', ''),
                'cu' => 'INR',
                'tn' => "Order {$order->order_code} - {$order->product_name}",
            ]);
        }

        return response()->json([
            'ok' => true,
            'message' => "Order {$order->order_code} placed for gym self-pickup!",
            'order' => $order->toApiArray(),
            'upiLink' => $upiLink,
            'context' => $this->buildGymContext($member->fresh('gym')),
        ], 201);
    }
}
