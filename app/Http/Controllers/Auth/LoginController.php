<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // ===============================
    // TAMPILAN FORM LOGIN
    // ===============================
    public function show()
    {
        return view('auth.login');
    }

    // ===============================
    // REGISTER / DAFTAR AKUN SISWA
    // ===============================
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:225',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'siswa', // DEFAULT
        ]);

        Auth::login($user);

        return redirect()->route('siswa.dashboard')
            ->with('success', 'Akun berhasil dibuat!');
    }

    // ===============================
    // LOGIN (ADMIN / SISWA)
    // ===============================
public function authenticate(Request $request)
{
    // 1. Validasi input
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    // 2. Coba login
    if (Auth::attempt($request->only('email', 'password'))) {
        $request->session()->regenerate();

        $user = Auth::user();

        // 3. CEK ROLE (Spatie)
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Selamat datang Admin!');
        }

        if ($user->hasRole('siswa')) {
            return redirect()->route('siswa.dashboard')
                ->with('success', 'Selamat datang Siswa!');
        }

        // 4. Fallback kalau user tidak punya role
        Auth::logout();
        return redirect()->route('login')
            ->withErrors(['email' => 'Akun tidak memiliki role.']);
    }

    // 5. Kalau login gagal
    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ]);
}

    // ===============================
    // LOGOUT
    // ===============================
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Berhasil logout.');
    }
}