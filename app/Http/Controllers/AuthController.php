<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // 1. Menampilkan halaman Register (View)
    public function showRegister()
    {
        return view('auth.register');
    }

    // 2. Memproses data Register dari Form (Model & Database)
    public function processRegister(Request $request)
    {
        // Validasi sesuai kisi-kisi: nama, email (unik), password, konfirmasi password
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:100|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Simpan ke database (Model User)
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Wajib di-hash sesuai PDF
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // 3. Menampilkan halaman Login (View)
    public function showLogin()
    {
        return view('auth.login');
    }

    // 4. Memproses data Login (Cek Session & Database)
    public function processLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Auth::attempt otomatis mengecek email & password hash, lalu menyimpan id, nama, email ke session
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // Keamanan: mencegah session fixation
            
            // Sesuai PDF: "Jika data benar, simpan id user, nama user, dan email ke session"
            // Laravel sudah melakukan ini otomatis via Auth::attempt. 
            // Kita bisa akses nanti pakai auth()->id(), auth()->user()->name, dll.
            
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // 5. Proses Logout (Hapus Session)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}