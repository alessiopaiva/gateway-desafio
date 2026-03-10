<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'email' => 'admin@email.com',
            'password' => Hash::make('123456'),
            'role' => 'ADMIN'
        ]);
    }
}