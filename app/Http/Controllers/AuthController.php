<?php

namespace App\Http\Controllers;

use App\Models\User; // pastikan modelmu di App\Models\User (default L8)
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * REGISTER (Form Blade, session-based)
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role'     => 'nullable|string|in:murid,guru,admin', // opsional
        ]);

        // Laravel 8: WAJIB hash manual (belum ada cast 'hashed')
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => $data['role'] ?? 'murid', // default murid
        ]);

        // langsung login & redirect
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('login'))
            ->with('success', 'Akun berhasil dibuat! Kamu akan diarahkan ke halaman login dalam 3 detik...');
    }

    /**
     * LOGIN (Form Blade, session-based)
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // remember me optional: name="remember"
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah'])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'))
            ->with('status', 'Berhasil login');
    }

    /**
     * LOGOUT (harus via POST)
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'Berhasil logout');
    }

    /**
     * (Opsional) Profil user di halaman web
     */
    public function me(Request $request)
    {
        abort_unless(Auth::check(), 401);
        // siapkan view resources/views/me.blade.php sesuai kebutuhanmu
        return view('me', ['user' => $request->user()]);
    }
}
