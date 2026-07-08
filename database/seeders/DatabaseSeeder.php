<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // User::factory(10)->create();
        \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@gym.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        \App\Models\User::create([
            'name' => 'Staff',
            'email' => 'staff@gym.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
        ]);


        \App\Models\MembershipPlan::create([
            'name' => 'Basic',
            'description' => 'Gym Access',
            'monthly_price' => 200000,
        ]);

        \App\Models\MembershipPlan::create([
            'name' => 'Premium',
            'description' => 'VIP Gym Access + Classes',
            'monthly_price' => 350000,
        ]);

        \App\Models\MembershipPlan::create([
            'name' => 'VIP',
            'description' => 'VIP Gym Access + Classes + PT',
            'monthly_price' => 600000,
        ]);
    }
}
