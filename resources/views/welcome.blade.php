@extends('layouts.app')

@section('title', 'Klinik Hidroterapi Bayi & Perawatan Ibu')

@section('fullbleed')
@php
    $nonEmptyServices = $services->filter(fn ($s) => $s->subServices->isNotEmpty())->values();
    $allSubServices = $nonEmptyServices->flatMap(fn ($s) => $s->subServices);
    $totalSubCount = $allSubServices->count();

    if (!isset($livePreview)) {
        $fallbackSlots = [
            ['label' => 'Sesi Pagi', 'range' => '09:00 – 10:30 WIB', 'max' => 4, 'used' => 0, 'remaining' => 4, 'is_full' => false],
            ['label' => 'Sesi Siang', 'range' => '13:00 – 14:30 WIB', 'max' => 4, 'used' => 0, 'remaining' => 4, 'is_full' => false],
            ['label' => 'Sesi Sore', 'range' => '16:00 – 17:30 WIB', 'max' => 4, 'used' => 0, 'remaining' => 4, 'is_full' => false],
        ];
        $livePreview = [
            'today' => ['date' => now()->toDateString(), 'formatted' => now()->translatedFormat('l, d M Y'), 'slots' => $fallbackSlots],
            'tomorrow' => ['date' => now()->addDay()->toDateString(), 'formatted' => now()->addDay()->translatedFormat('l, d M Y'), 'slots' => $fallbackSlots],
        ];
    }
@endphp

