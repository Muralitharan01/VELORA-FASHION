<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // 1. Women's Bottomwear (Main Category)
        $bottomwear = Category::updateOrCreate(
            ['slug' => 'womens-bottomwear'],
            [
                'name' => "Women's Bottomwear",
                'slug' => 'womens-bottomwear',
                'description' => 'Premium women\'s bottomwear, leggings, and churidars designed for ultimate comfort and elegance.',
                'image' => 'categories/bottomwear.jpg',
                'banner' => 'banners/bottomwear_banner.jpg',
                'sort_order' => 1,
                'is_active' => true,
                'is_featured' => true,
            ]
        );

        // Sub categories under Bottomwear
        $subBottomwear = [
            [
                'name' => 'Leggings',
                'slug' => 'leggings',
                'description' => 'Premium stretch fabric leggings for every occasion.',
                'children' => [
                    'Cotton Leggings',
                    'Premium Leggings',
                    'High Waist Leggings',
                    'Sports Leggings',
                    'Gym Leggings',
                    'Maternity Leggings'
                ]
            ],
            [
                'name' => 'Churidar & Ankle Leggings',
                'slug' => 'churidar-ankle-leggings',
                'description' => 'Elegant ethnic and daily wear ankle-length bottomwear.',
                'children' => [
                    'Churidar Leggings',
                    'Ankle Leggings'
                ]
            ],
            [
                'name' => 'Jeggings',
                'slug' => 'jeggings',
                'description' => 'Denim style comfort jeggings.',
                'children' => []
            ]
        ];

        foreach ($subBottomwear as $subIndex => $subData) {
            $subCategory = Category::updateOrCreate(
                ['slug' => $subData['slug']],
                [
                    'parent_id' => $bottomwear->id,
                    'name' => $subData['name'],
                    'slug' => $subData['slug'],
                    'description' => $subData['description'],
                    'sort_order' => $subIndex + 1,
                    'is_active' => true,
                    'is_featured' => true,
                ]
            );

            // Create child categories
            foreach ($subData['children'] as $childIndex => $childName) {
                Category::updateOrCreate(
                    ['slug' => Str::slug($childName)],
                    [
                        'parent_id' => $subCategory->id,
                        'name' => $childName,
                        'slug' => Str::slug($childName),
                        'description' => $childName . ' in premium styles.',
                        'sort_order' => $childIndex + 1,
                        'is_active' => true,
                        'is_featured' => false,
                    ]
                );
            }
        }

        // 2. Future/Other Categories (Main categories, manageable dynamically)
        $futureCategories = [
            'T-Shirts' => 'Comfortable daily wear tees.',
            'Tops' => 'Elegant tunics and daily tops.',
            'Innerwear' => 'Super soft premium innerwear.',
            'Sportswear' => 'High performance sports bottoms and tops.',
            'Ethnic Wear' => 'Traditional bottoms, palazzos and skirts.'
        ];

        $order = 2;
        foreach ($futureCategories as $name => $desc) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'description' => $desc,
                    'sort_order' => $order++,
                    'is_active' => true,
                    'is_featured' => false,
                ]
            );
        }
    }
}