<?php

namespace App\Http\Middleware;

use App\Models\Menu;
use App\Services\MenuService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class CheckMenuVisibility
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        // Admin always has access to everything
        if ($user->hasRole('Admin')) {
            return $next($request);
        }

        $currentRoute = Route::current();
        if (!$currentRoute) {
            return $next($request);
        }

        $routeName = $currentRoute->getName();
        if (!$routeName) {
            return $next($request);
        }

        // Skip check for non-menu routes
        $skipRoutes = [
            'profile.edit', 'profile.update', 'profile.destroy', 'logout',
            'notifications.index', 'notifications.read', 'notifications.markAllRead', 'notifications.json',
            'teacher.tasks.comments.store', 'teacher.tasks.comments.destroy',
            'student.tasks.comments.store', 'student.tasks.comments.destroy',
        ];
        if (in_array($routeName, $skipRoutes)) {
            return $next($request);
        }

        // Use cached active menu routes
        $activeMenuRoutes = MenuService::getActiveMenuRoutesForUser($user);

        // 1. Direct match - route has an active menu
        if (in_array($routeName, $activeMenuRoutes)) {
            return $next($request);
        }

        // 2. Parent match - detail route (show/edit/update/destroy) checks parent index
        $parentRoute = $this->getParentRoute($routeName);
        if ($parentRoute && in_array($parentRoute, $activeMenuRoutes)) {
            return $next($request);
        }

        // 3. Group match - if the route has no parent (e.g. student.submissions.show),
        //    allow it if the user's role has ANY active menu in the same route group
        if (!$parentRoute) {
            $routeGroup = $this->getRouteGroup($routeName);
            if ($routeGroup) {
                $hasActiveGroupMenu = collect($activeMenuRoutes)->contains(fn($r) => str_starts_with($r, $routeGroup . '.'));
                if ($hasActiveGroupMenu) {
                    return $next($request);
                }
            }
        }

        abort(403, 'This page is not accessible.');
    }

    private function getParentRoute(string $routeName): ?string
    {
        $parts = explode('.', $routeName);
        if (count($parts) >= 3) {
            $action = end($parts);
            if (in_array($action, ['show', 'edit', 'update', 'destroy', 'store', 'create', 'submit', 'evaluate', 'toggle'])) {
                array_pop($parts);
                $parts[] = 'index';
                return implode('.', $parts);
            }
        }
        return null;
    }

    private function getRouteGroup(string $routeName): ?string
    {
        $parts = explode('.', $routeName);
        if (count($parts) >= 2) {
            array_pop($parts);
            return implode('.', $parts);
        }
        return null;
    }
}