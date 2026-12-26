<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User as UserModel;

class AuthController extends Controller
{
    public function login(){
        return view('auth.login');
    }

    public function loginProcess(Request $request){
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('home')->with('success', __('messages.auth_login_success'));
        }

        return back()->withErrors([
            'email' => __('messages.auth_login_failed'),
        ])->onlyInput('email');
    }

    public function register(){
        return view('auth.register');
    }

    public function registerProcess(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'role' => 'required|in:pembeli,penjual',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = UserModel::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect()->route('home')->with('success', __('messages.auth_register_success'));
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', __('messages.auth_logout_success'));
    }
}
