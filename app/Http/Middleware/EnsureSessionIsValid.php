<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSessionIsValid
{
    private const IDLE_TIMEOUT = 30; // minutes
    private const ABSOLUTE_TIMEOUT = 720; // 12 hours

    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $session = $request->session();

        // First login — initialize timestamps
        if (!$session->has('last_activity')) {
            $session->put('last_activity', now()->timestamp);
            $session->put('login_at', now()->timestamp);
            return $next($request);
        }

        $lastActivity = $session->get('last_activity');
        $loginAt = $session->get('login_at');
        $now = now()->timestamp;

        // Absolute timeout — session too old regardless of activity
        if (($now - $loginAt) >= (self::ABSOLUTE_TIMEOUT * 60)) {
            $this->logout($request);
            return $this->expiredResponse($request, 'Session expired. Please login again.');
        }

        // Idle timeout — user hasn't done anything
        if (($now - $lastActivity) >= (self::IDLE_TIMEOUT * 60)) {
            $this->logout($request);
            return $this->expiredResponse($request, 'Session expired due to inactivity. Please login again.');
        }

        // Skip updating timestamp for background polling requests
        // Only update on user-initiated requests (navigation, form submit, user-triggered AJAX)
        if ($this->isUserActivity($request)) {
            $session->put('last_activity', $now);
        }

        return $next($request);
    }

    private function isUserActivity(Request $request): bool
    {
        // Exclude chat polling endpoints — these are background requests, not user activity
        $backgroundRoutes = [
            'chat.unread-count',
            'chat.messages.index',
            'notifications.json',
        ];

        $routeName = $request->route()?->getName();
        if ($routeName && in_array($routeName, $backgroundRoutes)) {
            return false;
        }

        // Exclude POST requests to chat messages (polling-like behavior)
        if ($request->is('chat/messages/*') && $request->isMethod('GET')) {
            return false;
        }

        // All other requests count as user activity
        return true;
    }

    private function logout(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    private function expiredResponse(Request $request, string $message): Response
    {
        if ($request->expectsJson() || $request->isXmlHttpRequest()) {
            return response()->json(['message' => $message, 'expired' => true], 401);
        }

        return redirect()->route('login')->with('session_expired', $message);
    }
}
