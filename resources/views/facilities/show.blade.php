@extends('layouts.app')

@section('title', $facility->name . ' — SIMPRU Kampus')
@section('header', '[' . $facility->code . '] ' . $facility->name)

@section('actions')
    @if ($facility->status === 'available')
        <a href="{{ route('borrowings.create', ['facility_id' => $facility->id]) }}" class="btn-save-dv">
            + Ajukan Peminjaman Ruang Ini
        </a>
    @endif
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="dv-card space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-slate-900">Profil &amp; Aturan Polimorfik Fasilitas</h2>
                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $facility->status === 'available' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                    {{ $facility->status === 'available' ? 'Tersedia' : 'Dalam Pemeliharaan' }}
                </span>
            </div>

            <p class="text-sm text-slate-700">{{ $domainFacility->getCategoryLabel() }} &bull; {{ $facility->building->name }} (Lantai {{ $facility->floor }})</p>
            @if ($facility->description)
                <p class="text-sm text-slate-700">{{ $facility->description }}</p>
            @endif

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm">
                <div class="rounded-lg bg-slate-50 p-3 border border-slate-200">
                    <div class="text-xs text-slate-600 font-semibold">Kapasitas</div>
                    <div class="font-bold text-slate-900 mt-0.5">{{ $facility->capacity }} orang</div>
                </div>
                <div class="rounded-lg bg-blue-50/50 p-3 border border-blue-200">
                    <div class="text-xs text-slate-700 font-semibold">Buffer Persiapan</div>
                    <div class="font-bold text-blue-700 mt-0.5">{{ $domainFacility->calculateSetupBufferMinutes() }} menit</div>
                </div>
                <div class="rounded-lg bg-slate-50 p-3 border border-slate-200">
                    <div class="text-xs text-slate-600 font-semibold">Biaya/Jam</div>
                    <div class="font-bold text-slate-900 mt-0.5">Rp {{ number_format($facility->hourly_operational_cost, 0, ',', '.') }}</div>
                </div>
                <div class="rounded-lg bg-slate-50 p-3 border border-slate-200">
                    <div class="text-xs text-slate-600 font-semibold">Kelas Domain</div>
                    <div class="font-mono text-xs font-bold text-slate-900 mt-0.5">{{ class_basename($domainFacility) }}</div>
                </div>
            </div>
        </div>

        <div class="dv-card">
            <h2 class="font-bold text-slate-900 mb-3">Checklist Kesiapan Otomatis (dari {{ class_basename($domainFacility) }})</h2>
            <ul class="space-y-2 text-sm text-slate-700">
                @foreach ($domainFacility->getDefaultChecklist() as $item)
                    <li class="flex items-start gap-2">
                        <span class="text-emerald-600 font-bold">&#10003;</span>
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="dv-card p-0 overflow-hidden h-fit">
        <div class="px-5 py-4 border-b border-slate-200">
            <h2 class="font-bold text-slate-900">Jadwal Terpakai / Mendatang</h2>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($facility->borrowings as $booking)
                <div class="px-5 py-3 text-sm space-y-1">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-slate-800">{{ $booking->event_title }}</span>
                        @include('partials.status-badge', ['status' => $booking->status])
                    </div>
                    <div class="text-xs text-slate-500">{{ $booking->organization->name }}</div>
                    <div class="text-xs font-medium text-blue-700">
                        {{ $booking->start_datetime->format('d M Y H:i') }} - {{ $booking->end_datetime->format('H:i') }}
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-slate-500">Belum ada jadwal aktif pada fasilitas ini.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
