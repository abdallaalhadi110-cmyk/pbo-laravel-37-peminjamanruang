@extends('layouts.app')

@section('title', 'Surat Izin Peminjaman — SIMPRU Kampus')
@section('header', 'Daftar Surat Izin Peminjaman Resmi')
@section('subheader', 'Dokumen izin penggunaan ruang yang telah disetujui beserta verifikasi QR')

@section('content')
<form method="GET" action="{{ route('permits.index') }}" class="dv-card flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-[220px]">
        <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Nomor Surat / Acara / Kode Booking</label>
        <input type="text" name="search" value="{{ $search }}" placeholder="SI/KAMPUS/... atau nama acara..."
            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500">
    </div>
    <button type="submit" class="btn-primary-dv">Cari</button>
    <a href="{{ route('permits.index') }}" class="btn-outline-dv">Reset</a>
</form>

<div class="dv-card p-0 overflow-x-auto">
    <table class="dv-table">
        <thead>
            <tr>
                <th class="text-left">Nomor Surat</th>
                <th class="text-left">Kegiatan &amp; Organisasi</th>
                <th class="text-left">Ruangan</th>
                <th class="text-left">Jadwal Acara</th>
                <th class="text-left">Diterbitkan</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($permits as $permit)
                <tr>
                    <td class="font-mono font-bold text-blue-700">{{ $permit->permit_number }}</td>
                    <td>
                        <div class="font-semibold text-slate-900">{{ $permit->borrowing->event_title }}</div>
                        <div class="text-xs text-slate-500">{{ $permit->borrowing->organization->name }}</div>
                    </td>
                    <td>{{ $permit->borrowing->facility->name }}</td>
                    <td class="text-xs text-slate-600">
                        {{ $permit->borrowing->start_datetime->format('d M Y, H:i') }} - {{ $permit->borrowing->end_datetime->format('H:i') }}
                    </td>
                    <td class="text-xs text-slate-500">{{ $permit->issued_at->format('d/m/Y') }}</td>
                    <td class="text-right whitespace-nowrap">
                        <a href="{{ route('permits.show', $permit) }}" class="btn-primary-dv btn-sm-dv">
                            Buka Surat &amp; Cetak
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-8 text-center text-slate-500">Belum ada surat izin yang diterbitkan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>{{ $permits->links() }}</div>
@endsection
