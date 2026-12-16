@extends('layouts.app')

@section('title', 'Edit Gedung — SIMPRU Kampus')
@section('header', 'Edit Gedung: ' . $building->name)

@section('content')
<div class="max-w-2xl rounded-xl bg-white border border-slate-200 p-6 shadow-sm">
    <form method="POST" action="{{ route('buildings.update', $building) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kode Gedung</label>
                <input type="text" name="code" value="{{ old('code', $building->code) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Jumlah Lantai</label>
                <input type="number" name="floor_count" value="{{ old('floor_count', $building->floor_count) }}" min="1" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Gedung</label>
            <input type="text" name="name" value="{{ old('name', $building->name) }}" required
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Zona Area Kampus</label>
            <input type="text" name="area_zone" value="{{ old('area_zone', $building->area_zone) }}" required
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $building->description) }}</textarea>
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $building->is_active)) class="rounded border-slate-300 text-indigo-600">
            <span>Gedung aktif beroperasi</span>
        </label>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-3d rounded-xl bg-blue-600 px-5 py-2 text-sm font-bold text-white hover:bg-blue-700">Perbarui</button>
            <a href="{{ route('buildings.index') }}" class="btn-3d rounded-xl border border-slate-300 bg-white px-5 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
        </div>
    </form>
</div>
@endsection
