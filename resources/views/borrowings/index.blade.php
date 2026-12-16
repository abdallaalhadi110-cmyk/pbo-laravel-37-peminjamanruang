@extends('layouts.app')

@section('title', 'Peminjaman Ruang — SIMPRU Kampus')
@section('header', 'Daftar Peminjaman Ruang & Fasilitas')
@section('subheader', auth()->user()->isAdmin() ? 'Kelola seluruh pengajuan peminjaman organisasi kampus' : 'Pantau status pengajuan peminjaman organisasi Anda')

@section('actions')
    <a href="{{ route('borrowings.create') }}" class="btn-save-dv">
        + Ajukan Peminjaman
    </a>
@endsection

@section('content')
<form method="GET" action="{{ route('borrowings.index') }}" class="dv-card flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-[200px]">
        <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Kode / Acara / Organisasi</label>
        <input type="text" name="search" value="{{ $search }}" placeholder="PMJ-..., nama acara, atau ruangan..."
            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500">
    </div>
    <div class="w-44">
        <label class="block text-xs font-semibold text-slate-600 mb-1">Ruangan</label>
        <select name="facility_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Semua Ruangan</option>
            @foreach ($facilities as $fac)
                <option value="{{ $fac->id }}" @selected((string) $facilityId === (string) $fac->id)>{{ $fac->code }} - {{ $fac->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="w-40">
        <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
        <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Semua Status</option>
            @foreach (['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'cancelled' => 'Dibatalkan', 'completed' => 'Selesai'] as $key => $label)
                <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex gap-2">
        <button type="submit" class="btn-primary-dv">Filter</button>
        <a href="{{ route('borrowings.index') }}" class="btn-outline-dv">Reset</a>
    </div>
</form>

<div class="dv-card p-0 overflow-x-auto">
    <table class="dv-table">
        <thead>
            <tr>
                <th class="text-left">Kode &amp; Acara</th>
                <th class="text-left">Organisasi</th>
                <th class="text-left">Fasilitas</th>
                <th class="text-left">Jadwal</th>
                <th class="text-center">Peserta</th>
                <th class="text-center">Status</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($borrowings as $item)
                <tr>
                    <td>
                        <a href="{{ route('borrowings.show', $item) }}" class="font-semibold text-blue-700 hover:underline">
                            {{ $item->event_title }}
                        </a>
                        <div class="text-xs font-mono text-slate-500">{{ $item->booking_code }}</div>
                    </td>
                    <td class="text-slate-700 font-medium">{{ $item->organization->code }}</td>
                    <td>
                        <div class="font-medium text-slate-800">{{ $item->facility->name }}</div>
                        <div class="text-xs text-slate-500">{{ $item->facility->building->name }}</div>
                    </td>
                    <td class="text-xs text-slate-600 whitespace-nowrap">
                        <div>{{ $item->start_datetime->format('d M Y') }}</div>
                        <div class="font-semibold text-slate-800">{{ $item->start_datetime->format('H:i') }} - {{ $item->end_datetime->format('H:i') }}</div>
                    </td>
                    <td class="text-center">{{ $item->participant_count }}</td>
                    <td class="text-center">
                        @include('partials.status-badge', ['status' => $item->status])
                    </td>
                    <td class="text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-2">
                            <a href="{{ route('borrowings.show', $item) }}" class="btn-outline-dv btn-sm-dv">Detail</a>
                            @if ($item->permitLetter)
                                <a href="{{ route('permits.show', $item->permitLetter) }}" class="btn-primary-dv btn-sm-dv">Surat Izin</a>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-8 text-center text-slate-500">Belum ada data peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>{{ $borrowings->links() }}</div>
@endsection
