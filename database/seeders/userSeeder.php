<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash; 
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class userSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
        'name' => 'Admin',
        'email' => 'admin@mail.com',
        'password' => Hash::make('admin'),
        'role' => 'admin',

        ]);
        User::create([
        'name' => 'User',
        'email' => 'user@mail.com',
        'password' => Hash::make('user'),
        'role' => 'user',

        ]);
    }
}
