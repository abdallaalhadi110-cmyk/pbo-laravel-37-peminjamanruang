@extends('layouts.app')

@section('title', $building->name . ' — SIMPRU Kampus')
@section('header', '[' . $building->code . '] ' . $building->name)
@section('subheader', $building->area_zone . ' • ' . $building->floor_count . ' Lantai')

@section('actions')
    <a href="{{ route('buildings.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Kembali</a>
@endsection

@section('content')
<div class="rounded-xl bg-white border border-slate-200 p-5 shadow-sm">
    <h2 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-2">Informasi Gedung</h2>
    <p class="text-sm text-slate-600">{{ $building->description ?: 'Tidak ada catatan tambahan.' }}</p>
</div>

<div class="rounded-xl bg-white border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="font-bold text-slate-900">Ruang &amp; Lab di Gedung Ini ({{ $building->facilities->count() }})</h2>
    </div>
    <div class="divide-y divide-slate-100">
        @forelse ($building->facilities as $fac)
            <div class="px-5 py-4 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <a href="{{ route('facilities.show', $fac) }}" class="font-semibold text-indigo-700 hover:underline">
                        [{{ $fac->code }}] {{ $fac->name }}
                    </a>
                    <div class="text-xs text-slate-500 mt-0.5">
                        Lantai {{ $fac->floor }} &bull; Kapasitas {{ $fac->capacity }} orang &bull;
                        {{ $fac->facility_type === 'auditorium' ? 'AuditoriumHall' : 'ComputerLab' }}
                    </div>
                </div>
                <a href="{{ route('borrowings.create', ['facility_id' => $fac->id]) }}"
                    class="rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">
                    Pinjam Ruang
                </a>
            </div>
        @empty
            <div class="p-6 text-center text-sm text-slate-500">Belum ada fasilitas terdaftar di gedung ini.</div>
        @endforelse
    </div>
</div>
@endsection
