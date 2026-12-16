<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIMPRU Kampus') — Peminjaman Ruang &amp; Fasilitas Kampus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <div id="dvWrapper" class="dv-wrapper">
        <div class="dv-sidebar-backdrop no-print" onclick="closeMobileSidebar()"></div>

        {{-- Sidebar --}}
        <aside id="sidebar-nav" class="dv-sidebar no-print">
            <div class="dv-brand">
                <div class="dv-brand-mark">SK</div>
                <div class="dv-brand-text">
                    <strong>SIMPRU Kampus</strong>
                    <span>Manajemen Ruang &amp; Lab</span>
                </div>
            </div>

            <div class="dv-sidebar-body">
                <a href="{{ route('dashboard') }}" class="dv-nav-btn {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="dv-nav-code">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    </span>
                    <span class="dv-nav-text">Dashboard</span>
                </a>

                <div class="dv-nav-section">Master Data Kampus</div>

                <a href="{{ route('buildings.index') }}" class="dv-nav-btn {{ request()->routeIs('buildings.*') ? 'active' : '' }}">
                    <span class="dv-nav-code">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </span>
                    <span class="dv-nav-text">Gedung Kampus</span>
                </a>

                <a href="{{ route('facilities.index') }}" class="dv-nav-btn {{ request()->routeIs('facilities.*') ? 'active' : '' }}">
                    <span class="dv-nav-code">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </span>
                    <span class="dv-nav-text">Ruang &amp; Lab</span>
                </a>

                <a href="{{ route('organizations.index') }}" class="dv-nav-btn {{ request()->routeIs('organizations.*') ? 'active' : '' }}">
                    <span class="dv-nav-code">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                    <span class="dv-nav-text">Organisasi Peminjam</span>
                </a>

                <div class="dv-nav-section">Operasional &amp; Layanan</div>

                <a href="{{ route('borrowings.index') }}" class="dv-nav-btn {{ request()->routeIs('borrowings.*') ? 'active' : '' }}">
                    <span class="dv-nav-code">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                    <span class="dv-nav-text">Peminjaman Ruang</span>
                </a>

                <a href="{{ route('permits.index') }}" class="dv-nav-btn {{ request()->routeIs('permits.*') ? 'active' : '' }}">
                    <span class="dv-nav-code">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </span>
                    <span class="dv-nav-text">Surat Izin Resmi</span>
                </a>

                <a href="{{ route('reports.index') }}" class="dv-nav-btn {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <span class="dv-nav-code">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </span>
                    <span class="dv-nav-text">Laporan Rekapitulasi</span>
                </a>
            </div>

            @auth
                <div class="dv-sidebar-footer">
                    <div class="dv-profile-box mb-2.5">
                        <div class="dv-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                        <div class="dv-profile-meta min-w-0 flex-1">
                            <p class="text-xs font-bold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-danger-dv btn-sm-dv w-full">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            <span class="dv-logout-text">Keluar (Logout)</span>
                        </button>
                    </form>
                </div>
            @endauth
        </aside>

        {{-- Main Content --}}
        <div class="dv-main">
            {{-- Floating Pill Topbar --}}
            <header class="dv-topbar no-print">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" onclick="toggleSidebar()" title="Perkecil / Buka Sidebar" class="dv-icon-circle">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>

                    <div class="min-w-0 hidden sm:block">
                        <div class="text-sm font-extrabold text-slate-900 truncate">@yield('header', 'Dashboard')</div>
                        @hasSection('subheader')
                            <div class="text-[11px] text-slate-500 truncate">@yield('subheader')</div>
                        @endif
                    </div>
                </div>

                <form method="GET" action="{{ route('facilities.index') }}" class="dv-search-top hidden md:flex">
                    <span class="dv-search-icon">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="text" name="search" placeholder="Cari ruang seminar / lab...">
                </form>

                <div class="flex items-center gap-2.5 shrink-0">
                    @auth
                        <div class="dv-pill-group hidden sm:inline-flex">
                            <span class="dv-status-dot"></span>
                            <span>{{ auth()->user()->isAdmin() ? 'Admin' : 'User' }}</span>
                        </div>
                    @endauth

                    <a href="{{ route('borrowings.create') }}" class="btn-save-dv dv-topbar-cta">
                        <span>+ Ajukan</span>
                    </a>
                </div>
            </header>

            <main class="dv-content max-w-7xl w-full mx-auto space-y-6">
                <div class="no-print flex flex-wrap items-center justify-between gap-3">
                    <div class="sm:hidden">
                        <h1 class="text-lg font-extrabold text-slate-900">@yield('header', 'Dashboard')</h1>
                        @hasSection('subheader')
                            <p class="text-xs text-slate-500">@yield('subheader')</p>
                        @endif
                    </div>
                    <div class="flex flex-wrap items-center gap-2 ml-auto">
                        @yield('actions')
                    </div>
                </div>

                @if (session('success'))
                    <div class="no-print rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        <strong class="font-semibold">Berhasil:</strong> {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="no-print rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <strong class="font-semibold">Perhatian:</strong> {{ session('error') }}
                    </div>
                @endif

                @if (session('domain_error'))
                    @php($domainErr = session('domain_error'))
                    <div class="no-print rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-900 shadow-xs">
                        <div class="font-bold text-red-800">{{ $domainErr['category'] }}</div>
                        <p class="mt-1">{{ $domainErr['message'] }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="no-print rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                        <div class="font-semibold mb-1">Terdapat kesalahan input:</div>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const wrapper = document.getElementById('dvWrapper');
            if (window.innerWidth < 1024) {
                wrapper.classList.toggle('mobile-open');
            } else {
                wrapper.classList.toggle('sidebar-collapsed');
            }
        }

        function closeMobileSidebar() {
            document.getElementById('dvWrapper').classList.remove('mobile-open');
        }
    </script>
</body>
</html>
