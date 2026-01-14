<?php

namespace Database\Seeders;

use App\Models\Qualification;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class QualificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $qualifications = [

            // ================= WORK EXPERIENCE =================
            [
                'title' => 'Senior Full Stack Developer',
                'association' => 'BYCODEWORKS',
                'type' => 'Work',
                'data' => [
                    'description' => 'Lead the design and development of full-stack web applications using Laravel, WordPress, PHP, MySQL, and React. Architect reusable backend services and REST APIs. Optimize performance, security, and database queries. Mentor junior developers and conduct code reviews.',
                    'from' => 'October 2023',
                    'to' => 'Present',
                ]
            ],
            [
                'title' => 'Web Developer',
                'association' => 'ShopFreeMart',
                'type' => 'Work',
                'data' => [
                    'description' => 'Developed and maintained Codeigniter, WordPress and PHP-based applications. Built internal CRM systems and maintained three major production systems. Handled database optimization, backups, and security.',
                    'from' => 'February 2019',
                    'to' => 'September 2023',
                ]
            ],
            [
                'title' => 'Web Developer / IT Support',
                'association' => 'TOA Global',
                'type' => 'Work',
                'data' => [
                    'description' => 'Developed internal web systems including TOANET and ticketing platforms. Worked on data integration and migration. Provided IT support and troubleshooting.',
                    'from' => 'May 2018',
                    'to' => 'February 2019',
                ]
            ],
            [
                'title' => 'Jr. Web Developer / IT Support',
                'association' => 'Ruby Sourcing',
                'type' => 'Work',
                'data' => [
                    'description' => 'Designed and maintained responsive web applications. Created landing pages, email templates, and graphics. Provided IT support and mentored trainees.',
                    'from' => 'May 2017',
                    'to' => 'April 2018',
                ]
            ],

            // ================= EDUCATION =================
            [
                'title' => 'Bachelor of Science in Computer Science',
                'association' => 'City College of Angeles',
                'type' => 'Education',
                'data' => [
                    'description' => 'Completed comprehensive coursework in computer science, programming, databases, and software development.',
                    'from' => '2013',
                    'to' => '2017',
                ]
            ],
            [
                'title' => 'High School Diploma',
                'association' => 'Francisco G. Nepomuceno Memorial High School',
                'type' => 'Education',
                'data' => [
                    'description' => 'Completed secondary education with a focus on foundational academics, computer basics, and problem-solving skills that sparked interest in technology and programming.',
                    'from' => '2009',
                    'to' => '2013',
                ]
            ],
        ];

        foreach ($qualifications as $item) {
            Qualification::updateOrCreate(
                [
                    'title' => $item['title'],
                    'association' => $item['association'],
                    'type' => $item['type'],
                ],
                $item['data']
            );
        }
    }
}
