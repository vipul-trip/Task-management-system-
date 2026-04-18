<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\RoleMenu;
use Hash;

class RoleMenuSeeder extends Seeder
{
    public function getRoleIdByName($name)
    {
        $roleId = Role::where('name',$name)->first()->id;
        return $roleId;

    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role_menus = RoleMenu::create([
            'role_id' => $this->getRoleIdByName('Admin'),
            'name' => 'Roles',
            'description' => 'This is a Roles Role',
            'route' =>'viewRoles',
            'position' => '0',
            'status' => '1',
        ]);

        $role_menus = RoleMenu::create([
            'role_id' => $this->getRoleIdByName('Admin'),
            'name' => 'Role Menus',
            'description' => 'This is a Role Menus Role',
            'route' =>'viewRoleMenus',
            'position' => '1',
            'status' => '1',
        ]);  

        $role_menus = RoleMenu::create([
            'role_id' => $this->getRoleIdByName('Admin'),
            'name' => 'Users',
            'description' => 'This is a Users Role',
            'route' =>'viewUsers',
            'position' => '2',
            'status' => '1',
        ]);

        $role_menus = RoleMenu::create([
            'role_id' => $this->getRoleIdByName('Tasks'),
            'name' => 'Task List',
            'description' => 'This is a Users Role',
            'route' =>'viewTaskList',
            'position' => '3',
            'status' => '1',
        ]);
    }
}
