@extends('layouts.app')

@section('title', 'Gedung Kampus — SIMPRU Kampus')
@section('header', 'Daftar Gedung Kampus')
@section('subheader', 'Manajemen gedung tempat ruang seminar dan laboratorium berada')

@section('actions')
    @if (auth()->user()->isAdmin())
        <a href="{{ route('buildings.create') }}" class="btn-save-dv">
            + Tambah Gedung
        </a>
    @endif
@endsection

@section('content')
<form method="GET" action="{{ route('buildings.index') }}" class="dv-card flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-[200px]">
        <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Gedung</label>
        <input type="text" name="search" value="{{ $search }}" placeholder="Kode, nama gedung, atau zona..."
            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 outline-none">
    </div>
    <div class="w-44">
        <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
        <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Semua Status</option>
            <option value="active" @selected($status === 'active')>Aktif</option>
            <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
        </select>
    </div>
    <div class="flex gap-2">
        <button type="submit" class="btn-primary-dv">Filter</button>
        <a href="{{ route('buildings.index') }}" class="btn-outline-dv">Reset</a>
    </div>
</form>

<div class="dv-card p-0 overflow-x-auto">
    <table class="dv-table">
        <thead>
            <tr>
                <th class="text-left">Kode</th>
                <th class="text-left">Nama Gedung</th>
                <th class="text-left">Zona Area</th>
                <th class="text-center">Lantai</th>
                <th class="text-center">Jumlah Ruang</th>
                <th class="text-center">Status</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($buildings as $building)
                <tr>
                    <td class="font-mono font-bold text-blue-700">{{ $building->code }}</td>
                    <td class="font-semibold text-slate-900">{{ $building->name }}</td>
                    <td class="text-slate-600">{{ $building->area_zone }}</td>
                    <td class="text-center">{{ $building->floor_count }}</td>
                    <td class="text-center font-semibold">{{ $building->facilities_count }}</td>
                    <td class="text-center">
                        <span class="dv-badge {{ $building->is_active ? 'dv-badge-active' : 'dv-badge-cancelled' }}">
                            {{ $building->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-2">
                            <a href="{{ route('buildings.show', $building) }}" class="btn-outline-dv btn-sm-dv">Detail</a>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('buildings.edit', $building) }}" class="btn-primary-dv btn-sm-dv">Edit</a>
                                <form action="{{ route('buildings.destroy', $building) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Hapus gedung ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger-dv btn-sm-dv">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-8 text-center text-slate-500">Data gedung belum tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>{{ $buildings->links() }}</div>
@endsection
