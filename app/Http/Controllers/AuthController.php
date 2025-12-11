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
    
        // Simpan tujuan redirect jika ada parameter next
        if ($request->has('next')) {
            session(['next_course' => $request->next]);
        }
    
        $remember = $request->has('remember');
    
        // Coba login dulu
        if (!Auth::attempt($credentials, $remember)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah'])
                ->withInput();
        }
    
        $request->session()->regenerate();
        $user = Auth::user();
    
        // 🚫 Cek status user di sini
        if ($user->status === 'Banned') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
    
            return back()
                ->withErrors(['email' => 'Akun Anda telah dibanned. Silakan hubungi admin.'])
                ->withInput();
        }
    
        // Jika user role murid dan ada redirect to course —> kirim ke halaman belajar
        if ($user->role === 'murid' && session()->has('next_course')) {
            $slug = session('next_course');
            session()->forget('next_course');
    
            return redirect()->route('kursus.belajar', $slug);
        }
    
        // Redirect sesuai role
        switch ($user->role) {
            case 'admin':
                return redirect()->route('dashboard.admin');
            case 'tutor':
                return redirect()->route('dashboard.tutor');
            case 'validator':
                return redirect()->route('validator.dashboard');
            case 'murid':
            default:
                return redirect()->route('dashboard.murid');
        }
    }
    

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}