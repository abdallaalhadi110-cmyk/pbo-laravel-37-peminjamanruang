@extends('layouts.app')

@section('title', 'Dashboard — SIMPRU Kampus')
@section('header', 'Dashboard Peminjaman Ruang & Fasilitas')
@section('subheader', auth()->user()->isAdmin() ? 'Ringkasan operasional fasilitas seluruh kampus' : 'Ringkasan aktivitas peminjaman organisasi Anda')

@section('content')
{{-- 4 Matte 3D KPI Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <div class="dv-kpi-card dv-kpi-1">
        <div class="dv-kpi-label">Gedung Aktif</div>
        <div class="dv-kpi-value">{{ $stats['buildings_count'] }}</div>
        <span class="dv-kpi-delta">{{ $stats['facilities_count'] }} Ruang &amp; Lab</span>
    </div>

    <div class="dv-kpi-card dv-kpi-2">
        <div class="dv-kpi-label">Fasilitas Tersedia</div>
        <div class="dv-kpi-value">{{ $stats['available_facilities_count'] }}</div>
        <span class="dv-kpi-delta">Siap Dipinjam</span>
    </div>

    <div class="dv-kpi-card dv-kpi-3">
        <div class="dv-kpi-label">Menunggu Persetujuan</div>
        <div class="dv-kpi-value">{{ $stats['pending_borrowings'] }}</div>
        <span class="dv-kpi-delta">Total {{ $stats['total_borrowings'] }} Pengajuan</span>
    </div>

    <div class="dv-kpi-card dv-kpi-4">
        <div class="dv-kpi-label">Disetujui &amp; Aktif</div>
        <div class="dv-kpi-value">{{ $stats['approved_borrowings'] }}</div>
        <span class="dv-kpi-delta">{{ $stats['upcoming_approved'] }} Jadwal Mendatang</span>
    </div>
</div>

@if (auth()->user()->isAdmin() && $pendingApprovals->isNotEmpty())
    <div class="dv-card space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="dv-card-title">Antrean Persetujuan Admin</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pengajuan berikut menunggu verifikasi dan penerbitan Surat Izin.</p>
            </div>
            <a href="{{ route('borrowings.index', ['status' => 'pending']) }}" class="btn-outline-dv btn-sm-dv">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="dv-table">
                <thead>
                    <tr>
                        <th class="text-left">Kode &amp; Acara</th>
                        <th class="text-left">Organisasi</th>
                        <th class="text-left">Ruangan</th>
                        <th class="text-left">Waktu</th>
                        <th class="text-right">Tinjau</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pendingApprovals as $item)
                        <tr>
                            <td>
                                <div class="font-semibold text-slate-900">{{ $item->event_title }}</div>
                                <div class="text-xs text-slate-500 font-mono">{{ $item->booking_code }}</div>
                            </td>
                            <td class="font-medium">{{ $item->organization->code }}</td>
                            <td>{{ $item->facility->name }}</td>
                            <td class="text-xs text-slate-600">
                                {{ $item->start_datetime->format('d/m/Y H:i') }} - {{ $item->end_datetime->format('H:i') }}
                            </td>
                            <td class="text-right">
                                <a href="{{ route('borrowings.show', $item) }}" class="btn-primary-dv btn-sm-dv">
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
    <div class="lg:col-span-2 dv-card">
        <div class="flex items-center justify-between pb-4 border-b border-slate-200">
            <h2 class="dv-card-title">Peminjaman Terbaru</h2>
            <a href="{{ route('borrowings.index') }}" class="btn-outline-dv btn-sm-dv">Lihat Semua</a>
        </div>
        <div class="divide-y divide-slate-200">
            @forelse ($recentBorrowings as $borrowing)
                <div class="py-3.5 flex flex-wrap items-center justify-between gap-3">
                    <div class="min-w-0">
                        <a href="{{ route('borrowings.show', $borrowing) }}" class="font-semibold text-slate-900 hover:text-blue-700 block truncate">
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
                            <a href="{{ route('permits.show', $borrowing->permitLetter) }}" class="btn-primary-dv btn-sm-dv">
                                Surat Izin
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-6 text-center text-sm text-slate-500">Belum ada riwayat peminjaman.</div>
            @endforelse
        </div>
    </div>

    <div class="space-y-6">
        <div class="dv-card">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <h2 class="dv-card-title">Jadwal Terdekat</h2>
                <span class="dv-badge dv-badge-approved">Disetujui</span>
            </div>
            <div class="divide-y divide-slate-200">
                @forelse ($upcomingSchedule as $sched)
                    <div class="py-3 text-sm">
                        <div class="font-semibold text-slate-800">{{ $sched->facility->name }}</div>
                        <div class="text-xs text-slate-600">{{ $sched->event_title }} ({{ $sched->organization->code }})</div>
                        <div class="text-xs text-blue-700 font-semibold mt-1">
                            {{ $sched->start_datetime->format('d M Y H:i') }} - {{ $sched->end_datetime->format('H:i') }}
                        </div>
                    </div>
                @empty
                    <div class="py-5 text-center text-xs text-slate-500">Tidak ada jadwal mendatang.</div>
                @endforelse
            </div>
        </div>

        <div class="dv-card">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <h2 class="dv-card-title">Fasilitas Kampus</h2>
                <a href="{{ route('facilities.index') }}" class="btn-outline-dv btn-sm-dv">Jelajahi</a>
            </div>
            <div class="divide-y divide-slate-200">
                @foreach ($highlightedFacilities as $fac)
                    <a href="{{ route('facilities.show', $fac) }}" class="block py-3 hover:bg-slate-50 rounded-lg px-2 -mx-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-sm font-semibold text-slate-800">{{ $fac->name }}</span>
                            <span class="dv-badge {{ $fac->status === 'available' ? 'dv-badge-approved' : 'dv-badge-rejected' }}">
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
