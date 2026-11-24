<?php

namespace App\Http\Controllers;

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
        $request->validate([
            'login'          => 'required',
            'password'       => 'required',
            'captcha_slider' => 'required',
        ]);

        if ($request->captcha_slider != '1') {
            return back()->withInput()->with('error', 'Harap selesaikan verifikasi geser terlebih dahulu!');
        }

        $user = User::where('email', $request->login)
                    ->orWhere('username', $request->login)
                    ->first();

        if (!$user) {
            return back()->withInput()->with('error', 'Username / Email tidak ditemukan!');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->withInput()->with('error', 'Password salah!');
        }

        $remember = $request->has('remember');
        Auth::login($user, $remember);

        return redirect()->intended('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}