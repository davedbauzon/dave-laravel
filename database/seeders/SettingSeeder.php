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
        Setting::updateOrCreate(
            ['id' => 1],
            [
                'about_title' => 'Full Stack Developer',
                'about_description' => 'I build clean, scalable web applications that combine thoughtful design with reliable, high-performance code. Turning ideas into impactful digital experiences is what I do best.',
                'fb_url' => 'https://www.facebook.com/dave.d.bauzon/',
                'github_url' => 'https://github.com/davedbauzon',
                'linkedin_url' => 'https://www.linkedin.com/in/krayven-dave-bauzon-941135159/',
                'freelance_url' => '#li',
                'cv_url' => '#cv',
                'video_url' => '#video',
                'contact_mail' => 'davedbauzon@gmail.com',
            ]
        );
    }
}
