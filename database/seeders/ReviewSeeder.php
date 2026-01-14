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
                'description' => 'Jomari is a highly skilled web developer. He always delivers clean and efficient code. A great team player!',
                'image' => '',
            ],
            [
                'name' => 'John Tobias',
                'job' => 'Web Developer',
                'description' => 'John consistently goes above and beyond on projects. His expertise in web development is outstanding!',
                'image' => '',
            ],
            [
                'name' => 'Argel Soriano',
                'job' => 'IT Manager',
                'description' => 'Argel is an excellent IT manager. He has great leadership skills and a deep understanding of technology.',
                'image' => '',
            ],
            [
                'name' => 'Byron Alfonso',
                'job' => 'Project Manager',
                'description' => 'Byron manages projects efficiently and ensures deadlines are always met. Truly professional!',
                'image' => '',
            ],
            [
                'name' => 'Carlo V',
                'job' => 'Client',
                'description' => 'Carlo is a wonderful client. He provides clear requirements and constructive feedback for every project.',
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
