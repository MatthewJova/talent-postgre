<?php

namespace App\Http\Controllers\Generic;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $roleName = $user->getRoleNames()->first() ?? 'User';

        $stats = [
            'total_users' => User::count(),
            'roles_count' => DB::table('roles')->count(),
            'user_role' => $roleName,
        ];

        $menus = \App\Services\MenuService::getMenusForUser($user);

        return view('generic.dashboard', compact('user', 'stats', 'menus', 'roleName'));
    }
}
