<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showLoginForm() 
    {
        return view('register');
    }

    public function register(Request $request) {
        $validatedData = $request->validate( [
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|string|min:5|max:255|unique:register,username',
            'password' => 'required|min:5|max:255'
        ]);

       $validatedData['password'] = Hash::make($validatedData['password']);

        user::create($validatedData);

        //$request->session()->flash('succes', 'Registration successfull! Please login');

        return redirect('/login')->with('success', 'Registration successfull! Please login');
    }
}
