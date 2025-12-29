<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'admin',
        ])->assignRole(\BezhanSalleh\FilamentShield\Support\Utils::createRole());

        User::factory()->create([
            'name' => 'Alifia',
            'email' => 'ls@example.com',
            'password' => 'ls',
        ])->assignRole(\BezhanSalleh\FilamentShield\Support\Utils::createRole('loan_service'));

        User::factory()->create([
            'name' => 'Reza Andyah Wijaya',
            'email' => 'user@example.com',
            'password' => 'user',
            'national_id' => '3515080808080005',
            'phone' => '081234567890',
            'mobile_phone_1' => '081234567890',
            'mobile_phone_2' => '081234567890',
        ])->assignRole(\BezhanSalleh\FilamentShield\Support\Utils::createRole('user'));
    }
}
