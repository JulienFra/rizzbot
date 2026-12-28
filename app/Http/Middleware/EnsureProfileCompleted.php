<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sends a user without a DatingProfile to the onboarding (O3). Settings, legal page and
 * account deletion stay reachable without it.
 */
class EnsureProfileCompleted
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() !== null && ! $request->user()->datingProfile()->exists()) {
            return redirect()->guest(route('onboarding.edit'));
        }

        return $next($request);
    }
}
