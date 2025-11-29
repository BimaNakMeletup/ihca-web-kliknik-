@extends('layouts.app')

@section('title', 'Janji Temu Saya')

@section('content')
<div class="max-w-6xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">🗓️ Janji Temu Saya</h1>

    {{-- ... (Flash messages tetap sama) ... --}}
    
    @if ($myBookings->isEmpty())
        {{-- ... (Pesan Kosong tetap sama) ... --}}
    @else
        <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Layanan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal & Waktu</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trainer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status & Aksi</th> {{-- PERUBAHAN HEADER --}}
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($myBookings as $booking)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $booking->subService->name }}
                            <div class="text-xs font-normal text-red-600 mt-1">Rp{{ number_format($booking->price_paid, 0, ',', '.') }}</div> {{-- Tampilkan harga per unit --}}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }} 
                            <span class="font-bold">({{ \Carbon\Carbon::parse($booking->schedule->start_time)->format('H:i') }})</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $booking->schedule->trainer->name ?? 'Belum Ditugaskan' }}
                        </td>
                        
                        {{-- KOLOM STATUS DAN AKSI --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @php
                                $status = $booking->status;
                                $statusClass = [
                                    'requested' => 'bg-yellow-100 text-yellow-800',
                                    'pending_payment' => 'bg-orange-100 text-orange-800',
                                    'confirmed' => 'bg-green-100 text-green-800',
                                    'rejected' => 'bg-red-100 text-red-800',
                                ][$status] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            
                            <div class="mb-2">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                </span>
                            </div>

                            @if ($status === 'pending_payment')
                                <form action="{{ route('user.pay', $booking) }}" method="POST">
                                    @csrf 
                                    <button type="submit" class="text-xs bg-green-600 text-white px-3 py-1 rounded-lg hover:bg-green-700 transition shadow-sm">
                                        Bayar Sekarang
                                    </button>
                                </form>
                            @elseif ($status === 'requested' || $status === 'confirmed')
                                {{-- Tombol Batal hanya untuk status aktif --}}
                                <form action="{{ route('user.cancel', $booking) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan booking ini?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs bg-red-500 text-white px-3 py-1 rounded-lg hover:bg-red-600 transition shadow-sm">
                                        Batalkan
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection