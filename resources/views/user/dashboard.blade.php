@extends('layouts.app')

@section('title', 'Ringkasan & Tarif')

@section('content')
@php
    $unpaidBookings = $activeBookings->where('status', 'pending_payment');
    $nonEmptyServices = $services->filter(fn ($s) => $s->subServices->isNotEmpty())->values();
    $statusLabels = [
        'requested' => ['label' => 'Menunggu Konfirmasi', 'class' => 'bg-amber-50 text-amber-800 border-amber-200'],
        'confirmed' => ['label' => 'Terkonfirmasi', 'class' => 'bg-accent-soft text-accent border-accent/30'],
        'pending_payment' => ['label' => 'Menunggu Pembayaran', 'class' => 'bg-orange-50 text-orange-800 border-orange-200'],
        'paid' => ['label' => 'Menunggu Verifikasi Klinik', 'class' => 'bg-sky-50 text-sky-800 border-sky-200'],
    ];
@endphp

<div class="space-y-8">

    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-line pb-5">
        <div>
            <h1 class="font-display text-2xl font-bold text-ink">
                Selamat datang, {{ Auth::user()->name }}
            </h1>
            <p class="text-sm text-muted mt-1">
                Pantau status kunjungan aktif atau pilih layanan untuk menjadwalkan sesi baru.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('schedule.index') }}"
               class="inline-flex items-center justify-center bg-surface hover:bg-subtle text-ink border border-line font-medium px-4 py-2 rounded-md text-sm transition-colors">
                Cek Kuota 7 Hari
            </a>
            <a href="{{ route('user.booking.create') }}"
               class="inline-flex items-center justify-center bg-accent hover:bg-accent-hover text-white font-semibold px-4 py-2 rounded-md text-sm transition-colors">
                Buat Janji Temu
            </a>
        </div>
    </div>

    {{-- Tagihan Menunggu Pembayaran (Prioritas Utama jika Ada) --}}
    @if($unpaidBookings->isNotEmpty())
        <section class="bg-orange-50/70 border border-orange-200 rounded-[10px] p-5 space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold text-orange-950">
                        {{ $unpaidBookings->count() }} sesi perawatan telah selesai dan menunggu konfirmasi pembayaran
                    </h2>
                    <p class="text-xs text-orange-800 mt-0.5">
                        Selesaikan pembayaran di bawah ini agar admin klinik dapat menutup transaksi kunjungan Anda.
                    </p>
                </div>
                <a href="{{ route('user.booking.index') }}" class="text-xs font-semibold text-orange-900 underline shrink-0">
                    Lihat semua janji temu
                </a>
            </div>

            <div class="divide-y divide-orange-200/70 bg-surface border border-orange-200 rounded-md">
                @foreach($unpaidBookings as $item)
                    <div class="px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                        <div>
                            <span class="font-medium text-ink">{{ $item->subService->name ?? 'Layanan' }}</span>
                            <span class="text-muted text-xs ml-2 tabular-nums">
                                {{ \Carbon\Carbon::parse($item->booking_date)->translatedFormat('d M Y') }}
                                @if($item->schedule)
                                    ({{ \Carbon\Carbon::parse($item->schedule->start_time)->format('H:i') }} WIB)
                                @endif
                            </span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="font-semibold text-ink tabular-nums">
                                Rp{{ number_format($item->price_paid, 0, ',', '.') }}
                            </span>
                            <form action="{{ route('user.pay', $item) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-accent hover:bg-accent-hover text-white text-xs font-semibold px-3.5 py-1.5 rounded-md transition-colors">
                                    Bayar Sekarang
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Ringkasan Janji Temu Aktif --}}
    @if($activeBookings->isNotEmpty())
        <section class="space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-ink">Janji Temu Aktif</h2>
                <a href="{{ route('user.booking.index') }}" class="text-xs font-semibold text-accent hover:underline">
                    Buka riwayat lengkap
                </a>
            </div>

            <div class="bg-surface border border-line rounded-[10px] overflow-x-auto">
                <table class="min-w-full divide-y divide-line text-sm">
                    <thead class="bg-subtle/70 text-left text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-4 py-3">Layanan</th>
                            <th class="px-4 py-3">Tanggal & Sesi</th>
                            <th class="px-4 py-3">Terapis</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach($activeBookings->take(5) as $booking)
                            @php
                                $badge = $statusLabels[$booking->status] ?? ['label' => ucfirst($booking->status), 'class' => 'bg-subtle text-muted border-line'];
                            @endphp
                            <tr class="hover:bg-canvas/50 transition-colors">
                                <td class="px-4 py-3 font-medium text-ink">
                                    {{ $booking->subService->name ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-muted tabular-nums whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d M Y') }},
                                    {{ $booking->schedule ? \Carbon\Carbon::parse($booking->schedule->start_time)->format('H:i') . ' WIB' : '-' }}
                                </td>
                                <td class="px-4 py-3 text-muted">
                                    {{ $booking->status === 'requested' ? 'Menunggu penugasan' : ($booking->schedule->trainer->name ?? '-') }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium border {{ $badge['class'] }}">
                                        {{ $badge['label'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    {{-- Katalog Layanan Interaktif --}}
    <section class="space-y-4" x-data="{ cat: 'all' }">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold text-ink">Direktori Layanan & Tarif Klinik</h2>
                <p class="text-xs text-muted mt-0.5">
                    Pilih layanan untuk langsung memeriksa ketersediaan slot sesi.
                </p>
            </div>

            @if($nonEmptyServices->count() > 1)
                <div class="flex flex-wrap gap-1.5" role="tablist" aria-label="Filter kategori">
                    <button type="button"
                            @click="cat = 'all'"
                            :class="cat === 'all' ? 'bg-harbor text-white font-semibold' : 'bg-surface text-muted hover:text-ink border border-line'"
                            class="px-3 py-1.5 rounded-md text-xs transition-colors">
                        Semua
                    </button>
                    @foreach($nonEmptyServices as $service)
                        <button type="button"
                                @click="cat = '{{ $service->id }}'"
                                :class="cat === '{{ $service->id }}' ? 'bg-harbor text-white font-semibold' : 'bg-surface text-muted hover:text-ink border border-line'"
                                class="px-3 py-1.5 rounded-md text-xs transition-colors">
                            {{ $service->name }}
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="space-y-5">
            @forelse($nonEmptyServices as $service)
                <div x-show="cat === 'all' || cat === '{{ $service->id }}'"
                     class="bg-surface border border-line rounded-[10px] overflow-hidden">
                    <div class="px-5 py-3 bg-subtle/60 border-b border-line flex items-center justify-between">
                        <h3 class="font-semibold text-sm text-ink">{{ $service->name }}</h3>
                        <span class="text-xs text-muted tabular-nums">{{ $service->subServices->count() }} layanan</span>
                    </div>

                    <div class="divide-y divide-line">
                        @foreach($service->subServices as $sub)
                            <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-canvas/50 transition-colors">
                                <div>
                                    <div class="text-sm font-medium text-ink">{{ $sub->name }}</div>
                                    @if($sub->age_range || $sub->package_duration)
                                        <div class="text-xs text-muted mt-0.5">
                                            @if($sub->age_range) Rentang usia {{ $sub->age_range }}@endif{{ ($sub->age_range && $sub->package_duration) ? ', ' : '' }}@if($sub->package_duration)paket {{ $sub->package_duration }} berturut-turut @endif
                                        </div>
                                    @endif
                                </div>

                                <div class="flex items-center justify-between sm:justify-end gap-4">
                                    <span class="text-sm font-semibold text-ink tabular-nums">
                                        Rp{{ number_format($sub->price, 0, ',', '.') }}
                                    </span>
                                    <a href="{{ route('user.booking.create', ['sub_service_id' => $sub->id]) }}"
                                       class="text-xs font-semibold text-accent hover:bg-accent-soft border border-accent/30 px-3 py-1.5 rounded-md transition-colors shrink-0">
                                        Pilih Jadwal
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="bg-surface border border-line rounded-[10px] p-8 text-center text-sm text-muted">
                    Belum ada layanan yang terdaftar di katalog klinik.
                </div>
            @endforelse
        </div>
    </section>

</div>
@endsection
