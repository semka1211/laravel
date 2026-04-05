<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 0; $i < 5; $i++) {
            DB::table('users')->insert([
                'name' => Str::random(10),
                'email' => Str::random(8) . '@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'remember_token' => Str::random(10),
                'first_name' => Str::random(8),
                'last_name' => Str::random(8),
                'birth_date' => date('Y-m-d', rand(strtotime('1980-01-01'), strtotime('2005-12-31'))),
                'phone' => '+7' . rand(1000000000, 9999999999),
                'bio' => Str::random(50),
                'avatar' => 'avatar_' . $i . '.jpg',
                'salary' => rand(30000, 150000),
                'age' => rand(18, 65),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}