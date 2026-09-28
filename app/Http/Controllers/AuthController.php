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
        // Generate Simple Math Captcha
        $num1 = rand(1, 9);
        $num2 = rand(1, 9);
        session(['captcha_answer' => $num1 + $num2]);
        $captcha_question = "$num1 + $num2 = ?";

        return view('auth.login', compact('captcha_question'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required', // Bisa berisi username atau email
            'password' => 'required',
            'captcha' => 'required|numeric'
        ]);

        // 1. Cek Captcha
        if ($request->captcha != session('captcha_answer')) {
            return back()->withInput()->with('error', 'Captcha salah!');
        }

        // 2. Cek Username / Email
        $user = User::where('email', $request->login)
                    ->orWhere('username', $request->login)
                    ->first();

        if (!$user) {
            return back()->withInput()->with('error', 'Username / Email tidak ditemukan!');
        }

        // 3. Cek Password
        if (!Hash::check($request->password, $user->password)) {
            return back()->withInput()->with('error', 'Password salah!');
        }

        // 4. Jika berhasil, login user
        // $request->remember akan mengatur remember_token agar sesi bertahan sesuai config (7 hari)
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