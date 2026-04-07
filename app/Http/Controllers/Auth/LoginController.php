<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * 🔥 LOGIN NIP (AUTO REGISTER)
     */
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'nip' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $nip = $request->nip;
        $password = $request->password;

        // 🔍 Cek apakah user sudah ada
        $user = User::where('nip', $nip)->first();

        if (!$user) {
            // 🔥 AUTO REGISTER jika belum ada
            $user = User::create([
                'name' => 'User ' . $nip,
                'nip' => $nip,
                'password' => Hash::make($password),
            ]);
        }

        // 🔐 Cek password
        if (!Hash::check($password, $user->password)) {
            return back()->withErrors([
                'password' => 'Password salah!',
            ]);
        }

        // 🔑 Login user
        Auth::login($user);

        // Regenerate session
        $request->session()->regenerate();

        // 🔥 Redirect langsung ke dashboard
        return redirect()->route('dashboard'); 
        // Bisa juga pakai redirect()->intended('dashboard') jika mau handle redirect dari halaman protected
    }

    /**
     * 🔥 LOGOUT
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}