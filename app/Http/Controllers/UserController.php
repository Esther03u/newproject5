<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        return view('login');
    }
    function login(Request $request){
        $username = $request->username;
        $password = $request->password;

        $result = DB::table('tb_users')
        ->where('username', $username)
        ->where('password', $password)->first();

        if($result){
            $request->session()->put('username', $username);
            $request->session()->put('check', "passed");
            return redirect('user/home');
        }else{
            return redirect('user');
        }
    }
    function register(){
        return view('register');
    }

    function processRegister(Request $request){
        $username = $request->username;
        $password = $request->password;
        $confirm_password = $request->confirm_password;
        $firstname = $request->firstname;
        $lastname = $request->lastname;

        if($password !== $confirm_password){
            return redirect('user/register')->with('error', 'Passwords do not match.');
        }

        $checkuser = DB::table('tb_users')->where('username', $username)->first();
        if($checkuser){
            return redirect('user/register')->with('error', 'Username already exists.');
        }

        DB::table('tb_users')->insert([
            'username' => $username,
            'password' => $password,
            'firstname' => $firstname,
            'lastname' => $lastname
        ]);

        return redirect('user')->with('success', 'Registration successful. Please login.');
    }

    function changePassword(){
        return view('change_password');
    }

    function processChangePassword(Request $request){
        $username = session('username');
        $old_password = $request->old_password;
        $new_password = $request->new_password;
        $confirm_password = $request->confirm_password;

        $user = DB::table('tb_users')->where('username', $username)->first();

        if(!$user || $user->password !== $old_password){
            return redirect('user/change-password')->with('error', 'Incorrect old password.');
        }

        if($new_password !== $confirm_password){
            return redirect('user/change-password')->with('error', 'New password and confirm password do not match.');
        }

        DB::table('tb_users')->where('username', $username)->update([
            'password' => $new_password
        ]);

        return redirect('user/home')->with('success', 'Password changed successfully.');
    }

    function logout(Request $request){
        $request->session()->forget('username');
        $request->session()->forget('check');
        return redirect('user');
    }
}
