<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General settings
            ['group_name' => 'General', 'key' => 'app_name', 'value' => 'TALENT IT', 'type' => 'text'],
            ['group_name' => 'General', 'key' => 'app_tagline', 'value' => 'Build. Learn. Create. Level Up.', 'type' => 'text'],

            // EXP settings
            ['group_name' => 'EXP', 'key' => 'exp_multiplier', 'value' => '1', 'type' => 'text'],
            ['group_name' => 'EXP', 'key' => 'base_exp_rate', 'value' => '1', 'type' => 'text'],

            // Submission settings
            ['group_name' => 'Submission', 'key' => 'max_file_size', 'value' => '20480', 'type' => 'text'],
            ['group_name' => 'Submission', 'key' => 'allowed_file_types', 'value' => 'jpg,jpeg,png,webp,gif,pdf,xls,xlsx,zip,rar', 'type' => 'text'],

            // Level settings
            ['group_name' => 'Level', 'key' => 'max_level', 'value' => '10', 'type' => 'text'],
        ];

        foreach ($settings as $setting) {
            SystemSetting::firstOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
