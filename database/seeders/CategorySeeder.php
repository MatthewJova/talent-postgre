<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Web Development', 'icon' => 'globe', 'color' => '#3b82f6'],
            ['name' => 'Mobile Development', 'icon' => 'smartphone', 'color' => '#8b5cf6'],
            ['name' => 'UI/UX Design', 'icon' => 'palette', 'color' => '#ec4899'],
            ['name' => 'Database', 'icon' => 'database', 'color' => '#f59e0b'],
            ['name' => 'Networking', 'icon' => 'wifi', 'color' => '#10b981'],
            ['name' => 'DevOps', 'icon' => 'server', 'color' => '#6366f1'],
            ['name' => 'Programming', 'icon' => 'code', 'color' => '#ef4444'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
