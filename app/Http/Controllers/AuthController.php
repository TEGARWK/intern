<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectUser(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            User::where('id', Auth::id())->update(['last_login_at' => now()]);

            return $this->redirectUser(Auth::user());
        }

        return back()->withErrors([
            'email' => 'IDENTITY_VERIFICATION_FAILED: The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    protected function redirectUser($user)
    {
        if ($user->role === 'admin') {
            return redirect()->intended('/admin/dashboard');
        } elseif ($user->role === 'dosen') {
            return redirect()->intended('/dosen/students');
        } elseif ($user->role === 'petugas') {
            return redirect()->intended('/petugas/scan');
        }

        return redirect()->intended('/intern/dashboard');
    }
}
