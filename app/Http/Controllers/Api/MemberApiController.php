<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Member;
use App\Models\MemberTrackerState;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class MemberApiController extends Controller
{
    public function stats(Request $request): JsonResponse
    {
        $member = $request->attributes->get('auth_member');
        $member->load('gym');
        $gym = $member->gym;

        return response()->json([
            'member' => $member->toApiArray(),
            'gym' => $gym ? [
                '_id' => (string) $gym->id,
                'gymName' => $gym->gym_name,
                'ownerName' => $gym->owner_name,
                'upiId' => $gym->upi_id,
                'upiQrUrl' => $gym->upi_qr_url ? url($gym->upi_qr_url) : null,
                'mobile' => $gym->mobile,
            ] : null,
        ]);
    }

    public function checkin(Request $request): JsonResponse
    {
        $member = $request->attributes->get('auth_member');
        $gymId = (string) $request->input('gymId', '');
        $localDateString = trim((string) $request->input('localDateString', ''));

        if ($localDateString === '') {
            return response()->json(['message' => 'localDateString is required'], 400);
        }

        if ((string) $member->gym_id !== $gymId) {
            return response()->json(['message' => 'Invalid Gym QR Code for your membership.'], 400);
        }

        $tz = config('gymbuds.timezone', 'Asia/Kolkata');
        $serverDateString = Carbon::now($tz)->format('Y-m-d');

        $existing = Attendance::query()
            ->where('member_id', $member->id)
            ->where('gym_id', $member->gym_id)
            ->where('date_string', $serverDateString)
            ->exists();

        if ($existing) {
            return response()->json(['message' => 'Already checked in for today!']);
        }

        Attendance::query()->create([
            'gym_id' => $member->gym_id,
            'member_id' => $member->id,
            'checked_in_at' => now(),
            'date_string' => $serverDateString,
        ]);

        $today = Carbon::now($tz)->startOfDay();
        $currentStreak = (int) $member->streak_current;
        $maxStreak = (int) $member->streak_max;

        if ($member->streak_last_check_in) {
            $lastDay = $member->streak_last_check_in->copy()->timezone($tz)->startOfDay();
            $diffDays = (int) $lastDay->diffInDays($today);
            if ($diffDays === 1) {
                $currentStreak += 1;
            } elseif ($diffDays > 1) {
                $currentStreak = 1;
            }
        } else {
            $currentStreak = 1;
        }

        $maxStreak = max($maxStreak, $currentStreak);
        $member->streak_current = $currentStreak;
        $member->streak_max = $maxStreak;
        $member->streak_last_check_in = now();
        $member->save();

        return response()->json(['message' => 'Checked in successfully!'], 201);
    }

    public function leaderboard(Request $request): JsonResponse
    {
        $member = $request->attributes->get('auth_member');
        $tz = config('gymbuds.timezone', 'Asia/Kolkata');
        $monthString = Carbon::now($tz)->format('Y-m');

        $rows = Attendance::query()
            ->selectRaw('member_id, COUNT(*) as checkin_count')
            ->where('gym_id', $member->gym_id)
            ->where('date_string', 'like', "{$monthString}%")
            ->groupBy('member_id')
            ->orderByDesc('checkin_count')
            ->limit(10)
            ->get();

        $members = Member::query()
            ->whereIn('id', $rows->pluck('member_id'))
            ->pluck('name', 'id');

        $leaderboard = [];
        foreach ($rows as $row) {
            if (isset($members[$row->member_id])) {
                $leaderboard[] = [
                    'memberId' => (string) $row->member_id,
                    'name' => $members[$row->member_id],
                    'count' => (int) $row->checkin_count,
                ];
            }
        }

        return response()->json([
            'leaderboard' => $leaderboard,
            'currentMonth' => $monthString,
        ]);
    }

    public function liveStatus(Request $request): JsonResponse
    {
        $member = $request->attributes->get('auth_member');
        $ninetyMinutesAgo = now()->subMinutes(90);

        $recent = Attendance::query()
            ->with('member:id,name,ghost_mode')
            ->where('gym_id', $member->gym_id)
            ->where('created_at', '>=', $ninetyMinutesAgo)
            ->get();

        $socialFeed = $recent
            ->map(fn (Attendance $a) => $a->member)
            ->filter(fn (?Member $m) => $m && ! $m->ghost_mode && $m->id !== $member->id)
            ->pluck('name')
            ->unique()
            ->values()
            ->all();

        return response()->json([
            'activeCount' => $recent->count(),
            'socialFeed' => $socialFeed,
        ]);
    }

    public function products(Request $request): JsonResponse
    {
        $member = $request->attributes->get('auth_member');
        $products = Product::query()
            ->where('gym_id', $member->gym_id)
            ->latest()
            ->get()
            ->map(fn (Product $p) => $p->toApiArray());

        return response()->json(['products' => $products]);
    }

    public function savePr(Request $request): JsonResponse
    {
        $member = $request->attributes->get('auth_member');
        $exercise = (string) $request->input('exercise', '');
        $weight = (float) $request->input('weight', 0);

        if (! in_array($exercise, ['Bench Press', 'Squat', 'Deadlift'], true)) {
            return response()->json(['message' => 'Invalid exercise'], 400);
        }
        if ($weight <= 0) {
            return response()->json(['message' => 'Invalid weight'], 400);
        }

        $prs = $member->prs ?? [];
        $foundIndex = null;
        foreach ($prs as $idx => $pr) {
            if (($pr['exercise'] ?? '') === $exercise) {
                $foundIndex = $idx;
                break;
            }
        }

        $isNewRecord = false;
        if ($foundIndex !== null) {
            if ($weight > (float) ($prs[$foundIndex]['weight'] ?? 0)) {
                $prs[$foundIndex]['weight'] = $weight;
                $prs[$foundIndex]['date'] = now()->toISOString();
                $isNewRecord = true;
            }
        } else {
            $prs[] = [
                'exercise' => $exercise,
                'weight' => $weight,
                'date' => now()->toISOString(),
            ];
            $isNewRecord = true;
        }

        $member->prs = $prs;
        $member->save();

        return response()->json([
            'message' => 'PR saved!',
            'isNewRecord' => $isNewRecord,
            'prs' => $prs,
        ]);
    }

    public function updateSettings(Request $request): JsonResponse
    {
        $member = $request->attributes->get('auth_member');
        $member->ghost_mode = (bool) $request->input('ghostMode', false);
        $member->save();

        return response()->json([
            'message' => 'Settings updated',
            'ghostMode' => (bool) $member->ghost_mode,
        ]);
    }

    public function getTracker(Request $request): JsonResponse
    {
        if (! Schema::hasTable('member_tracker_states')) {
            return response()->json(['data' => null, 'syncedAt' => null]);
        }

        $member = $request->attributes->get('auth_member');
        $state = MemberTrackerState::query()->where('member_id', $member->id)->first();

        return response()->json([
            'data' => $state?->decodedData(),
            'syncedAt' => $state?->synced_at?->toISOString(),
        ]);
    }

    public function saveTracker(Request $request): JsonResponse
    {
        if (! Schema::hasTable('member_tracker_states')) {
            return response()->json(['message' => 'Cloud sync table not migrated yet.'], 503);
        }

        $member = $request->attributes->get('auth_member');
        $data = $request->input('data');
        if (! is_array($data)) {
            return response()->json(['message' => 'Invalid tracker payload'], 400);
        }

        $encoded = json_encode($data);
        if ($encoded === false || strlen($encoded) > 12 * 1024 * 1024) {
            return response()->json(['message' => 'Tracker data too large or invalid'], 413);
        }

        $state = MemberTrackerState::query()->updateOrCreate(
            ['member_id' => $member->id],
            ['tracker_data' => $encoded, 'synced_at' => now()]
        );

        return response()->json([
            'message' => 'Tracker synced',
            'syncedAt' => $state->synced_at->toISOString(),
        ]);
    }
}
