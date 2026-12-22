<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Exercise;
use App\Models\GymWorkoutPlan;
use App\Models\Member;
use App\Models\MemberTrackerState;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class MemberWebController extends Controller
{
    private function buildGymContext(Member $member): array
    {
        $tz = config('gymbuds.timezone', 'Asia/Kolkata');
        $today = Carbon::now($tz)->format('Y-m-d');
        $monthString = Carbon::now($tz)->format('Y-m');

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

        $gym = $member->gym;
        $tracker = Schema::hasTable('member_tracker_states')
            ? MemberTrackerState::query()->where('member_id', $member->id)->first()
            : null;

        $exerciseLibrary = [];
        if (Schema::hasTable('exercises')) {
            $all = Exercise::query()
                ->where(function ($q) use ($member) {
                    $q->whereNull('created_by_gym_id')->orWhere('created_by_gym_id', $member->gym_id);
                })
                ->orderByRaw('CASE WHEN created_by_gym_id IS NULL THEN 0 ELSE 1 END')
                ->orderBy('muscle_group')
                ->orderBy('name')
                ->get();

            $byName = [];
            foreach ($all as $ex) {
                $byName[strtolower($ex->name)] = $ex->toApiArray();
            }
            $exerciseLibrary = array_values($byName);
        }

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

        return [
            'member' => [
                'id' => (string) $member->id,
                'name' => $member->name,
                'gymId' => (string) $member->gym_id,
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
                'prs' => $member->prs ?? [],
            ],
            'gym' => $gym ? [
                'id' => (string) $gym->id,
                'gymName' => $gym->gym_name,
                'ownerName' => $gym->owner_name,
                'upiId' => $gym->upi_id,
                'upiQrUrl' => $gym->upi_qr_url ? url($gym->upi_qr_url) : null,
                'mobile' => $gym->mobile,
                'waPhone' => preg_replace('/[^0-9]/', '', (string) $gym->mobile),
            ] : null,
            'checkedInToday' => $checkedInToday,
            'activeCount' => $recent->count(),
            'socialFeed' => $socialFeed,
            'leaderboard' => $leaderboard,
            'monthLabel' => Carbon::now($tz)->format('F Y'),
            'products' => $products,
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
        if ($scannedGymId !== '' && (string) $member->gym_id !== $scannedGymId) {
            return ['ok' => false, 'message' => 'Invalid Gym QR Code for your membership.'];
        }

        $tz = config('gymbuds.timezone', 'Asia/Kolkata');
        $todayStr = Carbon::now($tz)->format('Y-m-d');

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

        return view('member.products', [
            'member' => $member,
            'gym' => $member->gym,
            'products' => Product::query()->where('gym_id', $member->gym_id)->latest()->get(),
        ]);
    }
}
