<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Hash;


class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
        $this->call(UserTableSeeder::class); 
        $this->call(RoleSeeder::class);
        $this->call(RoleMenuSeeder::class);
    }
}
