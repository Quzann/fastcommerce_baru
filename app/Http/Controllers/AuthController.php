<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\{Auth, Hash};

class AuthController extends Controller
{
    public function prosesRegister(Request $request) {
        $request->validate(['name' => 'required', 'email' => 'required|email|unique:users', 'password' => 'required|min:6', 'role' => 'required|in:penjual,pembeli']);
        User::create(['name' => $request->name, 'email' => $request->email, 'password' => Hash::make($request->password), 'role' => $request->role]);
        return redirect('/login')->with('success', 'Pendaftaran berhasil! Silakan masuk.');
    }

    public function prosesLogin(Request $request) {
        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            return Auth::user()->role == 'penjual' ? redirect()->route('seller.produk') : redirect()->route('marketplace');
        }
        return back()->with('error', 'Email atau password salah!');
    }

    public function logout(Request $request) {
        Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect('/');
    }

    // --- FITUR PROFIL ---
    public function profile() {
        return view('auth.profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request) {
        $request->validate(['name' => 'required', 'email' => 'required|email']);
        Auth::user()->update(['name' => $request->name, 'email' => $request->email]);
        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}