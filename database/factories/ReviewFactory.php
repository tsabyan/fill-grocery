<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $rating = fake()->numberBetween(1, 5);

        return [
            'product_id' => \App\Models\Product::factory(),
            'user_id' => \App\Models\User::factory(),
            'rating' => $rating,
            'comment' => $rating >= 4
                ? fake()->randomElement([
                    'Great product! Really fresh and good quality.',
                    'Excellent value for money. Will buy again.',
                    'Fast delivery and product was as expected.',
                    'Good quality, recommended!',
                ])
                : fake()->randomElement([
                    'Not as fresh as expected.',
                    'Product quality could be better.',
                    'Delivery was delayed.',
                    'Price is a bit high for the quality.',
                ]),
            'is_approved' => fake()->boolean(90),
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_approved' => true,
        ]);
    }
}
