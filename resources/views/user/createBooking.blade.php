@extends('layouts.app')

@section('title', 'Buat Janji Temu')

@section('content')
<div class="max-w-3xl space-y-8">
    <div>
        <h1 class="font-display text-2xl sm:text-3xl font-semibold text-ink">Buat Janji Temu</h1>
        <p class="text-sm text-muted mt-1">
            Pilih jenis perawatan dan tanggal kunjungan untuk melihat ketersediaan sesi.
        </p>
    </div>

    {{-- Langkah 1: Pilih Layanan & Tanggal --}}
    <section class="bg-surface border border-line rounded-[10px] p-6">
        <h2 class="text-base font-semibold text-ink pb-3 mb-5 border-b border-line">
            1. Layanan dan Tanggal Kunjungan
        </h2>

        <form action="{{ route('user.booking.find_sessions') }}" method="POST" class="space-y-6">
            @csrf

            <div class="space-y-5">
                @forelse ($services as $service)
                    @if($service->subServices->isNotEmpty())
                        <div>
                            <h3 class="text-xs font-semibold text-muted mb-2">{{ $service->name }}</h3>
                            <div class="border border-line rounded-lg divide-y divide-line overflow-hidden">
                                @foreach ($service->subServices as $subService)
                                    <label class="flex items-center justify-between gap-4 px-4 py-3 cursor-pointer hover:bg-canvas transition-colors">
                                        <span class="flex items-start gap-3">
                                            <input type="radio"
                                                   name="sub_service_id"
                                                   value="{{ $subService->id }}"
                                                   required
                                                   class="mt-1 text-accent focus:ring-accent border-line"
                                                   @checked(old('sub_service_id', $selectedSubServiceId) == $subService->id)>
                                            <span>
                                                <span class="block text-sm font-medium text-ink">{{ $subService->name }}</span>
                                                @if($subService->age_range || $subService->package_duration)
                                                    <span class="block text-xs text-muted mt-0.5">
                                                        @if($subService->age_range) Usia {{ $subService->age_range }} @endif
                                                        @if($subService->age_range && $subService->package_duration) — @endif
                                                        @if($subService->package_duration) Paket {{ $subService->package_duration }} berturut-turut @endif
                                                    </span>
                                                @endif
                                            </span>
                                        </span>
                                        <span class="text-sm font-semibold text-ink tabular-nums shrink-0">
                                            Rp{{ number_format($subService->price, 0, ',', '.') }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @empty
                    <p class="text-sm text-muted">Belum ada data layanan yang dapat dipilih.</p>
                @endforelse
            </div>

            <div class="grid sm:grid-cols-2 gap-4 items-end pt-2">
                <div>
                    <label for="booking_date" class="block text-sm font-medium text-ink mb-1.5">Tanggal Mulai Sesi</label>
                    <input type="date"
                           id="booking_date"
                           name="booking_date"
                           required
                           min="{{ date('Y-m-d') }}"
                           value="{{ old('booking_date', $selectedDate ?? date('Y-m-d')) }}"
                           class="w-full px-3.5 py-2.5 text-sm bg-surface border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-accent">
                    @error('booking_date')
                        <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:text-right">
                    <button type="submit"
                            class="w-full sm:w-auto bg-accent hover:bg-accent-hover text-white font-semibold py-2.5 px-5 rounded-lg text-sm transition-colors">
                        Cek Ketersediaan Sesi
                    </button>
                </div>
            </div>
        </form>
    </section>

    {{-- Langkah 2: Pilih Slot Sesi --}}
    @if(!is_null($availableSessions))
        <section class="bg-surface border border-line rounded-[10px] p-6">
            <div class="pb-3 mb-5 border-b border-line flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                <h2 class="text-base font-semibold text-ink">
                    2. Pilih Jam Sesi — {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('l, d F Y') }}
                </h2>
                <span class="text-xs text-muted">Terapis ditetapkan saat konfirmasi admin</span>
            </div>

            @if ($availableSessions->isEmpty())
                <div class="py-6 text-center space-y-1">
                    <p class="text-sm font-medium text-ink">Seluruh slot pada tanggal tersebut telah penuh.</p>
                    <p class="text-xs text-muted">Silakan pilih tanggal kunjungan lain pada formulir di atas.</p>
                </div>
            @else
                <div class="grid sm:grid-cols-3 gap-4">
                    @foreach ($availableSessions as $session)
                        <form action="{{ route('user.booking.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="schedule_id" value="{{ $session->id }}">
                            <input type="hidden" name="sub_service_id" value="{{ $selectedSubServiceId }}">

                            <button type="submit"
                                    class="w-full text-left p-4 rounded-lg border border-line hover:border-accent hover:bg-accent-soft/50 transition-colors focus:outline-none focus:ring-2 focus:ring-accent group">
                                <div class="text-base font-semibold text-ink tabular-nums group-hover:text-accent">
                                    {{ \Carbon\Carbon::parse($session->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($session->end_time)->format('H:i') }} WIB
                                </div>
                                <div class="text-xs text-muted mt-1 tabular-nums">
                                    Tersisa {{ $session->sisa_kapasitas }} dari {{ $session->max_capacity }} kuota
                                </div>
                                <div class="mt-3 text-xs font-semibold text-accent">
                                    Ajukan sesi ini
                                </div>
                            </button>
                        </form>
                    @endforeach
                </div>
            @endif
        </section>
    @endif
</div>
@endsection
