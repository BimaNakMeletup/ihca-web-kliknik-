@extends('layouts.app')

@section('title', 'Pengaturan Profil')

@section('content')
<div class="max-w-2xl space-y-8">
    <div>
        <h1 class="font-display text-2xl sm:text-3xl font-semibold text-ink">Pengaturan Profil</h1>
        <p class="text-sm text-muted mt-1">Perbarui data kontak akun serta keamanan kata sandi Anda.</p>
    </div>

    <section class="bg-surface border border-line rounded-[10px] p-6">
        <h2 class="text-base font-semibold text-ink pb-3 mb-5 border-b border-line">Informasi Kontak</h2>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('patch')

            <div>
                <label for="name" class="block text-sm font-medium text-ink mb-1.5">Nama Lengkap</label>
                <input type="text"
                       name="name"
                       id="name"
                       value="{{ old('name', $user->name) }}"
                       required
                       class="w-full px-3.5 py-2.5 text-sm bg-surface border rounded-lg focus:outline-none focus:ring-2 focus:ring-accent {{ $errors->has('name') ? 'border-red-500' : 'border-line' }}">
                @error('name')
                    <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-ink mb-1.5">Alamat Email</label>
                    <input type="email"
                           name="email"
                           id="email"
                           value="{{ old('email', $user->email) }}"
                           required
                           class="w-full px-3.5 py-2.5 text-sm bg-surface border rounded-lg focus:outline-none focus:ring-2 focus:ring-accent {{ $errors->has('email') ? 'border-red-500' : 'border-line' }}">
                    @error('email')
                        <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-ink mb-1.5">Nomor Telepon</label>
                    <input type="tel"
                           name="phone"
                           id="phone"
                           value="{{ old('phone', $user->phone) }}"
                           placeholder="0812xxxxxxxx"
                           class="w-full px-3.5 py-2.5 text-sm bg-surface border rounded-lg focus:outline-none focus:ring-2 focus:ring-accent {{ $errors->has('phone') ? 'border-red-500' : 'border-line' }}">
                    @error('phone')
                        <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit"
                        class="bg-accent hover:bg-accent-hover text-white font-semibold py-2.5 px-5 rounded-lg text-sm transition-colors">
                    Simpan Profil
                </button>
            </div>
        </form>
    </section>

    <section class="bg-surface border border-line rounded-[10px] p-6">
        <h2 class="text-base font-semibold text-ink pb-3 mb-5 border-b border-line">Ubah Kata Sandi</h2>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            @method('put')

            <div>
                <label for="current_password" class="block text-sm font-medium text-ink mb-1.5">Kata Sandi Saat Ini</label>
                <input type="password"
                       name="current_password"
                       id="current_password"
                       required
                       class="w-full px-3.5 py-2.5 text-sm bg-surface border rounded-lg focus:outline-none focus:ring-2 focus:ring-accent {{ $errors->updatePassword->has('current_password') ? 'border-red-500' : 'border-line' }}">
                @error('current_password', 'updatePassword')
                    <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-sm font-medium text-ink mb-1.5">Kata Sandi Baru</label>
                    <input type="password"
                           name="password"
                           id="password"
                           placeholder="Minimal 8 karakter"
                           required
                           class="w-full px-3.5 py-2.5 text-sm bg-surface border rounded-lg focus:outline-none focus:ring-2 focus:ring-accent {{ $errors->updatePassword->has('password') ? 'border-red-500' : 'border-line' }}">
                    @error('password', 'updatePassword')
                        <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-ink mb-1.5">Konfirmasi Kata Sandi Baru</label>
                    <input type="password"
                           name="password_confirmation"
                           id="password_confirmation"
                           required
                           class="w-full px-3.5 py-2.5 text-sm bg-surface border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-accent">
                </div>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit"
                        class="bg-surface hover:bg-subtle text-ink border border-line font-semibold py-2.5 px-5 rounded-lg text-sm transition-colors">
                    Perbarui Kata Sandi
                </button>
            </div>
        </form>
    </section>
</div>
@endsection
