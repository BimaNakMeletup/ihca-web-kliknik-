@extends('layouts.app')

@section('title', 'Pendaftaran Pasien')

@section('content')
<div class="max-w-4xl mx-auto py-4 sm:py-8">
    <div class="bg-surface border border-line rounded-[10px] overflow-hidden grid md:grid-cols-12">

        {{-- Left Clinic Context Panel --}}
        <div class="md:col-span-5 bg-harbor text-white p-7 sm:p-9 flex flex-col justify-between gap-8">
            <div class="space-y-4">
                <div class="w-9 h-9 rounded-md bg-harbor-light border border-harbor-border flex items-center justify-center">
                    <svg class="w-4 h-4 text-accent-bright" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c-4.5 5-7 8.5-7 12a7 7 0 0014 0c0-3.5-2.5-7-7-12z"/>
                    </svg>
                </div>
                <h1 class="font-editorial text-2xl sm:text-3xl font-medium leading-snug text-white">
                    Registrasi akun keluarga pasien.
                </h1>
                <p class="text-sm text-slate-300 leading-relaxed">
                    Satu akun dapat digunakan untuk memesan perawatan bayi, anak, maupun paket pemulihan ibu pascamelahirkan.
                </p>
            </div>

            <dl class="border-t border-harbor-border pt-5 space-y-3 text-xs text-slate-300">
                <div>
                    <dt class="font-semibold text-white">Tanpa Pembayaran di Muka</dt>
                    <dd class="mt-0.5 text-slate-400">Tagihan baru dibuka setelah sesi perawatan Anda selesai dilaksanakan.</dd>
                </div>
                <div>
                    <dt class="font-semibold text-white">Kuota Terbatas 4 Pasien / Sesi</dt>
                    <dd class="mt-0.5 text-slate-400">Menjaga ketenangan ruang terapi bagi bayi dan ibu.</dd>
                </div>
            </dl>
        </div>

        {{-- Right Form Panel --}}
        <div class="md:col-span-7 p-7 sm:p-10">
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-ink">Data Pendaftaran</h2>
                <p class="text-sm text-muted mt-1">Isi nama orang tua atau pasien beserta kontak aktif.</p>
            </div>

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-ink mb-1.5">Nama Lengkap</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Nama lengkap orang tua / pasien"
                        autocomplete="name"
                        required
                        class="w-full px-3.5 py-2.5 text-sm bg-surface border rounded-md focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent {{ $errors->has('name') ? 'border-red-500' : 'border-line' }}">
                    @error('name')
                        <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-ink mb-1.5">Alamat Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            autocomplete="email"
                            required
                            class="w-full px-3.5 py-2.5 text-sm bg-surface border rounded-md focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent {{ $errors->has('email') ? 'border-red-500' : 'border-line' }}">
                        @error('email')
                            <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-ink mb-1.5">Nomor Telepon / WhatsApp</label>
                        <input
                            id="phone"
                            type="tel"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="0812xxxxxxxx"
                            autocomplete="tel"
                            required
                            class="w-full px-3.5 py-2.5 text-sm bg-surface border rounded-md focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent {{ $errors->has('phone') ? 'border-red-500' : 'border-line' }}">
                        @error('phone')
                            <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-sm font-medium text-ink mb-1.5">Kata Sandi</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            autocomplete="new-password"
                            required
                            class="w-full px-3.5 py-2.5 text-sm bg-surface border rounded-md focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent {{ $errors->has('password') ? 'border-red-500' : 'border-line' }}">
                        @error('password')
                            <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-ink mb-1.5">Konfirmasi Kata Sandi</label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            placeholder="Ulangi kata sandi"
                            autocomplete="new-password"
                            required
                            class="w-full px-3.5 py-2.5 text-sm bg-surface border border-line rounded-md focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full bg-accent hover:bg-accent-hover text-white font-semibold py-2.5 px-4 rounded-md text-sm transition-colors">
                        Buat Akun Pasien
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-5 border-t border-line text-sm text-muted flex flex-wrap items-center justify-between gap-2">
                <span>Sudah memiliki akun terdaftar?</span>
                <a href="{{ route('login') }}" class="font-semibold text-accent hover:underline">
                    Masuk di sini
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
