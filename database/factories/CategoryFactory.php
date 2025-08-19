<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Fresh Fruits', 'Vegetables', 'Dairy & Eggs', 'Meat & Seafood',
            'Bakery', 'Frozen Foods', 'Pantry Staples', 'Beverages',
            'Snacks & Sweets', 'Health & Beauty', 'Household Items'
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->sentence(10),
            'image' => fake()->imageUrl(400, 300, 'food'),
            'is_active' => fake()->boolean(95),
        ];
    }
}
