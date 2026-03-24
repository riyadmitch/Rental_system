<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckSubscription
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if ($user && $user->isOwner()) {
            $blocked = in_array($user->subscription_status, ['suspended', 'trial', 'expired']);
            $hasNoPendingCode = empty($user->subscription_transaction_code);

            if ($blocked) {
                if (!$request->routeIs('subscription.*') && 
                    !$request->routeIs('logout') && 
                    !$request->routeIs('profile.*')) {
                    return redirect()->route('subscription.index');
                }
            }
        }

        return $next($request);
    }
}