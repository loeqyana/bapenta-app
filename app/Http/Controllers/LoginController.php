<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login'); // pastikan view login kamu ada di resources/views/auth/login.blade.php
    }

    public function login(Request $request)
    {
        // Validasi input
        $masuk = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($masuk)){
            $request->session()->regenerate(); 
            // amankan session
            return redirect()->intended('/datamahram'); // arahkan ke dashboard atau halaman lain
        }

        return back()->with('loginError', 'Login Failed!');

    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
