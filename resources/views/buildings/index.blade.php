@extends('layouts.app')

@section('title', 'Gedung Kampus — SIMPRU Kampus')
@section('header', 'Daftar Gedung Kampus')
@section('subheader', 'Manajemen gedung tempat ruang seminar dan laboratorium berada')

@section('actions')
    @if (auth()->user()->isAdmin())
        <a href="{{ route('buildings.create') }}"
            class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
            + Tambah Gedung
        </a>
    @endif
@endsection

@section('content')
<form method="GET" action="{{ route('buildings.index') }}" class="rounded-xl bg-white p-4 border border-slate-200 flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-[200px]">
        <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Gedung</label>
        <input type="text" name="search" value="{{ $search }}" placeholder="Kode, nama gedung, atau zona..."
            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 outline-none">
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
        <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Filter</button>
        <a href="{{ route('buildings.index') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">Reset</a>
    </div>
</form>

<div class="rounded-xl bg-white border border-slate-200 shadow-sm overflow-x-auto">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-5 py-3 text-left">Kode</th>
                <th class="px-5 py-3 text-left">Nama Gedung</th>
                <th class="px-5 py-3 text-left">Zona Area</th>
                <th class="px-5 py-3 text-center">Lantai</th>
                <th class="px-5 py-3 text-center">Jumlah Ruang</th>
                <th class="px-5 py-3 text-center">Status</th>
                <th class="px-5 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($buildings as $building)
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-3.5 font-mono font-semibold text-indigo-700">{{ $building->code }}</td>
                    <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $building->name }}</td>
                    <td class="px-5 py-3.5 text-slate-600">{{ $building->area_zone }}</td>
                    <td class="px-5 py-3.5 text-center">{{ $building->floor_count }}</td>
                    <td class="px-5 py-3.5 text-center font-semibold">{{ $building->facilities_count }}</td>
                    <td class="px-5 py-3.5 text-center">
                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $building->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700' }}">
                            {{ $building->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-2">
                            <a href="{{ route('buildings.show', $building) }}"
                                class="btn-3d btn-3d-sm rounded-lg bg-indigo-50 border border-indigo-200 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">Detail</a>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('buildings.edit', $building) }}"
                                    class="btn-3d btn-3d-sm rounded-lg bg-amber-100 border border-amber-300 px-2.5 py-1 text-xs font-semibold text-amber-900 hover:bg-amber-200">Edit</a>
                                <form action="{{ route('buildings.destroy', $building) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Hapus gedung ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="btn-3d btn-3d-sm rounded-lg bg-rose-50 border border-rose-200 px-2.5 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-100">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-5 py-8 text-center text-slate-500">Data gedung belum tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>{{ $buildings->links() }}</div>
@endsection
