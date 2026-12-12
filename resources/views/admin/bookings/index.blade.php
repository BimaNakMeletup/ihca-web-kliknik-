@extends('layouts.app')

@section('title', 'Antrean & Konfirmasi')

@section('content')
<div class="space-y-7"
     x-data="{
         manualOpen: false,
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

    {{-- Header & Ringkasan Antrean --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-line pb-5">
        <div>
            <h1 class="font-display text-2xl font-bold text-ink">Operasional Janji Temu Klinik</h1>
            <p class="text-sm text-muted mt-1">
                Tetapkan terapis pada permintaan baru, verifikasi pembayaran pasca-sesi, dan kelola penjadwalan aktif.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('schedule.index') }}"
               class="inline-flex items-center justify-center bg-surface hover:bg-subtle text-ink border border-line font-medium px-4 py-2 rounded-md text-sm transition-colors">
                Papan Jadwal 7 Hari
            </a>
            <button type="button"
                    @click="manualOpen = !manualOpen"
                    :aria-expanded="manualOpen.toString()"
                    class="inline-flex items-center justify-center gap-2 bg-accent hover:bg-accent-hover text-white font-semibold px-4 py-2 rounded-md text-sm transition-colors">
                <span x-text="manualOpen ? 'Tutup Form Manual' : 'Catat Janji Manual'">Catat Janji Manual</span>
            </button>
        </div>
    </div>

    {{-- Strip Ringkasan Operasional Nyata --}}
    <dl class="bg-surface border border-line rounded-[10px] grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-line">
        <div class="p-4 sm:px-5">
            <dt class="text-xs text-muted">Permintaan Baru</dt>
            <dd class="text-2xl font-bold text-ink tabular-nums mt-1">{{ $requestedBookings->count() }}</dd>
        </div>
        <div class="p-4 sm:px-5">
            <dt class="text-xs text-muted">Jadwal Terkonfirmasi</dt>
            <dd class="text-2xl font-bold text-ink tabular-nums mt-1">{{ $confirmedBookings->count() }}</dd>
        </div>
        <div class="p-4 sm:px-5">
            <dt class="text-xs text-muted">Tagihan & Verifikasi</dt>
            <dd class="text-2xl font-bold text-ink tabular-nums mt-1">{{ $settlementBookings->count() }}</dd>
        </div>
        <div class="p-4 sm:px-5 flex items-center justify-between">
            <div>
                <dt class="text-xs text-muted">Pengajuan Izin Terapis</dt>
                <dd class="text-2xl font-bold {{ $pendingLeavesCount > 0 ? 'text-amber-700' : 'text-ink' }} tabular-nums mt-1">{{ $pendingLeavesCount }}</dd>
            </div>
            @if($pendingLeavesCount > 0)
                <a href="{{ route('admin.leaves.index') }}" class="text-xs font-semibold text-accent hover:underline">Tinjau</a>
            @endif
        </div>
    </dl>

    {{-- Peringatan Pengajuan Izin Terapis yang Belum Diproses --}}
    @if($pendingLeavesCount > 0)
        <div class="bg-amber-50 border border-amber-200 rounded-[10px] px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-sm">
            <span class="text-amber-900">
                Terdapat <strong>{{ $pendingLeavesCount }} pengajuan izin terapis</strong> yang menunggu persetujuan sebelum Anda menugaskan jadwal baru.
            </span>
            <a href="{{ route('admin.leaves.index') }}" class="font-semibold text-amber-950 underline shrink-0">
                Tinjau izin terapis
            </a>
        </div>
    @endif

    {{-- Form Tambah Janji Temu Manual (Walk-in / Telepon) --}}
    <section x-cloak x-show="manualOpen" class="bg-surface border border-line rounded-[10px] p-6">
        <div class="pb-3 mb-5 border-b border-line flex items-center justify-between">
            <h2 class="text-base font-semibold text-ink">Pencatatan Janji Temu Manual</h2>
            <span class="text-xs text-muted">Status langsung terkonfirmasi</span>
        </div>

        <form action="{{ route('admin.bookings.store_manual') }}" method="POST" class="space-y-5">
            @csrf
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label for="manual_customer" class="block text-sm font-medium text-ink mb-1.5">Pasien</label>
                    <select id="manual_customer" name="customer_id" required
                            class="w-full px-3 py-2.5 text-sm bg-surface border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-accent">
                        <option value="" disabled selected>Pilih akun pasien...</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="manual_service" class="block text-sm font-medium text-ink mb-1.5">Layanan</label>
                    <select id="manual_service" name="sub_service_id" required
                            class="w-full px-3 py-2.5 text-sm bg-surface border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-accent">
                        <option value="" disabled selected>Pilih layanan...</option>
                        @foreach ($services as $service)
                            <optgroup label="{{ $service->name }}">
                                @foreach ($service->subServices as $subService)
                                    <option value="{{ $subService->id }}">
                                        {{ $subService->name }} — Rp{{ number_format($subService->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="manual_trainer" class="block text-sm font-medium text-ink mb-1.5">Terapis Bertugas</label>
                    <select id="manual_trainer" name="trainer_id" required
                            class="w-full px-3 py-2.5 text-sm bg-surface border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-accent">
                        <option value="" disabled selected>Pilih terapis...</option>
                        @foreach ($trainers as $trainer)
                            <option value="{{ $trainer->id }}">{{ $trainer->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="manual_date" class="block text-sm font-medium text-ink mb-1.5">Tanggal Sesi</label>
                    <input id="manual_date" type="date" name="booking_date" required min="{{ date('Y-m-d') }}"
                           value="{{ date('Y-m-d') }}"
                           class="w-full px-3 py-2.5 text-sm bg-surface border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-accent">
                </div>

                <div>
                    <label for="manual_time" class="block text-sm font-medium text-ink mb-1.5">Jam Sesi</label>
                    <select id="manual_time" name="start_time" required
                            class="w-full px-3 py-2.5 text-sm bg-surface border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-accent">
                        @foreach ($sessionTimes as $time)
                            <option value="{{ $time['start'] }}">{{ $time['name'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="manualOpen = false"
                        class="px-4 py-2 text-sm font-medium text-muted hover:text-ink">
                    Batal
                </button>
                <button type="submit"
                        class="bg-accent hover:bg-accent-hover text-white font-semibold py-2 px-5 rounded-lg text-sm transition-colors">
                    Simpan & Konfirmasi
                </button>
            </div>
        </form>
    </section>

    {{-- BAGIAN 1: ANTREAN PERMINTAAN BARU --}}
    <section class="space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <h2 class="text-base font-semibold text-ink">Permintaan Menunggu Konfirmasi</h2>
                <span class="px-2 py-0.5 text-xs font-semibold rounded-md bg-amber-50 text-amber-800 border border-amber-200 tabular-nums">
                    {{ $requestedBookings->count() }}
                </span>
            </div>

            <form id="form-bulk-reject" action="{{ route('admin.bookings.bulk_reject') }}" method="POST" style="display: none;">
                @csrf
                <input type="hidden" name="booking_ids" id="input-bulk-ids">
                <button type="submit"
                        onclick="return confirm('Tolak semua permintaan yang dipilih? Data tidak dihapus dan tetap tercatat sebagai Ditolak.');"
                        class="bg-red-50 hover:bg-red-100 text-red-800 border border-red-200 px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors">
                    Tolak Pilihan (<span id="count-selected">0</span>)
                </button>
            </form>
        </div>

        @if($requestedBookings->isEmpty())
            <div class="bg-surface border border-line rounded-[10px] p-8 text-center text-sm text-muted">
                Tidak ada permintaan janji temu baru yang menunggu penugasan terapis.
            </div>
        @else
            <div class="bg-surface border border-line rounded-[10px] overflow-x-auto">
                <table class="min-w-full divide-y divide-line text-sm">
                    <thead class="bg-subtle/60 text-left text-xs font-medium text-muted">
                        <tr>
                            <th class="px-4 py-3 w-10">
                                <input type="checkbox" id="checkbox-master" aria-label="Pilih semua permintaan"
                                       class="w-4 h-4 text-accent rounded border-line focus:ring-accent cursor-pointer">
                            </th>
                            <th class="px-4 py-3">Pasien</th>
                            <th class="px-4 py-3">Layanan</th>
                            <th class="px-4 py-3">Jadwal Diminta</th>
                            <th class="px-4 py-3 text-right">Penugasan Terapis & Konfirmasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($requestedBookings as $booking)
                            <tr>
                                <td class="px-4 py-3.5">
                                    <input type="checkbox" value="{{ $booking->id }}" aria-label="Pilih booking #{{ $booking->id }}"
                                           class="booking-checkbox w-4 h-4 text-accent rounded border-line focus:ring-accent cursor-pointer">
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="font-medium text-ink">{{ $booking->user->name ?? '-' }}</div>
                                    @if($booking->user?->phone)
                                        <div class="text-xs text-muted tabular-nums">{{ $booking->user->phone }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="text-ink">{{ $booking->subService->name ?? '-' }}</div>
                                    <div class="text-xs text-muted tabular-nums">Rp{{ number_format($booking->price_paid, 0, ',', '.') }}</div>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap tabular-nums">
                                    <div class="font-medium text-ink">{{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d M Y') }}</div>
                                    <div class="text-xs text-muted">{{ $booking->schedule ? \Carbon\Carbon::parse($booking->schedule->start_time)->format('H:i') . ' WIB' : '-' }}</div>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <form action="{{ route('admin.bookings.assign.confirm', $booking) }}" method="POST" class="inline-flex items-center gap-2">
                                            @csrf
                                            <select name="trainer_id" required aria-label="Pilih terapis"
                                                    class="bg-surface border border-line rounded-lg px-2.5 py-1.5 text-xs text-ink focus:outline-none focus:ring-2 focus:ring-accent">
                                                @foreach ($trainers as $trainer)
                                                    <option value="{{ $trainer->id }}" @selected($booking->schedule?->trainer_id == $trainer->id)>
                                                        {{ $trainer->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="submit"
                                                    class="bg-accent hover:bg-accent-hover text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">
                                                Konfirmasi
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.bookings.reject', $booking) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Tolak permintaan dari {{ addslashes($booking->user->name ?? 'pasien') }}?');">
                                            @csrf
                                            <button type="submit"
                                                    class="text-xs font-medium text-red-700 hover:bg-red-50 border border-red-200 px-2.5 py-1.5 rounded-lg transition-colors">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    {{-- BAGIAN 2: PEMBAYARAN & PENYELESAIAN PASCA-SESI --}}
    @if($settlementBookings->isNotEmpty())
        <section class="space-y-3">
            <div class="flex items-center gap-2.5">
                <h2 class="text-base font-semibold text-ink">Pembayaran & Verifikasi Pasca-Sesi</h2>
                <span class="px-2 py-0.5 text-xs font-semibold rounded-md bg-sky-50 text-sky-800 border border-sky-200 tabular-nums">
                    {{ $settlementBookings->count() }}
                </span>
            </div>

            <div class="bg-surface border border-line rounded-[10px] overflow-x-auto">
                <table class="min-w-full divide-y divide-line text-sm">
                    <thead class="bg-subtle/60 text-left text-xs font-medium text-muted">
                        <tr>
                            <th class="px-4 py-3">Pasien</th>
                            <th class="px-4 py-3">Layanan & Terapis</th>
                            <th class="px-4 py-3">Jadwal Sesi</th>
                            <th class="px-4 py-3">Nominal</th>
                            <th class="px-4 py-3">Status Pembayaran</th>
                            <th class="px-4 py-3 text-right">Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach($settlementBookings as $booking)
                            <tr>
                                <td class="px-4 py-3.5 font-medium text-ink">{{ $booking->user->name ?? '-' }}</td>
                                <td class="px-4 py-3.5">
                                    <div class="text-ink">{{ $booking->subService->name ?? '-' }}</div>
                                    <div class="text-xs text-muted">Terapis: {{ $booking->schedule->trainer->name ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap tabular-nums text-muted">
                                    {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d M Y') }},
                                    {{ $booking->schedule ? \Carbon\Carbon::parse($booking->schedule->start_time)->format('H:i') : '-' }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap font-semibold text-ink tabular-nums">
                                    Rp{{ number_format($booking->price_paid, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    @if($booking->status === 'paid')
                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-md border bg-sky-50 text-sky-800 border-sky-200">
                                            Dibayar Pasien
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-md border bg-orange-50 text-orange-800 border-orange-200">
                                            Menunggu Pembayaran
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-right">
                                    <form action="{{ route('admin.bookings.complete', $booking) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Verifikasi pembayaran lunas dan tutup transaksi ini sebagai Selesai?');">
                                        @csrf
                                        <button type="submit"
                                                class="bg-accent hover:bg-accent-hover text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors">
                                            Verifikasi Lunas
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    {{-- BAGIAN 3: JADWAL TERKONFIRMASI --}}
    <section class="space-y-3">
        <div class="flex items-center gap-2.5">
            <h2 class="text-base font-semibold text-ink">Jadwal Aktif Terkonfirmasi</h2>
            <span class="px-2 py-0.5 text-xs font-semibold rounded-md bg-accent-soft text-accent border border-accent/30 tabular-nums">
                {{ $confirmedBookings->count() }}
            </span>
        </div>

        @if($confirmedBookings->isEmpty())
            <div class="bg-surface border border-line rounded-[10px] p-8 text-center text-sm text-muted">
                Belum ada jadwal sesi aktif yang terkonfirmasi saat ini.
            </div>
        @else
            <div class="bg-surface border border-line rounded-[10px] overflow-x-auto">
                <table class="min-w-full divide-y divide-line text-sm">
                    <thead class="bg-subtle/60 text-left text-xs font-medium text-muted">
                        <tr>
                            <th class="px-4 py-3">Pasien</th>
                            <th class="px-4 py-3">Layanan</th>
                            <th class="px-4 py-3">Jadwal Sesi</th>
                            <th class="px-4 py-3">Terapis</th>
                            <th class="px-4 py-3">Biaya</th>
                            <th class="px-4 py-3 text-right">Pengaturan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($confirmedBookings as $booking)
                            <tr>
                                <td class="px-4 py-3.5 font-medium text-ink">{{ $booking->user->name ?? '-' }}</td>
                                <td class="px-4 py-3.5 text-muted">{{ $booking->subService->name ?? '-' }}</td>
                                <td class="px-4 py-3.5 whitespace-nowrap tabular-nums">
                                    <div class="font-medium text-ink">{{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d M Y') }}</div>
                                    <div class="text-xs text-muted">{{ $booking->schedule ? \Carbon\Carbon::parse($booking->schedule->start_time)->format('H:i') . ' WIB' : '-' }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-ink">{{ $booking->schedule->trainer->name ?? '-' }}</td>
                                <td class="px-4 py-3.5 whitespace-nowrap font-semibold text-ink tabular-nums">
                                    Rp{{ number_format($booking->price_paid, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-right space-x-3">
                                    <button type="button"
                                            @click="openEdit($el)"
                                            data-url="{{ route('admin.bookings.update', $booking) }}"
                                            data-user="{{ $booking->user->name ?? 'Pasien' }}"
                                            data-date="{{ $booking->booking_date }}"
                                            data-time="{{ $booking->schedule ? substr($booking->schedule->start_time, 0, 5) : '09:00' }}"
                                            data-trainer="{{ $booking->schedule->trainer_id ?? '' }}"
                                            data-service="{{ $booking->sub_service_id }}"
                                            data-status="{{ $booking->status }}"
                                            class="text-xs font-semibold text-accent hover:underline">
                                        Ubah Jadwal
                                    </button>

                                    <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus data janji temu ini secara permanen?');">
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
    </section>

    {{-- MODAL EDIT JANJI TEMU --}}
    <div x-cloak x-show="editOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-ink/40" @click="editOpen = false"></div>

        <div class="relative bg-surface border border-line rounded-[10px] shadow-xl w-full max-w-lg z-10 overflow-hidden">
            <div class="px-6 py-4 border-b border-line flex items-center justify-between">
                <h3 class="font-display text-lg font-semibold text-ink">
                    Ubah Janji Temu — <span x-text="editData.userName"></span>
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
                            @foreach ($trainers as $t)
                                <option value="{{ $t->id }}">{{ $t->name }}</option>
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const master = document.getElementById('checkbox-master');
        const bulkForm = document.getElementById('form-bulk-reject');
        const bulkInput = document.getElementById('input-bulk-ids');
        const countSpan = document.getElementById('count-selected');

        function updateBulk() {
            const checkboxes = document.querySelectorAll('.booking-checkbox');
            const checked = document.querySelectorAll('.booking-checkbox:checked');
            const ids = Array.from(checked).map(cb => cb.value);

            if (bulkInput) bulkInput.value = ids.join(',');
            if (countSpan) countSpan.textContent = ids.length;
            if (bulkForm) bulkForm.style.display = ids.length > 0 ? 'block' : 'none';
            if (master) master.checked = checkboxes.length > 0 && checked.length === checkboxes.length;
        }

        if (master) {
            master.addEventListener('change', function () {
                document.querySelectorAll('.booking-checkbox').forEach(cb => { cb.checked = master.checked; });
                updateBulk();
            });
        }

        document.addEventListener('change', function (e) {
            if (e.target.classList.contains('booking-checkbox')) updateBulk();
        });
    });
</script>
@endpush
