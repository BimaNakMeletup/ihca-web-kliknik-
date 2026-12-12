@extends('layouts.app')

@section('title', 'Tugas Hari Ini')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-line pb-6">
        <div>
            <h1 class="font-display text-2xl sm:text-3xl font-semibold text-ink">
                Jadwal Tugas Terapis
            </h1>
            <p class="text-sm text-muted mt-1">
                {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }} — Tandai sesi yang telah tuntas agar tagihan pasien terbuka.
            </p>
        </div>

        <dl class="flex flex-wrap gap-6 text-sm tabular-nums">
            <div>
                <dt class="text-xs text-muted">Hari ini</dt>
                <dd class="font-semibold text-lg text-ink">{{ $todaySessions->count() }} sesi</dd>
            </div>
            <div class="border-l border-line pl-6">
                <dt class="text-xs text-muted">Mendatang</dt>
                <dd class="font-semibold text-lg text-ink">{{ $futureSessions->count() }} sesi</dd>
            </div>
            <div class="border-l border-line pl-6">
                <dt class="text-xs text-muted">Menunggu pelunasan</dt>
                <dd class="font-semibold text-lg text-ink">{{ $awaitingPaymentCount }} sesi</dd>
            </div>
        </dl>
    </div>

    {{-- Sesi Hari Ini (Fokus Utama Layar) --}}
    <section class="space-y-3">
        <h2 class="text-base font-semibold text-ink">Sesi Hari Ini</h2>

        @if ($todaySessions->isEmpty())
            <div class="bg-surface border border-line rounded-[10px] p-8 text-center space-y-1.5">
                <p class="text-sm font-medium text-ink">Tidak ada sesi terkonfirmasi untuk hari ini.</p>
                <p class="text-xs text-muted">
                    Periksa <a href="{{ route('trainer.schedule') }}" class="text-accent font-medium hover:underline">jadwal mendatang</a> atau ajukan izin bila berhalangan pada hari berikutnya.
                </p>
            </div>
        @else
            <div class="bg-surface border border-line rounded-[10px] overflow-x-auto">
                <table class="min-w-full divide-y divide-line text-sm">
                    <thead class="bg-subtle/60 text-left text-xs font-medium text-muted">
                        <tr>
                            <th class="px-5 py-3.5">Jam Sesi</th>
                            <th class="px-5 py-3.5">Pasien</th>
                            <th class="px-5 py-3.5">Layanan</th>
                            <th class="px-5 py-3.5">Tarif Sesi</th>
                            <th class="px-5 py-3.5 text-right">Penyelesaian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($todaySessions as $session)
                            <tr>
                                <td class="px-5 py-4 whitespace-nowrap font-semibold text-ink tabular-nums">
                                    {{ \Carbon\Carbon::parse($session->schedule->start_time)->format('H:i') }} WIB
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="font-medium text-ink">{{ $session->user->name ?? '-' }}</div>
                                    @if($session->user?->phone)
                                        <div class="text-xs text-muted tabular-nums">{{ $session->user->phone }}</div>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="text-ink">{{ $session->subService->name ?? '-' }}</div>
                                    @if($session->subService?->service)
                                        <div class="text-xs text-muted">{{ $session->subService->service->name }}</div>
                                    @endif
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap font-medium text-ink tabular-nums">
                                    Rp{{ number_format($session->price_paid, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-right">
                                    <form action="{{ route('trainer.sessions.complete', $session) }}" method="POST"
                                          onsubmit="return confirm('Tandai sesi perawatan untuk {{ addslashes($session->user->name ?? 'pasien') }} sebagai selesai?');">
                                        @csrf
                                        <button type="submit"
                                                class="bg-accent hover:bg-accent-hover text-white text-xs font-semibold px-3.5 py-2 rounded-lg transition-colors">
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
    </section>

    {{-- Sesi Hari Berikutnya --}}
    <section class="space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-semibold text-ink">Penugasan Hari Berikutnya</h2>
            @if($futureSessions->count() > 5)
                <a href="{{ route('trainer.schedule') }}" class="text-xs font-medium text-accent hover:underline">
                    Lihat semua ({{ $futureSessions->count() }})
                </a>
            @endif
        </div>

        @if ($futureSessions->isEmpty())
            <div class="bg-surface border border-line rounded-[10px] p-6 text-sm text-muted">
                Belum ada penugasan terjadwal setelah hari ini.
            </div>
        @else
            <div class="bg-surface border border-line rounded-[10px] overflow-x-auto">
                <table class="min-w-full divide-y divide-line text-sm">
                    <thead class="bg-subtle/60 text-left text-xs font-medium text-muted">
                        <tr>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Jam Sesi</th>
                            <th class="px-5 py-3">Pasien</th>
                            <th class="px-5 py-3">Layanan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($futureSessions->take(8) as $session)
                            <tr>
                                <td class="px-5 py-3.5 whitespace-nowrap font-medium text-ink tabular-nums">
                                    {{ \Carbon\Carbon::parse($session->booking_date)->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-muted tabular-nums">
                                    {{ \Carbon\Carbon::parse($session->schedule->start_time)->format('H:i') }} WIB
                                </td>
                                <td class="px-5 py-3.5 text-ink">{{ $session->user->name ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-muted">{{ $session->subService->name ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection
