<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'Admin')->first();
        $guruRole = Role::where('name', 'Guru')->first();
        $siswaRole = Role::where('name', 'Siswa')->first();

        // Clear existing menus to avoid conflicts
        Menu::query()->delete();

        // Admin menus
        $adminMenus = [
            ['name' => 'Dashboard', 'icon' => 'layout-dashboard', 'url' => '/admin/dashboard', 'route_name' => 'admin.dashboard', 'ordering' => 1],
            ['name' => 'Users', 'icon' => 'users', 'url' => '/admin/users', 'route_name' => 'admin.users.index', 'ordering' => 2],
            ['name' => 'Roles', 'icon' => 'shield', 'url' => '/admin/roles', 'route_name' => 'admin.roles.index', 'ordering' => 3],
            ['name' => 'Menus', 'icon' => 'menu', 'url' => '/admin/menus', 'route_name' => 'admin.menus.index', 'ordering' => 4],
            ['name' => 'Categories', 'icon' => 'tag', 'url' => '/admin/categories', 'route_name' => 'admin.categories.index', 'ordering' => 5],
            ['name' => 'Levels', 'icon' => 'award', 'url' => '/admin/levels', 'route_name' => 'admin.levels.index', 'ordering' => 6],
            ['name' => 'Settings', 'icon' => 'settings', 'url' => '/admin/settings', 'route_name' => 'admin.settings.index', 'ordering' => 7],
        ];

        foreach ($adminMenus as $menuData) {
            $menu = Menu::create($menuData);
            $menu->roles()->attach($adminRole->id);
        }

        // Teacher menus
        $teacherMenus = [
            ['name' => 'Dashboard', 'icon' => 'layout-dashboard', 'url' => '/teacher/dashboard', 'route_name' => 'teacher.dashboard', 'ordering' => 1],
            ['name' => 'Users', 'icon' => 'users', 'url' => '/teacher/users', 'route_name' => 'teacher.users.index', 'ordering' => 2],
            ['name' => 'Tasks', 'icon' => 'clipboard-list', 'url' => '/teacher/tasks', 'route_name' => 'teacher.tasks.index', 'ordering' => 3],
            ['name' => 'Students', 'icon' => 'users', 'url' => '/teacher/students', 'route_name' => 'teacher.students.index', 'ordering' => 4],
            ['name' => 'Submissions', 'icon' => 'file-text', 'url' => '/teacher/submissions', 'route_name' => 'teacher.submissions.index', 'ordering' => 5],
            ['name' => 'Ranking', 'icon' => 'trophy', 'url' => '/teacher/ranking', 'route_name' => 'teacher.ranking.index', 'ordering' => 6],
        ];

        foreach ($teacherMenus as $menuData) {
            $menu = Menu::create($menuData);
            $menu->roles()->attach($guruRole->id);
        }

        // Student menus
        $studentMenus = [
            ['name' => 'Dashboard', 'icon' => 'layout-dashboard', 'url' => '/student/dashboard', 'route_name' => 'student.dashboard', 'ordering' => 1],
            ['name' => 'Tasks', 'icon' => 'clipboard-list', 'url' => '/student/tasks', 'route_name' => 'student.tasks.index', 'ordering' => 2],
            ['name' => 'Progress', 'icon' => 'trending-up', 'url' => '/student/progress', 'route_name' => 'student.progress.index', 'ordering' => 3],
            ['name' => 'Ranking', 'icon' => 'trophy', 'url' => '/student/ranking', 'route_name' => 'student.ranking.index', 'ordering' => 4],
        ];

        foreach ($studentMenus as $menuData) {
            $menu = Menu::create($menuData);
            $menu->roles()->attach($siswaRole->id);
        }
    }
}
