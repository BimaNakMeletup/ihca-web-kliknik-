<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Admin Super',
                'email' => 'admin@babyspa.test',
                'password' => Hash::make('admin123'),
                'phone' => '081234567890',
                'role_id' => 1,
            ],
            [
                'name' => 'User Pertama',
                'email' => 'user@babyspa.test',
                'password' => Hash::make('user123'),
                'phone' => '081234567891',
                'role_id' => 2,
            ],
            [
                'name' => 'Trainer Spa',
                'email' => 'trainer@babyspa.test',
                'password' => Hash::make('trainer123'),
                'phone' => '081234567892',
                'role_id' => 3,
            ],
        ]);
    }
}
