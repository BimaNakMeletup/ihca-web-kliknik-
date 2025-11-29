<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Baby Spa Clinic</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        
        /* Custom Scrollbar */
        .sidebar-scroll::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar-scroll::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 10px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }
        
        /* Smooth Animations */
        .nav-link {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .nav-link:hover {
            transform: translateX(4px);
        }
        
        /* Gradient Background */
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .gradient-blue {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        /* Active Nav Link */
        .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            border-left: 4px solid #4facfe;
        }
        
        /* Floating Animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
        
        /* Pulse Animation for notifications */
        @keyframes pulse-soft {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }
        
        .pulse-soft {
            animation: pulse-soft 2s ease-in-out infinite;
        }
    </style>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#667eea',
                        secondary: '#764ba2',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-br from-gray-50 via-blue-50 to-purple-50 min-h-screen flex">
    
    @auth
        @php
            // Menentukan nama role saat ini
            $roleName = Auth::user()->role->role_name ?? 'user';

            // Menentukan route dashboard berdasarkan role
            if ($roleName === 'admin') {
                $dashboardUrl = route('admin.dashboard');
            } elseif ($roleName === 'trainer') {
                $dashboardUrl = route('trainer.dashboard');
            } else {
                // Default untuk user biasa atau jika role tidak terdefinisi
                $dashboardUrl = route('user.dashboard'); 
            }
        @endphp
        
        <aside class="w-72 bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900 text-white shadow-2xl flex flex-col h-screen sticky top-0 sidebar-scroll z-50">
            
            <div class="p-6 gradient-bg relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-5 rounded-full -mr-16 -mt-16"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-white opacity-5 rounded-full -ml-12 -mb-12"></div>
                
                {{-- Menggunakan $dashboardUrl yang dinamis --}}
                <a href="{{ $dashboardUrl }}" class="text-2xl font-bold hover:text-blue-200 transition flex items-center gap-3 mb-5 relative z-10">
                    <div class="bg-white p-2 rounded-xl shadow-lg float-animation">
                        <span class="text-3xl">🍼</span>
                    </div>
                    <div>
                        <div class="text-white">Baby Spa</div>
                        <div class="text-blue-200 text-sm font-normal">Clinic</div>
                    </div>
                </a>
                
                <div class="mt-4 bg-white bg-opacity-10 backdrop-blur-sm rounded-xl p-4 border border-white border-opacity-20 relative z-10">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-lg">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="flex-1">
                            <div class="text-xs text-blue-200 mb-1">Selamat Datang</div>
                            <div class="font-semibold text-white truncate">{{ Auth::user()->name }}</div>
                            <div class="inline-block mt-1">
                                <span class="text-xs px-2 py-0.5 bg-gradient-to-r from-yellow-400 to-orange-500 text-white rounded-full font-medium">
                                    {{ strtoupper($roleName) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <nav class="flex-grow p-4 space-y-1 overflow-y-auto">
                
                {{-- Menggunakan $dashboardUrl yang dinamis --}}
                <a href="{{ $dashboardUrl }}" class="nav-link flex items-center gap-3 p-3 rounded-xl text-white hover:bg-white hover:bg-opacity-10 group">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                        <span class="text-lg">🏠</span>
                    </div>
                    <span class="font-medium">Dashboard</span>
                </a>
                
                @if($roleName === 'admin')
    <div class="pt-6 pb-2">
        <div class="flex items-center gap-2 px-3 mb-2">
            <div class="h-px bg-gradient-to-r from-transparent via-yellow-500 to-transparent flex-1"></div>
            <span class="text-xs font-bold text-yellow-400 tracking-wider">ADMIN PANEL</span>
            <div class="h-px bg-gradient-to-r from-transparent via-yellow-500 to-transparent flex-1"></div>
        </div>
    </div>
    
    
    {{-- MENU RIWAYAT TRANSAKSI KOMPREHENSIF --}}
    <a href="{{ route('admin.history.all') }}" class="nav-link flex items-center gap-3 p-3 rounded-xl text-white hover:bg-white hover:bg-opacity-10 group">
        <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
            <span class="text-lg">📜</span>
        </div>
        <span class="font-medium">Riwayat Semua Transaksi</span>
    </a>
                
                @elseif($roleName === 'trainer')
                    <div class="pt-6 pb-2">
                        <div class="flex items-center gap-2 px-3 mb-2">
                            <div class="h-px bg-gradient-to-r from-transparent via-green-500 to-transparent flex-1"></div>
                            <span class="text-xs font-bold text-green-400 tracking-wider">AREA TRAINER</span>
                            <div class="h-px bg-gradient-to-r from-transparent via-green-500 to-transparent flex-1"></div>
                        </div>
                    </div>
                    
                    <a href="{{ route('trainer.schedule') }}" class="nav-link flex items-center gap-3 p-3 rounded-xl text-white hover:bg-white hover:bg-opacity-10 group">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                            <span class="text-lg">📅</span>
                        </div>
                        <span class="font-medium">Jadwal Tugas Saya</span>
                    </a>
                    
                    <a href="{{ route('trainer.sessions') }}" class="nav-link flex items-center gap-3 p-3 rounded-xl text-white hover:bg-white hover:bg-opacity-10 group">
                        <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                            <span class="text-lg">📝</span>
                        </div>
                        <span class="font-medium">Daftar Sesi Hari Ini</span>
                    </a>
                    
                    <a href="{{ route('trainer.history') }}" class="nav-link flex items-center gap-3 p-3 rounded-xl text-white hover:bg-white hover:bg-opacity-10 group">
                        <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                            <span class="text-lg">📚</span>
                        </div>
                        <span class="font-medium">Riwayat Pelayanan</span>
                    </a>

                @elseif($roleName === 'user')
                    <div class="pt-6 pb-2">
                        <div class="flex items-center gap-2 px-3 mb-2">
                            <div class="h-px bg-gradient-to-r from-transparent via-pink-500 to-transparent flex-1"></div>
                            <span class="text-xs font-bold text-pink-400 tracking-wider">AREA PELANGGAN</span>
                            <div class="h-px bg-gradient-to-r from-transparent via-pink-500 to-transparent flex-1"></div>
                        </div>
                    </div>
                    
                    <a href="{{ route('user.booking.create') }}" class="nav-link flex items-center gap-3 p-3 rounded-xl bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 shadow-lg group mb-2">
                        <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                            <span class="text-lg">⭐</span>
                        </div>
                        <span class="font-semibold">Buat Janji Temu</span>
                    </a>
                    
                    {{-- PERBAIKAN DI SINI: Mengubah route ke user.booking.index --}}
                    <a href="{{ route('user.booking.index') }}" class="nav-link flex items-center gap-3 p-3 rounded-xl text-white hover:bg-white hover:bg-opacity-10 group">
                        <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                            <span class="text-lg">🗓️</span>
                        </div>
                        <span class="font-medium">Janji Temu Saya</span>
                    </a>
                    
                @endif
                
                <div class="pt-6 pb-2">
                    <div class="flex items-center gap-2 px-3 mb-2">
                        <div class="h-px bg-gradient-to-r from-transparent via-gray-600 to-transparent flex-1"></div>
                        <span class="text-xs font-bold text-gray-400 tracking-wider">PENGATURAN</span>
                        <div class="h-px bg-gradient-to-r from-transparent via-gray-600 to-transparent flex-1"></div>
                    </div>
                </div>
                
                <a href="{{ route('profile.edit') }}" class="nav-link flex items-center gap-3 p-3 rounded-xl text-white hover:bg-white hover:bg-opacity-10 group">
                    <div class="w-10 h-10 bg-gradient-to-br from-gray-600 to-gray-700 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                        <span class="text-lg">⚙️</span>
                    </div>
                    <span class="font-medium">Pengaturan Profil</span>
                </a>
            </nav>

            <div class="p-4 border-t border-gray-700">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    
                    <button type="submit" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 px-5 py-3 rounded-xl font-semibold transition-all shadow-lg hover:shadow-xl transform hover:scale-105">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>
    @endauth

    <div class="flex flex-col flex-grow">
        
        @guest
            <header class="bg-white shadow-lg sticky top-0 z-50 border-b border-gray-200">
                <div class="container mx-auto px-6 py-4">
                    <div class="flex justify-between items-center">
                        {{-- FIX ERROR: Mengarahkan langsung ke root URL karena 'home' tidak terdefinisi --}}
                        <a href="/" class="text-2xl font-bold flex items-center gap-3 group">
                            <div class="bg-gradient-to-br from-blue-500 to-purple-600 p-2 rounded-xl shadow-lg group-hover:scale-110 transition-transform">
                                <span class="text-2xl">🍼</span>
                            </div>
                            <div>
                                <div class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Baby Spa</div>
                                <div class="text-xs text-gray-500 font-normal">Premium Clinic</div>
                            </div>
                        </a>
                        
                        <div class="flex gap-3 items-center">
                            <a href="{{ route('login') }}" class="bg-white border-2 border-blue-600 text-blue-600 px-6 py-2.5 rounded-xl hover:bg-blue-50 font-semibold transition-all shadow-sm hover:shadow-md">
                                Login
                            </a>
                            <a href="{{ route('register') }}" class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-6 py-2.5 rounded-xl font-semibold transition-all shadow-md hover:shadow-lg">
                                Daftar Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </header>
        @endguest

        <div class="mx-auto px-6 w-full max-w-7xl">
            @if(session('success'))
                <div class="mt-6 bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 rounded-xl shadow-lg overflow-hidden">
                    <div class="p-4 flex items-center gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center shadow-md pulse-soft">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-green-900">Berhasil!</p>
                            <p class="text-sm text-green-700">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mt-6 bg-gradient-to-r from-red-50 to-rose-50 border-l-4 border-red-500 rounded-xl shadow-lg overflow-hidden">
                    <div class="p-4 flex items-center gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-red-500 rounded-full flex items-center justify-center shadow-md">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </div>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-red-900">Terjadi Kesalahan</p>
                            <p class="text-sm text-red-700">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="mt-6 bg-gradient-to-r from-orange-50 to-red-50 border-l-4 border-orange-500 rounded-xl shadow-lg overflow-hidden">
                    <div class="p-4">
                        <div class="flex items-center gap-4 mb-3">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center shadow-md">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-orange-900">Perhatian!</p>
                                <p class="text-sm text-orange-700">Terdapat beberapa kesalahan yang perlu diperbaiki:</p>
                            </div>
                        </div>
                        <ul class="list-disc list-inside ml-16 space-y-1">
                            @foreach($errors->all() as $error)
                                <li class="text-sm text-orange-700">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>

        <main class="mx-auto px-6 py-8 flex-grow w-full max-w-7xl">
            @yield('content')
        </main>

        <footer class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-white mt-auto w-full relative overflow-hidden">
            <div class="absolute top-0 left-0 w-64 h-64 bg-blue-500 opacity-5 rounded-full -ml-32 -mt-32"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-500 opacity-5 rounded-full -mr-48 -mb-48"></div>
            
            <div class="mx-auto px-6 py-12 max-w-7xl relative z-10">
                <div class="grid md:grid-cols-4 gap-8">
                    <div class="md:col-span-2">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="bg-gradient-to-br from-blue-500 to-purple-600 p-2 rounded-xl shadow-lg">
                                <span class="text-2xl">🍼</span>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold">Baby Spa Clinic</h3>
                                <p class="text-sm text-gray-400">Premium Baby Care</p>
                            </div>
                        </div>
                        <p class="text-gray-400 text-sm leading-relaxed mb-4">
                            Pusat perawatan terbaik untuk buah hati Anda dengan tenaga profesional dan fasilitas modern yang aman dan nyaman.
                        </p>
                        <div class="flex gap-3">
                            <a href="#" class="w-10 h-10 bg-white bg-opacity-10 hover:bg-opacity-20 rounded-lg flex items-center justify-center transition-all hover:scale-110">
                                <span>📘</span>
                            </a>
                            <a href="#" class="w-10 h-10 bg-white bg-opacity-10 hover:bg-opacity-20 rounded-lg flex items-center justify-center transition-all hover:scale-110">
                                <span>📷</span>
                            </a>
                            <a href="#" class="w-10 h-10 bg-white bg-opacity-10 hover:bg-opacity-20 rounded-lg flex items-center justify-center transition-all hover:scale-110">
                                <span>🐦</span>
                            </a>
                        </div>
                    </div>
                    
                    <div>
                        <h4 class="font-bold mb-4 text-lg">Menu Cepat</h4>
                        <ul class="space-y-2">
                            <li><a href="#" class="text-gray-400 hover:text-white transition text-sm flex items-center gap-2">
                                <span class="text-blue-400">→</span> Tentang Kami
                            </a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition text-sm flex items-center gap-2">
                                <span class="text-blue-400">→</span> Layanan
                            </a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition text-sm flex items-center gap-2">
                                <span class="text-blue-400">→</span> Testimoni
                            </a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition text-sm flex items-center gap-2">
                                <span class="text-blue-400">→</span> FAQ
                            </a></li>
                        </ul>
                    </div>
                    
                    <div>
                        <h4 class="font-bold mb-4 text-lg">Hubungi Kami</h4>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-3 text-sm">
                                <div class="w-8 h-8 bg-blue-500 bg-opacity-20 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <span>📞</span>
                                </div>
                                <div>
                                    <p class="text-gray-400">Telepon</p>
                                    <p class="text-white font-medium">0812-3456-7890</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3 text-sm">
                                <div class="w-8 h-8 bg-purple-500 bg-opacity-20 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <span>📧</span>
                                </div>
                                <div>
                                    <p class="text-gray-400">Email</p>
                                    <p class="text-white font-medium">info@babyspaclinic.com</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3 text-sm">
                                <div class="w-8 h-8 bg-green-500 bg-opacity-20 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <span>📍</span>
                                </div>
                                <div>
                                    <p class="text-gray-400">Alamat</p>
                                    <p class="text-white font-medium">Jl. Contoh No. 123, Jakarta</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="border-t border-gray-700 mt-8 pt-6 text-center">
                    <p class="text-gray-400 text-sm">
                        &copy; 2024 <span class="text-white font-semibold">Baby Spa Clinic</span>. All rights reserved. Made with 💙
                    </p>
                </div>
            </div>
        </footer>
        
    </div>

    @stack('scripts')
</body>
</html>