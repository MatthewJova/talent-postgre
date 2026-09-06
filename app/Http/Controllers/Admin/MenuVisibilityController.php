<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class MenuVisibilityController extends Controller
{
    /**
     * Check if the current route has an active menu entry for the user.
     * This is used as a supplementary check - the main sidebar already filters by is_active.
     */
    public static function isRouteAccessible($user): bool
    {
        $currentRoute = Route::current();
        if (!$currentRoute) {
            return true;
        }

        $routeName = $currentRoute->getName();
        if (!$routeName) {
            return true;
        }

        // Check if there's an active menu with this route_name for the user's roles
        $roleNames = $user->getRoleNames();

        $hasActiveMenu = Menu::where('route_name', $routeName)
            ->where('is_active', true)
            ->whereHas('roles', function ($query) use ($roleNames) {
                $query->whereIn('roles.name', $roleNames);
            })
            ->exists();

        return $hasActiveMenu;
    }
}
