<?php

namespace Database\Seeders;

use App\Models\Level;
use Illuminate\Database\Seeder;

class LevelSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            ['level' => 1, 'name' => 'Beginner', 'required_exp' => 0, 'description' => 'Just getting started on your learning journey.'],
            ['level' => 2, 'name' => 'Novice', 'required_exp' => 100, 'description' => 'Learning the basics and building foundations.'],
            ['level' => 3, 'name' => 'Apprentice', 'required_exp' => 250, 'description' => 'Developing core skills and understanding concepts.'],
            ['level' => 4, 'name' => 'Intermediate', 'required_exp' => 500, 'description' => 'Applying knowledge to real-world projects.'],
            ['level' => 5, 'name' => 'Advanced', 'required_exp' => 900, 'description' => 'Mastering complex topics and techniques.'],
            ['level' => 6, 'name' => 'Expert', 'required_exp' => 1400, 'description' => 'Deep expertise in your chosen field.'],
            ['level' => 7, 'name' => 'Master', 'required_exp' => 2100, 'description' => 'Outstanding command of skills and knowledge.'],
            ['level' => 8, 'name' => 'Champion', 'required_exp' => 3000, 'description' => 'Excelling in all areas of expertise.'],
            ['level' => 9, 'name' => 'Legend', 'required_exp' => 4200, 'description' => 'Legendary achievements in learning.'],
            ['level' => 10, 'name' => 'Hero', 'required_exp' => 6000, 'description' => 'The ultimate achievement - a true talent hero.'],
        ];

        foreach ($levels as $level) {
            Level::firstOrCreate(
                ['level' => $level['level']],
                $level
            );
        }
    }
}
