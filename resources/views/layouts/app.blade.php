<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — Baby Spa Clinic</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Source+Serif+4:opsz,wght@8..60,500;8..60,600&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        canvas: '#F4F7F8',
                        surface: '#FFFFFF',
                        subtle: '#E8EFF2',
                        sand: '#F3EFEA',
                        harbor: {
                            DEFAULT: '#0F2937',
                            light: '#17384A',
                            border: '#22475B',
                        },
                        ink: '#0F2937',
                        muted: '#4F6470',
                        line: '#D7E1E6',
                        accent: {
                            DEFAULT: '#0D6E6E',
                            hover: '#095454',
                            soft: '#E3F2F1',
                            bright: '#2DD4BF',
                        }
                    },
                    fontFamily: {
                        sans: ['"Figtree"', 'system-ui', '-apple-system', 'sans-serif'],
                        serif: ['"Source Serif 4"', 'Georgia', 'serif'],
                    }
                }
            }
        }
    </script>

    <style>
        :root {
            --bg-canvas: #F4F7F8;
            --bg-surface: #FFFFFF;
            --bg-subtle: #E8EFF2;
            --bg-sand: #F3EFEA;
            --ink-harbor: #0F2937;
            --ink-muted: #4F6470;
            --border-line: #D7E1E6;
            --accent-lagoon: #0D6E6E;
            --accent-lagoon-hover: #095454;
        }

        [x-cloak] { display: none !important; }

        body {
            background-color: var(--bg-canvas);
            color: var(--ink-harbor);
            font-family: 'Figtree', system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }

        /* Editorial serif reserved for public hero & major editorial headings */
        .font-editorial {
            font-family: 'Source Serif 4', Georgia, serif;
            letter-spacing: -0.015em;
        }

        /* Crisp geometric sans for app workspace titles */
        .font-display {
            font-family: 'Figtree', system-ui, sans-serif;
            letter-spacing: -0.02em;
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-canvas text-ink antialiased"
      x-data="{
          collapsed: localStorage.getItem('bsc_nav_collapsed') === '1',
          mobileOpen: false,
          toggleCollapse() {
              this.collapsed = !this.collapsed;
              localStorage.setItem('bsc_nav_collapsed', this.collapsed ? '1' : '0');
          }
      }"
      @keydown.escape.window="mobileOpen = false">

    @auth
        @php
            $roleName = Auth::user()->role?->role_name ?? 'user';
            $roleLabels = [
                'admin' => 'Administrasi Klinik',
                'trainer' => 'Terapis Klinis',
                'user' => 'Portal Pasien',
            ];
            $roleLabel = $roleLabels[$roleName] ?? 'Portal Pasien';

            if ($roleName === 'admin') {
                $dashboardUrl = route('admin.dashboard');
                $isDashboardActive = request()->routeIs('admin.dashboard', 'admin.bookings.*');
                $dashboardLabel = 'Antrean & Konfirmasi';
            } elseif ($roleName === 'trainer') {
                $dashboardUrl = route('trainer.dashboard');
                $isDashboardActive = request()->routeIs('trainer.dashboard', 'trainer.sessions');
                $dashboardLabel = 'Tugas Hari Ini';
            } else {
                $dashboardUrl = route('user.dashboard');
                $isDashboardActive = request()->routeIs('user.dashboard');
                $dashboardLabel = 'Ringkasan & Tarif';
            }
        @endphp

        <div class="min-h-screen flex flex-col lg:flex-row">

            {{-- Mobile Header Bar --}}
            <header class="lg:hidden sticky top-0 z-40 bg-harbor text-white px-4 h-14 flex items-center justify-between border-b border-harbor-border">
                <a href="{{ $dashboardUrl }}" class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-md bg-accent text-white flex items-center justify-center">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c-4.5 5-7 8.5-7 12a7 7 0 0014 0c0-3.5-2.5-7-7-12z"/>
                        </svg>
                    </span>
                    <span class="font-semibold text-sm tracking-tight">Baby Spa Clinic</span>
                </a>

                <button type="button"
                        @click="mobileOpen = true"
                        :aria-expanded="mobileOpen.toString()"
                        aria-controls="mobile-navigation"
                        aria-label="Buka menu navigasi"
                        class="w-10 h-10 rounded-md border border-harbor-border flex items-center justify-center text-white/90 hover:bg-harbor-light focus:outline-none focus:ring-2 focus:ring-accent-bright">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                </button>
            </header>

            {{-- Mobile Slide-Over Navigation --}}
            <div x-cloak x-show="mobileOpen" class="lg:hidden fixed inset-0 z-50 flex" role="dialog" aria-modal="true" id="mobile-navigation">
                <div class="fixed inset-0 bg-harbor/60" @click="mobileOpen = false"></div>

                <aside class="relative w-72 max-w-[85vw] bg-harbor text-white flex flex-col h-full z-10 shadow-2xl">
                    <div class="h-14 px-4 border-b border-harbor-border flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-md bg-accent text-white flex items-center justify-center">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c-4.5 5-7 8.5-7 12a7 7 0 0014 0c0-3.5-2.5-7-7-12z"/>
                                </svg>
                            </span>
                            <span class="font-semibold text-sm">Baby Spa Clinic</span>
                        </div>
                        <button type="button"
                                @click="mobileOpen = false"
                                aria-label="Tutup menu navigasi"
                                class="w-9 h-9 rounded-md flex items-center justify-center text-slate-300 hover:bg-harbor-light hover:text-white focus:outline-none focus:ring-2 focus:ring-accent-bright">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div class="px-4 py-3.5 border-b border-harbor-border bg-harbor-light/50">
                        <div class="text-sm font-semibold text-white truncate">{{ Auth::user()->name }}</div>
                        <div class="text-xs text-slate-300 mt-0.5">{{ $roleLabel }}</div>
                    </div>

                    <nav class="flex-1 p-3 space-y-1 overflow-y-auto" aria-label="Menu utama mobile">
                        <a href="{{ $dashboardUrl }}"
                           class="min-h-[44px] px-3 py-2.5 rounded-md flex items-center gap-3 text-sm transition-colors {{ $isDashboardActive ? 'bg-harbor-light text-white font-semibold border-l-2 border-accent-bright' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                            <svg class="w-5 h-5 shrink-0 {{ $isDashboardActive ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z"/>
                            </svg>
                            <span>{{ $dashboardLabel }}</span>
                        </a>

                        @if($roleName === 'admin')
                            <a href="{{ route('schedule.index') }}"
                               class="min-h-[44px] px-3 py-2.5 rounded-md flex items-center gap-3 text-sm transition-colors {{ request()->routeIs('schedule.index') ? 'bg-harbor-light text-white font-semibold border-l-2 border-accent-bright' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('schedule.index') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h10M4 18h10"/>
                                </svg>
                                <span>Jadwal Operasional</span>
                            </a>
                            <a href="{{ route('admin.history.all') }}"
                               class="min-h-[44px] px-3 py-2.5 rounded-md flex items-center gap-3 text-sm transition-colors {{ request()->routeIs('admin.history.*') ? 'bg-harbor-light text-white font-semibold border-l-2 border-accent-bright' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.history.*') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 7h6m-6 4h4"/>
                                </svg>
                                <span>Arsip Transaksi</span>
                            </a>
                            <a href="{{ route('admin.leaves.index') }}"
                               class="min-h-[44px] px-3 py-2.5 rounded-md flex items-center gap-3 text-sm transition-colors {{ request()->routeIs('admin.leaves.*') ? 'bg-harbor-light text-white font-semibold border-l-2 border-accent-bright' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.leaves.*') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>Izin Terapis</span>
                            </a>
                        @elseif($roleName === 'trainer')
                            <a href="{{ route('trainer.schedule') }}"
                               class="min-h-[44px] px-3 py-2.5 rounded-md flex items-center gap-3 text-sm transition-colors {{ request()->routeIs('trainer.schedule') ? 'bg-harbor-light text-white font-semibold border-l-2 border-accent-bright' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('trainer.schedule') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>Jadwal Mendatang</span>
                            </a>
                            <a href="{{ route('schedule.index') }}"
                               class="min-h-[44px] px-3 py-2.5 rounded-md flex items-center gap-3 text-sm transition-colors {{ request()->routeIs('schedule.index') ? 'bg-harbor-light text-white font-semibold border-l-2 border-accent-bright' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('schedule.index') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h10M4 18h10"/>
                                </svg>
                                <span>Papan Jadwal 7 Hari</span>
                            </a>
                            <a href="{{ route('trainer.leaves.create') }}"
                               class="min-h-[44px] px-3 py-2.5 rounded-md flex items-center gap-3 text-sm transition-colors {{ request()->routeIs('trainer.leaves.*') ? 'bg-harbor-light text-white font-semibold border-l-2 border-accent-bright' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('trainer.leaves.*') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                <span>Pengajuan Izin</span>
                            </a>
                            <a href="{{ route('trainer.history') }}"
                               class="min-h-[44px] px-3 py-2.5 rounded-md flex items-center gap-3 text-sm transition-colors {{ request()->routeIs('trainer.history') ? 'bg-harbor-light text-white font-semibold border-l-2 border-accent-bright' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('trainer.history') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Riwayat Pelayanan</span>
                            </a>
                        @else
                            <a href="{{ route('schedule.index') }}"
                               class="min-h-[44px] px-3 py-2.5 rounded-md flex items-center gap-3 text-sm transition-colors {{ request()->routeIs('schedule.index') ? 'bg-harbor-light text-white font-semibold border-l-2 border-accent-bright' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('schedule.index') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h10M4 18h10"/>
                                </svg>
                                <span>Jadwal & Kuota Sesi</span>
                            </a>
                            <a href="{{ route('user.booking.create') }}"
                               class="min-h-[44px] px-3 py-2.5 rounded-md flex items-center gap-3 text-sm transition-colors {{ request()->routeIs('user.booking.create', 'user.booking.find_sessions') ? 'bg-harbor-light text-white font-semibold border-l-2 border-accent-bright' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('user.booking.create', 'user.booking.find_sessions') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                </svg>
                                <span>Buat Janji Temu</span>
                            </a>
                            <a href="{{ route('user.booking.index') }}"
                               class="min-h-[44px] px-3 py-2.5 rounded-md flex items-center gap-3 text-sm transition-colors {{ request()->routeIs('user.booking.index') ? 'bg-harbor-light text-white font-semibold border-l-2 border-accent-bright' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('user.booking.index') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>Janji Temu Saya</span>
                            </a>
                        @endif

                        <div class="pt-3 mt-3 border-t border-harbor-border">
                            <a href="{{ route('profile.edit') }}"
                               class="min-h-[44px] px-3 py-2.5 rounded-md flex items-center gap-3 text-sm transition-colors {{ request()->routeIs('profile.*') ? 'bg-harbor-light text-white font-semibold border-l-2 border-accent-bright' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('profile.*') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span>Pengaturan Akun</span>
                            </a>
                        </div>
                    </nav>

                    <div class="p-3 border-t border-harbor-border">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full min-h-[44px] px-3 py-2.5 rounded-md flex items-center gap-3 text-sm text-rose-300 hover:bg-rose-950/60 hover:text-rose-200 transition-colors">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1"/>
                                </svg>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </aside>
            </div>

            {{-- Desktop Architectural Sidebar (Deep Harbor Matte) --}}
            <aside :class="collapsed ? 'w-[72px]' : 'w-64'"
                   class="hidden lg:flex flex-col shrink-0 bg-harbor text-white h-screen sticky top-0 transition-[width] duration-200 select-none">

                <div class="h-16 px-4 border-b border-harbor-border flex items-center justify-between gap-2">
                    <a href="{{ $dashboardUrl }}" class="flex items-center gap-3 min-w-0" title="Baby Spa Clinic">
                        <span class="w-9 h-9 rounded-md bg-accent text-white flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c-4.5 5-7 8.5-7 12a7 7 0 0014 0c0-3.5-2.5-7-7-12z"/>
                            </svg>
                        </span>
                        <div x-show="!collapsed" class="truncate">
                            <div class="font-semibold text-[15px] leading-tight text-white truncate">Baby Spa Clinic</div>
                            <div class="text-xs text-slate-400 truncate mt-0.5">{{ $roleLabel }}</div>
                        </div>
                    </a>

                    <button type="button"
                            @click="toggleCollapse()"
                            :aria-expanded="(!collapsed).toString()"
                            :aria-label="collapsed ? 'Perluas bilah navigasi' : 'Ciutkan bilah navigasi'"
                            class="w-7 h-7 rounded-md flex items-center justify-center text-slate-400 hover:text-white hover:bg-harbor-light shrink-0 focus:outline-none focus:ring-2 focus:ring-accent-bright">
                        <svg class="w-4 h-4 transition-transform" :class="collapsed ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                </div>

                <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto" aria-label="Menu utama">
                    <div x-show="!collapsed" class="px-3 pb-1.5 text-[11px] font-medium text-slate-400">Operasional</div>

                    <a href="{{ $dashboardUrl }}"
                       title="{{ $dashboardLabel }}"
                       class="min-h-[40px] px-3 py-2 rounded-md flex items-center gap-3 text-sm transition-colors relative {{ $isDashboardActive ? 'bg-harbor-light text-white font-semibold' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                        @if($isDashboardActive)
                            <span class="absolute left-0 top-2 bottom-2 w-[3px] bg-accent-bright rounded-r"></span>
                        @endif
                        <svg class="w-[18px] h-[18px] shrink-0 {{ $isDashboardActive ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z"/>
                        </svg>
                        <span x-show="!collapsed" class="truncate">{{ $dashboardLabel }}</span>
                    </a>

                    @if($roleName === 'admin')
                        <a href="{{ route('schedule.index') }}"
                           title="Jadwal Operasional"
                           class="min-h-[40px] px-3 py-2 rounded-md flex items-center gap-3 text-sm transition-colors relative {{ request()->routeIs('schedule.index') ? 'bg-harbor-light text-white font-semibold' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                            @if(request()->routeIs('schedule.index'))
                                <span class="absolute left-0 top-2 bottom-2 w-[3px] bg-accent-bright rounded-r"></span>
                            @endif
                            <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('schedule.index') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h10M4 18h10"/>
                            </svg>
                            <span x-show="!collapsed" class="truncate">Jadwal Operasional</span>
                        </a>

                        <a href="{{ route('admin.history.all') }}"
                           title="Arsip Transaksi"
                           class="min-h-[40px] px-3 py-2 rounded-md flex items-center gap-3 text-sm transition-colors relative {{ request()->routeIs('admin.history.*') ? 'bg-harbor-light text-white font-semibold' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                            @if(request()->routeIs('admin.history.*'))
                                <span class="absolute left-0 top-2 bottom-2 w-[3px] bg-accent-bright rounded-r"></span>
                            @endif
                            <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.history.*') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 7h6m-6 4h4"/>
                            </svg>
                            <span x-show="!collapsed" class="truncate">Arsip Transaksi</span>
                        </a>

                        <a href="{{ route('admin.leaves.index') }}"
                           title="Izin Terapis"
                           class="min-h-[40px] px-3 py-2 rounded-md flex items-center gap-3 text-sm transition-colors relative {{ request()->routeIs('admin.leaves.*') ? 'bg-harbor-light text-white font-semibold' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                            @if(request()->routeIs('admin.leaves.*'))
                                <span class="absolute left-0 top-2 bottom-2 w-[3px] bg-accent-bright rounded-r"></span>
                            @endif
                            <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.leaves.*') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span x-show="!collapsed" class="truncate">Izin Terapis</span>
                        </a>

                    @elseif($roleName === 'trainer')
                        <a href="{{ route('trainer.schedule') }}"
                           title="Jadwal Mendatang"
                           class="min-h-[40px] px-3 py-2 rounded-md flex items-center gap-3 text-sm transition-colors relative {{ request()->routeIs('trainer.schedule') ? 'bg-harbor-light text-white font-semibold' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                            @if(request()->routeIs('trainer.schedule'))
                                <span class="absolute left-0 top-2 bottom-2 w-[3px] bg-accent-bright rounded-r"></span>
                            @endif
                            <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('trainer.schedule') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span x-show="!collapsed" class="truncate">Jadwal Mendatang</span>
                        </a>

                        <a href="{{ route('schedule.index') }}"
                           title="Papan Jadwal 7 Hari"
                           class="min-h-[40px] px-3 py-2 rounded-md flex items-center gap-3 text-sm transition-colors relative {{ request()->routeIs('schedule.index') ? 'bg-harbor-light text-white font-semibold' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                            @if(request()->routeIs('schedule.index'))
                                <span class="absolute left-0 top-2 bottom-2 w-[3px] bg-accent-bright rounded-r"></span>
                            @endif
                            <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('schedule.index') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h10M4 18h10"/>
                            </svg>
                            <span x-show="!collapsed" class="truncate">Papan Jadwal 7 Hari</span>
                        </a>

                        <a href="{{ route('trainer.leaves.create') }}"
                           title="Pengajuan Izin"
                           class="min-h-[40px] px-3 py-2 rounded-md flex items-center gap-3 text-sm transition-colors relative {{ request()->routeIs('trainer.leaves.*') ? 'bg-harbor-light text-white font-semibold' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                            @if(request()->routeIs('trainer.leaves.*'))
                                <span class="absolute left-0 top-2 bottom-2 w-[3px] bg-accent-bright rounded-r"></span>
                            @endif
                            <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('trainer.leaves.*') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            <span x-show="!collapsed" class="truncate">Pengajuan Izin</span>
                        </a>

                        <a href="{{ route('trainer.history') }}"
                           title="Riwayat Pelayanan"
                           class="min-h-[40px] px-3 py-2 rounded-md flex items-center gap-3 text-sm transition-colors relative {{ request()->routeIs('trainer.history') ? 'bg-harbor-light text-white font-semibold' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                            @if(request()->routeIs('trainer.history'))
                                <span class="absolute left-0 top-2 bottom-2 w-[3px] bg-accent-bright rounded-r"></span>
                            @endif
                            <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('trainer.history') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span x-show="!collapsed" class="truncate">Riwayat Pelayanan</span>
                        </a>

                    @else
                        <a href="{{ route('schedule.index') }}"
                           title="Jadwal & Kuota Sesi"
                           class="min-h-[40px] px-3 py-2 rounded-md flex items-center gap-3 text-sm transition-colors relative {{ request()->routeIs('schedule.index') ? 'bg-harbor-light text-white font-semibold' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                            @if(request()->routeIs('schedule.index'))
                                <span class="absolute left-0 top-2 bottom-2 w-[3px] bg-accent-bright rounded-r"></span>
                            @endif
                            <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('schedule.index') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h10M4 18h10"/>
                            </svg>
                            <span x-show="!collapsed" class="truncate">Jadwal & Kuota Sesi</span>
                        </a>

                        <a href="{{ route('user.booking.create') }}"
                           title="Buat Janji Temu"
                           class="min-h-[40px] px-3 py-2 rounded-md flex items-center gap-3 text-sm transition-colors relative {{ request()->routeIs('user.booking.create', 'user.booking.find_sessions') ? 'bg-harbor-light text-white font-semibold' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                            @if(request()->routeIs('user.booking.create', 'user.booking.find_sessions'))
                                <span class="absolute left-0 top-2 bottom-2 w-[3px] bg-accent-bright rounded-r"></span>
                            @endif
                            <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('user.booking.create', 'user.booking.find_sessions') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span x-show="!collapsed" class="truncate">Buat Janji Temu</span>
                        </a>

                        <a href="{{ route('user.booking.index') }}"
                           title="Janji Temu Saya"
                           class="min-h-[40px] px-3 py-2 rounded-md flex items-center gap-3 text-sm transition-colors relative {{ request()->routeIs('user.booking.index') ? 'bg-harbor-light text-white font-semibold' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                            @if(request()->routeIs('user.booking.index'))
                                <span class="absolute left-0 top-2 bottom-2 w-[3px] bg-accent-bright rounded-r"></span>
                            @endif
                            <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('user.booking.index') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span x-show="!collapsed" class="truncate">Janji Temu Saya</span>
                        </a>
                    @endif

                    <div class="pt-4 mt-4 border-t border-harbor-border">
                        <div x-show="!collapsed" class="px-3 pb-1.5 text-[11px] font-medium text-slate-400">Preferensi</div>
                        <a href="{{ route('profile.edit') }}"
                           title="Pengaturan Akun"
                           class="min-h-[40px] px-3 py-2 rounded-md flex items-center gap-3 text-sm transition-colors relative {{ request()->routeIs('profile.*') ? 'bg-harbor-light text-white font-semibold' : 'text-slate-300 hover:bg-harbor-light/60 hover:text-white' }}">
                            @if(request()->routeIs('profile.*'))
                                <span class="absolute left-0 top-2 bottom-2 w-[3px] bg-accent-bright rounded-r"></span>
                            @endif
                            <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('profile.*') ? 'text-accent-bright' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span x-show="!collapsed" class="truncate">Pengaturan Akun</span>
                        </a>
                        <a href="{{ route('home') }}"
                           title="Halaman Depan Klinik"
                           class="min-h-[40px] px-3 py-2 rounded-md flex items-center gap-3 text-sm text-slate-300 hover:bg-harbor-light/60 hover:text-white transition-colors">
                            <svg class="w-[18px] h-[18px] shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            <span x-show="!collapsed" class="truncate">Beranda Publik</span>
                        </a>
                    </div>
                </nav>

                <div class="p-3 border-t border-harbor-border bg-black/10">
                    <div x-show="!collapsed" class="px-2.5 py-1.5 mb-1">
                        <div class="text-xs font-semibold text-white truncate">{{ Auth::user()->name }}</div>
                        <div class="text-[11px] text-slate-400 truncate">{{ Auth::user()->email }}</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                title="Keluar"
                                aria-label="Keluar dari akun"
                                class="w-full min-h-[38px] px-2.5 py-1.5 rounded-md flex items-center gap-3 text-xs font-medium text-slate-300 hover:text-rose-200 hover:bg-rose-950/60 transition-colors">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1"/>
                            </svg>
                            <span x-show="!collapsed">Keluar dari Sesi</span>
                        </button>
                    </form>
                </div>
            </aside>

            {{-- Authenticated Workspace Column --}}
            <div class="flex-1 flex flex-col min-w-0">
                {{-- Top Context Header Bar (Desktop) --}}
                <header class="hidden lg:flex h-16 bg-surface border-b border-line px-8 items-center justify-between shrink-0">
                    <div class="flex items-center gap-3 text-sm">
                        <span class="text-muted">{{ $roleLabel }}</span>
                        <span class="text-line">/</span>
                        <span class="font-semibold text-ink">@yield('title')</span>
                    </div>

                    <div class="flex items-center gap-5 text-xs text-muted">
                        <span class="tabular-nums">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 pl-4 border-l border-line text-ink hover:text-accent transition-colors">
                            <span class="w-7 h-7 rounded-full bg-subtle border border-line flex items-center justify-center text-xs font-semibold text-ink">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <span class="font-medium">{{ Auth::user()->name }}</span>
                        </a>
                    </div>
                </header>

                @if(session('success') || session('error'))
                    <div class="max-w-6xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-6">
                        @if(session('success'))
                            <div role="status" class="bg-accent-soft border border-accent/30 text-ink rounded-[10px] px-4 py-3 flex items-start gap-3 text-sm">
                                <svg class="w-5 h-5 text-accent shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                <div>{{ session('success') }}</div>
                            </div>
                        @endif

                        @if(session('error'))
                            <div role="alert" class="bg-red-50 border border-red-200 text-red-900 rounded-[10px] px-4 py-3 flex items-start gap-3 text-sm">
                                <svg class="w-5 h-5 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                </svg>
                                <div>{{ session('error') }}</div>
                            </div>
                        @endif
                    </div>
                @endif

                <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-7">
                    @yield('content')
                </main>
            </div>
        </div>
    @endauth

    @guest
        <div class="min-h-screen flex flex-col">
            <header class="bg-surface/95 backdrop-blur-sm border-b border-line sticky top-0 z-40">
                <div class="max-w-6xl mx-auto px-4 sm:px-6 h-[68px] flex items-center justify-between gap-4">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-md bg-harbor text-white flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-accent-bright" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c-4.5 5-7 8.5-7 12a7 7 0 0014 0c0-3.5-2.5-7-7-12z"/>
                            </svg>
                        </span>
                        <div>
                            <div class="font-semibold text-base leading-none text-ink tracking-tight">Baby Spa Clinic</div>
                            <div class="text-xs text-muted mt-1">Hidroterapi Bayi & Perawatan Ibu</div>
                        </div>
                    </a>

                    <nav class="flex items-center gap-1 sm:gap-2" aria-label="Navigasi publik">
                        <a href="{{ route('schedule.index') }}"
                           class="text-sm font-medium px-3 py-2 rounded-md transition-colors {{ request()->routeIs('schedule.index') ? 'text-accent bg-accent-soft' : 'text-muted hover:text-ink hover:bg-canvas' }}">
                            Jadwal Sesi
                        </a>
                        <a href="{{ url('/#layanan') }}"
                           class="hidden md:inline-block text-sm font-medium text-muted hover:text-ink hover:bg-canvas px-3 py-2 rounded-md transition-colors">
                            Tarif Layanan
                        </a>
                        <a href="{{ url('/#alur') }}"
                           class="hidden md:inline-block text-sm font-medium text-muted hover:text-ink hover:bg-canvas px-3 py-2 rounded-md transition-colors">
                            Alur Kunjungan
                        </a>

                        <span class="hidden sm:inline-block h-4 w-px bg-line mx-1.5"></span>

                        <a href="{{ route('login') }}"
                           class="text-sm font-medium text-ink hover:bg-canvas px-3.5 py-2 rounded-md transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="text-sm font-semibold bg-accent hover:bg-accent-hover text-white px-4 py-2 rounded-md transition-colors">
                            Daftar Pasien
                        </a>
                    </nav>
                </div>
            </header>

            @if(session('success') || session('error'))
                <div class="max-w-6xl mx-auto w-full px-4 sm:px-6 pt-6">
                    @if(session('success'))
                        <div role="status" class="bg-accent-soft border border-accent/30 text-ink rounded-[10px] px-4 py-3 flex items-start gap-3 text-sm">
                            <svg class="w-5 h-5 text-accent shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div role="alert" class="bg-red-50 border border-red-200 text-red-900 rounded-[10px] px-4 py-3 flex items-start gap-3 text-sm">
                            <svg class="w-5 h-5 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                            </svg>
                            <div>{{ session('error') }}</div>
                        </div>
                    @endif
                </div>
            @endif

            @hasSection('fullbleed')
                <main class="flex-1 w-full">
                    @yield('fullbleed')
                </main>
            @else
                <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 py-8">
                    @yield('content')
                </main>
            @endif

            <footer class="bg-harbor text-slate-300 mt-auto">
                <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 grid md:grid-cols-12 gap-8 text-sm">
                    <div class="md:col-span-6 space-y-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-md bg-harbor-light border border-harbor-border flex items-center justify-center">
                                <svg class="w-3.5 h-3.5 text-accent-bright" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c-4.5 5-7 8.5-7 12a7 7 0 0014 0c0-3.5-2.5-7-7-12z"/>
                                </svg>
                            </span>
                            <span class="font-semibold text-base text-white">Baby Spa Clinic</span>
                        </div>
                        <p class="text-slate-400 leading-relaxed max-w-md">
                            Layanan hidroterapi bayi, pijat stimulasi tumbuh kembang, terapi uap pernapasan anak, dan perawatan pemulihan ibu pascamelahirkan dengan sistem kuota terjadwal.
                        </p>
                    </div>

                    <div class="md:col-span-3 space-y-2.5">
                        <div class="font-semibold text-white">Jam Sesi Klinik</div>
                        <ul class="space-y-1.5 text-slate-400 tabular-nums text-xs">
                            <li>Pagi: 09:00 – 10:30 WIB</li>
                            <li>Siang: 13:00 – 14:30 WIB</li>
                            <li>Sore: 16:00 – 17:30 WIB</li>
                        </ul>
                    </div>

                    <div class="md:col-span-3 space-y-2.5">
                        <div class="font-semibold text-white">Akses Cepat</div>
                        <ul class="space-y-1.5 text-slate-400">
                            <li><a href="{{ route('schedule.index') }}" class="hover:text-white transition-colors">Jadwal & Kuota Sesi</a></li>
                            <li><a href="{{ url('/#layanan') }}" class="hover:text-white transition-colors">Daftar Tarif Resmi</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Masuk Portal Pasien</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-white transition-colors">Pendaftaran Pasien Baru</a></li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-harbor-border">
                    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
                        <span>&copy; {{ date('Y') }} Baby Spa Clinic. Seluruh layanan dilakukan oleh terapis terjadwal.</span>
                        <span>Pembayaran dilakukan setelah sesi selesai dilaksanakan.</span>
                    </div>
                </div>
            </footer>
        </div>
    @endguest

    @stack('scripts')
</body>
</html>
