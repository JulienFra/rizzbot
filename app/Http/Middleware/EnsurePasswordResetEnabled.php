<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Hides the password reset routes (404) while no real mailer is configured.
 *
 * @see config/auth.php "password_reset_enabled"
 */
class EnsurePasswordResetEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(config('auth.password_reset_enabled'), 404);

        return $next($request);
    }
}
