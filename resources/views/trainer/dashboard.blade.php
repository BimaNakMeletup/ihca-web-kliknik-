@extends('layouts.app')

@section('title', 'Dashboard Trainer')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-4xl font-extrabold text-gray-900 mb-2">Selamat Datang, Trainer! 👩‍⚕️</h1>
    <p class="text-lg text-gray-600 mb-8">Ini adalah daftar tugas Anda untuk hari ini, {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}.</p>

    {{-- Kartu Ringkasan Tugas Hari Ini --}}
    @php
        $tasksTodayCount = $todaySessions->count();
        $totalEarningsEstimate = $todaySessions->sum('price_paid'); // Estimasi hanya untuk sesi hari ini
    @endphp
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        {{-- Total Sesi Hari Ini --}}
        <div class="bg-white p-6 rounded-xl shadow-xl border-t-4 border-orange-500">
            <div class="text-sm font-medium text-orange-600">Total Tugas Hari Ini</div>
            <p class="text-4xl font-extrabold mt-1">{{ $tasksTodayCount }}</p>
            <p class="text-gray-500 text-sm mt-1">Sesi yang perlu dilaksanakan hari ini</p>
        </div>
        
        {{-- Estimasi Pendapatan --}}
        <div class="bg-white p-6 rounded-xl shadow-xl border-t-4 border-green-500">
            <div class="text-sm font-medium text-green-600">Estimasi Pendapatan Sesi</div>
            <p class="text-3xl font-extrabold mt-1">Rp{{ number_format($totalEarningsEstimate, 0, ',', '.') }}</p>
            <p class="text-gray-500 text-sm mt-1">Estimasi jika semua sesi hari ini diselesaikan</p>
        </div>

        {{-- Status Keuangan --}}
        <div class="bg-white p-6 rounded-xl shadow-xl border-t-4 border-purple-500">
            <div class="text-sm font-medium text-purple-600">Status Keuangan</div>
            <p class="text-lg font-bold mt-2">Menunggu Audit Admin</p>
            <p class="text-gray-500 text-sm mt-1">Sesi yang ditandai selesai akan masuk audit.</p>
        </div>
    </div>


    {{-- ============================================= --}}
    {{-- TABEL 1: JADWAL HARI INI --}}
    {{-- ============================================= --}}
    <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
        <span class="text-3xl mr-2">🎯</span> Tugas Prioritas Hari Ini
    </h2>

    @if ($todaySessions->isEmpty())
        <div class="text-center py-8 bg-white rounded-xl shadow-lg border mb-8">
            <h3 class="text-xl font-semibold text-gray-700">Waktunya Santai!</h3>
            <p class="text-gray-500 mt-2">Tidak ada sesi yang ditugaskan kepada Anda hari ini.</p>
        </div>
    @else
        <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg mb-8">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-orange-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Waktu Sesi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Layanan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Harga Sesi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach ($todaySessions as $session)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-orange-600">
                            {{ \Carbon\Carbon::parse($session->schedule->start_time)->format('H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">{{ $session->user->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $session->subService->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-red-600">
                            Rp{{ number_format($session->price_paid, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <form action="{{ route('trainer.sessions.complete', $session) }}" method="POST" onsubmit="return confirm('Yakin sesi ini sudah selesai dilaksanakan? Status akan berubah ke Audit.');">
                                @csrf
                                <button type="submit" class="bg-indigo-600 text-white px-3 py-1 rounded-lg text-xs hover:bg-indigo-700 shadow-md">
                                    Tandai Selesai
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
    
    
    {{-- ============================================= --}}
    {{-- TABEL 2: JADWAL YANG AKAN DATANG --}}
    {{-- ============================================= --}}
    <h2 class="text-2xl font-bold text-gray-800 mb-4 mt-8 flex items-center">
        <span class="text-3xl mr-2">📅</span> Tugas Akan Datang (Total {{ $futureSessions->count() }})
    </h2>

    @if ($futureSessions->isEmpty())
        <div class="text-center py-8 bg-white rounded-xl shadow-lg border">
            <p class="text-gray-500">Tidak ada tugas yang dijadwalkan setelah hari ini.</p>
        </div>
    @else
        <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Waktu Sesi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Layanan</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach ($futureSessions as $session)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold">
                            {{ \Carbon\Carbon::parse($session->booking_date)->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-700">
                            {{ \Carbon\Carbon::parse($session->schedule->start_time)->format('H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $session->user->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $session->subService->name }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection