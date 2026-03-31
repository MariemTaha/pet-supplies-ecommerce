<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'cat Litter Premium',
                'description' => 'High-quality cat litter for a clean environment.',
                'price' => 15.99,
                'is_featured' => true,
                'image' => 'bird_litter (1).jpg',
            ],
            [
                'name' => 'cat Litter Eco',
                'description' => 'Eco-friendly cat litter with natural ingredients.',
                'price' => 12.50,
                'is_featured' => true,
                'image' => 'bird_litter (2).jpg',
            ],
            [
                'name' => 'Litter Soft (3)',
                'description' => 'Soft texture litter for sensitive animals.',
                'price' => 18.00,
                'is_featured' => true,
                'image' => 'bird_litter (3).jpg',
            ],
            [
                'name' => 'Cat Perfume Special',
                'description' => 'Refreshing scent for your beloved cat.',
                'price' => 25.00,
                'is_featured' => true,
                'image' => 'cat_perfume(2).webp',
            ],
            [
                'name' => 'cat food machine (4)',
                'description' => 'Advanced odor control bird litter.',
                'price' => 22.99,
                'is_featured' => false,
                'image' => 'bird_litter (4).webp',
            ],
            [
                'name' => 'bird food Natural (1)',
                'description' => '100% natural bird food.',
                'price' => 14.99,
                'is_featured' => false,
                'image' => 'bird_litter (1).webp',
            ],
        ];

        foreach ($items as $item) {
            $slug = Str::slug($item['name']);

            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $item['name'],
                    'slug' => $slug,
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'image_url' => 'images/products/' . $item['image'],
                    'is_featured' => $item['is_featured'],
                ]
            );
        }
    }
}

