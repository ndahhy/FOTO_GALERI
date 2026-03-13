<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('Username', 'Password');
        
        
        $credentials = [
            'Username' => $request->Username,
            'password' => $request->Password
        ];

        if (auth()->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard')->with('success', 'Login berhasil! Selamat datang di Gallery App.');
        }

        return redirect()->back()->withErrors(['message' => 'Username atau password salah.']);
    }

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }

    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'Username' => 'required|string|unique:users|min:3|max:255',
            'Password' => 'required|string|min:3',
            'Email' => 'nullable|email|unique:users',
            'NamaLengkap' => 'required|string|max:255',
        ], [
            'Username.required' => 'Username wajib diisi.',
            'Username.unique' => 'Username sudah digunakan.',
            'Username.min' => 'Username minimal 3 karakter.',
            'Password.required' => 'Password wajib diisi.',
            'Password.min' => 'Password minimal 3 karakter.',
            'Email.email' => 'Format email tidak valid.',
            'Email.unique' => 'Email sudah terdaftar.',
            'NamaLengkap.required' => 'Nama lengkap wajib diisi.',
        ]);

        $user = \App\Models\User::create([
            'Username' => $validatedData['Username'],
            'Password' => bcrypt($validatedData['Password']),
            'Email' => $validatedData['Email'] ?? null,
            'NamaLengkap' => $validatedData['NamaLengkap'],
            'Alamat' => 'random',
            'role' => 'user', 
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function ShowLoginForm()
    {
        return view('auth.login');
    }

    public function ShowRegisterForm()
    {
        return view('auth.register');
    }
}
