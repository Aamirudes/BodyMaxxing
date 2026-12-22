<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DailyFoodScan;
use App\Services\FoodPlateScannerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class FoodScanController extends Controller
{
    public function __construct(private FoodPlateScannerService $scanner)
    {
    }

    public function scan(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|string|max:6000000',
            'mimeType' => 'nullable|string|in:image/jpeg,image/jpg,image/png,image/webp',
        ]);

        // Normal / free solo users have 0 AI scan limit; gym members get 3/day (resets at 12:00 AM IST)
        $member = $request->attributes->get('web_member') ?? $request->attributes->get('auth_member');
        if ($member && $member->isSolo()) {
            return response()->json([
                'message' => 'AI Food Plate Scanner is exclusively for Gym Members (0 scans on Free plan). Join a nearby partner gym to unlock 3 daily AI scans!',
                'scansUsed' => 0,
                'scansRemaining' => 0,
                'dailyLimit' => 0,
                'upgradeRequired' => true,
            ], 403);
        }

        $trackQuota = $member && Schema::hasTable('daily_food_scans');
        if ($trackQuota) {
            $used = DailyFoodScan::usedToday((int) $member->id);
            if ($used >= DailyFoodScan::DAILY_LIMIT) {
                return response()->json([
                    'message' => 'Daily limit reached (3/3 camera scans used). Resets at 12:00 AM midnight.',
                    'scansUsed' => $used,
                    'scansRemaining' => 0,
                    'dailyLimit' => DailyFoodScan::DAILY_LIMIT,
                ], 429);
            }
        }

        $mimeType = (string) ($request->input('mimeType') ?: 'image/jpeg');
        if ($mimeType === 'image/jpg') {
            $mimeType = 'image/jpeg';
        }

        try {
            $result = $this->scanner->scan((string) $request->input('image'), $mimeType);

            if ($trackQuota) {
                $used = DailyFoodScan::incrementToday((int) $member->id);
                $result['scansUsed'] = $used;
                $result['scansRemaining'] = max(0, DailyFoodScan::DAILY_LIMIT - $used);
                $result['dailyLimit'] = DailyFoodScan::DAILY_LIMIT;
            }

            return response()->json($result);
        } catch (RuntimeException $e) {
            $code = $e->getCode();
            $status = in_array($code, [429, 502, 503], true) ? $code : 500;

            return response()->json(['message' => $e->getMessage()], $status);
        }
    }
}
