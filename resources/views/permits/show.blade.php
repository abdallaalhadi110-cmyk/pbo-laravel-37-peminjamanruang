@extends('layouts.app')

@section('title', $permitLetter->permit_number . ' — Surat Izin Resmi')
@section('header', 'Surat Izin Peminjaman Fasilitas Kampus')
@section('subheader', 'Nomor: ' . $permitLetter->permit_number)

@section('actions')
    <button type="button" onclick="window.print()"
        class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 shadow-sm">
        Cetak / Simpan PDF
    </button>
    <a href="{{ route('permits.verify', $permitLetter->verification_token) }}" target="_blank"
        class="rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700 hover:bg-emerald-100">
        Halaman Verifikasi QR
    </a>
@endsection

@section('content')
@php($borrowing = $permitLetter->borrowing)
<div class="print-container max-w-4xl mx-auto bg-white border border-slate-300 rounded-2xl shadow-sm p-8 sm:p-10 space-y-6 text-slate-900">
    {{-- Kop Surat Resmi Kampus --}}
    <div class="border-b-4 border-double border-slate-900 pb-4 flex items-center justify-between gap-4">
        <div>
            <div class="text-xs font-bold uppercase tracking-widest text-indigo-700">Universitas &bull; Biro Sarana dan Prasarana Kampus</div>
            <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900 mt-1">
                SURAT IZIN PEMINJAMAN FASILITAS KAMPUS
            </h2>
            <p class="text-xs text-slate-600 mt-0.5">Sistem Manajemen Peminjaman Ruang &amp; Fasilitas (SIMPRU Kampus)</p>
        </div>
        <div class="text-right shrink-0">
            <div class="text-xs text-slate-500">Nomor Surat</div>
            <div class="font-mono text-sm font-bold text-slate-900">{{ $permitLetter->permit_number }}</div>
            <div class="text-xs text-slate-500 mt-1">Kode Booking: <span class="font-mono">{{ $borrowing->booking_code }}</span></div>
        </div>
    </div>

    <div class="text-sm leading-relaxed space-y-4">
        <p>
            Dengan ini Kepala Bagian Pengelolaan Sarana dan Prasarana Kampus memberikan izin resmi penggunaan fasilitas ruangan kampus kepada:
        </p>

        <table class="w-full text-sm border border-slate-200 rounded-lg overflow-hidden">
            <tbody class="divide-y divide-slate-200">
                <tr>
                    <th class="w-48 bg-slate-50 px-4 py-2.5 text-left font-semibold text-slate-700">Organisasi Peminjam</th>
                    <td class="px-4 py-2.5 font-semibold">[{{ $borrowing->organization->code }}] {{ $borrowing->organization->name }}</td>
                </tr>
                <tr>
                    <th class="bg-slate-50 px-4 py-2.5 text-left font-semibold text-slate-700">Penanggung Jawab</th>
                    <td class="px-4 py-2.5">{{ $borrowing->user->name }} ({{ $borrowing->organization->contact_phone }})</td>
                </tr>
                <tr>
                    <th class="bg-slate-50 px-4 py-2.5 text-left font-semibold text-slate-700">Nama Kegiatan</th>
                    <td class="px-4 py-2.5 font-semibold">{{ $borrowing->event_title }}</td>
                </tr>
                <tr>
                    <th class="bg-slate-50 px-4 py-2.5 text-left font-semibold text-slate-700">Ruang / Fasilitas</th>
                    <td class="px-4 py-2.5">
                        <strong>[{{ $borrowing->facility->code }}] {{ $borrowing->facility->name }}</strong>
                        ({{ $domainFacility->getCategoryLabel() }} &mdash; {{ $borrowing->facility->building->name }}, Lt. {{ $borrowing->facility->floor }})
                    </td>
                </tr>
                <tr>
                    <th class="bg-slate-50 px-4 py-2.5 text-left font-semibold text-slate-700">Jadwal Pelaksanaan</th>
                    <td class="px-4 py-2.5 font-semibold">
                        {{ \App\Traits\HasIndonesianDates::formatTanggalIndonesia($borrowing->start_datetime) }},
                        pukul {{ $borrowing->start_datetime->format('H:i') }} &ndash; {{ $borrowing->end_datetime->format('H:i') }} WIB
                        <span class="text-xs font-normal text-slate-500">(Buffer persiapan {{ $borrowing->buffer_minutes }} menit)</span>
                    </td>
                </tr>
                <tr>
                    <th class="bg-slate-50 px-4 py-2.5 text-left font-semibold text-slate-700">Estimasi Peserta &amp; Biaya</th>
                    <td class="px-4 py-2.5">
                        {{ $borrowing->participant_count }} orang &bull;
                        Biaya Operasional: <strong>{{ \App\Traits\HasIndonesianDates::formatRupiah($borrowing->estimated_fee) }}</strong>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                Checklist Kelengkapan &amp; Standar Teknis ({{ class_basename($domainFacility) }})
            </h3>
            <ul class="space-y-1.5 text-sm text-slate-700">
                @foreach ($permitLetter->equipment_checklist ?? $domainFacility->getDefaultChecklist() as $checkItem)
                    <li class="flex items-start gap-2">
                        <span class="inline-block w-4 h-4 mt-0.5 border border-slate-400 rounded-sm shrink-0"></span>
                        <span>{{ $checkItem }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        @if ($permitLetter->special_notes)
            <div class="rounded-lg border border-amber-200 bg-amber-50 p-3.5 text-xs text-amber-900">
                <strong>Catatan Khusus Petugas &amp; Panitia:</strong> {{ $permitLetter->special_notes }}
            </div>
        @endif
    </div>

    {{-- Bagian Tanda Tangan & QR Verifikasi --}}
    <div class="pt-6 border-t border-slate-200 flex flex-col sm:flex-row items-start sm:items-end justify-between gap-6">
        <div class="flex items-center gap-4">
            <div class="p-2 bg-white border border-slate-300 rounded-xl shadow-xs">
                {!! $qrSvg !!}
            </div>
            <div class="text-xs text-slate-600 max-w-xs space-y-1">
                <div class="font-bold text-slate-800 uppercase">Verifikasi Keaslian Digital</div>
                <p>Pindai QR Code ini untuk memvalidasi keaslian surat izin melalui portal kampus.</p>
                <div class="font-mono text-[10px] text-slate-400 break-all">{{ substr($permitLetter->verification_token, 0, 24) }}...</div>
            </div>
        </div>

        <div class="text-sm text-center sm:text-right">
            <div class="text-xs text-slate-500">
                Diterbitkan pada {{ \App\Traits\HasIndonesianDates::formatTanggalIndonesia($permitLetter->issued_at) }}
            </div>
            <div class="font-semibold text-slate-800 mt-1">Pengelola Sarana &amp; Prasarana Kampus</div>
            <div class="h-14 flex items-center justify-center sm:justify-end">
                <span class="inline-block rounded border border-emerald-600 px-3 py-1 text-xs font-bold uppercase tracking-wider text-emerald-700">
                    Ditandatangani Secara Elektronik
                </span>
            </div>
            <div class="font-bold text-slate-900 underline">{{ $permitLetter->issuer->name }}</div>
        </div>
    </div>
</div>
@endsection
