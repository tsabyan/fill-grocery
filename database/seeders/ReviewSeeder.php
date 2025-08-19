<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $products = Product::where('is_active', true)->get();

        // Create reviews for random products
        foreach ($products->random(100) as $product) {
            $reviewCount = rand(0, 8); // Some products might have no reviews

            $reviewUsers = $users->random(min($reviewCount, $users->count()));

            foreach ($reviewUsers as $user) {
                Review::create([
                    'product_id' => $product->id,
                    'user_id' => $user->id,
                    'rating' => rand(1, 5),
                    'comment' => collect([
                        'Great product! Really fresh and good quality.',
                        'Excellent value for money. Will buy again.',
                        'Fast delivery and product was as expected.',
                        'Good quality, recommended!',
                        'Not as fresh as expected.',
                        'Product quality could be better.',
                        'Delivery was delayed.',
                        'Amazing quality, exceeded expectations!',
                        'Perfect for daily use.',
                        'Will definitely order again.',
                    ])->random(),
                    'is_approved' => rand(0, 10) > 1, // 90% approval rate
                ]);
            }
        }

        $this->command->info('Created reviews for products');
    }
}
