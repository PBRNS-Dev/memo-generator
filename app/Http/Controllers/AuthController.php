<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request ->boolean('remember'))){
            return back()->withErrors([
                'email' => 'Email or password does not match the credentials.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        if (! Auth::user()->is_approved) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'emial' => 'Your account is wainting for admin approval.',
            ])->onlyInput('email');
        }

        return redirect()->intended(route('memos.index'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request) 
    {
        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:225'],
            'email'      => ['required', 'email', 'max:225', 'unique:users,email'],
            'password'   => ['required', 'string', 'min:6', 'confirmed'],
            'department' => ['required', 'string', 'max:50'],
        ]);

        User::create([
            'name'        => $request->string('name')->trim()->toString(),
            'email'       => $request->string('email')->trim()->lower()->toString(),
            'department'  => $request->string('department')->trim()->upper()->toString(),
            'password'    => $request->input('password'),
            'role'        => 'user',
            'is_approved' => false,
        ]);

        return redirect()
            ->route('login')
            ->with('status', 'Registration successfull! Please wait for Admin approval before log in.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');

    }


}
