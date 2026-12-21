<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Member;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberWebController extends Controller
{
    public function dashboard(Request $request): View
    {
        $member = $request->attributes->get('web_member');
        $tz = config('gymbuds.timezone', 'Asia/Kolkata');
        $today = Carbon::now($tz)->format('Y-m-d');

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

        return view('member.dashboard', [
            'member' => $member,
            'gym' => $member->gym,
            'checkedInToday' => $checkedInToday,
            'activeCount' => $recent->count(),
            'socialFeed' => $socialFeed,
        ]);
    }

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
        $scannedGymId = trim((string) $request->input('gym_id', ''));

        if ($scannedGymId !== '' && (string) $member->gym_id !== $scannedGymId) {
            return back()->with('error', 'Invalid Gym QR Code for your membership.');
        }

        $tz = config('gymbuds.timezone', 'Asia/Kolkata');
        $todayStr = Carbon::now($tz)->format('Y-m-d');

        $already = Attendance::query()
            ->where('member_id', $member->id)
            ->where('gym_id', $member->gym_id)
            ->where('date_string', $todayStr)
            ->exists();

        if ($already) {
            return back()->with('success', 'You have already checked in today!');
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

        return redirect()->route('member.dashboard')->with('success', "Checked in! Current streak: {$currentStreak} day(s) 🔥");
    }

    public function prs(Request $request): View
    {
        return view('member.prs', [
            'member' => $request->attributes->get('web_member'),
        ]);
    }

    public function savePr(Request $request): RedirectResponse
    {
        $member = $request->attributes->get('web_member');
        $request->validate([
            'exercise' => 'required|in:Bench Press,Squat,Deadlift',
            'weight' => 'required|numeric|min:1|max:1000',
        ]);

        $exercise = $request->input('exercise');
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

        return back()->with('success', $isNew ? "NEW PR! {$exercise}: {$weight} kg 🎉" : "Lift logged. Your best {$exercise} remains higher.");
    }

    public function leaderboard(Request $request): View
    {
        $member = $request->attributes->get('web_member');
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

        $names = Member::query()->whereIn('id', $rows->pluck('member_id'))->pluck('name', 'id');

        $leaderboard = $rows->map(fn ($r) => [
            'member_id' => $r->member_id,
            'name' => $names[$r->member_id] ?? 'Member',
            'count' => (int) $r->checkin_count,
        ]);

        return view('member.leaderboard', [
            'member' => $member,
            'leaderboard' => $leaderboard,
            'monthLabel' => Carbon::now($tz)->format('F Y'),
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
