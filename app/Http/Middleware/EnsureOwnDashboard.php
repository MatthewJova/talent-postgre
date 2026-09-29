<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwnDashboard
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user) {
            $ownPath = parse_url($user->getDashboardRoute(), PHP_URL_PATH) ?: null;
            $currentPath = '/'.$request->path();

            // Only bounce between dashboard pages, and never to a degenerate target.
            if ($ownPath && $ownPath !== $currentPath && $ownPath !== '/login' && $ownPath !== '/') {
                return redirect($ownPath)->with('info', 'Anda dialihkan ke dashboard role Anda.');
            }
        }

        return $next($request);
    }
}
