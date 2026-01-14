<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Web Application Development',
                'icon' => 'bi bi-stack',
                'description' => 'Build modern and responsive web applications using Laravel, React, and WordPress.',
            ],
            [
                'name' => 'API Development & Integration',
                'icon' => 'bi bi-plug',
                'description' => 'Create robust RESTful APIs and integrate third-party services seamlessly.',
            ],
            [
                'name' => 'UI/UX Design',
                'icon' => 'bi bi-brush',
                'description' => 'Design visually appealing and user-friendly interfaces with Figma and Photoshop.',
            ],
            [
                'name' => 'E-commerce Solutions',
                'icon' => 'bi bi-cart',
                'description' => 'Develop scalable e-commerce platforms with secure payment integration and optimized performance.',
            ],
            [
                'name' => 'Cloud & Hosting Solutions',
                'icon' => 'bi bi-cloud-arrow-up',
                'description' => 'Deploy and manage applications on cloud infrastructure for scalability and reliability.',
            ],
            [
                'name' => 'Maintenance & Support',
                'icon' => 'bi bi-gear',
                'description' => 'Provide ongoing maintenance, performance optimization, and technical support.',
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['name' => $service['name']],
                $service
            );
        }
    }
}
