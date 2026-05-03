<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class AuthController extends Controller
{
    public function showLogin() {
        return view('login');
    }

    public function processLogin(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required'
        ]);

        $role = $request->role;

        if ($role == 'admin') {
            // TEKNIK SESSION (Admin)
            if (Auth::attempt($request->only('email', 'password'))) {
                return redirect()->intended('/admin/dashboard');
            }
        } else if ($role == 'mahasiswa') {
            // TEKNIK COOKIE (Mahasiswa)
            if ($request->email == 'mahasiswa@gmail.com' && $request->password == 'mhs123') {
                
                $cookie = cookie('mhs_session', 'aktif', 60);
                
                return redirect('/mhs/dashboard')
                    ->with('success', 'Login Mahasiswa Berhasil')
                    ->withCookie($cookie);
            }
        }

        return back()->with('error', 'Email atau Password salah!');
    }

    public function logout(Request $request) {
        Auth::logout(); 
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $cookie = Cookie::forget('mhs_session'); 
        
        return redirect('/login')->withCookie($cookie);
    }
}