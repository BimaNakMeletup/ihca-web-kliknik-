@extends('layouts.app')

@section('title', 'Selamat Datang')

@section('content')
<div class="max-w-6xl mx-auto">
    
    {{-- =============================================== --}}
    {{-- HERO SECTION: JUDUL DAN ANIMASI --}}
    {{-- =============================================== --}}
    <header class="text-center py-16 bg-white rounded-3xl shadow-2xl overflow-hidden border-b-8 border-purple-500/50 relative">
        <div class="relative z-10">
            <h1 class="text-6xl font-extrabold mb-3 bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-purple-600 animate-pulse-soft">
                🍼 Baby Spa Clinic
            </h1>
            <p class="text-2xl text-gray-700 font-medium mb-8">
                Pusat Perawatan dan Terapi Optimal untuk Buah Hati Anda.
            </p>
        </div>
        
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 opacity-10">
            <div class="w-40 h-40 bg-purple-500 rounded-full flex items-center justify-center float-animation shadow-2xl">
                <span class="text-8xl">✨</span>
            </div>
        </div>
        
        <div class="mt-8 relative z-10">
            @guest
                <div class="space-x-4">
                    <a href="{{ route('register') }}" 
                        class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-10 py-3.5 rounded-full text-lg font-bold hover:shadow-xl hover:shadow-blue-500/50 transition-all transform hover:scale-105 inline-block">
                        Daftar Sekarang & Mulai Booking
                    </a>
                    <a href="{{ route('login') }}" 
                        class="bg-gray-200 text-gray-800 px-10 py-3.5 rounded-full text-lg font-semibold hover:bg-gray-300 transition-all inline-block">
                        Login
                    </a>
                </div>
            @else
                <a href="{{ route(strtolower(Auth::user()->role->role_name) . '.dashboard') }}" 
                    class="bg-gradient-to-r from-green-500 to-teal-500 text-white px-10 py-3.5 rounded-full text-lg font-bold shadow-lg hover:shadow-xl hover:shadow-green-500/50 transition-all transform hover:scale-105 inline-block">
                    Lanjutkan ke Dashboard Anda
                </a>
            @endguest
        </div>
    </header>

    {{-- =============================================== --}}
    {{-- SECTION: LAYANAN UTAMA & KEUNGGULAN --}}
    {{-- =============================================== --}}
    <section class="mt-16">
        <h2 class="text-4xl font-extrabold text-center text-gray-800 mb-12">Layanan Terbaik Kami</h2>
        
        <div class="grid md:grid-cols-3 gap-8">
            
            <div class="bg-white p-8 rounded-2xl shadow-xl border-t-8 border-blue-500 transition-all duration-300 hover:shadow-2xl hover:translate-y-[-5px]">
                <div class="text-5xl mb-4 bg-blue-100 p-3 rounded-xl inline-block">👶</div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Baby Spa (Hydrotherapy)</h3>
                <p class="text-gray-600 leading-relaxed">
                    Terapi air yang aman menggunakan kolam khusus dan suhu yang terkontrol, meningkatkan motorik halus dan kasar bayi.
                </p>
                <div class="mt-4 text-blue-600 font-semibold">Mulai Rp130.000</div>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-xl border-t-8 border-pink-500 transition-all duration-300 hover:shadow-2xl hover:translate-y-[-5px]">
                <div class="text-5xl mb-4 bg-pink-100 p-3 rounded-xl inline-block">💆‍♀️</div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Baby Massage & Stimulasi</h3>
                <p class="text-gray-600 leading-relaxed">
                    Pijat dengan teknik lembut oleh terapis bersertifikasi untuk relaksasi, kualitas tidur, dan peningkatan bonding.
                </p>
                 <div class="mt-4 text-pink-600 font-semibold">Mulai Rp65.000</div>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-xl border-t-8 border-purple-500 transition-all duration-300 hover:shadow-2xl hover:translate-y-[-5px]">
                <div class="text-5xl mb-4 bg-purple-100 p-3 rounded-xl inline-block">🩺</div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Paket Terapeutik & Bapil</h3>
                <p class="text-gray-600 leading-relaxed">
                    Perawatan khusus (Pediatric Massage, Nebulizer, Infrared) untuk membantu meringankan gejala batuk dan pilek.
                </p>
                 <div class="mt-4 text-purple-600 font-semibold">Mulai Rp130.000</div>
            </div>
        </div>
    </section>
    
    {{-- SECTION: KENAPA MEMILIH KAMI --}}
    <section class="mt-16 bg-gradient-to-r from-blue-50 via-white to-purple-50 p-12 rounded-3xl shadow-inner">
        <h2 class="text-3xl font-extrabold text-center text-gray-800 mb-10">Kenapa Memilih Baby Spa Clinic?</h2>
        
        <div class="grid md:grid-cols-3 gap-10">
            <div class="text-center">
                <div class="text-5xl mb-3 text-blue-600">✅</div>
                <h4 class="font-bold text-xl text-gray-900 mb-2">Terapis Bersertifikasi</h4>
                <p class="text-gray-600 text-sm">Semua sesi ditangani oleh tenaga kesehatan profesional bersertifikasi.</p>
            </div>
            <div class="text-center">
                <div class="text-5xl mb-3 text-pink-600">💖</div>
                <h4 class="font-bold text-xl text-gray-900 mb-2">Fasilitas Higienis</h4>
                <p class="text-gray-600 text-sm">Kebersihan dan sterilisasi fasilitas adalah prioritas utama kami.</p>
            </div>
            <div class="text-center">
                <div class="text-5xl mb-3 text-purple-600">🌟</div>
                <h4 class="font-bold text-xl text-gray-900 mb-2">Jadwal Fleksibel</h4>
                <p class="text-gray-600 text-sm">Sistem booking online 24/7 dengan konfirmasi cepat dari Admin kami.</p>
            </div>
        </div>
    </section>

</div>
@endsection