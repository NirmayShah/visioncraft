<?php

namespace Database\Seeders;

use App\Models\Coupon;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@visioncraft.example'],
            [
                'name' => 'VisionCraft Admin',
                'role' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );

        Coupon::updateOrCreate(
            ['code' => 'FIRST15'],
            [
                'discount_type' => 'percent',
                'discount_value' => 15,
                'min_order_amount' => 50,
                'is_active' => true,
            ]
        );

        $this->call([
            CategorySeeder::class,
            LensPackageSeeder::class,
            ProductSeeder::class,
        ]);
    }
}
