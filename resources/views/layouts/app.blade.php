<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0F5C56">
    <title>@yield('title', 'Dashboard') — PELITA (Posyandu Melati IV A)</title>
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="icon" type="image/png" href="{{ asset('icons/pelita-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/pelita-192.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-screen flex bg-[#F4F7F6] text-slate-800">
    {{-- Backdrop mobile sidebar --}}
    <div id="sidebarBackdrop" class="fixed inset-0 bg-slate-900/40 z-30 hidden lg:hidden" onclick="toggleSidebar(false)"></div>

    {{-- Sidebar --}}
    <aside id="sidebar" class="fixed lg:sticky top-0 left-0 z-40 h-screen w-64 bg-melati-900 text-slate-100 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 shrink-0">
        <div class="px-5 py-5 border-b border-white/10 flex items-center gap-3">
            <img src="{{ asset('icons/pelita-logo.jpg') }}" alt="Logo PELITA" class="w-10 h-10 rounded-full bg-white p-0.5 object-contain shrink-0">
            <div class="min-w-0">
                <div class="font-bold text-sm leading-tight tracking-wide text-white">PELITA</div>
                <div class="text-[11px] text-melati-200 font-medium leading-tight truncate">Posyandu Melati IV A</div>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 text-sm">
            @php
                $nav = [
                    ['route' => 'dashboard', 'match' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                    ['route' => 'peserta.index', 'match' => 'peserta.*', 'label' => 'Data Peserta', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                    ['route' => 'pemeriksaan.index', 'match' => 'pemeriksaan.*', 'label' => 'Pemeriksaan', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                    ['route' => 'pelayanan.index', 'match' => 'pelayanan.*', 'label' => 'Pelayanan', 'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
                    ['route' => 'kegiatan.index', 'match' => 'kegiatan.*', 'label' => 'Kegiatan', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                    ['route' => 'laporan.index', 'match' => 'laporan.*', 'label' => 'Laporan & Ekspor', 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                    ['route' => 'offline.index', 'match' => 'offline.*', 'label' => 'Mode Offline (PWA)', 'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
                ];
            @endphp

            <div class="px-3 pb-1 text-[10px] font-semibold uppercase tracking-wider text-melati-200/70">Menu Utama</div>
            @foreach ($nav as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ $active ? 'bg-melati-700 text-white font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                    <svg class="w-5 h-5 shrink-0 {{ $active ? 'text-amberwarm-100' : 'text-melati-200' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                    </svg>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach

            @if(auth()->user()->isAdmin())
                <div class="px-3 pt-5 pb-1 text-[10px] font-semibold uppercase tracking-wider text-melati-200/70">Administrasi</div>
                <a href="{{ route('pengguna.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('pengguna.*') ? 'bg-melati-700 text-white font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                    <svg class="w-5 h-5 shrink-0 text-melati-200" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span>Manajemen Akun</span>
                </a>
                <a href="{{ route('audit.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('audit.*') ? 'bg-melati-700 text-white font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                    <svg class="w-5 h-5 shrink-0 text-melati-200" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span>Audit Aktivitas</span>
                </a>
                <a href="{{ route('sinkronisasi.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('sinkronisasi.*') ? 'bg-melati-700 text-white font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                    <svg class="w-5 h-5 shrink-0 text-melati-200" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/></svg>
                    <span>Log Sinkronisasi</span>
                </a>
            @endif
        </nav>

        <div class="p-3 border-t border-white/10">
            <a href="{{ route('profil') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-white/10 transition mb-2">
                <div class="w-8 h-8 rounded-full bg-amberwarm-500 text-white flex items-center justify-center font-bold text-xs shrink-0">
                    {{ strtoupper(substr(auth()->user()->nama_lengkap, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-semibold text-white truncate">{{ auth()->user()->nama_lengkap }}</div>
                    <div class="text-[11px] text-melati-200 capitalize">{{ auth()->user()->peran }}</div>
                </div>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full px-3 py-2 rounded-lg bg-white/10 hover:bg-rose-600 text-xs font-medium text-white transition">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Konten Utama --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-slate-200 px-4 lg:px-7 py-3 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleSidebar(true)" class="lg:hidden p-2 -ml-2 rounded-lg hover:bg-slate-100 text-slate-600" aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="min-w-0">
                    <h1 class="text-base lg:text-lg font-bold text-slate-900 truncate">@yield('header', 'Dashboard')</h1>
                    <p class="text-xs text-slate-500 hidden sm:block">@yield('subheader', 'PELITA — Pelayanan Terpadu Posyandu Melati IV A')</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('offline.index') }}" id="netStatusBadge" class="badge bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 mr-1.5" id="netDot"></span>
                    <span id="netText">Online</span>
                </a>
                <span class="hidden md:inline text-xs text-slate-500">{{ now()->translatedFormat('d M Y') }}</span>
            </div>
        </header>

        <main class="flex-1 p-4 lg:p-7 max-w-7xl w-full mx-auto">
            @if (session('sukses'))
                <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between gap-3">
                    <span>{{ session('sukses') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold">&times;</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                    <div class="font-semibold mb-1">Mohon periksa kembali input berikut:</div>
                    <ul class="list-disc list-inside space-y-0.5 text-xs">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="px-4 lg:px-7 py-4 border-t border-slate-200 bg-white text-xs text-slate-500 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
            <span>PELITA (Pelayanan Terpadu Posyandu Melati IV A) — Bayi, Balita, Ibu Hamil &amp; Lansia</span>
            <span>Hasil skrining bersifat pemantauan awal, bukan diagnosis medis otomatis.</span>
        </footer>
    </div>

    <script src="{{ asset('js/chart.umd.min.js') }}"></script>
    <script src="{{ asset('js/offline-db.js') }}"></script>
    <script>
        function toggleSidebar(show) {
            const sb = document.getElementById('sidebar');
            const bd = document.getElementById('sidebarBackdrop');
            if (show) {
                sb.classList.remove('-translate-x-full');
                bd.classList.remove('hidden');
            } else {
                sb.classList.add('-translate-x-full');
                bd.classList.add('hidden');
            }
        }

        function updateNetStatus() {
            const badge = document.getElementById('netStatusBadge');
            const dot = document.getElementById('netDot');
            const text = document.getElementById('netText');
            if (!badge) return;
            if (navigator.onLine) {
                badge.className = 'badge bg-emerald-50 text-emerald-700 border border-emerald-200';
                dot.className = 'w-2 h-2 rounded-full bg-emerald-500 mr-1.5';
                text.textContent = 'Online';
            } else {
                badge.className = 'badge bg-amberwarm-50 text-amberwarm-600 border border-amberwarm-100';
                dot.className = 'w-2 h-2 rounded-full bg-amberwarm-500 mr-1.5';
                text.textContent = 'Offline';
            }
        }
        window.addEventListener('online', updateNetStatus);
        window.addEventListener('offline', updateNetStatus);
        updateNetStatus();

        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js').catch(() => {});
        }
    </script>
    @stack('scripts')
</body>
</html>
