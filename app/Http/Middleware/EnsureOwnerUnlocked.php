<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwnerUnlocked
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->attributes->get('web_user');
        if ($user && $user->role === 'owner' && $user->syncLockStatus()) {
            return redirect()->route('owner.renew');
        }

        return $next($request);
    }
}
