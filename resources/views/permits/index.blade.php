@extends('layouts.app')

@section('title', 'Surat Izin Peminjaman — SIMPRU Kampus')
@section('header', 'Daftar Surat Izin Peminjaman Resmi')
@section('subheader', 'Dokumen izin penggunaan ruang yang telah disetujui beserta verifikasi QR')

@section('content')
<form method="GET" action="{{ route('permits.index') }}" class="rounded-xl bg-white p-4 border border-blue-100 shadow-xs flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-[220px]">
        <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Nomor Surat / Acara / Kode Booking</label>
        <input type="text" name="search" value="{{ $search }}" placeholder="SI/KAMPUS/... atau nama acara..."
            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500">
    </div>
    <button type="submit" class="btn-3d rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Cari</button>
    <a href="{{ route('permits.index') }}" class="btn-3d rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
</form>

<div class="rounded-xl bg-white border border-blue-100 shadow-sm overflow-x-auto">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-blue-50/70 text-xs uppercase text-blue-900">
            <tr>
                <th class="px-5 py-3 text-left">Nomor Surat</th>
                <th class="px-5 py-3 text-left">Kegiatan &amp; Organisasi</th>
                <th class="px-5 py-3 text-left">Ruangan</th>
                <th class="px-5 py-3 text-left">Jadwal Acara</th>
                <th class="px-5 py-3 text-left">Diterbitkan</th>
                <th class="px-5 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($permits as $permit)
                <tr class="hover:bg-blue-50/30">
                    <td class="px-5 py-3.5 font-mono font-bold text-blue-700">{{ $permit->permit_number }}</td>
                    <td class="px-5 py-3.5">
                        <div class="font-semibold text-slate-900">{{ $permit->borrowing->event_title }}</div>
                        <div class="text-xs text-slate-500">{{ $permit->borrowing->organization->name }}</div>
                    </td>
                    <td class="px-5 py-3.5">{{ $permit->borrowing->facility->name }}</td>
                    <td class="px-5 py-3.5 text-xs text-slate-600">
                        {{ $permit->borrowing->start_datetime->format('d M Y, H:i') }} - {{ $permit->borrowing->end_datetime->format('H:i') }}
                    </td>
                    <td class="px-5 py-3.5 text-xs text-slate-500">{{ $permit->issued_at->format('d/m/Y') }}</td>
                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                        <a href="{{ route('permits.show', $permit) }}"
                            class="btn-3d btn-3d-sm inline-flex rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700">
                            Buka Surat &amp; Cetak
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada surat izin yang diterbitkan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>{{ $permits->links() }}</div>
@endsection
