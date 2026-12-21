<?php

namespace App\Http\Middleware;

use App\Models\Member;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WebRoleAuth
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $sessionRole = $request->session()->get('gymbuds_role');
        $entityId = $request->session()->get('gymbuds_entity_id');

        if (! $sessionRole || ! $entityId || $sessionRole !== $role) {
            $loginRoute = match ($role) {
                'admin' => route('admin.login'),
                'member' => route('member.login'),
                default => route('login'),
            };

            return redirect($loginRoute)->with('error', 'Please sign in to continue.');
        }

        if ($role === 'member') {
            $member = Member::query()->with('gym')->find($entityId);
            if (! $member) {
                $request->session()->forget(['gymbuds_role', 'gymbuds_entity_id']);

                return redirect()->route('member.login')->with('error', 'Member session expired.');
            }
            $request->attributes->set('web_member', $member);
            view()->share('currentMember', $member);
        } else {
            $user = User::query()->find($entityId);
            if (! $user || $user->role !== $role) {
                $request->session()->forget(['gymbuds_role', 'gymbuds_entity_id']);

                return redirect()->route($role === 'admin' ? 'admin.login' : 'login');
            }
            if ($role === 'owner') {
                $user->syncLockStatus();
            }
            $request->attributes->set('web_user', $user);
            view()->share('currentUser', $user);
        }

        return $next($request);
    }
}
