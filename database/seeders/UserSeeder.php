<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'Admin')->first();
        $guruRole = Role::where('name', 'Guru')->first();
        $siswaRole = Role::where('name', 'Siswa')->first();

        // Admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@talentit.test'],
            [
                'name' => 'System Administrator',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'status' => 'active',
            ]
        );
        $admin->assignRole($adminRole);

        // Teacher user
        $teacher = User::firstOrCreate(
            ['email' => 'teacher@talentit.test'],
            [
                'name' => 'Demo Teacher',
                'username' => 'teacher',
                'password' => Hash::make('password'),
                'teacher_code' => 'T001',
                'status' => 'active',
            ]
        );
        $teacher->assignRole($guruRole);

        // Student users
        $students = [
            [
                'name' => 'Ahmad Rizky',
                'email' => 'student1@talentit.test',
                'username' => 'ahmad',
                'student_code' => 'ST001',
                'class_name' => 'XII-RPL-1',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'student2@talentit.test',
                'username' => 'budi',
                'student_code' => 'ST002',
                'class_name' => 'XII-RPL-1',
            ],
            [
                'name' => 'Citra Dewi',
                'email' => 'student3@talentit.test',
                'username' => 'citra',
                'student_code' => 'ST003',
                'class_name' => 'XII-RPL-2',
            ],
            [
                'name' => 'Dimas Pratama',
                'email' => 'student4@talentit.test',
                'username' => 'dimas',
                'student_code' => 'ST004',
                'class_name' => 'XII-RPL-2',
            ],
            [
                'name' => 'Eka Putri',
                'email' => 'student5@talentit.test',
                'username' => 'eka',
                'student_code' => 'ST005',
                'class_name' => 'XII-RPL-1',
            ],
        ];

        foreach ($students as $studentData) {
            $student = User::firstOrCreate(
                ['email' => $studentData['email']],
                array_merge($studentData, [
                    'password' => Hash::make('password'),
                    'status' => 'active',
                ])
            );
            $student->assignRole($siswaRole);
        }
    }
}
