<?php

namespace Database\Seeders;

use App\Models\SettingTranslation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeederTranslation extends Seeder
{

    public function run()
    {
        SettingTranslation::firstOrCreate([
            [
                'setting_id'  => 1,
                'locale'      => 'en',
                'footer_description' => 'This is the footer description in English.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'setting_id'  => 1,
                'locale'      => 'ar',
                'footer_description' => 'هذه هي وصف التذييل باللغة العربية.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],

        ]);
    }
}
