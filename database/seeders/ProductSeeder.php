<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductMedia;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define some sample products for different operators
        $products = [
            [
                'name' => 'Telkomsel Simpati 10GB Data',
                'operator' => 'Telkomsel',
                'description' => 'Telkomsel Simpati starter pack with 10GB data valid for 30 days. National coverage 4G/5G.',
                'base_price' => 45000,
                'weight_grams' => 10,
                'stock' => 500,
                'min_order_default' => 10,
                'images' => [
                    'https://images.unsplash.com/photo-1562831877-0a8c25350993?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1598331668826-20cecc596b86?auto=format&fit=crop&q=80&w=800'
                ]
            ],
            [
                'name' => 'Indosat IM3 Freedom 15GB',
                'operator' => 'Indosat Ooredoo',
                'description' => 'IM3 Freedom Combo 15GB. Unlimited calls to fellow Indosat users. Valid for 30 days.',
                'base_price' => 38000,
                'weight_grams' => 10,
                'stock' => 300,
                'min_order_default' => 10,
                'images' => [
                    'https://images.unsplash.com/photo-1616469829941-c7200edec809?auto=format&fit=crop&q=80&w=800'
                ]
            ],
            [
                'name' => 'XL Axiata Xtra Combo 20GB',
                'operator' => 'XL Axiata',
                'description' => 'XL Xtra Combo Lite 20GB (10GB Main + 10GB Youtube). Valid for 30 days.',
                'base_price' => 55000,
                'weight_grams' => 10,
                'stock' => 450,
                'min_order_default' => 5,
                'images' => [
                    'https://images.unsplash.com/photo-1512418490979-92798cec1380?auto=format&fit=crop&q=80&w=800'
                ]
            ],
            [
                'name' => 'Tri (3) Happy 5GB',
                'operator' => 'Tri (3)',
                'description' => 'Tri Happy 5GB (2GB Regular + 3GB Local). Active period follows the card validity.',
                'base_price' => 15000,
                'weight_grams' => 10,
                'stock' => 1000,
                'min_order_default' => 50,
                'images' => [
                    'https://images.unsplash.com/photo-1633535928739-93e54b6c310c?auto=format&fit=crop&q=80&w=800'
                ]
            ],
            [
                'name' => 'Smartfren Unlimited Nonstop',
                'operator' => 'Smartfren',
                'description' => 'Smartfren Unlimited Nonstop 6GB. Unlimited access to apps after quota runs out.',
                'base_price' => 30000,
                'weight_grams' => 10,
                'stock' => 200,
                'min_order_default' => 10,
                'images' => [
                    'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=800'
                ]
            ],
            [
                'name' => 'By.U 10GB Yang Bikin Nagih',
                'operator' => 'Telkomsel',
                'description' => 'By.U 10GB Data Internet. Full 24 hours without time division.',
                'base_price' => 45000,
                'weight_grams' => 10,
                'stock' => 150,
                'min_order_default' => 5,
                'images' => [
                    'https://images.unsplash.com/photo-1481487163914-777e37dfc897?auto=format&fit=crop&q=80&w=800'
                ]
            ],
            [
                'name' => 'Axis Bronet 3GB',
                'operator' => 'XL Axiata',
                'description' => 'Axis Bronet 3GB 24 Hours. Good for light usage.',
                'base_price' => 12000,
                'weight_grams' => 10,
                'stock' => 600,
                'min_order_default' => 20,
                'images' => [
                    'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&q=80&w=800'
                ]
            ]
        ];

        foreach ($products as $productData) {
            $images = $productData['images'];
            unset($productData['images']);

            $productData['slug'] = Str::slug($productData['name']) . '-' . Str::random(5);

            $product = Product::create($productData);

            foreach ($images as $index => $imageUrl) {
                $media = ProductMedia::create([
                    'product_id' => $product->id,
                    'type' => 'image',
                    'file_path' => $imageUrl, // Using external URL for seeding purposes
                    'sort_order' => $index,
                ]);

                // Set the first image as the thumbnail
                if ($index === 0) {
                    $product->update(['thumbnail_media_id' => $media->id]);
                }
            }
        }
    }
}
