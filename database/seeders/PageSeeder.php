<?php
namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $aboutPage  = Page::create([
            // 'image' => null,
        ]);

        $aboutPage->translations()->createMany([
            [
                'locale'  => 'ar',
                'title'   => 'من نحن',
                'content' => 'من نحن',
            ],
            [
                'locale'  => 'en',
                'title'   => 'About Us',
                'content' => 'About Us',
            ],
        ]);

        $privacyPage = Page::create([
            // 'image' => null,
        ]);

        $privacyPage->translations()->createMany([
            [
                'locale'  => 'ar',
                'title'   => 'سياسة الخصوصية',
                'content' => 'سياسة الخصوصية',
            ],
            [
                'locale'  => 'en',
                'title'   => 'Privacy Policy',
                'content' => 'Privacy Policy',
            ],
        ]);

        $termsPage  = Page::create([
            // 'image' => null,
        ]);

        $termsPage->translations()->createMany([
            [
                'locale'  => 'ar',
                'title'   => 'شروط الاستخدام',
                'content' => 'شروط الاستخدام',
            ],
            [
                'locale'  => 'en',
                'title'   => 'Terms Of Use',
                'content' => 'Terms Of Use',
            ],
        ]);



        $canellationPage  = Page::create([
            // 'image' => null,
        ]);

        $canellationPage->translations()->createMany([
            [
                'locale'  => 'ar',
                'title'   => 'سياسة الالغاء',
                'content' => 'سياسة الالغاء',
            ],
            [
                'locale'  => 'en',
                'title'   => 'Cancellation Policy',
                'content' => 'Cancellation Policy',
            ],
        ]);
    }
}
