<?php

namespace App\Http\Controllers;

use App\Models\College;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate(['login' => 'required', 'password' => 'required']);

        // the box accepts either an email or a Student ID
        $field = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'student_id';

        if (Auth::attempt([$field => $request->login, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect('/');
        }

        return back()->withErrors(['login' => 'Wrong Student ID/email or password.'])->onlyInput('login');
    }

    public function showRegister()
    {
        return view('auth.register', ['colleges' => College::orderBy('code')->get()]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:100',
            'student_id' => 'required|max:20|unique:users',
            'email'      => 'required|email|unique:users',
            'college_id' => 'required|exists:colleges,id',
            'password'   => 'required|min:8',
        ]);

        $data['password'] = Hash::make($data['password']);   // same job as password_hash() in plain PHP
        User::create($data);                                  // role is 'student' by default

        return redirect()->route('login')->with('ok', 'Account created. You can log in now.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}