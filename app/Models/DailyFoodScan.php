<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class DailyFoodScan extends Model
{
    public const DAILY_LIMIT = 3;

    protected $fillable = [
        'member_id',
        'scan_date',
        'scan_count',
    ];

    protected function casts(): array
    {
        return [
            'scan_count' => 'integer',
        ];
    }

    public static function todayString(): string
    {
        return Carbon::now(config('gymbuds.timezone', 'Asia/Kolkata'))->format('Y-m-d');
    }

    public static function usedToday(int $memberId): int
    {
        return (int) static::query()
            ->where('member_id', $memberId)
            ->where('scan_date', static::todayString())
            ->value('scan_count');
    }

    public static function remainingToday(int $memberId): int
    {
        return max(0, static::DAILY_LIMIT - static::usedToday($memberId));
    }

    public static function incrementToday(int $memberId): int
    {
        $row = static::query()->firstOrCreate(
            ['member_id' => $memberId, 'scan_date' => static::todayString()],
            ['scan_count' => 0]
        );
        $row->scan_count += 1;
        $row->save();

        return (int) $row->scan_count;
    }
}
