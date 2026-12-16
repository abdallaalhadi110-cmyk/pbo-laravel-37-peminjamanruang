@extends('layouts.app')

@section('title', 'Ruang & Lab — SIMPRU Kampus')
@section('header', 'Daftar Ruang Seminar & Laboratorium')
@section('subheader', 'Penjelajahan fasilitas dengan filter kapasitas, jenis ruang polimorfik, dan ketersediaan')

@section('actions')
    @if (auth()->user()->isAdmin())
        <a href="{{ route('facilities.create') }}" class="btn-save-dv">
            + Tambah Ruang / Lab
        </a>
    @endif
@endsection

@section('content')
<form method="GET" action="{{ route('facilities.index') }}" class="dv-card grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
    <div class="lg:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Nama / Kode</label>
        <input type="text" name="search" value="{{ $search }}" placeholder="Contoh: Auditorium, LAB-01..."
            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500">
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
        <button type="submit" class="btn-primary-dv flex-1">Filter</button>
        <a href="{{ route('facilities.index') }}" class="btn-outline-dv">Reset</a>
    </div>
</form>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse ($facilities as $facility)
        @php($domainObj = $facility->toDomainObject())
        <div class="dv-card p-0 flex flex-col justify-between overflow-hidden">
            <div class="p-5 space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <span class="dv-badge dv-badge-stable">
                        {{ $facility->code }} &bull; {{ $domainObj->getCategoryLabel() }}
                    </span>
                    <span class="dv-badge {{ $facility->status === 'available' ? 'dv-badge-active' : 'dv-badge-high' }}">
                        {{ $facility->status === 'available' ? 'Tersedia' : 'Maintenance' }}
                    </span>
                </div>

                <div>
                    <a href="{{ route('facilities.show', $facility) }}" class="text-lg font-bold text-slate-900 hover:text-blue-700">
                        {{ $facility->name }}
                    </a>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $facility->building->name }} &bull; Lantai {{ $facility->floor }}</p>
                </div>

                <p class="text-sm text-slate-600 line-clamp-2">{{ $facility->description }}</p>

                <div class="grid grid-cols-3 gap-2 pt-2 border-t border-slate-200 text-center">
                    <div class="rounded-lg bg-slate-50 border border-slate-200 p-2">
                        <div class="text-[11px] text-slate-500">Kapasitas</div>
                        <div class="text-sm font-bold text-slate-900">{{ $facility->capacity }}</div>
                    </div>
                    <div class="rounded-lg bg-slate-50 border border-slate-200 p-2">
                        <div class="text-[11px] text-slate-500">Buffer OOP</div>
                        <div class="text-sm font-bold text-blue-700">{{ $domainObj->calculateSetupBufferMinutes() }} mnt</div>
                    </div>
                    <div class="rounded-lg bg-slate-50 border border-slate-200 p-2">
                        <div class="text-[11px] text-slate-500">Biaya/Jam</div>
                        <div class="text-xs font-bold text-slate-900">{{ number_format($facility->hourly_operational_cost / 1000, 0) }}rb</div>
                    </div>
                </div>
            </div>

            <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-2">
                <a href="{{ route('facilities.show', $facility) }}" class="btn-outline-dv btn-sm-dv">
                    Detail &amp; Jadwal
                </a>
                <div class="flex items-center gap-2">
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('facilities.edit', $facility) }}" class="btn-primary-dv btn-sm-dv">Edit</a>
                        <form action="{{ route('facilities.destroy', $facility) }}" method="POST" class="inline"
                            onsubmit="return confirm('Hapus fasilitas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger-dv btn-sm-dv">Hapus</button>
                        </form>
                    @endif
                    @if ($facility->status === 'available')
                        <a href="{{ route('borrowings.create', ['facility_id' => $facility->id]) }}" class="btn-save-dv btn-sm-dv">
                            Pinjam
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full dv-card text-center text-slate-500 py-8">
            Tidak ada ruang atau laboratorium yang cocok dengan kriteria pencarian.
        </div>
    @endforelse
</div>

<div>{{ $facilities->links() }}</div>
@endsection
