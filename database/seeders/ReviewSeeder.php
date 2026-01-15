<?php

namespace Database\Seeders;

use App\Models\Review;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reviews = [
            [
                'name' => 'Jomari Victoria',
                'job' => 'Web Developer',
                'description' => 'I had the pleasure of collaborating with Dave. His coding skills are exceptional, and he consistently delivers clean, efficient solutions. A true professional and team player!',
                'image' => '',
            ],
            [
                'name' => 'John Tobias',
                'job' => 'Web Developer',
                'description' => 'Dave is one of the most reliable developers I have worked with. His attention to detail and problem-solving abilities make him stand out.',
                'image' => '',
            ],
            [
                'name' => 'Argel Soriano',
                'job' => 'IT Manager',
                'description' => 'Dave has a deep understanding of web technologies and approaches every task with professionalism and precision. Highly recommended!',
                'image' => '',
            ],
            [
                'name' => 'Byron Alfonso',
                'job' => 'Project Manager',
                'description' => 'Working with Dave has been seamless. He delivers projects on time, communicates clearly, and ensures top-quality results.',
                'image' => '',
            ],
            [
                'name' => 'Carlo V',
                'job' => 'Client',
                'description' => 'Dave turned our vision into reality with a stunning website. He is highly skilled, creative, and attentive to client needs.',
                'image' => '',
            ],
        ];

        foreach ($reviews as $review) {
            Review::updateOrCreate(
                ['name' => $review['name']],
                $review
            );
        }
    }
}
