<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//kata bapak ini tambahan
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    //tampilkan form login
    public function showlogin()
    {
        return view('auth.login');
    }

    //proses login
    public function login(Request $request)
    {
       $credentials = $request->only('email', 'password');
           
       if (auth()->attempt($credentials)) {

           return redirect()->intended('/dashboard');
       }

       return back()->with('error', 'Login Gagal');
    }

     //tampilkan form login
    public function showregister()
    {
        return view('auth.register');
    }
    // register
    public function register(Request $request){
        user::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return redirect('/login');
    }

    // logout
    public function logout()
    {
        Auth()->logout();
        return redirect('/login');
    }
}