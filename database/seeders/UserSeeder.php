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
            'name' => 'Admin Kesesrejo',
            'email' => 'admin@kesesrejo.com',
            'password' => bcrypt('123456'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'User Test',
            'email' => 'user@kesesrejo.com', 
            'password' => bcrypt('123456'),
            'role' => 'user'
        ]);
    }
}