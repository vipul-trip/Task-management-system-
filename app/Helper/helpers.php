<?php

use Carbon\Carbon;
use App\Models\User;
use App\Models\Role;


function viewDate($date)
{
	if($date)
	{
		$date=Carbon::parse($date)->format('d-m-Y');
	}
	return $date;

}
function viewDateTime($date)
{
	if($date)
	{
		$date=Carbon::parse($date)->format('d-m-Y H:i:s');
	}
	return $date;

}
function viewTime($date)
{
	if($date)
	{
		$date=Carbon::parse($date)->format('H:i A');
	}
	return $date;

}
function getUserById($user_id)
{
	return User::find($user_id);

}

function getRoles()
{
	if(Auth::user()->type=='admin')
	{
		$roles = Role::all();
	}
	else
	{
		 $roles = Role::where('name', '<>', 'admin')->get();
		/*$roles = Role::whereNotName("admin")->get()*/;
	}
	return $roles;
}

function getUsers()
{
	if(Auth::user()->type == 'admin')
	{
		$users = User::all();
	}
	else
	{
		$users = User::whereNotName("admin")->get();
	}
	return $users;
}