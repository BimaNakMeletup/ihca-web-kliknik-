@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Selamat Datang, Admin! 👑</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        {{-- Contoh Kotak Statistik --}}
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
            <h2 class="text-xl font-semibold text-blue-600 mb-2">Permintaan Booking Baru</h2>
            <p class="text-3xl font-bold">
                {{-- Tampilkan jumlah booking dengan status 'requested' --}}
                {{-- {{ $pendingBookings ?? '0' }} --}}
                (Link ke Admin Bookings)
            </p>
        </div>
        
        {{-- Kotak lainnya --}}
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
            <h2 class="text-xl font-semibold text-green-600 mb-2">Total Layanan</h2>
            <p class="text-3xl font-bold">58</p>
        </div>
        
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
            <h2 class="text-xl font-semibold text-yellow-600 mb-2">Trainer Aktif</h2>
            <p class="text-3xl font-bold">3</p>
        </div>

    </div>
    
    <div class="mt-10 border-t pt-6">
        <h2 class="text-2xl font-semibold mb-4">Aksi Cepat</h2>
        <a href="{{ route('admin.bookings.index') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-medium px-5 py-3 rounded-lg shadow-md transition">
            Lihat Permintaan Konfirmasi Sekarang
        </a>
    </div>
</div>
@endsection