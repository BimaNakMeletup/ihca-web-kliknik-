@extends('layouts.app')

@section('title', 'Izin Terapis')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="font-display text-2xl sm:text-3xl font-semibold text-ink">Manajemen Izin Terapis</h1>
        <p class="text-sm text-muted mt-1">
            Menyetujui pengajuan izin akan otomatis mengembalikan jadwal terkonfirmasi terapis pada tanggal terkait ke antrean permintaan.
        </p>
    </div>

    @if($leaves->isEmpty())
        <div class="bg-surface border border-line rounded-[10px] p-10 text-center space-y-1.5">
            <h2 class="text-base font-semibold text-ink">Belum ada pengajuan izin</h2>
            <p class="text-sm text-muted">Pengajuan izin ketidakhadiran dari terapis akan tampil pada halaman ini.</p>
        </div>
    @else
        <div class="bg-surface border border-line rounded-[10px] overflow-x-auto">
            <table class="min-w-full divide-y divide-line text-sm">
                <thead class="bg-subtle/60 text-left text-xs font-medium text-muted">
                    <tr>
                        <th class="px-5 py-3.5">Terapis</th>
                        <th class="px-5 py-3.5">Rentang Tanggal</th>
                        <th class="px-5 py-3.5">Keterangan</th>
                        <th class="px-5 py-3.5">Lampiran</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Keputusan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach($leaves as $leave)
                        @php
                            $badge = match($leave->status) {
                                'approved' => ['Disetujui', 'bg-accent-soft text-accent border-accent/30'],
                                'rejected' => ['Ditolak', 'bg-red-50 text-red-800 border-red-200'],
                                default => ['Menunggu', 'bg-amber-50 text-amber-800 border-amber-200'],
                            };
                        @endphp
                        <tr>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="font-medium text-ink">{{ $leave->trainer->name ?? 'Terapis #' . $leave->trainer_id }}</div>
                                @if($leave->trainer?->phone)
                                    <div class="text-xs text-muted tabular-nums">{{ $leave->trainer->phone }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap tabular-nums text-ink">
                                {{ \Carbon\Carbon::parse($leave->start_date)->translatedFormat('d M Y') }} –
                                {{ \Carbon\Carbon::parse($leave->end_date)->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-5 py-4 text-muted max-w-xs">
                                <p class="line-clamp-2" title="{{ $leave->reason }}">{{ $leave->reason }}</p>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if($leave->photo_path)
                                    <a href="{{ asset('storage/' . $leave->photo_path) }}" target="_blank" rel="noopener"
                                       class="text-xs font-semibold text-accent hover:underline">
                                        Buka dokumen
                                    </a>
                                @else
                                    <span class="text-xs text-muted">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium border {{ $badge[1] }}">
                                    {{ $badge[0] }}
                                </span>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-right">
                                @if($leave->status === 'pending')
                                    <div class="inline-flex items-center gap-2">
                                        <form action="{{ route('admin.leaves.approve', $leave->id) }}" method="POST"
                                              onsubmit="return confirm('Setujui izin ini? Jadwal terkonfirmasi yang beririsan akan dikembalikan ke antrean permintaan.');">
                                            @csrf
                                            <button type="submit"
                                                    class="bg-accent hover:bg-accent-hover text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">
                                                Setujui
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.leaves.reject', $leave->id) }}" method="POST"
                                              onsubmit="return confirm('Tolak pengajuan izin ini?');">
                                            @csrf
                                            <button type="submit"
                                                    class="text-xs font-medium text-red-700 hover:bg-red-50 border border-red-200 px-3 py-1.5 rounded-lg transition-colors">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-muted">Telah diproses</span>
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
