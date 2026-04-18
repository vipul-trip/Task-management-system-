<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Hash;

class UserTableSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@tpmguru.com',
            'password' => Hash::make('12345678'),
            'type' => 'admin',
        ]);

        $user = User::create([
            'name' => 'Testuser1',
            'email' => 'testuser1@tpmguru.com',
            'password' => Hash::make('12345678'),
            'type' => 'user',
        ]);

        $user = User::create([
            'name' => 'Testuser2',
            'email' => 'testuser2@tpmguru.com',
            'password' => Hash::make('12345678'),
            'type' => 'user',
        ]);
        
        $user = User::create([
            'name' => 'Testuser3',
            'email' => 'testuser3@tpmguru.com',
            'password' => Hash::make('12345678'),
            'type' => 'user',
        ]);
    }
}
