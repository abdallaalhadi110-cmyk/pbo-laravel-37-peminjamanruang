<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIMPRU Kampus') — Peminjaman Ruang &amp; Fasilitas Kampus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-800 antialiased min-h-screen">
    <div class="min-h-screen flex flex-col lg:flex-row bg-white">
        {{-- Mobile Header --}}
        <header class="no-print lg:hidden bg-white text-slate-900 border-b border-slate-200 px-4 py-3 flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-bold tracking-tight">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-700 text-white text-sm font-extrabold">SK</span>
                <span class="text-blue-950">SIMPRU Kampus</span>
            </a>
            <button type="button" onclick="document.getElementById('sidebar-nav').classList.toggle('hidden')"
                class="btn-3d btn-3d-sm rounded-lg border border-blue-200 bg-blue-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-800">
                Menu
            </button>
        </header>

        {{-- Sidebar Putih Bersih (#FFFFFF) dengan Aksen Biru --}}
        <aside id="sidebar-nav" class="no-print hidden lg:flex lg:w-64 lg:flex-col lg:fixed lg:inset-y-0 bg-white text-slate-700 border-r border-slate-200">
            <div class="px-5 py-5 bg-white border-b border-slate-200">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-xl bg-blue-700 flex items-center justify-center text-white font-extrabold shadow-xs">
                        SK
                    </div>
                    <div>
                        <div class="font-bold text-blue-950 leading-tight">SIMPRU Kampus</div>
                        <div class="text-[11px] text-slate-500">Peminjaman Ruang &amp; Lab</div>
                    </div>
                </a>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1.5 overflow-y-auto text-sm bg-white">
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('dashboard') ? 'btn-3d btn-3d-sm bg-blue-700 text-white font-semibold' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700 font-medium' }}">
                    <span>Dashboard</span>
                </a>

                <div class="pt-3 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-blue-600">
                    Master Data Kampus
                </div>

                <a href="{{ route('buildings.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('buildings.*') ? 'btn-3d btn-3d-sm bg-blue-700 text-white font-semibold' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700 font-medium' }}">
                    <span>Gedung Kampus</span>
                </a>

                <a href="{{ route('facilities.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('facilities.*') ? 'btn-3d btn-3d-sm bg-blue-700 text-white font-semibold' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700 font-medium' }}">
                    <span>Ruang &amp; Lab</span>
                </a>

                <a href="{{ route('organizations.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('organizations.*') ? 'btn-3d btn-3d-sm bg-blue-700 text-white font-semibold' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700 font-medium' }}">
                    <span>Organisasi Peminjam</span>
                </a>

                <div class="pt-3 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-blue-600">
                    Operasional &amp; Layanan
                </div>

                <a href="{{ route('borrowings.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('borrowings.*') ? 'btn-3d btn-3d-sm bg-blue-700 text-white font-semibold' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700 font-medium' }}">
                    <span>Peminjaman Ruang</span>
                </a>

                <a href="{{ route('permits.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('permits.*') ? 'btn-3d btn-3d-sm bg-blue-700 text-white font-semibold' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700 font-medium' }}">
                    <span>Surat Izin Resmi</span>
                </a>

                <a href="{{ route('reports.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('reports.*') ? 'btn-3d btn-3d-sm bg-blue-700 text-white font-semibold' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700 font-medium' }}">
                    <span>Laporan Rekapitulasi</span>
                </a>
            </nav>

            @auth
                <div class="p-4 border-t border-slate-200 bg-white">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
                        </div>
                        <span class="shrink-0 inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ auth()->user()->isAdmin() ? 'bg-blue-50 text-blue-800 border border-blue-200' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' }}">
                            {{ auth()->user()->isAdmin() ? 'Admin' : 'User' }}
                        </span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="btn-3d btn-3d-sm w-full rounded-xl bg-red-600 px-3 py-2 text-xs font-bold text-white hover:bg-red-700">
                            Keluar (Logout)
                        </button>
                    </form>
                </div>
            @endauth
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 lg:pl-64 flex flex-col min-w-0 bg-white">
            <header class="no-print bg-white border-b border-slate-200 px-6 py-4 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl font-bold text-blue-950">@yield('header', 'Dashboard')</h1>
                    @hasSection('subheader')
                        <p class="text-sm text-slate-500 mt-0.5">@yield('subheader')</p>
                    @endif
                </div>
                <div class="flex items-center gap-3">
                    @yield('actions')
                </div>
            </header>

            <main class="flex-1 p-6 max-w-7xl w-full mx-auto space-y-6 bg-white">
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
                    <div class="no-print rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-900 shadow-sm">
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
</body>
</html>
