<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class EnsureCartSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->header('X-Cart-Session') && ! $request->cookie('vc_cart_session')) {
            $sessionId = (string) Str::uuid();
            $request->attributes->set('cart_session_id', $sessionId);
            $response = $next($request);

            return $response->cookie(
                'vc_cart_session',
                $sessionId,
                60 * 24 * 30,
                '/',
                null,
                $request->isSecure(),
                true, // HttpOnly
                false,
                'Lax'
            );
        }

        $request->attributes->set(
            'cart_session_id',
            $request->header('X-Cart-Session') ?: $request->cookie('vc_cart_session')
        );

        return $next($request);
    }
}
