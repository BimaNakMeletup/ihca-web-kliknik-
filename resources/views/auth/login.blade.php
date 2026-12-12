@extends('layouts.app')

@section('title', 'Masuk Portal')

@section('content')
<div class="max-w-4xl mx-auto py-4 sm:py-10">
    <div class="bg-surface border border-line rounded-[10px] overflow-hidden grid md:grid-cols-12">

        {{-- Left Architectural Clinic Panel --}}
        <div class="md:col-span-5 bg-harbor text-white p-7 sm:p-9 flex flex-col justify-between gap-8">
            <div class="space-y-4">
                <div class="w-9 h-9 rounded-md bg-harbor-light border border-harbor-border flex items-center justify-center">
                    <svg class="w-4 h-4 text-accent-bright" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c-4.5 5-7 8.5-7 12a7 7 0 0014 0c0-3.5-2.5-7-7-12z"/>
                    </svg>
                </div>
                <h1 class="font-editorial text-2xl sm:text-3xl font-medium leading-snug text-white">
                    Portal penjadwalan pasien & staf klinik.
                </h1>
                <p class="text-sm text-slate-300 leading-relaxed">
                    Masuk untuk memesan jadwal sesi perawatan, melihat terapis yang bertugas, atau menyelesaikan pembayaran pasca-layanan.
                </p>
            </div>

            <div class="border-t border-harbor-border pt-5 space-y-2 text-xs text-slate-300 tabular-nums">
                <div class="font-semibold text-white">Sesi Operasional Harian</div>
                <div class="flex justify-between"><span>Pagi</span><span>09:00 – 10:30 WIB</span></div>
                <div class="flex justify-between"><span>Siang</span><span>13:00 – 14:30 WIB</span></div>
                <div class="flex justify-between"><span>Sore</span><span>16:00 – 17:30 WIB</span></div>
            </div>
        </div>

        {{-- Right Form Panel --}}
        <div class="md:col-span-7 p-7 sm:p-10 flex flex-col justify-center">
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-ink">Masuk ke Akun</h2>
                <p class="text-sm text-muted mt-1">Gunakan alamat email yang terdaftar di Baby Spa Clinic.</p>
            </div>

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf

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
                    <label for="password" class="block text-sm font-medium text-ink mb-1.5">Kata Sandi</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        required
                        class="w-full px-3.5 py-2.5 text-sm bg-surface border rounded-md focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent {{ $errors->has('password') ? 'border-red-500' : 'border-line' }}">
                    @error('password')
                        <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full bg-accent hover:bg-accent-hover text-white font-semibold py-2.5 px-4 rounded-md text-sm transition-colors">
                        Masuk ke Portal
                    </button>
                </div>
            </form>

            <div class="mt-7 pt-5 border-t border-line text-sm text-muted flex flex-wrap items-center justify-between gap-2">
                <span>Pasien baru di klinik kami?</span>
                <a href="{{ route('register') }}" class="font-semibold text-accent hover:underline">
                    Daftar akun pasien
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
