@extends('layouts.app')

@section('title', $roleName === 'admin' ? 'Jadwal Operasional' : 'Jadwal & Kuota Sesi')

@section('content')
@php
    $bookingBadge = [
        'requested' => ['label' => 'Permintaan', 'class' => 'bg-amber-50 text-amber-800 border-amber-200'],
        'confirmed' => ['label' => 'Terkonfirmasi', 'class' => 'bg-accent-soft text-accent border-accent/30'],
        'pending_payment' => ['label' => 'Tagihan', 'class' => 'bg-orange-50 text-orange-800 border-orange-200'],
        'paid' => ['label' => 'Dibayar', 'class' => 'bg-sky-50 text-sky-800 border-sky-200'],
        'completed' => ['label' => 'Selesai', 'class' => 'bg-subtle text-muted border-line'],
    ];
@endphp

<div class="space-y-6">

    {{-- Header & Kontrol Rentang Tanggal --}}
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 border-b border-line pb-5">
        <div>
            <h1 class="font-display text-2xl font-bold text-ink">
                {{ $roleName === 'admin' ? 'Papan Jadwal Operasional Klinik' : 'Jadwal & Ketersediaan Sesi' }}
            </h1>
            <p class="text-sm text-muted mt-1">
                @if($roleName === 'admin')
                    Periode {{ $startDate->translatedFormat('d M Y') }} – {{ $endDate->translatedFormat('d M Y') }}. Pantau keterisian ruang, terapis bertugas, dan status izin.
                @else
                    Periode {{ $startDate->translatedFormat('d M Y') }} – {{ $endDate->translatedFormat('d M Y') }}. Maksimal 4 pasien pada setiap sesi 90 menit.
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <div class="inline-flex rounded-md border border-line bg-surface overflow-hidden text-xs font-medium">
                <a href="{{ route('schedule.index', ['start' => $prevStart]) }}"
                   class="px-3 py-2 text-ink hover:bg-canvas border-r border-line transition-colors">
                    7 Hari Sebelumnya
                </a>
                <a href="{{ route('schedule.index', ['start' => $todayStr]) }}"
                   class="px-3 py-2 transition-colors border-r border-line {{ $startDate->toDateString() === $todayStr ? 'bg-subtle text-muted cursor-default' : 'text-ink hover:bg-canvas' }}">
                    Hari Ini
                </a>
                <a href="{{ route('schedule.index', ['start' => $nextStart]) }}"
                   class="px-3 py-2 text-ink hover:bg-canvas transition-colors">
                    7 Hari Berikutnya
                </a>
            </div>

            <form action="{{ route('schedule.index') }}" method="GET" class="flex items-center">
                <label for="jump-date" class="sr-only">Pilih tanggal mulai</label>
                <input id="jump-date"
                       type="date"
                       name="start"
                       value="{{ $startDate->toDateString() }}"
                       onchange="this.form.submit()"
                       aria-label="Lompat ke tanggal"
                       class="px-3 py-1.5 text-xs bg-surface border border-line rounded-md text-ink tabular-nums focus:outline-none focus:ring-2 focus:ring-accent">
            </form>
        </div>
    </div>

    {{-- Papan Matriks 7 Hari x 3 Sesi --}}
    <div class="bg-surface border border-line rounded-[10px] overflow-hidden">

        {{-- Header Kolom Desktop --}}
        <div class="hidden md:grid md:grid-cols-12 bg-harbor text-white text-xs">
            <div class="col-span-3 px-4 py-3.5 border-r border-harbor-border font-semibold">
                Hari & Tanggal
            </div>
            @foreach($sessions as $idx => $s)
                <div class="col-span-3 px-4 py-3.5 {{ $idx < 2 ? 'border-r border-harbor-border' : '' }} flex items-baseline justify-between gap-2">
                    <span class="font-semibold">{{ $s['label'] }}</span>
                    <span class="text-[11px] text-slate-300 tabular-nums">{{ $s['range'] }}</span>
                </div>
            @endforeach
        </div>

        {{-- Baris Harian --}}
        <div class="divide-y divide-line">
            @foreach($days as $day)
                <div class="grid md:grid-cols-12 {{ $day['is_today'] ? 'bg-accent-soft/25' : ($day['is_past'] ? 'bg-canvas/70' : '') }}">

                    {{-- Kolom Tanggal & Info Izin --}}
                    <div class="md:col-span-3 p-4 border-b md:border-b-0 md:border-r border-line flex flex-col justify-between gap-2">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-sm text-ink">
                                    {{ $day['carbon']->translatedFormat('l') }}
                                </span>
                                @if($day['is_today'])
                                    <span class="px-2 py-0.5 text-[11px] font-semibold rounded bg-accent text-white">
                                        Hari Ini
                                    </span>
                                @endif
                            </div>
                            <div class="text-xs text-muted tabular-nums mt-0.5">
                                {{ $day['carbon']->translatedFormat('d F Y') }}
                            </div>
                        </div>

                        @if($day['leaves']->isNotEmpty())
                            <div class="space-y-1 pt-1">
                                @foreach($day['leaves'] as $leave)
                                    <div class="text-[11px] px-2 py-1 rounded border {{ $leave->status === 'approved' ? 'bg-red-50 text-red-800 border-red-200' : 'bg-amber-50 text-amber-800 border-amber-200' }}">
                                        @if($roleName === 'admin')
                                            {{ $leave->status === 'approved' ? 'Izin:' : 'Pengajuan izin:' }}
                                            <strong>{{ $leave->trainer->name ?? 'Terapis' }}</strong>
                                        @else
                                            Status izin Anda: <strong>{{ $leave->status === 'approved' ? 'Disetujui' : 'Menunggu' }}</strong>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- 3 Kolom Sesi Harian --}}
                    @foreach($day['slots'] as $sIdx => $slot)
                        <div class="md:col-span-3 p-4 {{ $sIdx < 2 ? 'border-b md:border-b-0 md:border-r border-line' : '' }} flex flex-col justify-between gap-3">

                            <div class="space-y-2.5">
                                <div class="md:hidden flex items-center justify-between text-xs">
                                    <span class="font-semibold text-ink">{{ $slot['label'] }}</span>
                                    <span class="text-muted tabular-nums">{{ $slot['range'] }}</span>
                                </div>

                                {{-- Indikator Kuota & Bar 4-Segmen --}}
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between gap-2 text-xs">
                                        @if($slot['is_full'])
                                            <span class="font-semibold text-red-700">Penuh</span>
                                        @elseif($roleName === 'admin')
                                            <span class="font-medium text-ink tabular-nums">
                                                {{ $slot['booked_count'] }}/{{ $slot['max_capacity'] }} terisi
                                            </span>
                                        @else
                                            <span class="font-medium {{ $day['is_past'] ? 'text-muted' : 'text-ink' }} tabular-nums">
                                                Tersedia {{ $slot['remaining'] }}/{{ $slot['max_capacity'] }} kuota
                                            </span>
                                        @endif

                                        @if($slot['has_my_booking'])
                                            <span class="px-2 py-0.5 text-[11px] font-semibold rounded bg-accent-soft text-accent border border-accent/30">
                                                Jadwal Anda
                                            </span>
                                        @elseif($slot['is_my_trainer_slot'])
                                            <span class="px-2 py-0.5 text-[11px] font-semibold rounded bg-accent-soft text-accent border border-accent/30">
                                                Tugas Anda
                                            </span>
                                        @endif
                                    </div>

                                    <div class="flex gap-1" aria-hidden="true">
                                        @for($q = 1; $q <= max(1, $slot['max_capacity']); $q++)
                                            <span class="h-1.5 flex-1 rounded-sm {{ $q <= $slot['booked_count'] ? ($slot['is_full'] ? 'bg-red-500/80' : 'bg-accent') : 'bg-subtle' }}"></span>
                                        @endfor
                                    </div>
                                </div>

                                {{-- Detail Operasional Khusus Admin & Terapis --}}
                                @if($roleName === 'admin')
                                    @if($slot['trainer_name'])
                                        <div class="text-xs text-muted">
                                            Terapis: <span class="font-medium text-ink">{{ $slot['trainer_name'] }}</span>
                                        </div>
                                    @endif

                                    @if($slot['bookings']->isNotEmpty())
                                        <ul class="space-y-1.5 pt-1.5 border-t border-line/70">
                                            @foreach($slot['bookings'] as $b)
                                                @php
                                                    $bMeta = $bookingBadge[$b->status] ?? ['label' => ucfirst($b->status), 'class' => 'bg-subtle text-muted border-line'];
                                                @endphp
                                                <li class="text-xs flex items-start justify-between gap-2">
                                                    <div class="min-w-0">
                                                        <div class="font-medium text-ink truncate">{{ $b->user->name ?? 'Pasien' }}</div>
                                                        <div class="text-[11px] text-muted truncate">{{ $b->subService->name ?? '-' }}</div>
                                                    </div>
                                                    <span class="shrink-0 px-1.5 py-0.5 text-[10px] font-medium rounded border {{ $bMeta['class'] }}">
                                                        {{ $bMeta['label'] }}
                                                    </span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                @elseif($roleName === 'trainer' && $slot['bookings']->isNotEmpty())
                                    <ul class="space-y-1 pt-1.5 border-t border-line/70">
                                        @foreach($slot['bookings'] as $b)
                                            <li class="text-xs">
                                                <span class="font-medium text-ink">{{ $b->user->name ?? 'Pasien' }}</span>
                                                <span class="block text-[11px] text-muted truncate">{{ $b->subService->name ?? '-' }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>

                            {{-- Aksi Kontekstual Bawah Slot --}}
                            <div class="pt-1">
                                @if($roleName === 'admin')
                                    @if($slot['bookings']->contains('status', 'requested'))
                                        <a href="{{ route('admin.bookings.index') }}"
                                           class="inline-block text-xs font-semibold text-amber-800 hover:underline">
                                            Konfirmasi permintaan
                                        </a>
                                    @endif
                                @elseif($roleName === 'user')
                                    @if($slot['can_book'])
                                        <a href="{{ route('user.booking.create', ['date' => $day['date']]) }}"
                                           class="inline-block text-xs font-semibold text-accent hover:underline">
                                            Pesan tanggal ini
                                        </a>
                                    @elseif($day['is_past'])
                                        <span class="text-[11px] text-muted">Sesi telah lewat</span>
                                    @endif
                                @elseif(!$roleName)
                                    @if($slot['can_book'])
                                        <a href="{{ route('login') }}"
                                           class="inline-block text-xs font-semibold text-accent hover:underline">
                                            Masuk untuk pesan
                                        </a>
                                    @elseif($day['is_past'])
                                        <span class="text-[11px] text-muted">Sesi telah lewat</span>
                                    @endif
                                @endif
                            </div>

                        </div>
                    @endforeach

                </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
