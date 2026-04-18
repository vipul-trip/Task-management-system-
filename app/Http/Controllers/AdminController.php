<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Validator,Redirect;
use App\Models\Role;
use App\Models\RoleMenu;


class AdminController extends Controller
{
    public function viewRoles()
    {
        return view('admin.viewRoles');
    }

    public function viewRoleMenus()
    {
        $role=RoleMenu::all();
        return view('admin.viewRoleMenus',compact('role'));
    }

    public function viewUsers()
    {
        return view('admin.viewUsers');
    }

    public function saveRole(Request $request)
    {
        $validator = Validator::make([
            'name' =>$request->name,
            'description'=>$request->description,
            'icon'=> $request->icon,
            'position'=>$request->position,
        ],
        [   
            'name' =>'required',
            'description' =>'required',
            'icon' =>'required',
            'position' =>'required',
        ]);

        if($validator->fails())
        {
            return response()->json(['success' =>false,'message'=>'Role filed is require']);

        }

        $role = new Role;
        $role->name = $request->name;
        $role->description = $request->description;
        $role->icon = $request->icon;
        $role->position = $request->position;

        $role->save();

        $roleCount=Role::count();

        return response()->json(['success' =>true,'message'=>'Role added successfully','role'=>$role,'count'=>$roleCount]);
    }

    public function deleteRole(Request $request)
    {
        $role = Role::find($request->id);
        if ($role) {
            $roleName = $role->name;
            $role->delete();

            return response()->json(['success' => true,'message' => "Role '$roleName' has been deleted successfully."]);
        }
        else
        {
            return response()->json(['success' => false,'message' => 'Invalid role ID or role not found.']);
        }
    }

    public function updateRole(Request $request)
    {

        $validator = Validator::make($request->all(), [   
            'role_id' => 'required',
            'name' => 'required',
            'icon' => 'required',
            'position' => 'required',
        ]);

        if ($validator->fails()) 
        {
            return response()->json(['success' => false, 'message' => 'Update Validation failed', 'errors' => $validator->errors()]);
        }

        $role = Role::findOrFail($request->role_id);
        $role->update([
            'name' => $request->name,
            'icon' => $request->icon,
            'position' => $request->position
        ]);     

        $roles = Role::all();

        return response()->json(['success' => true, 'message' => 'Role updated successfully', 'roles' => $roles]);

    }
}
