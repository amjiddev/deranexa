<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $portfolioCategories = [
            'Web Development',
            'Mobile Applications',
            'Digital Marketing',
            'Brand Identity',
            'UI/UX Design',
            'IT Infrastructure',
        ];

        foreach ($portfolioCategories as $i => $name) {
            Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name'        => $name,
                    'description' => "Portfolio projects in the {$name} category.",
                    'type'        => 'portfolio',
                    'order'       => $i + 1,
                ]
            );
        }

        $blogCategories = [
            'Technology Insights',
            'Marketing Strategy',
            'Business Consulting',
            'Industry News',
            'Case Studies',
            'Company Updates',
        ];

        foreach ($blogCategories as $i => $name) {
            Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name'        => $name,
                    'description' => "Articles and posts about {$name}.",
                    'type'        => 'blog',
                    'order'       => $i + 1,
                ]
            );
        }
    }
}
