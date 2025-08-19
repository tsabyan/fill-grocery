<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->randomElement([
            // Fruits
            'Fresh Bananas', 'Red Apples', 'Green Grapes', 'Orange Oranges', 'Sweet Strawberries',
            // Vegetables
            'Fresh Carrots', 'Green Broccoli', 'Red Tomatoes', 'White Onions', 'Fresh Lettuce',
            // Dairy
            'Whole Milk', 'Greek Yogurt', 'Cheddar Cheese', 'Butter', 'Fresh Eggs',
            // Pantry
            'White Rice', 'Whole Wheat Bread', 'Olive Oil', 'Sea Salt', 'Black Pepper',
            // Beverages
            'Mineral Water', 'Orange Juice', 'Green Tea', 'Coffee Beans', 'Energy Drink'
        ]);

        $price = fake()->randomFloat(2, 5000, 150000); // IDR 5k - 150k
        $comparePrice = fake()->boolean(30) ? $price + fake()->randomFloat(2, 1000, 20000) : null;

        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . fake()->unique()->numberBetween(1, 9999),
            'description' => fake()->paragraph(3),
            'sku' => 'SKU-' . fake()->unique()->numerify('######'),
            'category_id' => \App\Models\Category::factory(),
            'unit' => fake()->randomElement(['piece', 'kg', 'liter', 'pack', 'dozen', 'bottle']),
            'price' => $price,
            'compare_price' => $comparePrice,
            'stock_quantity' => fake()->numberBetween(0, 100),
            'is_featured' => fake()->boolean(20),
            'is_active' => fake()->boolean(95),
            'image' => fake()->imageUrl(400, 400, 'food'),
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock_quantity' => 0,
        ]);
    }

}
