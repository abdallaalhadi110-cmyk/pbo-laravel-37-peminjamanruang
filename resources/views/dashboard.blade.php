@extends('layouts.app')

@section('title', 'Dashboard — SIMPRU Kampus')
@section('header', 'Dashboard Peminjaman Ruang & Fasilitas')
@section('subheader', auth()->user()->isAdmin() ? 'Ringkasan operasional fasilitas seluruh kampus' : 'Ringkasan aktivitas peminjaman organisasi Anda')

@section('actions')
    <a href="{{ route('borrowings.create') }}"
        class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 shadow-sm transition">
        + Ajukan Peminjaman
    </a>
@endsection

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="rounded-xl bg-white p-5 border border-slate-200 shadow-sm">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Gedung Aktif</div>
        <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['buildings_count'] }}</div>
        <div class="mt-1 text-xs text-slate-500">Total {{ $stats['facilities_count'] }} ruang &amp; lab</div>
    </div>

    <div class="rounded-xl bg-white p-5 border border-slate-200 shadow-sm">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Fasilitas Tersedia</div>
        <div class="mt-2 text-3xl font-extrabold text-emerald-600">{{ $stats['available_facilities_count'] }}</div>
        <div class="mt-1 text-xs text-slate-500">Siap dipinjam organisasi</div>
    </div>

    <div class="rounded-xl bg-white p-5 border border-slate-200 shadow-sm">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Menunggu Persetujuan</div>
        <div class="mt-2 text-3xl font-extrabold text-amber-600">{{ $stats['pending_borrowings'] }}</div>
        <div class="mt-1 text-xs text-slate-500">Dari total {{ $stats['total_borrowings'] }} pengajuan</div>
    </div>

    <div class="rounded-xl bg-white p-5 border border-slate-200 shadow-sm">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Disetujui &amp; Aktif</div>
        <div class="mt-2 text-3xl font-extrabold text-indigo-600">{{ $stats['approved_borrowings'] }}</div>
        <div class="mt-1 text-xs text-slate-500">{{ $stats['upcoming_approved'] }} jadwal mendatang</div>
    </div>
</div>

@if (auth()->user()->isAdmin() && $pendingApprovals->isNotEmpty())
    <div class="rounded-xl bg-amber-50 border border-amber-200 p-5 space-y-3">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-amber-900">Antrean Persetujuan Admin</h2>
                <p class="text-xs text-amber-700">Pengajuan berikut menunggu verifikasi dan penerbitan Surat Izin.</p>
            </div>
            <a href="{{ route('borrowings.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-amber-900 hover:underline">
                Lihat Semua &rarr;
            </a>
        </div>
        <div class="overflow-x-auto bg-white rounded-lg border border-amber-200">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-2.5 text-left">Kode &amp; Acara</th>
                        <th class="px-4 py-2.5 text-left">Organisasi</th>
                        <th class="px-4 py-2.5 text-left">Ruangan</th>
                        <th class="px-4 py-2.5 text-left">Waktu</th>
                        <th class="px-4 py-2.5 text-right">Tinjau</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($pendingApprovals as $item)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-900">{{ $item->event_title }}</div>
                                <div class="text-xs text-slate-500 font-mono">{{ $item->booking_code }}</div>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $item->organization->code }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $item->facility->name }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600">
                                {{ $item->start_datetime->format('d/m/Y H:i') }} - {{ $item->end_datetime->format('H:i') }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('borrowings.show', $item) }}"
                                    class="inline-flex rounded-md bg-indigo-600 px-3 py-1 text-xs font-semibold text-white hover:bg-indigo-700">
                                    Proses
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 rounded-xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-bold text-slate-900">Peminjaman Terbaru</h2>
            <a href="{{ route('borrowings.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Lihat Semua</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($recentBorrowings as $borrowing)
                <div class="px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 hover:bg-slate-50">
                    <div class="min-w-0">
                        <a href="{{ route('borrowings.show', $borrowing) }}" class="font-semibold text-slate-900 hover:text-indigo-600 block truncate">
                            {{ $borrowing->event_title }}
                        </a>
                        <div class="text-xs text-slate-500 mt-0.5">
                            <span class="font-mono">{{ $borrowing->booking_code }}</span> &bull;
                            {{ $borrowing->facility->name }} &bull;
                            {{ $borrowing->start_datetime->format('d M Y, H:i') }}
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        @include('partials.status-badge', ['status' => $borrowing->status])
                        @if ($borrowing->permitLetter)
                            <a href="{{ route('permits.show', $borrowing->permitLetter) }}"
                                class="rounded-md border border-indigo-200 bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">
                                Surat Izin
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-sm text-slate-500">Belum ada riwayat peminjaman.</div>
            @endforelse
        </div>
    </div>

    <div class="space-y-6">
        <div class="rounded-xl bg-white border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-bold text-slate-900">Jadwal Terdekat</h2>
                <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">Disetujui</span>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($upcomingSchedule as $sched)
                    <div class="px-5 py-3 text-sm">
                        <div class="font-semibold text-slate-800">{{ $sched->facility->name }}</div>
                        <div class="text-xs text-slate-600">{{ $sched->event_title }} ({{ $sched->organization->code }})</div>
                        <div class="text-xs text-indigo-600 font-medium mt-1">
                            {{ $sched->start_datetime->format('d M Y H:i') }} - {{ $sched->end_datetime->format('H:i') }}
                        </div>
                    </div>
                @empty
                    <div class="p-5 text-center text-xs text-slate-500">Tidak ada jadwal mendatang.</div>
                @endforelse
            </div>
        </div>

        <div class="rounded-xl bg-white border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-bold text-slate-900">Fasilitas Kampus</h2>
                <a href="{{ route('facilities.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Jelajahi</a>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach ($highlightedFacilities as $fac)
                    <a href="{{ route('facilities.show', $fac) }}" class="block px-5 py-3 hover:bg-slate-50">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-sm font-semibold text-slate-800">{{ $fac->name }}</span>
                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full {{ $fac->status === 'available' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                {{ $fac->status === 'available' ? 'Tersedia' : 'Maintenance' }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            {{ $fac->building->name }} &bull; Kapasitas {{ $fac->capacity }} orang
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
