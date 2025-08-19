<?php

namespace Database\Seeders;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::take(20)->get(); // Only create carts for first 20 users
        $products = Product::where('is_active', true)->get();

        foreach ($users as $user) {
            $cart = Cart::create([
                'user_id' => $user->id,
            ]);

            // Add 1-5 random items to cart
            $itemCount = rand(1, 5);
            $selectedProducts = $products->random($itemCount);

            foreach ($selectedProducts as $product) {
                $cart->items()->create([
                    'product_id' => $product->id,
                    'quantity' => rand(1, 3),
                    'unit_price' => $product->price,
                ]);
            }
        }

        $this->command->info('Created shopping carts for 20 users');
    }
}
