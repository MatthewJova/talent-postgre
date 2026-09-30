<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'permission' => \App\Http\Middleware\CheckPermission::class,
            'menu.visible' => \App\Http\Middleware\CheckMenuVisibility::class,
            'session.valid' => \App\Http\Middleware\EnsureSessionIsValid::class,
            'own.dashboard' => \App\Http\Middleware\EnsureOwnDashboard::class,
        ]);

        $middleware->prepend(\App\Http\Middleware\EnsureSessionIsValid::class);
        $middleware->prepend(\App\Http\Middleware\LogRequestTiming::class);
        $middleware->append(\App\Http\Middleware\PreventPageCaching::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->renderable(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e) {
            if (request()->expectsJson()) {
                return response()->json(['message' => 'Route not found.'], 404);
            }
            return response()->view('errors.404', [], 404);
        });

        $exceptions->renderable(function (\Illuminate\Session\TokenMismatchException $e) {
            if (request()->expectsJson()) {
                return response()->json(['message' => 'CSRF token mismatch.'], 419);
            }
            return response()->view('errors.419', [], 419);
        });

        $exceptions->renderable(function (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            if ($e->getStatusCode() !== 403) {
                return null;
            }

            if (request()->expectsJson()) {
                return response()->json(['message' => 'Forbidden.'], 403);
            }

            // HTML navigations (e.g. browser Back into another account's history)
            // must never dead-end on a 403 — bounce to the user's own dashboard.
            if (!auth()->check()) {
                return redirect()->route('login');
            }

            $targetPath = parse_url(auth()->user()->getDashboardRoute(), PHP_URL_PATH);
            $currentPath = '/'.request()->path();

            // Anti-loop: dashboard itself forbidden, or no valid home for this user.
            if (!$targetPath || $targetPath === $currentPath || $targetPath === '/login' || $targetPath === '/') {
                return response()->view('errors.403', [], 403);
            }

            return redirect($targetPath)->with('info', 'Anda tidak memiliki akses ke halaman tersebut.');
        });

        $exceptions->renderable(function (\Illuminate\Auth\AuthenticationException $e) {
            if (request()->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.', 'expired' => true], 401);
            }
            return null;
        });

        $exceptions->renderable(function (\Illuminate\Validation\ValidationException $e) {
            if (request()->expectsJson()) {
                return response()->json([
                    'message' => $e->getMessage(),
                    'errors' => $e->errors(),
                ], 422);
            }
            return null;
        });

        $exceptions->renderable(function (\Exception $e) {
            // Let Laravel's default renderer handle HTTP statuses (404/405/419),
            // validation redirects and authentication redirects.
            if ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpException
                || $e instanceof \Illuminate\Validation\ValidationException
                || $e instanceof \Illuminate\Auth\AuthenticationException) {
                return null;
            }

            if (request()->expectsJson()) {
                return response()->json(['message' => 'Internal server error.'], 500);
            }
            if (config('app.debug')) {
                return null;
            }
            return response()->view('errors.500', [], 500);
        });
    })->create();
