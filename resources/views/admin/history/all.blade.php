@extends('layouts.app')

@section('title', 'Admin - Semua Riwayat Booking')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">🗄️ Riwayat Semua Booking</h1>
    <p class="mb-8 text-gray-600">Daftar semua janji temu dengan semua status. Admin memiliki akses CRUD penuh untuk koreksi data.</p>

    @if ($allBookings->isEmpty())
        <div class="text-center py-12 bg-white rounded-xl shadow-lg border-t-4 border-gray-400">
            <h3 class="text-xl font-semibold text-gray-700">Database Booking Kosong</h3>
        </div>
    @else
        <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Tanggal Dibuat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Layanan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Jadwal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Trainer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Opsi CRUD</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach ($allBookings as $booking)
                    <tr class="hover:bg-gray-50 transition-all duration-200">
                        {{-- Tanggal Dibuat --}}
                        <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500">
                            {{ $booking->created_at ? $booking->created_at->format('d M y H:i') : 'N/A' }}
                        </td>
                        {{-- User & Layanan (Menggunakan Null Coalescing pada relasi jika memungkinkan) --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">{{ $booking->user->name ?? 'User Hilang' }}</td>
                        <td class="px-6 py-4 text-sm">{{ $booking->subService->name ?? 'Layanan Hilang' }}</td>
                        
                        {{-- Harga --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-red-600">
                            Rp{{ number_format($booking->price_paid ?? 0, 0, ',', '.') }}
                        </td>
                        
                        {{-- JADWAL (MEMERLUKAN CHECK NULL) --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @if ($booking->schedule)
                                <div class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</div>
                                <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($booking->schedule->start_time)->format('H:i') }} WIB</div>
                            @else
                                <div class="text-sm font-semibold text-red-500">Jadwal Dihapus</div>
                            @endif
                        </td>
                        
                        {{-- KOLOM STATUS (tetap sama) --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $status = $booking->status;
                                $statusClass = [
                                    'paid' => 'bg-green-300 text-green-900',
                                    'confirmed' => 'bg-green-100 text-green-800', 
                                    'completed' => 'bg-blue-100 text-blue-800', 
                                    'cancelled' => 'bg-red-100 text-red-800',
                                    'rejected' => 'bg-red-50 text-red-600',
                                    'pending_payment' => 'bg-orange-100 text-orange-800',
                                    'requested' => 'bg-yellow-100 text-yellow-800',
                                ][$status] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }}">
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </span>
                        </td>
                        
                        {{-- TRAINER (MEMERLUKAN CHECK NULL) --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            {{ $booking->schedule->trainer->name ?? 'N/A' }}
                        </td>

                        {{-- KOLOM OPSI CRUD (PERLU PROTEKSI UNTUK MODAL) --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm flex space-x-3">
                            @php
                                // Lindungi dari error NULL saat mempassing ke fungsi JS
                                $schedule = $booking->schedule;
                                $startTime = $schedule ? \Carbon\Carbon::parse($schedule->start_time)->format('H:i') : '00:00';
                                $trainerId = $schedule ? $schedule->trainer_id : 0;
                                $userName = $booking->user->name ?? 'N/A';
                            @endphp

                            <button type="button" 
                                class="text-blue-600 hover:text-blue-800 font-medium text-xs"
                                onclick="openEditModal('{{ 
                                    route('admin.bookings.update', $booking) 
                                }}', 
                                '{{ $booking->booking_date }}', 
                                '{{ $startTime }}',
                                '{{ $trainerId }}',
                                '{{ $userName }}',
                                '{{ $booking->sub_service_id }}',
                                '{{ $booking->status }}')">
                                Edit
                            </button>
                            
                            {{-- Tombol Delete --}}
                            <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus booking ini secara permanen?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection