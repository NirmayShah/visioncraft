<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            ['category' => 'eyeglasses', 'name' => 'Aura Titanium Round', 'slug' => 'aura-titanium-round', 'shape' => 'round', 'material' => 'titanium', 'gender' => 'unisex', 'price' => 119.00, 'featured' => true, 'color' => 'Brushed Gold', 'hex' => '#c5a059', 'image' => 'images/product-round-gold.jpg'],
            ['category' => 'eyeglasses', 'name' => 'Metro Acetate Square', 'slug' => 'metro-acetate-square', 'shape' => 'square', 'material' => 'acetate', 'gender' => 'men', 'price' => 89.00, 'featured' => true, 'color' => 'Matte Obsidian', 'hex' => '#1e2024', 'image' => 'images/product-square-black.jpg'],
            ['category' => 'sunglasses', 'name' => 'Solis Polarized Aviator', 'slug' => 'solis-polarized-aviator', 'shape' => 'aviator', 'material' => 'metal', 'gender' => 'unisex', 'price' => 129.00, 'featured' => true, 'color' => 'Gunmetal', 'hex' => '#4b5563', 'image' => 'images/product-aviator-sun.svg'],
            ['category' => 'blue-light', 'name' => 'Clarity Cat-Eye Blue', 'slug' => 'clarity-cat-eye-blue', 'shape' => 'cat-eye', 'material' => 'acetate', 'gender' => 'women', 'price' => 79.00, 'featured' => true, 'color' => 'Tortoise Amber', 'hex' => '#7c4a2d', 'image' => 'images/product-cateye-bluelight.svg'],
            ['category' => 'computer-glasses', 'name' => 'Focus TR90 Slim', 'slug' => 'focus-tr90-slim', 'shape' => 'rectangular', 'material' => 'tr90', 'gender' => 'unisex', 'price' => 69.00, 'featured' => false, 'color' => 'Slate Blue', 'hex' => '#334155', 'image' => 'images/product-rect-computer.svg'],
            ['category' => 'reading-glasses', 'name' => 'Novella Feather Reader', 'slug' => 'novella-feather-reader', 'shape' => 'round', 'material' => 'acetate', 'gender' => 'unisex', 'price' => 49.00, 'featured' => false, 'color' => 'Crystal Clear', 'hex' => '#d1d5db', 'image' => 'images/product-crystal-reader.jpg'],
            ['category' => 'kids', 'name' => 'Junior Flex Orbit', 'slug' => 'junior-flex-orbit', 'shape' => 'round', 'material' => 'tr90', 'gender' => 'kids', 'price' => 55.00, 'featured' => false, 'color' => 'Ocean Teal', 'hex' => '#0d9488', 'image' => 'images/product-kids-teal.svg'],
        ];

        foreach ($catalog as $i => $item) {
            $category = Category::where('slug', $item['category'])->first();
            if (! $category) {
                continue;
            }

            $product = Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'description' => "Precision-crafted {$item['material']} {$item['shape']} frame designed for all-day comfort and optical clarity.",
                    'frame_shape' => $item['shape'],
                    'material' => $item['material'],
                    'gender' => $item['gender'],
                    'base_price' => $item['price'],
                    'dimensions' => ['lens_width' => 52, 'bridge' => 18, 'temple' => 145],
                    'is_featured' => $item['featured'],
                    'is_active' => true,
                ]
            );

            ProductVariant::updateOrCreate(
                ['sku' => sprintf('VC-%03d-A', $i + 1)],
                [
                    'product_id' => $product->id,
                    'color_name' => $item['color'],
                    'color_hex' => $item['hex'],
                    'size' => 'medium',
                    'stock_qty' => 25,
                    'images' => [$item['image']],
                ]
            );
        }
    }
}
