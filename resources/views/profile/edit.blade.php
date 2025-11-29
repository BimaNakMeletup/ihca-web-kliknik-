@extends('layouts.app')

@section('title', 'Pengaturan Profil')

@section('content')
<div class="max-w-4xl mx-auto">

    <h1 class="text-3xl font-bold text-gray-800 mb-6">⚙️ Pengaturan Profil</h1>
    <p class="text-gray-600 mb-8">Kelola informasi akun Anda dan ubah kata sandi Anda.</p>

    <div class="space-y-10">

        <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-200">
            <h2 class="text-2xl font-semibold text-blue-700 border-b pb-3 mb-6">Informasi Akun</h2>
            
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('patch') {{-- Metode PATCH --}}

                {{-- Field Nama --}}
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           value="{{ old('name', Auth::user()->name) }}" 
                           required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Field Email --}}
                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
                    <input type="email" 
                           name="email" 
                           id="email" 
                           value="{{ old('email', Auth::user()->email) }}" 
                           required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition duration-150 shadow-md">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-200">
            <h2 class="text-2xl font-semibold text-blue-700 border-b pb-3 mb-6">Ubah Kata Sandi</h2>
            
            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('put') {{-- Metode PUT --}}

                {{-- Password Saat Ini --}}
                <div class="mb-4">
                    <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi Saat Ini</label>
                    <input type="password" 
                           name="current_password" 
                           id="current_password" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('current_password', 'updatePassword') border-red-500 @enderror">
                    @error('current_password', 'updatePassword')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password Baru --}}
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi Baru</label>
                    <input type="password" 
                           name="password" 
                           id="password" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('password', 'updatePassword') border-red-500 @enderror">
                    @error('password', 'updatePassword')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Konfirmasi Password Baru --}}
                <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" 
                           name="password_confirmation" 
                           id="password_confirmation" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div class="flex justify-end">
                    <button type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition duration-150 shadow-md">
                        Ubah Kata Sandi
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>
@endsection