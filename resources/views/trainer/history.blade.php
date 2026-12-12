@extends('layouts.app')

@section('title', 'Riwayat Pelayanan')

@section('content')
@php
    $statusMeta = [
        'pending_payment' => ['label' => 'Menunggu Pembayaran Pasien', 'class' => 'bg-orange-50 text-orange-800 border-orange-200'],
        'paid' => ['label' => 'Sudah Dibayar (Verifikasi Admin)', 'class' => 'bg-sky-50 text-sky-800 border-sky-200'],
        'completed' => ['label' => 'Selesai & Terverifikasi', 'class' => 'bg-accent-soft text-accent border-accent/30'],
        'cancelled' => ['label' => 'Dibatalkan Pasien', 'class' => 'bg-gray-100 text-muted border-line'],
        'rejected' => ['label' => 'Ditolak Admin', 'class' => 'bg-red-50 text-red-800 border-red-200'],
    ];
@endphp

<div class="space-y-6">
    <div>
        <h1 class="font-display text-2xl sm:text-3xl font-semibold text-ink">Riwayat Pelayanan</h1>
        <p class="text-sm text-muted mt-1">
            Catatan sesi perawatan yang telah Anda selesaikan maupun yang dibatalkan.
        </p>
    </div>

    @if($historySessions->isEmpty())
        <div class="bg-surface border border-line rounded-[10px] p-10 text-center space-y-1.5">
            <h2 class="text-base font-semibold text-ink">Belum ada riwayat pelayanan</h2>
            <p class="text-sm text-muted">
                Sesi yang telah Anda tandai selesai pada halaman Tugas Hari Ini akan tercatat di sini.
            </p>
        </div>
    @else
        <div class="bg-surface border border-line rounded-[10px] overflow-x-auto">
            <table class="min-w-full divide-y divide-line text-sm">
                <thead class="bg-subtle/60 text-left text-xs font-medium text-muted">
                    <tr>
                        <th class="px-5 py-3.5">Tanggal & Jam</th>
                        <th class="px-5 py-3.5">Pasien</th>
                        <th class="px-5 py-3.5">Layanan</th>
                        <th class="px-5 py-3.5">Tarif Sesi</th>
                        <th class="px-5 py-3.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach($historySessions as $session)
                        @php
                            $meta = $statusMeta[$session->status] ?? ['label' => ucfirst($session->status), 'class' => 'bg-subtle text-muted border-line'];
                        @endphp
                        <tr>
                            <td class="px-5 py-4 whitespace-nowrap tabular-nums">
                                <div class="font-medium text-ink">{{ \Carbon\Carbon::parse($session->booking_date)->translatedFormat('d M Y') }}</div>
                                @if($session->schedule)
                                    <div class="text-xs text-muted">{{ \Carbon\Carbon::parse($session->schedule->start_time)->format('H:i') }} WIB</div>
                                @endif
                            </td>
                            <td class="px-5 py-4 font-medium text-ink">{{ $session->user->name ?? '-' }}</td>
                            <td class="px-5 py-4 text-muted">{{ $session->subService->name ?? '-' }}</td>
                            <td class="px-5 py-4 whitespace-nowrap font-semibold text-ink tabular-nums">
                                Rp{{ number_format($session->price_paid ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium border {{ $meta['class'] }}">
                                    {{ $meta['label'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
