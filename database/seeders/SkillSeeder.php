<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            // Backend Development
            ['name' => 'PHP', 'percent' => 88, 'color' => 'Backend Development'],
            ['name' => 'Laravel', 'percent' => 85, 'color' => 'Backend Development'],
            ['name' => 'CodeIgniter', 'percent' => 86, 'color' => 'Backend Development'],
            ['name' => 'Wordpress', 'percent' => 87, 'color' => 'Backend Development'],
            ['name' => 'REST APIs', 'percent' => 80, 'color' => 'Backend Development'],
            ['name' => 'MySQL', 'percent' => 80, 'color' => 'Backend Development'],
            ['name' => 'Database Design', 'percent' => 85, 'color' => 'Backend Development'],

            // Frontend Development
            ['name' => 'React/Vue', 'percent' => 80, 'color' => 'Frontend Development'],
            ['name' => 'JavaScript', 'percent' => 88, 'color' => 'Frontend Development'],
            ['name' => 'jQuery/AJAX', 'percent' => 85, 'color' => 'Frontend Development'],
            ['name' => 'HTML', 'percent' => 95, 'color' => 'Frontend Development'],
            ['name' => 'CSS', 'percent' => 95, 'color' => 'Frontend Development'],
            ['name' => 'Bootstrap/Tailwind', 'percent' => 93, 'color' => 'Frontend Development'],
            ['name' => 'Responsive Design', 'percent' => 95, 'color' => 'Frontend Development'],

            // Design & Tools
            ['name' => 'Figma', 'percent' => 85, 'color' => 'Design & Tools'],
            ['name' => 'Adobe Photoshop', 'percent' => 85, 'color' => 'Design & Tools'],
            ['name' => 'Basic Graphic Design', 'percent' => 80, 'color' => 'Design & Tools'],
            ['name' => 'Basic Video Editing', 'percent' => 80, 'color' => 'Design & Tools'],

            // Cloud & DevOps
            ['name' => 'Git', 'percent' => 90, 'color' => 'Cloud & DevOps'],
            ['name' => 'cPanel/FileZilla', 'percent' => 80, 'color' => 'Cloud & DevOps'],
            ['name' => 'MySQL Workbench', 'percent' => 80, 'color' => 'Cloud & DevOps'],
            ['name' => 'NodeJs', 'percent' => 80, 'color' => 'Cloud & DevOps'],
            ['name' => 'Visual Studio Code', 'percent' => 85, 'color' => 'Cloud & DevOps'],
            ['name' => 'Trello', 'percent' => 95, 'color' => 'Cloud & DevOps'],
            ['name' => 'SEO Basics', 'percent' => 80, 'color' => 'Cloud & DevOps'],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['name' => $skill['name']],
                [
                    'percent' => $skill['percent'],
                    'color' => $skill['color']
                ]
            );
        }
    }
}
