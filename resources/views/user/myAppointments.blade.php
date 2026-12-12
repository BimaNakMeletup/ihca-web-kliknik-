@extends('layouts.app')

@section('title', 'Janji Temu Saya')

@section('content')
@php
    $statusMeta = [
        'requested' => ['label' => 'Menunggu Konfirmasi', 'class' => 'bg-amber-50 text-amber-800 border-amber-200'],
        'confirmed' => ['label' => 'Terkonfirmasi', 'class' => 'bg-accent-soft text-accent border-accent/30'],
        'pending_payment' => ['label' => 'Menunggu Pembayaran', 'class' => 'bg-orange-50 text-orange-800 border-orange-200'],
        'paid' => ['label' => 'Menunggu Verifikasi Lunas', 'class' => 'bg-sky-50 text-sky-800 border-sky-200'],
        'completed' => ['label' => 'Selesai', 'class' => 'bg-subtle text-ink border-line'],
        'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-gray-100 text-muted border-line'],
        'rejected' => ['label' => 'Ditolak Klinik', 'class' => 'bg-red-50 text-red-800 border-red-200'],
    ];
@endphp

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl sm:text-3xl font-semibold text-ink">Janji Temu Saya</h1>
            <p class="text-sm text-muted mt-1">
                Daftar seluruh jadwal perawatan, status konfirmasi terapis, dan tagihan pasca-sesi.
            </p>
        </div>
        <a href="{{ route('user.booking.create') }}"
           class="inline-flex items-center justify-center bg-accent hover:bg-accent-hover text-white font-semibold px-4 py-2.5 rounded-lg text-sm transition-colors shrink-0">
            Buat Janji Temu Baru
        </a>
    </div>

    @if ($myBookings->isEmpty())
        <div class="bg-surface border border-line rounded-[10px] p-10 text-center space-y-3">
            <h2 class="text-base font-semibold text-ink">Belum ada riwayat janji temu</h2>
            <p class="text-sm text-muted max-w-md mx-auto">
                Anda belum memiliki jadwal perawatan aktif maupun riwayat kunjungan. Pilih layanan dan jam sesi untuk menjadwalkan kunjungan pertama Anda.
            </p>
            <div class="pt-2">
                <a href="{{ route('user.booking.create') }}"
                   class="inline-block bg-accent hover:bg-accent-hover text-white font-semibold px-5 py-2.5 rounded-lg text-sm transition-colors">
                    Pilih Layanan & Jadwal
                </a>
            </div>
        </div>
    @else
        <div class="bg-surface border border-line rounded-[10px] overflow-x-auto">
            <table class="min-w-full divide-y divide-line text-sm">
                <thead class="bg-subtle/60 text-left text-xs font-medium text-muted">
                    <tr>
                        <th class="px-5 py-3.5">Layanan</th>
                        <th class="px-5 py-3.5">Tanggal & Sesi</th>
                        <th class="px-5 py-3.5">Terapis</th>
                        <th class="px-5 py-3.5">Biaya</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($myBookings as $booking)
                        @php
                            $meta = $statusMeta[$booking->status] ?? ['label' => ucfirst($booking->status), 'class' => 'bg-subtle text-muted border-line'];
                        @endphp
                        <tr class="hover:bg-canvas/60 transition-colors">
                            <td class="px-5 py-4">
                                <div class="font-medium text-ink">{{ $booking->subService->name ?? 'Layanan tidak tersedia' }}</div>
                                @if($booking->subService?->service)
                                    <div class="text-xs text-muted mt-0.5">{{ $booking->subService->service->name }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap tabular-nums">
                                <div class="font-medium text-ink">{{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d M Y') }}</div>
                                @if($booking->schedule)
                                    <div class="text-xs text-muted">{{ \Carbon\Carbon::parse($booking->schedule->start_time)->format('H:i') }} WIB</div>
                                @endif
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-muted">
                                @if($booking->status === 'requested')
                                    Menunggu penugasan
                                @else
                                    {{ $booking->schedule->trainer->name ?? '-' }}
                                @endif
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap font-semibold text-ink tabular-nums">
                                Rp{{ number_format($booking->price_paid ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium border {{ $meta['class'] }}">
                                    {{ $meta['label'] }}
                                </span>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-right">
                                @if ($booking->status === 'pending_payment')
                                    <form action="{{ route('user.pay', $booking) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="bg-accent hover:bg-accent-hover text-white text-xs font-semibold px-3.5 py-1.5 rounded-lg transition-colors">
                                            Bayar Sekarang
                                        </button>
                                    </form>
                                @elseif (in_array($booking->status, ['requested', 'confirmed'], true))
                                    <form action="{{ route('user.cancel', $booking) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Batalkan janji temu tanggal {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d M Y') }}?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="text-xs font-medium text-red-700 hover:bg-red-50 border border-red-200 px-3 py-1.5 rounded-lg transition-colors">
                                            Batalkan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-muted">—</span>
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
