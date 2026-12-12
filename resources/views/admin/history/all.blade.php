@extends('layouts.app')

@section('title', 'Riwayat Semua Transaksi')

@section('content')
@php
    $statusMeta = [
        'requested' => ['label' => 'Menunggu Konfirmasi', 'class' => 'bg-amber-50 text-amber-800 border-amber-200'],
        'confirmed' => ['label' => 'Terkonfirmasi', 'class' => 'bg-accent-soft text-accent border-accent/30'],
        'pending_payment' => ['label' => 'Menunggu Pembayaran', 'class' => 'bg-orange-50 text-orange-800 border-orange-200'],
        'paid' => ['label' => 'Dibayar Pasien', 'class' => 'bg-sky-50 text-sky-800 border-sky-200'],
        'completed' => ['label' => 'Selesai', 'class' => 'bg-subtle text-ink border-line'],
        'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-gray-100 text-muted border-line'],
        'rejected' => ['label' => 'Ditolak', 'class' => 'bg-red-50 text-red-800 border-red-200'],
        'failed' => ['label' => 'Gagal', 'class' => 'bg-red-50 text-red-800 border-red-200'],
    ];
@endphp

<div class="space-y-6"
     x-data="{
         editOpen: false,
         editData: { url: '', userName: '', date: '', startTime: '09:00', trainerId: '', subServiceId: '', status: 'confirmed' },
         openEdit(el) {
             this.editData = {
                 url: el.dataset.url,
                 userName: el.dataset.user,
                 date: el.dataset.date,
                 startTime: el.dataset.time,
                 trainerId: el.dataset.trainer,
                 subServiceId: el.dataset.service,
                 status: el.dataset.status
             };
             this.editOpen = true;
         }
     }"
     @keydown.escape.window="editOpen = false">

    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl sm:text-3xl font-semibold text-ink">Riwayat Semua Transaksi</h1>
            <p class="text-sm text-muted mt-1">
                Arsip lengkap seluruh janji temu pasien di semua status untuk audit dan koreksi data.
            </p>
        </div>
        <span class="text-xs text-muted tabular-nums">Total {{ $allBookings->count() }} catatan</span>
    </div>

    @if ($allBookings->isEmpty())
        <div class="bg-surface border border-line rounded-[10px] p-10 text-center space-y-2">
            <h2 class="text-base font-semibold text-ink">Belum ada data transaksi</h2>
            <p class="text-sm text-muted">Seluruh janji temu pasien yang masuk akan terekam pada tabel ini.</p>
        </div>
    @else
        <div class="bg-surface border border-line rounded-[10px] overflow-x-auto">
            <table class="min-w-full divide-y divide-line text-sm">
                <thead class="bg-subtle/60 text-left text-xs font-medium text-muted">
                    <tr>
                        <th class="px-4 py-3.5">Dibuat</th>
                        <th class="px-4 py-3.5">Pasien</th>
                        <th class="px-4 py-3.5">Layanan</th>
                        <th class="px-4 py-3.5">Jadwal Sesi</th>
                        <th class="px-4 py-3.5">Terapis</th>
                        <th class="px-4 py-3.5">Nominal</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Koreksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($allBookings as $booking)
                        @php
                            $meta = $statusMeta[$booking->status] ?? ['label' => ucfirst($booking->status), 'class' => 'bg-subtle text-muted border-line'];
                            $schedule = $booking->schedule;
                        @endphp
                        <tr class="hover:bg-canvas/60 transition-colors">
                            <td class="px-4 py-3.5 whitespace-nowrap text-xs text-muted tabular-nums">
                                {{ $booking->created_at ? $booking->created_at->format('d M Y H:i') : '—' }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap font-medium text-ink">
                                {{ $booking->user->name ?? 'Akun tidak ditemukan' }}
                            </td>
                            <td class="px-4 py-3.5 text-muted">
                                {{ $booking->subService->name ?? 'Layanan tidak ditemukan' }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap tabular-nums">
                                <div class="font-medium text-ink">{{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d M Y') }}</div>
                                <div class="text-xs text-muted">
                                    {{ $schedule ? \Carbon\Carbon::parse($schedule->start_time)->format('H:i') . ' WIB' : 'Slot dihapus' }}
                                </div>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-muted">
                                {{ $schedule->trainer->name ?? '—' }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap font-semibold text-ink tabular-nums">
                                Rp{{ number_format($booking->price_paid ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium border {{ $meta['class'] }}">
                                    {{ $meta['label'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right space-x-3">
                                <button type="button"
                                        @click="openEdit($el)"
                                        data-url="{{ route('admin.bookings.update', $booking) }}"
                                        data-user="{{ $booking->user->name ?? 'Pasien' }}"
                                        data-date="{{ $booking->booking_date }}"
                                        data-time="{{ $schedule ? substr($schedule->start_time, 0, 5) : '09:00' }}"
                                        data-trainer="{{ $schedule->trainer_id ?? ($trainers->first()->id ?? '') }}"
                                        data-service="{{ $booking->sub_service_id }}"
                                        data-status="{{ $booking->status }}"
                                        class="text-xs font-semibold text-accent hover:underline">
                                    Edit
                                </button>

                                <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus catatan transaksi ini secara permanen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-red-700 hover:underline">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{-- MODAL KOREKSI TRANSAKSI --}}
    <div x-cloak x-show="editOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-ink/40" @click="editOpen = false"></div>

        <div class="relative bg-surface border border-line rounded-[10px] shadow-xl w-full max-w-lg z-10 overflow-hidden">
            <div class="px-6 py-4 border-b border-line flex items-center justify-between">
                <h3 class="font-display text-lg font-semibold text-ink">
                    Koreksi Data — <span x-text="editData.userName"></span>
                </h3>
                <button type="button" @click="editOpen = false" aria-label="Tutup modal" class="text-muted hover:text-ink">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form :action="editData.url" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-ink mb-1.5">Layanan</label>
                    <select name="sub_service_id" x-model="editData.subServiceId" required
                            class="w-full px-3 py-2 text-sm bg-surface border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-accent">
                        @foreach ($subServices as $sub)
                            <option value="{{ $sub->id }}">{{ $sub->service->name }} — {{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-ink mb-1.5">Tanggal Sesi</label>
                        <input type="date" name="booking_date" x-model="editData.date" required
                               class="w-full px-3 py-2 text-sm bg-surface border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-accent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink mb-1.5">Jam Sesi</label>
                        <select name="start_time" x-model="editData.startTime" required
                                class="w-full px-3 py-2 text-sm bg-surface border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-accent">
                            @foreach ($sessionTimes as $time)
                                <option value="{{ $time['start'] }}">{{ $time['start'] }} WIB</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-ink mb-1.5">Terapis</label>
                        <select name="trainer_id" x-model="editData.trainerId" required
                                class="w-full px-3 py-2 text-sm bg-surface border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-accent">
                            @foreach ($trainers as $trainer)
                                <option value="{{ $trainer->id }}">{{ $trainer->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink mb-1.5">Status</label>
                        <select name="status" x-model="editData.status" required
                                class="w-full px-3 py-2 text-sm bg-surface border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-accent">
                            <option value="requested">Menunggu Konfirmasi</option>
                            <option value="confirmed">Terkonfirmasi</option>
                            <option value="pending_payment">Menunggu Pembayaran</option>
                            <option value="paid">Dibayar Pasien</option>
                            <option value="completed">Selesai</option>
                            <option value="cancelled">Dibatalkan</option>
                            <option value="rejected">Ditolak</option>
                        </select>
                    </div>
                </div>

                <div class="pt-3 flex justify-end gap-3 border-t border-line">
                    <button type="button" @click="editOpen = false"
                            class="px-4 py-2 text-sm font-medium text-muted hover:text-ink">
                        Batal
                    </button>
                    <button type="submit"
                            class="bg-accent hover:bg-accent-hover text-white font-semibold px-5 py-2 rounded-lg text-sm transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
