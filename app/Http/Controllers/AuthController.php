<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 1. Fungsi untuk menampilkan halaman login (yang error tadi)
    public function index() 
    {
        return view('login'); // Sesuaikan dengan nama file blade Anda
    }

    // 2. Fungsi untuk memproses data login (POST)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah']);
    }
}
