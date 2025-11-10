<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'murid'
        ]);

        // Langsung login user setelah register berhasil
        Auth::login($user);

        // Arahkan ke dashboard murid sesuai permintaan
        return redirect()->route('dashboard.murid')->with('success', 'Registrasi berhasil! Selamat datang di EDURA.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $remember = $request->has('remember');

        if (!Auth::attempt($credentials, $remember)) {
            // Jika login gagal
            return back()
                ->withErrors(['email' => 'Email atau password salah'])
                ->withInput();
        }

        // Jika login berhasil
        $request->session()->regenerate();
        $user = Auth::user();

        // Logika pengalihan (redirect) sesuai role
        if ($user->role === 'admin') {
            return redirect()->route('dashboard.admin');
        } 
        
        if ($user->role === 'tutor') {
            return redirect()->route('dashboard.tutor');
        }

        // Default: Arahkan Murid ke dashboard murid
        return redirect()->route('dashboard.murid');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}