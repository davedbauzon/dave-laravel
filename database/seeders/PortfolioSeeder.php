<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Portfolio;
use App\Models\Category;

class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $portfolios = [
            ['title' => 'Traffic Safety Institute', 'category' => 'Laravel', 'project_url' => 'https://course.trafficsafetyinstitute.com/'],
            ['title' => 'Traffic Safety Institute WP', 'category' => 'Wordpress', 'project_url' => 'https://www.trafficsafetyinstitute.com/'],
            ['title' => 'Shopfreemart CRM', 'category' => 'Codeigniter', 'project_url' => null],
            ['title' => 'Laravel-react Thesis', 'category' => 'Others', 'project_url' => null],
            ['title' => 'HBC App', 'category' => 'Laravel', 'project_url' => null],
            ['title' => 'TOA Company Website', 'category' => 'Wordpress', 'project_url' => 'https://toaglobal.com/'],
            ['title' => 'TOANET', 'category' => 'Codeigniter', 'project_url' => null],
            ['title' => 'CTA todo', 'category' => 'Others', 'project_url' => 'https://clientdrivestaging.com/login'],
            ['title' => 'Together for Kids', 'category' => 'Laravel', 'project_url' => 'https://course.togetherforkids.com/'],
            ['title' => 'Carpet Cleaning Kings', 'category' => 'Wordpress', 'project_url' => 'https://carpetcleaningkings.com.au/'],
            ['title' => 'Restore Solutions', 'category' => 'Wordpress', 'project_url' => 'https://restoresolutions.com.au/'],
            ['title' => 'BOC Admin', 'category' => 'Laravel', 'project_url' => null],
        ];

        foreach ($portfolios as $item) {
            $category = Category::where('name', $item['category'])->first();

            Portfolio::updateOrCreate(
                ['title' => $item['title']],
                [
                    'cat_id' => $category?->id,
                    'project_url' => $item['project_url'],
                    'image' => null,
                ]
            );
        }
    }
}
