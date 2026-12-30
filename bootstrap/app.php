<?php

use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureProfileCompleted;
use App\Http\Middleware\HandleInertiaRequests;
use App\Services\Ai\AiException;
use App\Services\Ai\QuotaExceededException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // The app is only reachable through the host nginx and the internal nginx
        // (web is bound to 127.0.0.1), so trust their X-Forwarded-* headers.
        // Without this, generated URLs would be http:// behind HTTPS.
        $middleware->trustProxies(at: '*');

        $middleware->alias(['admin' => EnsureAdmin::class, 'onboarded' => EnsureProfileCompleted::class]);

        $middleware->web(append: [
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // AI failures and quotas are expected: a clear message, the input kept, never a stack trace (O5).
        $exceptions->dontReport([AiException::class, QuotaExceededException::class]);

        $exceptions->render(function (AiException|QuotaExceededException $e, Request $request) {
            if ($request->expectsJson() && ! $request->header('X-Inertia')) {
                return response()->json(['message' => $e->getMessage()], $e instanceof AiException ? $e->status() : 429);
            }

            return back()->withInput()->withErrors(['ai' => $e->getMessage()]);
        });
    })->create();
