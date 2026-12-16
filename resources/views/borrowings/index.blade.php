@extends('layouts.app')

@section('title', 'Peminjaman Ruang — SIMPRU Kampus')
@section('header', 'Daftar Peminjaman Ruang & Fasilitas')
@section('subheader', auth()->user()->isAdmin() ? 'Kelola seluruh pengajuan peminjaman organisasi kampus' : 'Pantau status pengajuan peminjaman organisasi Anda')

@section('actions')
    <a href="{{ route('borrowings.create') }}"
        class="btn-3d rounded-xl bg-emerald-600 px-4 py-2 text-sm font-bold text-white hover:bg-emerald-700">
        + Ajukan Peminjaman
    </a>
@endsection

@section('content')
<form method="GET" action="{{ route('borrowings.index') }}" class="rounded-xl bg-white p-4 border border-blue-100 shadow-xs flex flex-wrap gap-3 items-end">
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
        <button type="submit" class="btn-3d rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Filter</button>
        <a href="{{ route('borrowings.index') }}" class="btn-3d rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
    </div>
</form>

<div class="rounded-xl bg-white border border-blue-100 shadow-sm overflow-x-auto">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-blue-50/70 text-xs uppercase text-blue-900">
            <tr>
                <th class="px-4 py-3 text-left">Kode &amp; Acara</th>
                <th class="px-4 py-3 text-left">Organisasi</th>
                <th class="px-4 py-3 text-left">Fasilitas</th>
                <th class="px-4 py-3 text-left">Jadwal</th>
                <th class="px-4 py-3 text-center">Peserta</th>
                <th class="px-4 py-3 text-center">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($borrowings as $item)
                <tr class="hover:bg-blue-50/30">
                    <td class="px-4 py-3.5">
                        <a href="{{ route('borrowings.show', $item) }}" class="font-semibold text-blue-700 hover:underline">
                            {{ $item->event_title }}
                        </a>
                        <div class="text-xs font-mono text-slate-500">{{ $item->booking_code }}</div>
                    </td>
                    <td class="px-4 py-3.5 text-slate-700">{{ $item->organization->code }}</td>
                    <td class="px-4 py-3.5">
                        <div class="font-medium text-slate-800">{{ $item->facility->name }}</div>
                        <div class="text-xs text-slate-500">{{ $item->facility->building->name }}</div>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-slate-600 whitespace-nowrap">
                        <div>{{ $item->start_datetime->format('d M Y') }}</div>
                        <div class="font-semibold text-slate-800">{{ $item->start_datetime->format('H:i') }} - {{ $item->end_datetime->format('H:i') }}</div>
                    </td>
                    <td class="px-4 py-3.5 text-center">{{ $item->participant_count }}</td>
                    <td class="px-4 py-3.5 text-center">
                        @include('partials.status-badge', ['status' => $item->status])
                    </td>
                    <td class="px-4 py-3.5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-2">
                            <a href="{{ route('borrowings.show', $item) }}"
                                class="btn-3d btn-3d-sm rounded-lg bg-blue-50 border border-blue-200 px-2.5 py-1 text-xs font-semibold text-blue-700 hover:bg-blue-100">Detail</a>
                            @if ($item->permitLetter)
                                <a href="{{ route('permits.show', $item->permitLetter) }}"
                                    class="btn-3d btn-3d-sm rounded-lg bg-blue-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-blue-700">Surat Izin</a>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-5 py-8 text-center text-slate-500">Belum ada data peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>{{ $borrowings->links() }}</div>
@endsection
