<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Menampilkan formulir edit profile.
     */
    public function edit(Request $request)
    {
        // Mengirim data user yang sedang login ke view
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Memperbarui informasi profil (nama dan email) pengguna.
     * MEKANISME AMAN: Hanya mengedit Auth::user().
     */
    public function update(Request $request)
    {
        // 1. Validasi Input
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            // Memastikan email unik, kecuali jika emailnya milik user yang sedang login (Rule::unique(...)->ignore(Auth::id()))
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users')->ignore(Auth::id())],
        ]);

        // 2. Ambil user yang sedang login (MEKANISME AMAN)
        $user = $request->user();

        // 3. Isi dan Simpan data
        $user->fill($validated);
        
        // Optional: Jika email diubah, set verifikasi email menjadi null
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Profil Anda berhasil diperbarui!');
    }

    /**
     * Memperbarui kata sandi pengguna.
     */
    public function updatePassword(Request $request)
    {
        // 1. Validasi Input
        $validated = $request->validate([
            // 'current_password' akan memastikan password lama yang dimasukkan user benar
            'current_password' => ['required', 'current_password'], 
            // 'confirmed' memastikan password baru sama dengan konfirmasi password
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);
        
        // 2. Update Password dengan Hashing
        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);
        
        // 3. Redirect
        // Gunakan withErrors(..., 'updatePassword') jika Anda perlu menampilkan error password
        // secara spesifik di bagian form password
        return redirect()->route('profile.edit')->with('success', 'Kata sandi Anda berhasil diperbarui!');
    }
}