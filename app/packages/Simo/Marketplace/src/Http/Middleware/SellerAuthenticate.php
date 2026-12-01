<?php

namespace Simo\Marketplace\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SellerAuthenticate
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (! auth('seller')->check()) {
            return redirect()->route('shop.marketplace.seller.login');
        }

        return $next($request);
    }
}
