<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::truncate();
        
        User::create([
            'name' => 'Admin raka',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('123456'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'User Test',
            'email' => 'user@gmail.com', 
            'password' => bcrypt('123456'),
            'role' => 'user'
        ]);
    }
}