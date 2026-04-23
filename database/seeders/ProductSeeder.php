<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Wild Coast Salmon Dry Feast',
                'category' => 'Dry Food',
                'life_stage' => 'Adult',
                'protein_source' => 'Salmon',
                'package_size' => '2 kg',
                'badge' => 'Best Seller',
                'description' => 'A premium adult cat kibble with salmon, brown rice, taurine, and omega oils for a glossy coat and steady digestion.',
                'price' => 24.99,
                'stock' => 50,
                'image_url' => 'dry_kibble.png',
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'Tender Catch Salmon Pate',
                'category' => 'Wet Food',
                'life_stage' => 'Kitten',
                'protein_source' => 'Salmon',
                'package_size' => '85 g',
                'badge' => 'Hydration Boost',
                'description' => 'Silky salmon pate for kittens, rich in moisture and balanced minerals to support growth and gentle digestion.',
                'price' => 3.50,
                'stock' => 100,
                'image_url' => 'wet_food.png',
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'Crunchy Tuna Reward Bites',
                'category' => 'Treats',
                'life_stage' => 'All Life Stages',
                'protein_source' => 'Tuna',
                'package_size' => '120 g',
                'badge' => 'Training Favorite',
                'description' => 'Small-batch tuna treats with a crunchy shell and soft center, ideal for training, enrichment, and daily reward moments.',
                'price' => 5.99,
                'stock' => 75,
                'image_url' => 'treats.png',
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'name' => 'Chicken Garden Indoor Formula',
                'category' => 'Dry Food',
                'life_stage' => 'Senior',
                'protein_source' => 'Chicken',
                'package_size' => '1.5 kg',
                'badge' => 'Indoor Care',
                'description' => 'Lean indoor recipe made for senior cats with joint support nutrients, easy-to-chew kibble, and hairball control fibers.',
                'price' => 21.49,
                'stock' => 40,
                'image_url' => 'dry_kibble.png',
                'is_active' => true,
                'is_featured' => false,
            ],
        ];

        foreach ($products as $productData) {
            Product::updateOrCreate(
                ['slug' => Str::slug($productData['name'])],
                [
                    'name' => $productData['name'],
                    'category' => $productData['category'],
                    'life_stage' => $productData['life_stage'],
                    'protein_source' => $productData['protein_source'],
                    'package_size' => $productData['package_size'],
                    'badge' => $productData['badge'],
                    'description' => $productData['description'],
                    'price' => $productData['price'],
                    'stock' => $productData['stock'],
                    'image_url' => $productData['image_url'],
                    'is_active' => $productData['is_active'],
                    'is_featured' => $productData['is_featured'],
                ]
            );
        }
    }
}
