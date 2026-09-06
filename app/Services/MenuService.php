<?php
namespace App\Services;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class MenuService
{
    public static function getMenusForUser(User $user): \Illuminate\Support\Collection
    {
        $roleNames = $user->getRoleNames()->sort()->values()->implode(',');
        $version = \Illuminate\Support\Facades\Cache::get('menu_cache_version', 0);
        $cacheKey = "menus:v{$version}:roles:{$roleNames}";

        return Cache::remember($cacheKey, 86400, function () use ($roleNames) {
            $roles = explode(',', $roleNames);
            return Menu::where('is_active', true)
                ->whereHas('roles', function ($query) use ($roles) {
                    $query->whereIn('roles.name', $roles);
                })
                ->orderBy('ordering')
                ->get();
        });
    }

    public static function getMenusTree(User $user): \Illuminate\Support\Collection
    {
        $menus = self::getMenusForUser($user);
        return $menus->whereNull('parent_id')->values();
    }

    public static function getActiveMenuRoutesForUser(User $user): array
    {
        $roleNames = $user->getRoleNames()->sort()->values()->implode(',');
        $version = \Illuminate\Support\Facades\Cache::get('menu_cache_version', 0);
        $cacheKey = "menu_routes:v{$version}:roles:{$roleNames}";

        return Cache::remember($cacheKey, 86400, function () use ($roleNames) {
            $roles = explode(',', $roleNames);
            return Menu::where('is_active', true)
                ->whereHas('roles', function ($query) use ($roles) {
                    $query->whereIn('roles.name', $roles);
                })
                ->pluck('route_name')
                ->filter()
                ->values()
                ->toArray();
        });
    }

    public static function flushAllMenuCache(): void
    {
        // Increment version so all existing cache keys become stale
        $versionKey = 'menu_cache_version';
        $currentVersion = \Illuminate\Support\Facades\Cache::get($versionKey, 0);
        \Illuminate\Support\Facades\Cache::put($versionKey, $currentVersion + 1, 86400);
    }
}
