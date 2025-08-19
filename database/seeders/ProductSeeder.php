<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();

        $products = [
            // Fresh Fruits
            ['category' => 'fresh-fruits', 'products' => [
                ['name' => 'Fresh Bananas', 'price' => 15000, 'unit' => 'kg'],
                ['name' => 'Red Apples', 'price' => 25000, 'unit' => 'kg'],
                ['name' => 'Sweet Oranges', 'price' => 20000, 'unit' => 'kg'],
                ['name' => 'Green Grapes', 'price' => 35000, 'unit' => 'kg'],
                ['name' => 'Fresh Strawberries', 'price' => 45000, 'unit' => 'pack'],
            ]],
            // Vegetables
            ['category' => 'vegetables', 'products' => [
                ['name' => 'Fresh Carrots', 'price' => 12000, 'unit' => 'kg'],
                ['name' => 'Green Broccoli', 'price' => 18000, 'unit' => 'piece'],
                ['name' => 'Red Tomatoes', 'price' => 14000, 'unit' => 'kg'],
                ['name' => 'White Onions', 'price' => 8000, 'unit' => 'kg'],
                ['name' => 'Fresh Lettuce', 'price' => 10000, 'unit' => 'piece'],
            ]],
            // Dairy & Eggs
            ['category' => 'dairy-eggs', 'products' => [
                ['name' => 'Whole Milk', 'price' => 18000, 'unit' => 'liter'],
                ['name' => 'Greek Yogurt', 'price' => 25000, 'unit' => 'pack'],
                ['name' => 'Cheddar Cheese', 'price' => 45000, 'unit' => 'pack'],
                ['name' => 'Butter', 'price' => 30000, 'unit' => 'pack'],
                ['name' => 'Fresh Eggs', 'price' => 28000, 'unit' => 'dozen'],
            ]],
            // Beverages
            ['category' => 'beverages', 'products' => [
                ['name' => 'Mineral Water', 'price' => 5000, 'unit' => 'bottle'],
                ['name' => 'Orange Juice', 'price' => 15000, 'unit' => 'bottle'],
                ['name' => 'Green Tea', 'price' => 12000, 'unit' => 'pack'],
                ['name' => 'Coffee Beans', 'price' => 85000, 'unit' => 'pack'],
                ['name' => 'Energy Drink', 'price' => 8000, 'unit' => 'bottle'],
            ]],
        ];

        foreach ($products as $categoryData) {
            $category = $categories->where('slug', $categoryData['category'])->first();

            if ($category) {
                foreach ($categoryData['products'] as $productData) {
                    $comparePrice = rand(0, 1) ? $productData['price'] + rand(2000, 10000) : null;

                    Product::create([
                        'name' => $productData['name'],
                        'slug' => \Illuminate\Support\Str::slug($productData['name']) . '-' . rand(1000, 9999),
                        'description' => "High quality {$productData['name']} sourced from trusted suppliers. Fresh and carefully selected for the best taste and nutrition.",
                        'sku' => 'SKU-' . strtoupper(uniqid()),
                        'category_id' => $category->id,
                        'unit' => $productData['unit'],
                        'price' => $productData['price'],
                        'compare_price' => $comparePrice,
                        'stock_quantity' => rand(10, 100),
                        'is_featured' => rand(0, 1),
                        'is_active' => true,
                        'image' => 'https://images.unsplash.com/photo-' . rand(1500000000000, 1700000000000) . '?w=400&h=400&fit=crop',
                    ]);
                }
            }
        }

        // Create additional random products
        Product::factory(150)->create([
            'category_id' => fn() => $categories->random()->id,
        ]);

        // Create some featured products
        Product::factory(20)->featured()->create([
            'category_id' => fn() => $categories->random()->id,
        ]);

        $this->command->info('Created products for all categories');
    }
}