{{-- BAND 1: HERO & LIVE SESSION AVAILABILITY --}}
<section class="bg-surface border-b border-line">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-16 lg:py-20 grid lg:grid-cols-12 gap-10 lg:gap-12 items-start">

        {{-- Left Column: Editorial Value Proposition --}}
        <div class="lg:col-span-7 space-y-6">
            <h1 class="font-editorial text-4xl sm:text-5xl lg:text-[52px] font-medium text-ink leading-[1.13]">
                Ruang hidroterapi bayi dan pemulihan ibu dengan sesi terjadwal.
            </h1>

            <p class="text-base sm:text-lg text-muted leading-relaxed max-w-[60ch]">
                Setiap kunjungan berlangsung dalam slot waktu 90 menit dengan kuota maksimal empat pasien per sesi. Bayi dan ibu mendapatkan pendampingan terapis yang tenang tanpa antrean ruang tunggu, dengan pembayaran yang baru ditagihkan setelah perawatan selesai.
            </p>

            <div class="flex flex-wrap items-center gap-3 pt-1">
                @guest
                    <a href="{{ route('register') }}"
                       class="bg-accent hover:bg-accent-hover text-white font-semibold px-6 py-3 rounded-md text-sm transition-colors">
                        Daftar & Jadwalkan Sesi
                    </a>
                @else
                    @php
                        $portalRoute = match(Auth::user()->role?->role_name) {
                            'admin' => route('admin.dashboard'),
                            'trainer' => route('trainer.dashboard'),
                            default => route('user.booking.create'),
                        };
                        $portalLabel = Auth::user()->role?->role_name === 'user' ? 'Buat Janji Temu' : 'Buka Workspace Klinik';
                    @endphp
                    <a href="{{ $portalRoute }}"
                       class="bg-accent hover:bg-accent-hover text-white font-semibold px-6 py-3 rounded-md text-sm transition-colors">
                        {{ $portalLabel }}
                    </a>
                @endguest

                <a href="{{ route('schedule.index') }}"
                   class="bg-surface hover:bg-canvas text-ink border border-line font-semibold px-5 py-3 rounded-md text-sm transition-colors">
                    Lihat Jadwal 7 Hari
                </a>
            </div>

            {{-- Operational Facts Strip --}}
            <dl class="pt-6 mt-2 border-t border-line grid grid-cols-3 gap-4 sm:gap-6">
                <div>
                    <dt class="text-xs text-muted">Pembagian waktu</dt>
                    <dd class="text-sm sm:text-base font-semibold text-ink mt-0.5 tabular-nums">3 sesi / hari</dd>
                </div>
                <div class="border-l border-line pl-4 sm:pl-6">
                    <dt class="text-xs text-muted">Kapasitas ruang</dt>
                    <dd class="text-sm sm:text-base font-semibold text-ink mt-0.5 tabular-nums">Maks. 4 pasien</dd>
                </div>
                <div class="border-l border-line pl-4 sm:pl-6">
                    <dt class="text-xs text-muted">Tagihan biaya</dt>
                    <dd class="text-sm sm:text-base font-semibold text-ink mt-0.5">Pasca-layanan</dd>
                </div>
            </dl>
        </div>

        {{-- Right Column: Live Clinic Slot Availability Module --}}
        <div class="lg:col-span-5 bg-canvas border border-line rounded-[10px] overflow-hidden"
             x-data="{ dayTab: 'today' }">

            <div class="bg-harbor text-white px-5 py-4 flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-semibold">Ketersediaan Kuota Klinik</h2>
                    <p class="text-xs text-slate-300 mt-0.5 tabular-nums"
                       x-text="dayTab === 'today' ? '{{ $livePreview['today']['formatted'] }}' : '{{ $livePreview['tomorrow']['formatted'] }}'">
                        {{ $livePreview['today']['formatted'] }}
                    </p>
                </div>

                <div class="inline-flex rounded-md bg-harbor-light p-0.5 border border-harbor-border text-xs font-medium" role="tablist">
                    <button type="button"
                            role="tab"
                            :aria-selected="(dayTab === 'today').toString()"
                            @click="dayTab = 'today'"
                            :class="dayTab === 'today' ? 'bg-surface text-ink font-semibold' : 'text-slate-300 hover:text-white'"
                            class="px-2.5 py-1 rounded transition-colors">
                        Hari Ini
                    </button>
                    <button type="button"
                            role="tab"
                            :aria-selected="(dayTab === 'tomorrow').toString()"
                            @click="dayTab = 'tomorrow'"
                            :class="dayTab === 'tomorrow' ? 'bg-surface text-ink font-semibold' : 'text-slate-300 hover:text-white'"
                            class="px-2.5 py-1 rounded transition-colors">
                        Besok
                    </button>
                </div>
            </div>

            @foreach(['today', 'tomorrow'] as $key)
                <div x-show="dayTab === '{{ $key }}'"
                     @if($key === 'tomorrow') x-cloak @endif
                     class="divide-y divide-line bg-surface">
                    @foreach($livePreview[$key]['slots'] as $slot)
                        <div class="px-5 py-4 space-y-2">
                            <div class="flex items-center justify-between gap-3 text-sm">
                                <div>
                                    <span class="font-semibold text-ink">{{ $slot['label'] }}</span>
                                    <span class="text-xs text-muted tabular-nums ml-2">{{ $slot['range'] }}</span>
                                </div>
                                @if($slot['is_full'])
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded bg-red-50 text-red-800 border border-red-200">
                                        Penuh
                                    </span>
                                @else
                                    <span class="text-xs font-semibold text-accent tabular-nums">
                                        {{ $slot['remaining'] }}/{{ $slot['max'] }} kuota tersedia
                                    </span>
                                @endif
                            </div>

                            <div class="flex gap-1.5" aria-hidden="true">
                                @for($i = 1; $i <= max(1, $slot['max']); $i++)
                                    <span class="h-1.5 flex-1 rounded-sm {{ $i <= $slot['used'] ? ($slot['is_full'] ? 'bg-red-500/80' : 'bg-accent') : 'bg-subtle' }}"></span>
                                @endfor
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach

            <div class="px-5 py-3.5 bg-canvas border-t border-line flex items-center justify-between text-xs">
                <span class="text-muted">Data diperbarui langsung dari jadwal aktif</span>
                <a href="{{ route('schedule.index') }}" class="font-semibold text-accent hover:underline">
                    Buka jadwal penuh
                </a>
            </div>
        </div>

    </div>
</section>

{{-- BAND 2: CLINICAL CARE PILLARS (Warm Sand Band, Architectural Hairlines) --}}
<section class="bg-sand border-b border-[#DDD6CE]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
        <div class="max-w-2xl mb-10">
            <h2 class="font-editorial text-2xl sm:text-3xl font-medium text-ink">
                Tiga fokus pendampingan di klinik kami
            </h2>
            <p class="text-sm sm:text-base text-muted mt-2 leading-relaxed">
                Seluruh prosedur disusun berdasarkan kelompok usia bayi, kebutuhan pernapasan anak, serta fase pemulihan ibu setelah persalinan.
            </p>
        </div>

        <div class="grid md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-[#DDD6CE] border-t border-[#DDD6CE] pt-6">
            <div class="py-5 md:py-2 md:pr-8 space-y-2.5">
                <h3 class="text-base font-semibold text-ink">Hidroterapi & Stimulasi Bayi</h3>
                <p class="text-sm text-muted leading-relaxed">
                    Latihan gerak di kolam air hangat bersuhu terkontrol dan pijat bayi usia 0–24 bulan untuk membantu relaksasi otot, pola tidur malam, serta koordinasi motorik.
                </p>
            </div>

            <div class="py-5 md:py-2 md:px-8 space-y-2.5">
                <h3 class="text-base font-semibold text-ink">Terapi Pernapasan & Perawatan Anak</h3>
                <p class="text-sm text-muted leading-relaxed">
                    Penanganan pendukung batuk-pilek ringan melalui terapi uap, penyinaran hangat, dan pijat dada pediatrik untuk melonggarkan jalan napas anak.
                </p>
            </div>

            <div class="py-5 md:py-2 md:pl-8 space-y-2.5">
                <h3 class="text-base font-semibold text-ink">Laktasi & Pemulihan Pascamelahirkan</h3>
                <p class="text-sm text-muted leading-relaxed">
                    Pijat oksitosin/laktasi untuk kelancaran ASI, pijat ibu hamil, serta paket pemulihan 7 hingga 14 hari berturut-turut dengan jadwal sesi yang dipesan sekaligus.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- BAND 3: INTERACTIVE CLINICAL TARIFF DIRECTORY --}}
