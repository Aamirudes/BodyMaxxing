<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CronApiController extends Controller
{
    public function lockOwners(Request $request): JsonResponse
    {
        $secret = (string) config('gymbuds.cron_secret', '');
        $authHeader = (string) $request->header('Authorization', '');

        if ($secret !== '' && ! hash_equals("Bearer {$secret}", $authHeader)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $count = User::query()
            ->where('role', 'owner')
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<', now())
            ->where('is_locked', false)
            ->update(['is_locked' => true]);

        return response()->json([
            'success' => true,
            'message' => "Successfully locked {$count} expired gym owner(s).",
        ]);
    }
}
