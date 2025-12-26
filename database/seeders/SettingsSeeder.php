<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SettingsSeeder extends Seeder
{

    public function run()
    {

        $setting = Setting::create([
            'app_name'    => 'Empowerment',
            'logo'        => 'path/to/logo-1.png',
            'footer_logo' => 'public/logo-1.png',
            'location'    => 'Cairo, Egypt',
        ]);

        $setting->translations()->createMany([
            [
                'locale'  => 'ar',
                'footer_description' => 'هذا هو وصف الفوتر باللغة العربية',
            ],
            [
                'locale'  => 'en',
                'footer_description' => 'Empowerment Description in English',
            ],
        ]);
    }
}
