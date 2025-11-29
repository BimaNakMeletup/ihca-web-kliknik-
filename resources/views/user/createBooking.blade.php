@extends('layouts.app')

@section('title', 'Buat Janji Temu Baru')

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- Flash Messages sudah dihandle di layout app.blade.php --}}

    <h1 class="text-3xl font-bold text-gray-800 mb-6">⭐ Buat Janji Temu Baru</h1>
    
    {{-- =============================================== --}}
    {{-- STEP 1: PILIH LAYANAN DAN TANGGAL --}}
    {{-- =============================================== --}}
    <div class="bg-white p-8 rounded-xl shadow-lg border border-blue-200 mb-10">
        <h2 class="text-2xl font-semibold mb-4 text-blue-700">1️⃣ Pilih Layanan & Tanggal</h2>
        
        <form action="{{ route('user.booking.find_sessions') }}" method="POST">
            @csrf 

            {{-- Looping Layanan Utama dan Sub-Layanan --}}
            @foreach ($services as $service)
                <h3 class="font-bold text-gray-800 mt-4">{{ $service->name }}</h3>
                <div class="mb-4 space-y-2 border p-3 rounded-lg bg-gray-50">
                    @foreach ($service->subServices as $subService)
                        <label class="flex items-center space-x-2 cursor-pointer p-1 hover:bg-white rounded-md transition-colors">
                            <input type="radio" 
                                   name="sub_service_id" 
                                   value="{{ $subService->id }}" 
                                   required 
                                   class="form-radio text-blue-600"
                                   {{-- Memastikan pilihan tetap tercentang setelah submit --}}
                                   @if(isset($selectedSubServiceId) && $selectedSubServiceId == $subService->id) checked @endif>
                            <span>
                                <span class="font-medium">{{ $subService->name }}</span>
                                @if($subService->age_range) ({{ $subService->age_range }}) @endif
                                @if($subService->package_duration) (Paket {{ $subService->package_duration }}) @endif
                                - <span class="font-semibold text-red-600">Rp{{ number_format($subService->price, 0, ',', '.') }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            @endforeach

            {{-- PILIH TANGGAL --}}
            <div class="mb-6 mt-6">
                <label for="booking_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Booking</label>
                <input type="date" 
                       name="booking_date" 
                       required 
                       min="{{ date('Y-m-d') }}" 
                       value="{{ $selectedDate ?? date('Y-m-d') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="flex justify-end">
                <button type="submit" 
                        class="bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-150 shadow-md">
                    Cari Sesi Tersedia ➡️
                </button>
            </div>
        </form>
    </div>

    {{-- =============================================== --}}
    {{-- STEP 2: TAMPILAN SESI WAKTU (Hanya Tampil Setelah Mencari) --}}
    {{-- =============================================== --}}
    @if(isset($availableSessions) && $availableSessions)
        <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-200">
            <h2 class="text-2xl font-semibold mb-6 text-blue-700">2️⃣ Pilih Sesi Waktu</h2>
            
            @if ($availableSessions->isEmpty())
                <p class="text-red-500 font-semibold text-center">❌ Tidak ada sesi yang tersedia pada tanggal {{ date('d M Y', strtotime($selectedDate)) }}.</p>
            @else
                <p class="text-gray-600 mb-4">Pilih salah satu slot waktu yang tersedia pada tanggal **{{ date('d M Y', strtotime($selectedDate)) }}**:</p>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach ($availableSessions as $session)
                        <form action="{{ route('user.booking.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="schedule_id" value="{{ $session->id }}">
                            <input type="hidden" name="sub_service_id" value="{{ $selectedSubServiceId }}">
                            
                            <button type="submit" 
                                    class="w-full p-4 bg-blue-100 text-blue-800 rounded-lg border-2 border-blue-500 hover:bg-blue-500 hover:text-white transition shadow-sm">
                                <div class="font-bold text-lg">{{ \Carbon\Carbon::parse($session->start_time)->format('H:i') }} WIB</div>
                                <div class="text-xs mt-1">
                                    {{ $session->sisa_kapasitas }} slot tersisa
                                </div>
                                <div class="text-xs mt-1 text-gray-600">
                                    Trainer: {{ $session->trainer->name ?? 'TBD' }}
                                </div>
                            </button>
                        </form>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

</div>
@endsection