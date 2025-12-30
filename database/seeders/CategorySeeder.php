<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Lubricant Oil',
                'slug' => 'lubricant-oil',
                'description' => 'Premium quality lubricant oils for all types of vehicles. API certified formulations for superior engine protection.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Motorcycle Parts',
                'slug' => 'motorcycle-parts',
                'description' => 'High-quality motorcycle parts and accessories for all types of two-wheelers.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Electric Motorcycle',
                'slug' => 'electric-motorcycle',
                'description' => 'Electric motorcycle components, parts and accessories for modern EV bikes.',
                'sort_order' => 3,
            ],
            [
                'name' => 'E Rikshaw',
                'slug' => 'e-rikshaw',
                'description' => 'E-Rikshaw parts, batteries, motors and accessories for electric three-wheelers.',
                'sort_order' => 4,
            ],
            [
                'name' => 'EV All Parts',
                'slug' => 'ev-all-parts',
                'description' => 'Complete range of electric vehicle parts and components for all EV types.',
                'sort_order' => 5,
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'sort_order' => $category['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
