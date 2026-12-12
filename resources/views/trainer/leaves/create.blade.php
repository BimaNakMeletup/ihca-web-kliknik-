@extends('layouts.app')

@section('title', 'Pengajuan Izin')

@section('content')
<div class="grid lg:grid-cols-12 gap-8 items-start">

    {{-- Form Pengajuan Izin --}}
    <section class="lg:col-span-6 bg-surface border border-line rounded-[10px] p-6">
        <div class="pb-4 mb-5 border-b border-line">
            <h1 class="font-display text-xl sm:text-2xl font-semibold text-ink">Formulir Pengajuan Izin</h1>
            <p class="text-xs text-muted mt-1">
                Apabila disetujui admin, jadwal terkonfirmasi Anda pada rentang tanggal izin akan dikembalikan ke antrean penugasan ulang.
            </p>
        </div>

        <form action="{{ route('trainer.leaves.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="start_date" class="block text-sm font-medium text-ink mb-1.5">Tanggal Mulai</label>
                    <input type="date"
                           id="start_date"
                           name="start_date"
                           min="{{ date('Y-m-d') }}"
                           value="{{ old('start_date') }}"
                           required
                           class="w-full px-3.5 py-2.5 text-sm bg-surface border rounded-lg focus:outline-none focus:ring-2 focus:ring-accent {{ $errors->has('start_date') ? 'border-red-500' : 'border-line' }}">
                    @error('start_date')
                        <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="end_date" class="block text-sm font-medium text-ink mb-1.5">Tanggal Selesai</label>
                    <input type="date"
                           id="end_date"
                           name="end_date"
                           min="{{ date('Y-m-d') }}"
                           value="{{ old('end_date') }}"
                           required
                           class="w-full px-3.5 py-2.5 text-sm bg-surface border rounded-lg focus:outline-none focus:ring-2 focus:ring-accent {{ $errors->has('end_date') ? 'border-red-500' : 'border-line' }}">
                    @error('end_date')
                        <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="reason" class="block text-sm font-medium text-ink mb-1.5">Keterangan / Alasan</label>
                <textarea id="reason"
                          name="reason"
                          rows="3"
                          placeholder="Tuliskan keterangan sakit atau keperluan izin..."
                          required
                          class="w-full px-3.5 py-2.5 text-sm bg-surface border rounded-lg focus:outline-none focus:ring-2 focus:ring-accent {{ $errors->has('reason') ? 'border-red-500' : 'border-line' }}">{{ old('reason') }}</textarea>
                @error('reason')
                    <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="photo" class="block text-sm font-medium text-ink mb-1.5">Lampiran Bukti (Surat Dokter / Dokumen)</label>
                <input type="file"
                       id="photo"
                       name="photo"
                       accept="image/jpeg,image/png,image/webp"
                       required
                       class="w-full text-sm text-muted file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border file:border-line file:text-xs file:font-semibold file:bg-subtle file:text-ink hover:file:bg-line/60">
                <p class="text-xs text-muted mt-1">Format JPG, PNG, atau WEBP, maksimal 2 MB.</p>
                @error('photo')
                    <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit"
                        class="bg-accent hover:bg-accent-hover text-white font-semibold py-2.5 px-5 rounded-lg text-sm transition-colors">
                    Kirim Pengajuan
                </button>
                <a href="{{ route('trainer.dashboard') }}"
                   class="text-sm font-medium text-muted hover:text-ink px-3 py-2">
                    Kembali
                </a>
            </div>
        </form>
    </section>

    {{-- Riwayat Pengajuan Izin Trainer --}}
    <section class="lg:col-span-6 space-y-3">
        <h2 class="text-base font-semibold text-ink">Riwayat Pengajuan Izin Saya</h2>

        @if($myLeaves->isEmpty())
            <div class="bg-surface border border-line rounded-[10px] p-8 text-sm text-muted">
                Belum ada pengajuan izin yang tercatat.
            </div>
        @else
            <div class="bg-surface border border-line rounded-[10px] divide-y divide-line">
                @foreach($myLeaves as $leave)
                    @php
                        $badge = match($leave->status) {
                            'approved' => ['Disetujui', 'bg-accent-soft text-accent border-accent/30'],
                            'rejected' => ['Ditolak', 'bg-red-50 text-red-800 border-red-200'],
                            default => ['Menunggu Persetujuan', 'bg-amber-50 text-amber-800 border-amber-200'],
                        };
                    @endphp
                    <div class="p-4 space-y-1.5 text-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-semibold text-ink tabular-nums">
                                {{ \Carbon\Carbon::parse($leave->start_date)->translatedFormat('d M Y') }} –
                                {{ \Carbon\Carbon::parse($leave->end_date)->translatedFormat('d M Y') }}
                            </span>
                            <span class="px-2.5 py-0.5 text-xs font-medium rounded-md border {{ $badge[1] }}">
                                {{ $badge[0] }}
                            </span>
                        </div>
                        <p class="text-muted text-xs leading-relaxed">{{ $leave->reason }}</p>
                        @if($leave->photo_path)
                            <div class="pt-1">
                                <a href="{{ asset('storage/' . $leave->photo_path) }}" target="_blank" rel="noopener"
                                   class="text-xs font-medium text-accent hover:underline">
                                    Lihat lampiran bukti
                                </a>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>

</div>
@endsection
