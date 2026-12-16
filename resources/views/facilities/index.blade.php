@extends('layouts.app')

@section('title', 'Ruang & Lab — SIMPRU Kampus')
@section('header', 'Daftar Ruang Seminar & Laboratorium')
@section('subheader', 'Penjelajahan fasilitas dengan filter kapasitas, jenis ruang polimorfik, dan ketersediaan')

@section('actions')
    @if (auth()->user()->isAdmin())
        <a href="{{ route('facilities.create') }}"
            class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
            + Tambah Ruang / Lab
        </a>
    @endif
@endsection

@section('content')
<form method="GET" action="{{ route('facilities.index') }}" class="rounded-xl bg-white p-4 border border-slate-200 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
    <div class="lg:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Nama / Kode</label>
        <input type="text" name="search" value="{{ $search }}" placeholder="Contoh: Auditorium, LAB-01..."
            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-indigo-500">
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Gedung</label>
        <select name="building_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Semua Gedung</option>
            @foreach ($buildings as $bld)
                <option value="{{ $bld->id }}" @selected((string) $buildingId === (string) $bld->id)>{{ $bld->code }} - {{ $bld->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Jenis Ruang (OOP)</label>
        <select name="facility_type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Semua Tipe</option>
            <option value="auditorium" @selected($facilityType === 'auditorium')>AuditoriumHall</option>
            <option value="computer_lab" @selected($facilityType === 'computer_lab')>ComputerLab</option>
        </select>
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Kapasitas Min.</label>
        <input type="number" name="min_capacity" value="{{ $minCapacity }}" min="1" placeholder="Contoh: 30"
            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>

    <div class="flex gap-2">
        <button type="submit" class="flex-1 rounded-lg bg-slate-900 px-3 py-2 text-sm font-semibold text-white hover:bg-slate-800">Filter</button>
        <a href="{{ route('facilities.index') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">Reset</a>
    </div>
</form>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse ($facilities as $facility)
        @php($domainObj = $facility->toDomainObject())
        <div class="rounded-xl bg-white border border-slate-200 shadow-sm flex flex-col justify-between overflow-hidden">
            <div class="p-5 space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-md {{ $facility->facility_type === 'auditorium' ? 'bg-purple-100 text-purple-800' : 'bg-sky-100 text-sky-800' }}">
                        {{ $facility->code }} &bull; {{ $domainObj->getCategoryLabel() }}
                    </span>
                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $facility->status === 'available' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                        {{ $facility->status === 'available' ? 'Tersedia' : 'Maintenance' }}
                    </span>
                </div>

                <div>
                    <a href="{{ route('facilities.show', $facility) }}" class="text-lg font-bold text-slate-900 hover:text-indigo-600">
                        {{ $facility->name }}
                    </a>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $facility->building->name }} &bull; Lantai {{ $facility->floor }}</p>
                </div>

                <p class="text-sm text-slate-600 line-clamp-2">{{ $facility->description }}</p>

                <div class="grid grid-cols-3 gap-2 pt-2 border-t border-slate-100 text-center">
                    <div class="rounded-lg bg-slate-50 p-2">
                        <div class="text-[11px] text-slate-400">Kapasitas</div>
                        <div class="text-sm font-bold text-slate-800">{{ $facility->capacity }}</div>
                    </div>
                    <div class="rounded-lg bg-slate-50 p-2">
                        <div class="text-[11px] text-slate-400">Buffer OOP</div>
                        <div class="text-sm font-bold text-indigo-700">{{ $domainObj->calculateSetupBufferMinutes() }} mnt</div>
                    </div>
                    <div class="rounded-lg bg-slate-50 p-2">
                        <div class="text-[11px] text-slate-400">Biaya/Jam</div>
                        <div class="text-xs font-bold text-slate-800">{{ number_format($facility->hourly_operational_cost / 1000, 0) }}rb</div>
                    </div>
                </div>
            </div>

            <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-2">
                <a href="{{ route('facilities.show', $facility) }}"
                    class="btn-3d btn-3d-sm rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                    Detail &amp; Jadwal
                </a>
                <div class="flex items-center gap-2">
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('facilities.edit', $facility) }}"
                            class="btn-3d btn-3d-sm rounded-lg bg-amber-100 border border-amber-300 px-2.5 py-1.5 text-xs font-semibold text-amber-900 hover:bg-amber-200">Edit</a>
                        <form action="{{ route('facilities.destroy', $facility) }}" method="POST" class="inline"
                            onsubmit="return confirm('Hapus fasilitas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="btn-3d btn-3d-sm rounded-lg bg-rose-50 border border-rose-200 px-2.5 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">Hapus</button>
                        </form>
                    @endif
                    @if ($facility->status === 'available')
                        <a href="{{ route('borrowings.create', ['facility_id' => $facility->id]) }}"
                            class="btn-3d btn-3d-sm rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-700">
                            Pinjam
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full rounded-xl bg-white border border-slate-200 p-8 text-center text-slate-500">
            Tidak ada ruang atau laboratorium yang cocok dengan kriteria pencarian.
        </div>
    @endforelse
</div>

<div>{{ $facilities->links() }}</div>
@endsection
