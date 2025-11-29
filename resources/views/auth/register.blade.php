@extends('layouts.app') 

@section('title', 'Register') 

@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-2xl shadow-xl border-t-4 border-blue-600">
    <h2 class="text-3xl font-extrabold text-center text-blue-600 mb-6">Registrasi Akun Pelanggan</h2>
    
    <form action="{{ route('register') }}" method="POST">
        @csrf
        
        <!-- Name -->
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror" 
                   required>
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror" 
                   required>
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Phone -->
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">No. Telepon</label>
            <input type="text" name="phone" value="{{ old('phone') }}" 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('phone') border-red-500 @enderror" 
                   placeholder="08xxxxxxxxxx" required>
            @error('phone')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- ROLE SELECTION DIHAPUS --}}

        <!-- Password -->
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Password</label>
            <input type="password" name="password" 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('password') border-red-500 @enderror" 
                   required>
            @error('password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-6">
            <label class="block text-gray-700 font-semibold mb-2">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                   required>
        </div>

        <!-- Submit Button -->
        <button type="submit" 
                class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 font-semibold transition shadow-md">
            Daftar Sekarang
        </button>
    </form>

    <p class="text-center text-gray-600 mt-4">
        Sudah punya akun? 
        <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-semibold">Login di sini</a>
    </p>
</div>
@endsection