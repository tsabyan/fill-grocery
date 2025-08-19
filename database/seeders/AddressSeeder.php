<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AddressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        // Create addresses for each user
        foreach ($users as $user) {
            // Each user gets 1-3 addresses
            $addressCount = rand(1, 3);

            Address::factory($addressCount)->create([
                'user_id' => $user->id,
            ]);

            // Make sure at least one address is default
            if ($user->addresses()->count() > 0) {
                $user->addresses()->first()->update(['is_default' => true]);
            }
        }

        $this->command->info('Created addresses for all users');
    }
}
