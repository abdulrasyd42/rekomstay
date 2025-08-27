<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    //
    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|unique:users,email|email',
            'password' => 'required|min:8|confirmed',
            'password_confirmation' => 'required'
        ]);

        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
        ]);

        Auth::login($user);

        return redirect(route('home'));
    }

    public function login(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'required|exists:users,email',
            'password' => 'required|min:8'
        ]);

        $user = User::where('email', $validatedData['email'])->first();

        if (!$user) {
            return redirect(route('login'))->with('error', 'Email tidak terdaftar');
        }

        if (!Hash::check($validatedData['password'], $user->password)) {
            return redirect(route('login'))->with('error', 'Invalid credentials');
        }

        Auth::login($user);

        return redirect(route('home'));
    }

    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect(route('login'));
    }
}
