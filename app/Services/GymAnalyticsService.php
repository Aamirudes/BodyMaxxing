<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Member;
use Carbon\Carbon;

class GymAnalyticsService
{
    public function forGym(int $gymId): array
    {
        $tz = config('gymbuds.timezone', 'Asia/Kolkata');
        $now = Carbon::now($tz);
        $currentMonth = $now->month;
        $currentYear = $now->year;

        $lastMonthDate = $now->copy()->startOfMonth()->subMonth();
        $lastMonth = $lastMonthDate->month;
        $lastMonthYear = $lastMonthDate->year;

        $members = Member::query()->where('gym_id', $gymId)->get();

        $monthlyRevenue = 0.0;
        $lastMonthRevenue = 0.0;
        $lifetimeRevenue = 0.0;
        $activeMembers = 0;
        $expiredMembers = 0;
        $newMembersThisMonth = 0;
        $totalPtAdded = 0;
        $totalPtDeducted = 0;

        $fourteenDaysAgo = $now->copy()->subDays(14);
        $churnedMembersCount = 0;

        $nextSevenDays = $now->copy()->addDays(7);
        $upcomingRenewals = [];

        $revenueData = [];
        for ($i = 5; $i >= 0; $i--) {
            $d = $now->copy()->startOfMonth()->subMonths($i);
            $revenueData[] = [
                'month' => $d->format('M'),
                'year' => $d->year,
                'monthIndex' => $d->month - 1,
                'revenue' => 0.0,
            ];
        }

        foreach ($members as $member) {
            $expiry = $member->expiry_date ? $member->expiry_date->copy()->timezone($tz) : null;
            if ($expiry && $expiry->gt($now)) {
                $activeMembers++;
                if ($expiry->lte($nextSevenDays)) {
                    $upcomingRenewals[] = [
                        'id' => (string) $member->id,
                        'name' => $member->name,
                        'mobile' => $member->whatsapp_number,
                        'expiryDate' => $expiry->toISOString(),
                    ];
                }
            } else {
                $expiredMembers++;
                if ($expiry && $expiry->lt($fourteenDaysAgo)) {
                    $churnedMembersCount++;
                }
            }

            if ($member->joining_date) {
                $joinDate = $member->joining_date->copy()->timezone($tz);
                if ($joinDate->month === $currentMonth && $joinDate->year === $currentYear) {
                    $newMembersThisMonth++;
                }
            }

            foreach (($member->pt_history ?? []) as $pt) {
                $action = $pt['action'] ?? '';
                $amount = (int) ($pt['amount'] ?? 0);
                if ($action === 'ADD') {
                    $totalPtAdded += $amount;
                } elseif ($action === 'DEDUCT') {
                    $totalPtDeducted += $amount;
                }
            }

            foreach (($member->history ?? []) as $item) {
                $amount = (float) ($item['amountPaid'] ?? 0);
                $lifetimeRevenue += $amount;

                if (! empty($item['extendedOn'])) {
                    $extDate = Carbon::parse($item['extendedOn'])->timezone($tz);
                    if ($extDate->month === $currentMonth && $extDate->year === $currentYear) {
                        $monthlyRevenue += $amount;
                    }
                    if ($extDate->month === $lastMonth && $extDate->year === $lastMonthYear) {
                        $lastMonthRevenue += $amount;
                    }

                    foreach ($revenueData as &$dp) {
                        if ($dp['monthIndex'] === ($extDate->month - 1) && $dp['year'] === $extDate->year) {
                            $dp['revenue'] += $amount;
                            break;
                        }
                    }
                    unset($dp);
                }
            }
        }

        $totalMembers = $members->count();
        $arpu = $activeMembers > 0 ? round($monthlyRevenue / $activeMembers, 2) : 0.0;
        $ltv = $totalMembers > 0 ? round($lifetimeRevenue / $totalMembers, 2) : 0.0;
        $churnRate = $totalMembers > 0 ? round(($churnedMembersCount / $totalMembers) * 100, 1) : 0.0;
        $ptUtilization = $totalPtAdded > 0 ? round(($totalPtDeducted / $totalPtAdded) * 100, 1) : 0.0;

        if ($lastMonthRevenue > 0) {
            $momGrowth = round((($monthlyRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1);
        } elseif ($monthlyRevenue > 0) {
            $momGrowth = 100.0;
        } else {
            $momGrowth = 0.0;
        }

        $thirtyDaysAgo = $now->copy()->subDays(30)->utc();
        $attendances = Attendance::query()
            ->where('gym_id', $gymId)
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->get();

        $hourlyCounts = array_fill(0, 24, 0);
        $heatmapGrid = array_fill(0, 7, array_fill(0, 24, 0));

        foreach ($attendances as $att) {
            $dt = $att->created_at->copy()->timezone($tz);
            $hourlyCounts[$dt->hour]++;
            $heatmapGrid[$dt->dayOfWeek][$dt->hour]++;
        }

        $peakHours = [];
        for ($h = 0; $h < 24; $h++) {
            $peakHours[] = ['hour' => $h, 'count' => $hourlyCounts[$h]];
        }

        $heatmapData = [];
        for ($d = 0; $d < 7; $d++) {
            for ($h = 0; $h < 24; $h++) {
                if ($heatmapGrid[$d][$h] > 0) {
                    $heatmapData[] = ['day' => $d, 'hour' => $h, 'count' => $heatmapGrid[$d][$h]];
                }
            }
        }

        $sevenDaysAgo = $now->copy()->subDays(7);
        $recentMemberIds = Attendance::query()
            ->where('gym_id', $gymId)
            ->where('created_at', '>=', $sevenDaysAgo->copy()->utc())
            ->pluck('member_id')
            ->unique()
            ->flip();

        $absenteeMembers = [];
        foreach ($members as $member) {
            $expiry = $member->expiry_date ? $member->expiry_date->copy()->timezone($tz) : null;
            $join = $member->joining_date ? $member->joining_date->copy()->timezone($tz) : null;
            if ($expiry && $expiry->gt($now) && $join && $join->lt($sevenDaysAgo) && ! $recentMemberIds->has($member->id)) {
                $absenteeMembers[] = [
                    'id' => (string) $member->id,
                    'name' => $member->name,
                    'mobile' => $member->whatsapp_number,
                ];
            }
        }

        return [
            'monthlyRevenue' => $monthlyRevenue,
            'lastMonthRevenue' => $lastMonthRevenue,
            'momGrowth' => $momGrowth,
            'lifetimeRevenue' => $lifetimeRevenue,
            'activeMembers' => $activeMembers,
            'expiredMembers' => $expiredMembers,
            'newMembersThisMonth' => $newMembersThisMonth,
            'totalMembers' => $totalMembers,
            'absenteeMembers' => $absenteeMembers,
            'revenueData' => $revenueData,
            'peakHours' => $peakHours,
            'arpu' => $arpu,
            'ltv' => $ltv,
            'churnRate' => $churnRate,
            'ptUtilization' => $ptUtilization,
            'upcomingRenewals' => $upcomingRenewals,
            'heatmapData' => $heatmapData,
        ];
    }
}
