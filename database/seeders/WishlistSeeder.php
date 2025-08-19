<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WishlistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $products = Product::where('is_active', true)->get();

        // Create wishlists for users
        foreach ($users->random(25) as $user) {
            $wishlistCount = rand(3, 10);
            $wishlistProducts = $products->random($wishlistCount);

            foreach ($wishlistProducts as $product) {
                // Avoid duplicates
                if (!$user->wishlists()->where('product_id', $product->id)->exists()) {
                    $user->wishlists()->create([
                        'product_id' => $product->id,
                    ]);
                }
            }
        }

        $this->command->info('Created wishlists for users');
    }
}
