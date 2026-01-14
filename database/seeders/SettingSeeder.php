<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::create([
            'about_title' => 'Software Engineer',
            'about_description' => 'Lorem ipsum dolor sit, amet consectetur adipisicing elit.',
            'fb_url' => 'https://www.facebook.com/dave.d.bauzon/',
            'github_url' => 'https://github.com/davedbauzon',
            'linkedin_url' => 'https://www.linkedin.com/in/krayven-dave-bauzon-941135159/',
            'freelance_url' => '#li',
            'cv_url' => '#cv',
            'video_url' => '#video',
        ]);
    }
}