<section id="layanan" class="scroll-mt-20 bg-surface border-b border-line">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-14 sm:py-18"
         x-data="{ activeCat: 'all' }">

        <div class="grid lg:grid-cols-12 gap-10 items-start">

            {{-- Left Category Selector Rail --}}
            <div class="lg:col-span-4 lg:sticky lg:top-24 space-y-5">
                <div>
                    <h2 class="font-editorial text-2xl sm:text-3xl font-medium text-ink">
                        Direktori layanan & tarif resmi
                    </h2>
                    <p class="text-sm text-muted mt-2 leading-relaxed">
                        Harga berikut diambil langsung dari sistem pendaftaran klinik. Tidak ada biaya tambahan tersembunyi saat sesi berakhir.
                    </p>
                </div>

                @if($nonEmptyServices->isNotEmpty())
                    <nav class="space-y-1 border-t border-line pt-4" aria-label="Filter kategori layanan">
                        <button type="button"
                                @click="activeCat = 'all'"
                                :class="activeCat === 'all' ? 'bg-harbor text-white font-semibold' : 'text-ink hover:bg-canvas'"
                                class="w-full px-3.5 py-2.5 rounded-md text-sm flex items-center justify-between transition-colors text-left">
                            <span>Semua Kategori</span>
                            <span class="text-xs tabular-nums opacity-80">{{ $totalSubCount }}</span>
                        </button>

                        @foreach($nonEmptyServices as $service)
                            <button type="button"
                                    @click="activeCat = '{{ $service->id }}'"
                                    :class="activeCat === '{{ $service->id }}' ? 'bg-harbor text-white font-semibold' : 'text-ink hover:bg-canvas'"
                                    class="w-full px-3.5 py-2.5 rounded-md text-sm flex items-center justify-between transition-colors text-left">
                                <span>{{ $service->name }}</span>
                                <span class="text-xs tabular-nums opacity-80">{{ $service->subServices->count() }}</span>
                            </button>
                        @endforeach
                    </nav>
                @endif
            </div>

            {{-- Right Tariff Ledger --}}
            <div class="lg:col-span-8 space-y-8">
                @forelse($nonEmptyServices as $service)
                    <div x-show="activeCat === 'all' || activeCat === '{{ $service->id }}'"
                         class="border border-line rounded-[10px] overflow-hidden bg-surface">

                        <div class="px-5 py-3.5 bg-canvas border-b border-line flex items-center justify-between">
                            <h3 class="font-semibold text-sm sm:text-base text-ink">{{ $service->name }}</h3>
                            <span class="text-xs text-muted tabular-nums">{{ $service->subServices->count() }} layanan</span>
                        </div>

                        <div class="divide-y divide-line">
                            @foreach($service->subServices as $sub)
                                <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-4 hover:bg-canvas/50 transition-colors">
                                    <div class="min-w-0">
                                        <div class="text-sm font-medium text-ink">{{ $sub->name }}</div>
                                        @if($sub->age_range || $sub->package_duration)
                                            <div class="text-xs text-muted mt-0.5">
                                                @if($sub->age_range) Kelompok usia {{ $sub->age_range }}@endif{{ ($sub->age_range && $sub->package_duration) ? ', ' : '' }}@if($sub->package_duration)paket {{ $sub->package_duration }} berturut-turut @endif
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex items-center justify-between sm:justify-end gap-4 shrink-0">
                                        <span class="text-sm font-semibold text-ink tabular-nums">
                                            Rp{{ number_format($sub->price, 0, ',', '.') }}
                                        </span>
                                        @auth
                                            @if(Auth::user()->role?->role_name === 'user')
                                                <a href="{{ route('user.booking.create', ['sub_service_id' => $sub->id]) }}"
                                                   class="text-xs font-semibold text-accent hover:bg-accent-soft border border-accent/30 px-3 py-1.5 rounded-md transition-colors">
                                                    Pilih
                                                </a>
                                            @endif
                                        @else
                                            <a href="{{ route('login') }}"
                                               class="text-xs font-medium text-muted hover:text-accent border border-line hover:border-accent/40 px-3 py-1.5 rounded-md transition-colors">
                                                Pesan
                                            </a>
                                        @endauth
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="border border-line rounded-[10px] p-8 text-sm text-muted bg-canvas">
                        Katalog layanan belum diisi pada database klinik.
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</section>

