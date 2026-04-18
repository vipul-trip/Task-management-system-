<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use Hash;


class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = Role::create([
            'name' => 'Admin',
            'description' => 'This is a Admin Role',
            'icon' =>'clipboard',
            'position' => '1',
            'status' => '1',
        ]);

        $roles = Role::create([
            'name' => 'Tasks',
            'description' => 'This is a Task Role',
            'icon' =>'clipboard',
            'position' => '2',
            'status' => '1',
        ]);  
    }
}
