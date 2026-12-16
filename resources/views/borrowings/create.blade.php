@extends('layouts.app')

@section('title', 'Ajukan Peminjaman — SIMPRU Kampus')
@section('header', 'Formulir Pengajuan Peminjaman Ruang')
@section('subheader', 'Validasi otomatis aturan PBO & deteksi bentrok jadwal berbasis buffer persiapan')

@section('content')
@if (session('conflict_alert'))
    @php($alert = session('conflict_alert'))
    <div class="rounded-xl border-2 border-amber-400 bg-amber-50 p-5 shadow-sm space-y-4">
        <div>
            <div class="inline-flex items-center gap-2 rounded-full bg-amber-200 px-3 py-0.5 text-xs font-bold text-amber-900 uppercase">
                Deteksi Jadwal Bentrok (ScheduleConflictException)
            </div>
            <h2 class="mt-2 text-base font-bold text-amber-950">{{ $alert['message'] }}</h2>
            <p class="text-xs text-amber-800 mt-1">
                Sistem otomatis menyisihkan waktu persiapan &amp; sterilisasi ruang sebesar <strong>{{ $alert['buffer_minutes'] }} menit</strong> sebelum/sesudah kegiatan.
            </p>
        </div>

        @if (!empty($alert['conflicts']))
            <div class="rounded-lg bg-white border border-amber-200 p-3.5 text-sm">
                <div class="font-semibold text-slate-800 mb-2">Jadwal yang Beririsan:</div>
                <ul class="space-y-1.5 text-xs text-slate-700">
                    @foreach ($alert['conflicts'] as $c)
                        <li class="flex flex-wrap items-center justify-between gap-2 bg-amber-50/70 rounded px-3 py-1.5">
                            <span><strong>[{{ $c['booking_code'] }}] {{ $c['event_title'] }}</strong> ({{ $c['organization'] }})</span>
                            <span class="font-mono font-semibold text-amber-900">{{ $c['time_range'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="rounded-lg bg-white border border-emerald-200 p-3.5">
                <div class="text-xs font-bold uppercase text-emerald-800 mb-2">Rekomendasi Waktu Kosong (Hari yang Sama)</div>
                @if (!empty($alert['alternative_slots']))
                    <div class="space-y-2">
                        @foreach ($alert['alternative_slots'] as $slot)
                            <div class="flex items-center justify-between gap-2 text-xs bg-emerald-50 rounded px-3 py-2">
                                <span class="font-semibold text-emerald-950">{{ $slot['label'] }}</span>
                                <button type="button"
                                    onclick="applySuggestedSlot('{{ $slot['start'] }}', '{{ $slot['end'] }}')"
                                    class="rounded bg-emerald-600 px-2.5 py-1 text-white font-semibold hover:bg-emerald-700">
                                    Gunakan
                                </button>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-slate-500">Tidak ada slot kosong di hari yang sama pada ruangan ini.</p>
                @endif
            </div>

            <div class="rounded-lg bg-white border border-blue-200 p-3.5">
                <div class="text-xs font-bold uppercase text-blue-800 mb-2">Rekomendasi Ruangan Alternatif Tersedia</div>
                @if (!empty($alert['alternative_facilities']))
                    <div class="space-y-2">
                        @foreach ($alert['alternative_facilities'] as $alt)
                            <div class="flex items-center justify-between gap-2 text-xs bg-blue-50 rounded px-3 py-2">
                                <div>
                                    <div class="font-semibold text-blue-950">[{{ $alt['code'] }}] {{ $alt['name'] }}</div>
                                    <div class="text-blue-700">{{ $alt['building'] }} &bull; Kapasitas {{ $alt['capacity'] }}</div>
                                </div>
                                <button type="button"
                                    onclick="applySuggestedFacility('{{ $alt['id'] }}')"
                                    class="btn-3d btn-3d-sm rounded-lg bg-blue-600 px-2.5 py-1 text-white font-semibold hover:bg-blue-700 shrink-0">
                                    Pilih Ruang
                                </button>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-slate-500">Tidak ada ruangan alternatif lain yang memenuhi syarat pada jam tersebut.</p>
                @endif
            </div>
        </div>
    </div>
@endif

<div class="max-w-3xl rounded-xl bg-white border border-slate-200 p-6 shadow-sm">
    <form method="POST" action="{{ route('borrowings.store') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Organisasi Peminjam</label>
                <select name="organization_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    @foreach ($organizations as $org)
                        <option value="{{ $org->id }}" @selected(old('organization_id') == $org->id)>
                            [{{ $org->code }}] {{ $org->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Pilih Ruang / Laboratorium</label>
                <select id="facility_id" name="facility_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">-- Pilih Fasilitas --</option>
                    @foreach ($facilities as $fac)
                        <option value="{{ $fac->id }}" @selected(old('facility_id', $selectedFacilityId) == $fac->id)>
                            [{{ $fac->code }}] {{ $fac->name }} (Kap: {{ $fac->capacity }}{{ $fac->status === 'maintenance' ? ' - MAINTENANCE' : '' }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Kegiatan / Acara</label>
            <input type="text" name="event_title" value="{{ old('event_title') }}" required
                placeholder="Contoh: Seminar Nasional Teknologi Kampus 2026"
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Jumlah Peserta</label>
                <input type="number" name="participant_count" value="{{ old('participant_count', 35) }}" min="1" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Waktu Mulai</label>
                <input id="start_datetime" type="datetime-local" name="start_datetime"
                    value="{{ old('start_datetime', now()->addDays(2)->setTime(9, 0)->format('Y-m-d\TH:i')) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Waktu Selesai</label>
                <input id="end_datetime" type="datetime-local" name="end_datetime"
                    value="{{ old('end_datetime', now()->addDays(2)->setTime(12, 0)->format('Y-m-d\TH:i')) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi &amp; Kebutuhan Tambahan</label>
            <textarea name="event_description" rows="3"
                placeholder="Jelaskan agenda kegiatan secara singkat..."
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('event_description') }}</textarea>
        </div>

        <div class="rounded-lg bg-slate-50 border border-slate-200 p-3 text-xs text-slate-600">
            <strong>Info Aturan PBO:</strong> Jam operasional kampus <strong>07:00 – 21:00 WIB</strong>.
            Auditorium memerlukan minimal 20% kapasitas &amp; buffer 60 menit; Laboratorium Komputer dibatasi maks. 4 jam/sesi, jumlah peserta &le; unit PC, &amp; buffer 30 menit.
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-3d rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-700">
                Kirim Pengajuan Peminjaman
            </button>
            <a href="{{ route('borrowings.index') }}" class="btn-3d rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    function applySuggestedSlot(start, end) {
        document.getElementById('start_datetime').value = start;
        document.getElementById('end_datetime').value = end;
    }

    function applySuggestedFacility(facilityId) {
        document.getElementById('facility_id').value = facilityId;
    }
</script>
@endsection
