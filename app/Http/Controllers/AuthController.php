<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Hash,Redirect,Auth,Session;



class AuthController extends Controller
{
    public function login(Request $request)
    {
        return view('login');
    }
    public function register(Request $request)
    {
        return view('register');
    }
    public function postRegister(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:6|confirmed',
            'terms'=> 'required'
        ]); 

        $user = new User;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make( $request->password );
        $user->save();
        return Redirect::route('login')->with('success','Registration Successfull, Kindly Login');
    }




    public function logout(Request $request)
    {
        Session::flush();
        Auth::logout();
        return Redirect('/')->with('success','You are successfully Logout');
    }

    public function postLogin(Request $request)
    {
        $request->validate([
            'email'=>'required|email',
            'password'=>'required|min:6',
        ]); 
         
        $credential = $request->only('email','password');

        if (Auth::attempt($credential))
        {
            if(Auth::user()->status)
            {
                return Redirect::intended('dashboard');
            }
            else
            {
                Session::flush();
                Auth::logout();
                return Redirect('/')->with('error','Sorry ! You are not authorized to login, Please Contact to admin');
            }
        }
        else
        {
            return Redirect('/')->with('error','Wrong credential');
        }
    }

    public function dashboard(Request $request)
    {
        if (Auth::user()->type=='admin') 
        {
            return view('admin-dashboard');
        }
        return view('user-dashboard');
    }

    public function viewUserList()
    {
        $users=User::where('type','user')->get();
        return view('viewUserList',compact('users'));
    }
    
    public function addUser()
    {
        if (Auth::user()->type =='admin')
        {
            return view('addUser');
        }
        
    }

    public function saveUser(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:6|confirmed',
            'terms'=> 'required'
        ]); 

        $user = new User;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make( $request->password );
        $user->save();

        return Redirect::route('viewUserList')->with('success','User added successfully.');

    }

    public function changeStatus($user_id)
    {
        if(Auth::user()->type=='admin')
        {
            $user=User::find($user_id);
            if($user && $user->type == 'user')
            {
                $status=$user->status ? 0 : 1;
                $user->update(['status'=>$status]);
                return Redirect::route('viewUserList')->with('success','User updated successfully');

            }
            else
            {
                return Redirect::back()->with('error','User not found.');

            }
        }
        else
        {
            return Redirect::back()->with('error','Sorry! You are not authorized for this operation.');
        }

    }

    public function deleteUser($user_id)
    {
        if(Auth::user()->type=='admin')
        {
            $user=User::find($user_id);
            if($user)
            {
                $user->delete();
                return Redirect::route('viewUserList')->with('success','User deleted successfully');
            }
            else
            {
                return Redirect::back()->with('error','User not found.');

            }
        }
        else
        {
            return Redirect::back()->with('error','Sorry! You are not authorized for this operation.');
        }

    }

    public function editUser($user_id)
    {
        if(Auth::user()->type=='admin')
        {
            $user=User::find($user_id);
            if($user)
            {
                return view('editUser',compact('user'));
            }
            else
            {
                return Redirect::back()->with('error','User not found.');
            }
        }
        else
        {
            return Redirect::back()->with('error','Sorry! You are not authorized for this operation.');

        }

    }

    public function updateUser(Request $request)
    {
        if(Auth::user()->type=='admin')
        {
            $request->validate([
                'name'=>'required',
                'email'=>'required|email|unique:users,email,'.$request->user_id,
            ]); 

            $userdata = $request->only('name','email');
            if ($request->password) 
            {
                $request->validate([
                    'password'=>'min:6|confirmed',
                ]);  
                $userdata=array_merge($userdata,['password'=>hash::make($request->password)]);

            }
            User::where('id',$request->user_id)->update($userdata);

            return Redirect::route('viewUserList')->with('success','User updated successfully.');
        }
        else
        {
            return Redirect::back()->with('error','Sorry! You are not authorized for this operation.');

        }
    }

    
}
