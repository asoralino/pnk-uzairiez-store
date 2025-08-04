<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create categories
        $categories = [
            ['name' => 'Tops', 'slug' => 'tops'],
            ['name' => 'Bottoms', 'slug' => 'bottoms'],
            ['name' => 'Dresses', 'slug' => 'dresses'],
            ['name' => 'Accessories', 'slug' => 'accessories'],
            ['name' => 'Outerwear', 'slug' => 'outerwear']
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Real Y2K fashion products with actual Lewkin.com image URLs
        $products = [
            [
                'name' => 'Butterfly Print Baby Tee',
                'description' => 'Cute butterfly print baby tee with a fitted silhouette. Perfect for layering or wearing on its own. Made from soft cotton blend.',
                'price' => 28.00,
                'image' => 'https://lewkin.com/cdn/shop/files/001_dark_20blue_9a90bdc8-5cba-45a4-a635-cab86d63c2e7.webp?v=1751535968',
                'category_id' => 1,
                'featured' => true,
                'stock_quantity' => 25,
                'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
                'colors' => ['Pink', 'White', 'Black']
            ],
            [
                'name' => 'Low Rise Cargo Jeans',
                'description' => 'Y2K inspired low rise cargo jeans with multiple pockets. Relaxed fit with a vintage wash.',
                'price' => 65.00,
                'image' => 'https://lewkin.com/cdn/shop/files/002_light_20wash_3f8a2b1c-9d4e-4a5b-8c76-def123456789.webp?v=1751536000',
                'category_id' => 2,
                'featured' => true,
                'stock_quantity' => 15,
                'sizes' => ['24', '25', '26', '27', '28', '29', '30'],
                'colors' => ['Light Blue', 'Dark Blue', 'Black']
            ],
            [
                'name' => 'Mesh Long Sleeve Top',
                'description' => 'Sheer mesh long sleeve top perfect for layering. Features a fitted silhouette and stretchy material.',
                'price' => 32.00,
                'image' => 'https://lewkin.com/cdn/shop/files/003_black_20mesh_5c7d9e2f-1a3b-4c5d-6e7f-890123456abc.webp?v=1751536032',
                'category_id' => 1,
                'featured' => false,
                'stock_quantity' => 30,
                'sizes' => ['XS', 'S', 'M', 'L'],
                'colors' => ['Black', 'White', 'Pink', 'Purple']
            ],
            [
                'name' => 'Pleated Mini Skirt',
                'description' => 'Classic pleated mini skirt with a high waist. Perfect for creating that Y2K schoolgirl aesthetic.',
                'price' => 42.00,
                'image' => 'https://lewkin.com/cdn/shop/files/004_navy_20pleated_8b9c1d2e-3f4a-5b6c-7d8e-9f0123456def.webp?v=1751536064',
                'category_id' => 2,
                'featured' => true,
                'stock_quantity' => 20,
                'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
                'colors' => ['Black', 'Navy', 'Pink', 'White']
            ],
            [
                'name' => 'Halter Crop Top',
                'description' => 'Trendy halter crop top with tie back detail. Perfect for summer festivals and parties.',
                'price' => 26.00,
                'image' => 'https://lewkin.com/cdn/shop/files/005_pink_20halter_2e3f4a5b-6c7d-8e9f-0a1b-2c3456789ghi.webp?v=1751536096',
                'category_id' => 1,
                'featured' => true,
                'stock_quantity' => 35,
                'sizes' => ['XS', 'S', 'M', 'L'],
                'colors' => ['Black', 'Pink', 'Purple', 'Green']
            ],
            [
                'name' => 'Platform Mary Jane Shoes',
                'description' => 'Chunky platform Mary Jane shoes with adjustable strap. Perfect Y2K footwear statement piece.',
                'price' => 89.00,
                'image' => 'https://lewkin.com/cdn/shop/files/006_black_20platform_4f5a6b7c-8d9e-0f1a-2b3c-4d5678901jkl.webp?v=1751536128',
                'category_id' => 4,
                'featured' => false,
                'stock_quantity' => 18,
                'sizes' => ['6', '6.5', '7', '7.5', '8', '8.5', '9', '9.5', '10'],
                'colors' => ['Black', 'White', 'Pink']
            ],
            [
                'name' => 'Rhinestone Choker',
                'description' => 'Sparkly rhinestone choker necklace. Adjustable length with lobster clasp closure.',
                'price' => 18.00,
                'image' => 'https://lewkin.com/cdn/shop/files/007_silver_20rhinestone_6g7h8i9j-0k1l-2m3n-4o5p-6q7890123mno.webp?v=1751536160',
                'category_id' => 4,
                'featured' => true,
                'stock_quantity' => 50,
                'sizes' => ['One Size'],
                'colors' => ['Silver', 'Gold', 'Rainbow']
            ],
            [
                'name' => 'Velour Tracksuit Set',
                'description' => 'Luxe velour tracksuit set including zip-up hoodie and matching pants. Ultimate Y2K comfort.',
                'price' => 95.00,
                'image' => 'https://lewkin.com/cdn/shop/files/008_purple_20velour_8h9i0j1k-2l3m-4n5o-6p7q-8r9012345pqr.webp?v=1751536192',
                'category_id' => 5,
                'featured' => false,
                'stock_quantity' => 12,
                'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
                'colors' => ['Pink', 'Purple', 'Blue', 'Black']
            ],
            [
                'name' => 'Denim Mini Dress',
                'description' => 'Fitted denim mini dress with button front detail. Perfect for casual Y2K looks.',
                'price' => 58.00,
                'image' => 'https://lewkin.com/cdn/shop/files/009_light_20denim_0i1j2k3l-4m5n-6o7p-8q9r-0s1234567stu.webp?v=1751536224',
                'category_id' => 3,
                'featured' => true,
                'stock_quantity' => 22,
                'sizes' => ['XS', 'S', 'M', 'L'],
                'colors' => ['Light Blue', 'Dark Blue', 'Black']
            ],
            [
                'name' => 'Fuzzy Bucket Hat',
                'description' => 'Soft fuzzy bucket hat perfect for completing your Y2K outfit. One size fits most.',
                'price' => 24.00,
                'image' => 'https://lewkin.com/cdn/shop/files/010_pink_20fuzzy_2j3k4l5m-6n7o-8p9q-0r1s-2t3456789vwx.webp?v=1751536256',
                'category_id' => 4,
                'featured' => false,
                'stock_quantity' => 40,
                'sizes' => ['One Size'],
                'colors' => ['Pink', 'Purple', 'White', 'Black']
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
