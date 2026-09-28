<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissionsByGroup = [
            'dashboard' => [
                'dashboard.view',
            ],
            'users' => [
                'users.view',
                'users.create',
                'users.edit',
                'users.delete',
            ],
            'teachers' => [
                'teachers.view',
                'teachers.create',
                'teachers.edit',
                'teachers.delete',
            ],
            'students' => [
                'students.view',
                'students.create',
                'students.edit',
                'students.delete',
            ],
            'roles' => [
                'roles.view',
                'roles.create',
                'roles.edit',
                'roles.delete',
            ],
            'permissions' => [
                'permissions.view',
                'permissions.manage',
            ],
            'menus' => [
                'menus.view',
                'menus.create',
                'menus.edit',
                'menus.delete',
                'menus.manage_visibility',
            ],
            'tasks' => [
                'tasks.view',
                'tasks.create',
                'tasks.edit',
                'tasks.delete',
                'tasks.assign',
            ],
            'submissions' => [
                'submissions.view',
                'submissions.create',
                'submissions.review',
            ],
            'evaluations' => [
                'evaluations.view',
                'evaluations.create',
                'evaluations.edit',
            ],
            'ranking' => [
                'ranking.view',
            ],
            'levels' => [
                'levels.view',
                'levels.manage',
            ],
            'categories' => [
                'categories.view',
                'categories.create',
                'categories.edit',
                'categories.delete',
            ],
            'settings' => [
                'settings.view',
                'settings.manage',
            ],
            'notifications' => [
                'notifications.view',
            ],
            'comments' => [
                'comments.create',
                'comments.delete',
            ],
            'chat' => [
                'chat.view',
            ],
        ];

        // Create permissions grouped by group_name
        foreach ($permissionsByGroup as $group => $permissions) {
            foreach ($permissions as $permission) {
                Permission::firstOrCreate([
                    'name' => $permission,
                    'guard_name' => 'web',
                ], [
                    'group_name' => $group,
                ]);
            }
        }

        // Create roles and assign permissions
        $allPermissions = Permission::all();

        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin->syncPermissions($allPermissions);

        $guru = Role::firstOrCreate(['name' => 'Guru', 'guard_name' => 'web']);
        $guru->syncPermissions([
            'dashboard.view',
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            'tasks.view',
            'tasks.create',
            'tasks.edit',
            'tasks.delete',
            'tasks.assign',
            'submissions.view',
            'submissions.review',
            'evaluations.view',
            'evaluations.create',
            'evaluations.edit',
            'ranking.view',
            'students.view',
            'notifications.view',
            'comments.create',
            'comments.delete',
            'chat.view',
        ]);

        $siswa = Role::firstOrCreate(['name' => 'Siswa', 'guard_name' => 'web']);
        $siswa->syncPermissions([
            'dashboard.view',
            'tasks.view',
            'submissions.view',
            'submissions.create',
            'ranking.view',
            'notifications.view',
            'comments.create',
            'comments.delete',
            'chat.view',
        ]);
    }
}
