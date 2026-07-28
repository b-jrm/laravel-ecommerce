<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([ "name" => "Buyer Client Test", "email" => "client2024@web.co", "password" => Hash::make('Client2024') ]);
        User::create([ "name" => "Admin", "email" => "admin2024@ecommerce.co", "password" => Hash::make('Admin2024') ]);
        User::create([ "name" => "System", "email" => "system2024@ecommerce.co", "password" => Hash::make('System2024') ]);
    }
}
