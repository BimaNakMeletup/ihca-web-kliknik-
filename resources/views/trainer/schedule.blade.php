@extends('layouts.app')

@section('title', 'Jadwal Mendatang')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl sm:text-3xl font-semibold text-ink">Jadwal Tugas Mendatang</h1>
            <p class="text-sm text-muted mt-1">
                Daftar seluruh sesi terkonfirmasi yang ditugaskan kepada Anda, dikelompokkan per tanggal.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('schedule.index') }}"
               class="inline-flex items-center justify-center bg-surface hover:bg-subtle border border-line text-ink font-medium px-4 py-2 rounded-lg text-sm transition-colors">
                Papan Jadwal 7 Hari
            </a>
            <a href="{{ route('trainer.leaves.create') }}"
               class="inline-flex items-center justify-center bg-surface hover:bg-subtle border border-line text-ink font-medium px-4 py-2 rounded-lg text-sm transition-colors">
                Ajukan Izin Tidak Hadir
            </a>
        </div>
    </div>

    @if($upcomingLeaves->isNotEmpty())
        <section class="bg-surface border border-line rounded-[10px] p-5 space-y-2">
            <h2 class="text-xs font-semibold text-muted">Catatan Izin Anda yang Aktif / Diajukan</h2>
            <ul class="divide-y divide-line text-sm">
                @foreach($upcomingLeaves as $leave)
                    <li class="py-2 flex flex-wrap items-center justify-between gap-2">
                        <span class="tabular-nums font-medium text-ink">
                            {{ \Carbon\Carbon::parse($leave->start_date)->translatedFormat('d M Y') }} –
                            {{ \Carbon\Carbon::parse($leave->end_date)->translatedFormat('d M Y') }}
                            <span class="font-normal text-muted ml-2">({{ $leave->reason }})</span>
                        </span>
                        @php
                            $leaveBadge = match($leave->status) {
                                'approved' => ['Disetujui', 'bg-accent-soft text-accent border-accent/30'],
                                'rejected' => ['Ditolak', 'bg-red-50 text-red-800 border-red-200'],
                                default => ['Menunggu Persetujuan', 'bg-amber-50 text-amber-800 border-amber-200'],
                            };
                        @endphp
                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-md border {{ $leaveBadge[1] }}">
                            {{ $leaveBadge[0] }}
                        </span>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @if($upcomingByDate->isEmpty())
        <div class="bg-surface border border-line rounded-[10px] p-10 text-center space-y-2">
            <h2 class="text-base font-semibold text-ink">Belum ada jadwal tugas aktif</h2>
            <p class="text-sm text-muted">
                Penugasan sesi baru akan tampil di sini setelah dikonfirmasi oleh admin klinik.
            </p>
        </div>
    @else
        <div class="space-y-6">
            @foreach($upcomingByDate as $date => $sessions)
                <section class="bg-surface border border-line rounded-[10px] overflow-hidden">
                    <div class="px-5 py-3.5 bg-subtle/70 border-b border-line flex items-center justify-between">
                        <h2 class="font-semibold text-sm text-ink">
                            {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}
                            @if($date === now()->toDateString())
                                <span class="ml-2 text-xs font-semibold text-accent">(Hari Ini)</span>
                            @endif
                        </h2>
                        <span class="text-xs text-muted tabular-nums">{{ $sessions->count() }} sesi</span>
                    </div>

                    <div class="divide-y divide-line">
                        @foreach($sessions->sortBy(fn($s) => $s->schedule->start_time ?? '') as $session)
                            <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                                <div class="flex items-start sm:items-center gap-4">
                                    <span class="font-semibold text-ink tabular-nums w-28 shrink-0">
                                        {{ \Carbon\Carbon::parse($session->schedule->start_time)->format('H:i') }} WIB
                                    </span>
                                    <div>
                                        <div class="font-medium text-ink">{{ $session->user->name ?? '-' }}</div>
                                        <div class="text-xs text-muted">{{ $session->subService->name ?? '-' }}</div>
                                    </div>
                                </div>

                                @if($date <= now()->toDateString())
                                    <form action="{{ route('trainer.sessions.complete', $session) }}" method="POST"
                                          onsubmit="return confirm('Tandai sesi ini telah selesai dilaksanakan?');">
                                        @csrf
                                        <button type="submit"
                                                class="bg-accent hover:bg-accent-hover text-white text-xs font-semibold px-3.5 py-1.5 rounded-lg transition-colors">
                                            Tandai Selesai
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    @endif
</div>
@endsection
