<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ASUMSI: ID untuk role 'user' (Pelanggan)
    const USER_ROLE_ID = 2; 

    /**
     * Tentukan kemana user harus di-redirect setelah logout/login.
     */
    protected $redirectTo = '/login'; 

    /**
     * Menampilkan form registrasi.
     * Tidak lagi mengambil data roles.
     */
    public function showRegister()
    {
        // $roles = Role::all(); // DIHAPUS
        return view('auth.register'); 
    }

    /**
     * Memproses registrasi user baru dengan role default 'user'.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            // 'role_id' dihilangkan dari validasi
            'phone' => 'required|string|max:15',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            // ROLE DISET SECARA DEFAULT KE 'user' (ID 2)
            'role_id' => self::USER_ROLE_ID, 
            'phone' => $request->phone,
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            $roleName = $user->role->role_name;

            // Redirect based on role
            if ($roleName === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($roleName === 'trainer') {
                return redirect()->route('trainer.dashboard');
            } else {
                return redirect()->route('user.dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }
}