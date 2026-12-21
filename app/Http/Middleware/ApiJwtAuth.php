<?php

namespace App\Http\Middleware;

use App\Models\Member;
use App\Models\User;
use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiJwtAuth
{
    public function __construct(private JwtService $jwt)
    {
    }

    public function handle(Request $request, Closure $next, string $role = '', string $blockLocked = ''): Response
    {
        $authHeader = $request->header('Authorization', '');
        if (! str_starts_with($authHeader, 'Bearer ')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $token = substr($authHeader, 7);
        $payload = $this->jwt->verify($token);
        if (! $payload || empty($payload['userId']) || empty($payload['role'])) {
            return response()->json(['message' => 'Invalid token'], 401);
        }

        if ($role !== '' && $payload['role'] !== $role) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if ($payload['role'] === 'member') {
            $member = Member::query()->find($payload['userId']);
            if (! $member) {
                return response()->json(['message' => 'User not found'], 404);
            }
            $request->attributes->set('auth_member', $member);
        } else {
            $user = User::query()->find($payload['userId']);
            if (! $user) {
                return response()->json(['message' => 'User not found'], 404);
            }
            if ($blockLocked === 'unlocked' && $user->role === 'owner' && $user->syncLockStatus()) {
                return response()->json(['message' => 'Account locked due to expired subscription.'], 403);
            }
            $request->attributes->set('auth_user', $user);
        }

        $request->attributes->set('auth_payload', $payload);

        return $next($request);
    }
}