{{-- BAND 4: CHRONOLOGICAL APPOINTMENT WORKFLOW & CLOSING ACTION --}}
<section id="alur" class="scroll-mt-20 bg-canvas">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-14 sm:py-16 space-y-12">

        <div class="max-w-2xl">
            <h2 class="font-editorial text-2xl sm:text-3xl font-medium text-ink">
                Alur kunjungan dari pemesanan hingga selesai
            </h2>
            <p class="text-sm text-muted mt-2 leading-relaxed">
                Dirancang sederhana agar orang tua cukup memilih waktu luang dan datang tepat pada jam sesi.
            </p>
        </div>

        <ol class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <li class="bg-surface border border-line rounded-[10px] p-5 space-y-2.5">
                <span class="w-7 h-7 rounded-md bg-harbor text-white text-xs font-semibold inline-flex items-center justify-center tabular-nums">1</span>
                <h3 class="font-semibold text-base text-ink">Ajukan layanan & sesi</h3>
                <p class="text-sm text-muted leading-relaxed">
                    Pilih jenis perawatan serta slot pagi, siang, atau sore yang masih memiliki kuota kosong.
                </p>
            </li>

            <li class="bg-surface border border-line rounded-[10px] p-5 space-y-2.5">
                <span class="w-7 h-7 rounded-md bg-harbor text-white text-xs font-semibold inline-flex items-center justify-center tabular-nums">2</span>
                <h3 class="font-semibold text-base text-ink">Penugasan terapis</h3>
                <p class="text-sm text-muted leading-relaxed">
                    Admin klinik memverifikasi ketersediaan ruang dan menetapkan terapis untuk jadwal Anda.
                </p>
            </li>

            <li class="bg-surface border border-line rounded-[10px] p-5 space-y-2.5">
                <span class="w-7 h-7 rounded-md bg-harbor text-white text-xs font-semibold inline-flex items-center justify-center tabular-nums">3</span>
                <h3 class="font-semibold text-base text-ink">Pelaksanaan terapi</h3>
                <p class="text-sm text-muted leading-relaxed">
                    Perawatan berlangsung selama sesi. Setelah tuntas, terapis menandai kunjungan selesai.
                </p>
            </li>

            <li class="bg-surface border border-line rounded-[10px] p-5 space-y-2.5">
                <span class="w-7 h-7 rounded-md bg-harbor text-white text-xs font-semibold inline-flex items-center justify-center tabular-nums">4</span>
                <h3 class="font-semibold text-base text-ink">Pembayaran pasca-sesi</h3>
                <p class="text-sm text-muted leading-relaxed">
                    Konfirmasi pelunasan tagihan dari portal akun Anda dan admin menutup transaksi.
                </p>
            </li>
        </ol>

        {{-- Calm Clinical Closing Strip --}}
        <div class="bg-harbor text-white rounded-[10px] p-7 sm:p-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-1.5 max-w-xl">
                <h3 class="font-editorial text-2xl font-medium text-white">
                    Periksa kuota sesi minggu ini sebelum berkunjung.
                </h3>
                <p class="text-sm text-slate-300">
                    Anda dapat melihat sisa kapasitas per sesi tanpa harus membuat akun terlebih dahulu.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('schedule.index') }}"
                   class="bg-harbor-light hover:bg-harbor-border border border-harbor-border text-white font-semibold px-5 py-2.5 rounded-md text-sm transition-colors">
                    Cek Papan Jadwal
                </a>
                @guest
                    <a href="{{ route('register') }}"
                       class="bg-accent hover:bg-accent-hover text-white font-semibold px-5 py-2.5 rounded-md text-sm transition-colors">
                        Daftar Pasien Baru
                    </a>
                @endguest
            </div>
        </div>

    </div>
</section>
@endsection
