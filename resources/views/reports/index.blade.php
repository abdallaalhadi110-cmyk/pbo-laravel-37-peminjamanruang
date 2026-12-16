@extends('layouts.app')

@section('title', 'Laporan Rekapitulasi — SIMPRU Kampus')
@section('header', 'Laporan Rekapitulasi Peminjaman Fasilitas')
@section('subheader', 'Analisis utilisasi ruang seminar, laboratorium, dan aktivitas organisasi')

@section('actions')
    <a href="{{ route('reports.export-csv', request()->query()) }}" class="btn-save-dv">
        Export CSV
    </a>
    <button type="button" onclick="window.print()" class="btn-primary-dv">
        Cetak Laporan
    </button>
@endsection

@section('content')
<form method="GET" action="{{ route('reports.index') }}" class="no-print dv-card grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Dari Tanggal</label>
        <input type="date" name="date_from" value="{{ $filters['date_from'] }}"
            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Sampai Tanggal</label>
        <input type="date" name="date_to" value="{{ $filters['date_to'] }}"
            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Gedung</label>
        <select name="building_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Semua Gedung</option>
            @foreach ($buildings as $bld)
                <option value="{{ $bld->id }}" @selected((string) $filters['building_id'] === (string) $bld->id)>{{ $bld->code }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Tipe Ruang</label>
        <select name="facility_type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Semua Tipe</option>
            <option value="auditorium" @selected($filters['facility_type'] === 'auditorium')>AuditoriumHall</option>
            <option value="computer_lab" @selected($filters['facility_type'] === 'computer_lab')>ComputerLab</option>
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
        <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Semua</option>
            @foreach (['pending' => 'Menunggu', 'approved' => 'Disetujui', 'completed' => 'Selesai', 'rejected' => 'Ditolak', 'cancelled' => 'Dibatalkan'] as $k => $v)
                <option value="{{ $k }}" @selected($filters['status'] === $k)>{{ $v }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex gap-2">
        <button type="submit" class="btn-primary-dv flex-1">Terapkan</button>
        <a href="{{ route('reports.index') }}" class="btn-outline-dv">Reset</a>
    </div>
</form>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="dv-card">
        <div class="text-xs text-slate-500 font-bold uppercase">Total Pengajuan</div>
        <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $report['totals']['all'] }}</div>
    </div>
    <div class="dv-card">
        <div class="text-xs text-slate-500 font-bold uppercase">Disetujui / Selesai</div>
        <div class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $report['totals']['approved'] + $report['totals']['completed'] }}</div>
    </div>
    <div class="dv-card">
        <div class="text-xs text-slate-500 font-bold uppercase">Total Peserta Terlayani</div>
        <div class="text-2xl font-extrabold text-blue-700 mt-1">{{ number_format($report['totals']['total_participants']) }}</div>
    </div>
    <div class="dv-card">
        <div class="text-xs text-slate-500 font-bold uppercase">Estimasi Operasional</div>
        <div class="text-xl font-extrabold text-slate-900 mt-1">Rp {{ number_format($report['totals']['estimated_revenue'], 0, ',', '.') }}</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="dv-card p-0 overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 font-bold text-slate-900">Rekapitulasi per Fasilitas</div>
        <table class="dv-table">
            <thead>
                <tr>
                    <th class="text-left">Ruangan</th>
                    <th class="text-center">Total</th>
                    <th class="text-center">Sah</th>
                    <th class="text-right">Operasional</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($report['by_facility'] as $row)
                    <tr>
                        <td>
                            <div class="font-semibold text-slate-800">{{ $row['facility_name'] }}</div>
                            <div class="text-xs text-slate-400">{{ $row['facility_code'] }} &bull; {{ $row['building_name'] }}</div>
                        </td>
                        <td class="text-center">{{ $row['total_bookings'] }}</td>
                        <td class="text-center font-semibold text-emerald-700">{{ $row['approved_count'] }}</td>
                        <td class="text-right font-medium">Rp {{ number_format($row['total_fee'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-6 text-center text-slate-500">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="dv-card p-0 overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 font-bold text-slate-900">Rekapitulasi per Organisasi</div>
        <table class="dv-table">
            <thead>
                <tr>
                    <th class="text-left">Organisasi</th>
                    <th class="text-left">Kategori</th>
                    <th class="text-center">Pengajuan</th>
                    <th class="text-center">Disetujui</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($report['by_organization'] as $row)
                    <tr>
                        <td class="font-semibold text-slate-800">[{{ $row['organization_code'] }}] {{ $row['organization_name'] }}</td>
                        <td class="text-slate-600">{{ $row['category'] }}</td>
                        <td class="text-center">{{ $row['total_bookings'] }}</td>
                        <td class="text-center font-semibold text-emerald-700">{{ $row['approved_count'] }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-6 text-center text-slate-500">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
