<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $products = Product::where('is_active', true)->get();

        // Create orders for random users
        foreach ($users->random(30) as $user) {
            $orderCount = rand(1, 5);

            for ($i = 0; $i < $orderCount; $i++) {
                $address = $user->addresses()->first();

                if (!$address) {
                    $address = Address::factory()->create(['user_id' => $user->id]);
                }

                $order = Order::create([
                    'order_number' => 'ORD-' . strtoupper(uniqid()),
                    'user_id' => $user->id,
                    'status' => collect(['pending', 'confirmed', 'processing', 'shipped', 'delivered'])->random(),
                    'payment_status' => collect(['pending', 'paid', 'failed'])->random(),
                    'subtotal' => 0, // Will be calculated below
                    'shipping_fee' => rand(5000, 15000),
                    'total_amount' => 0, // Will be calculated below
                    'shipping_name' => $user->name,
                    'shipping_phone' => $address->phone ?? $user->phone,
                    'shipping_address' => $address->address,
                    'shipping_city' => $address->city,
                    'shipping_postal_code' => $address->postal_code,
                    'ordered_at' => fake()->dateTimeBetween('-60 days', 'now'),
                ]);

                $subtotal = 0;
                $itemCount = rand(1, 6);
                $orderProducts = $products->random($itemCount);

                foreach ($orderProducts as $product) {
                    $quantity = rand(1, 3);
                    $unitPrice = $product->price;
                    $totalPrice = $quantity * $unitPrice;
                    $subtotal += $totalPrice;

                    $order->items()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_sku' => $product->sku,
                        'product_image' => $product->image,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'total_price' => $totalPrice,
                    ]);
                }

                // Update order totals
                $order->update([
                    'subtotal' => $subtotal,
                    'total_amount' => $subtotal + $order->shipping_fee,
                ]);
            }
        }

        $this->command->info('Created orders for users');
    }
}
