@extends('layouts.app')

@section('title', 'Laporan Rekapitulasi — SIMPRU Kampus')
@section('header', 'Laporan Rekapitulasi Peminjaman Fasilitas')
@section('subheader', 'Analisis utilisasi ruang seminar, laboratorium, dan aktivitas organisasi')

@section('actions')
    <a href="{{ route('reports.export-csv', request()->query()) }}"
        class="btn-3d rounded-xl bg-emerald-600 px-4 py-2 text-sm font-bold text-white hover:bg-emerald-700">
        Export CSV
    </a>
    <button type="button" onclick="window.print()"
        class="btn-3d rounded-xl bg-blue-600 px-4 py-2 text-sm font-bold text-white hover:bg-blue-700">
        Cetak Laporan
    </button>
@endsection

@section('content')
<form method="GET" action="{{ route('reports.index') }}" class="no-print rounded-xl bg-white p-4 border border-blue-100 shadow-xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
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
        <button type="submit" class="btn-3d flex-1 rounded-xl bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-700">Terapkan</button>
        <a href="{{ route('reports.index') }}" class="btn-3d rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
    </div>
</form>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="rounded-xl bg-white p-4 border border-slate-200">
        <div class="text-xs text-slate-400 font-semibold uppercase">Total Pengajuan</div>
        <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $report['totals']['all'] }}</div>
    </div>
    <div class="rounded-xl bg-white p-4 border border-slate-200">
        <div class="text-xs text-slate-400 font-semibold uppercase">Disetujui / Selesai</div>
        <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $report['totals']['approved'] + $report['totals']['completed'] }}</div>
    </div>
    <div class="rounded-xl bg-white p-4 border border-slate-200">
        <div class="text-xs text-slate-400 font-semibold uppercase">Total Peserta Terlayani</div>
        <div class="text-2xl font-extrabold text-indigo-600 mt-1">{{ number_format($report['totals']['total_participants']) }}</div>
    </div>
    <div class="rounded-xl bg-white p-4 border border-slate-200">
        <div class="text-xs text-slate-400 font-semibold uppercase">Estimasi Operasional</div>
        <div class="text-xl font-extrabold text-slate-900 mt-1">Rp {{ number_format($report['totals']['estimated_revenue'], 0, ',', '.') }}</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="rounded-xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 font-bold text-slate-900">Rekapitulasi per Fasilitas</div>
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-2.5 text-left">Ruangan</th>
                    <th class="px-4 py-2.5 text-center">Total</th>
                    <th class="px-4 py-2.5 text-center">Sah</th>
                    <th class="px-4 py-2.5 text-right">Operasional</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($report['by_facility'] as $row)
                    <tr>
                        <td class="px-4 py-2.5">
                            <div class="font-semibold text-slate-800">{{ $row['facility_name'] }}</div>
                            <div class="text-xs text-slate-400">{{ $row['facility_code'] }} &bull; {{ $row['building_name'] }}</div>
                        </td>
                        <td class="px-4 py-2.5 text-center">{{ $row['total_bookings'] }}</td>
                        <td class="px-4 py-2.5 text-center font-semibold text-emerald-700">{{ $row['approved_count'] }}</td>
                        <td class="px-4 py-2.5 text-right font-medium">Rp {{ number_format($row['total_fee'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="rounded-xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 font-bold text-slate-900">Rekapitulasi per Organisasi</div>
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-2.5 text-left">Organisasi</th>
                    <th class="px-4 py-2.5 text-left">Kategori</th>
                    <th class="px-4 py-2.5 text-center">Pengajuan</th>
                    <th class="px-4 py-2.5 text-center">Disetujui</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($report['by_organization'] as $row)
                    <tr>
                        <td class="px-4 py-2.5 font-semibold text-slate-800">[{{ $row['organization_code'] }}] {{ $row['organization_name'] }}</td>
                        <td class="px-4 py-2.5 text-slate-600">{{ $row['category'] }}</td>
                        <td class="px-4 py-2.5 text-center">{{ $row['total_bookings'] }}</td>
                        <td class="px-4 py-2.5 text-center font-semibold text-emerald-700">{{ $row['approved_count'] }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
