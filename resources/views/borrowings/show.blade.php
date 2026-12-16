@extends('layouts.app')

@section('title', $borrowing->booking_code . ' — SIMPRU Kampus')
@section('header', 'Detail Peminjaman: ' . $borrowing->booking_code)
@section('subheader', $borrowing->event_title)

@section('actions')
    @if ($borrowing->permitLetter)
        <a href="{{ route('permits.show', $borrowing->permitLetter) }}"
            class="btn-3d rounded-xl bg-blue-600 px-4 py-2 text-sm font-bold text-white hover:bg-blue-700">
            Lihat &amp; Cetak Surat Izin
        </a>
    @endif
    <a href="{{ route('borrowings.index') }}" class="btn-3d rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
        Kembali
    </a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="rounded-xl bg-white border border-slate-200 p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-base font-bold text-slate-900">Informasi Kegiatan &amp; Fasilitas</h2>
                @include('partials.status-badge', ['status' => $borrowing->status])
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-xs text-slate-400 font-semibold uppercase">Organisasi Peminjam</dt>
                    <dd class="font-semibold text-slate-900 mt-0.5">[{{ $borrowing->organization->code }}] {{ $borrowing->organization->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-400 font-semibold uppercase">Penanggung Jawab</dt>
                    <dd class="font-medium text-slate-800 mt-0.5">{{ $borrowing->user->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-400 font-semibold uppercase">Fasilitas &amp; Gedung</dt>
                    <dd class="font-semibold text-indigo-700 mt-0.5">
                        <a href="{{ route('facilities.show', $borrowing->facility) }}" class="hover:underline">
                            [{{ $borrowing->facility->code }}] {{ $borrowing->facility->name }}
                        </a>
                        <div class="text-xs text-slate-500 font-normal">{{ $borrowing->facility->building->name }} &bull; {{ $domainFacility->getCategoryLabel() }}</div>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-400 font-semibold uppercase">Waktu Peminjaman</dt>
                    <dd class="font-semibold text-slate-800 mt-0.5">
                        {{ $borrowing->start_datetime->format('d M Y, H:i') }} - {{ $borrowing->end_datetime->format('H:i') }} WIB
                        <div class="text-xs text-slate-500 font-normal">Buffer persiapan: {{ $borrowing->buffer_minutes }} menit</div>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-400 font-semibold uppercase">Jumlah Peserta</dt>
                    <dd class="font-semibold text-slate-800 mt-0.5">{{ $borrowing->participant_count }} orang</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-400 font-semibold uppercase">Estimasi Biaya Operasional</dt>
                    <dd class="font-bold text-slate-900 mt-0.5">Rp {{ number_format($borrowing->estimated_fee, 0, ',', '.') }}</dd>
                </div>
            </dl>

            @if ($borrowing->event_description)
                <div class="pt-3 border-t border-slate-100 text-sm">
                    <div class="text-xs text-slate-400 font-semibold uppercase mb-1">Deskripsi Kegiatan</div>
                    <p class="text-slate-700">{{ $borrowing->event_description }}</p>
                </div>
            @endif

            @if ($borrowing->rejection_reason)
                <div class="rounded-lg bg-rose-50 border border-rose-200 p-3.5 text-sm text-rose-900">
                    <div class="font-bold">Alasan Penolakan:</div>
                    <p class="mt-1">{{ $borrowing->rejection_reason }}</p>
                </div>
            @endif
        </div>

        <div class="rounded-xl bg-white border border-slate-200 p-6 shadow-sm">
            <h2 class="font-bold text-slate-900 mb-3">Riwayat Aktivitas (Audit Log)</h2>
            <div class="space-y-3">
                @foreach ($borrowing->logs as $log)
                    <div class="flex items-start gap-3 text-sm border-l-2 border-indigo-300 pl-3 py-0.5">
                        <div class="flex-1">
                            <div class="font-semibold text-slate-800">{{ $log->action }} &mdash; {{ $log->description }}</div>
                            <div class="text-xs text-slate-500">
                                Oleh {{ $log->actor?->name ?? 'Sistem' }} &bull; {{ $log->created_at->format('d M Y H:i') }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="space-y-4">
        @if (auth()->user()->isAdmin() && $borrowing->status === 'pending')
            <div class="rounded-xl bg-white border border-slate-200 p-5 shadow-sm space-y-4">
                <h2 class="font-bold text-slate-900">Tindakan Persetujuan Admin</h2>

                <form method="POST" action="{{ route('borrowings.approve', $borrowing) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan Surat Izin (Opsional)</label>
                        <textarea name="special_notes" rows="2" placeholder="Catatan untuk panitia atau petugas gedung..."
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs"></textarea>
                    </div>
                    <button type="submit"
                        class="btn-3d w-full rounded-xl bg-emerald-600 py-2 text-sm font-bold text-white hover:bg-emerald-700">
                        Setujui &amp; Terbitkan Surat Izin
                    </button>
                </form>

                <hr class="border-slate-200">

                <form method="POST" action="{{ route('borrowings.reject', $borrowing) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Alasan Penolakan</label>
                        <textarea name="rejection_reason" rows="2" required placeholder="Wajib diisi jika menolak..."
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs"></textarea>
                    </div>
                    <button type="submit"
                        class="btn-3d w-full rounded-xl bg-red-600 py-2 text-sm font-bold text-white hover:bg-red-700">
                        Tolak Pengajuan
                    </button>
                </form>
            </div>
        @endif

        @if (auth()->user()->isAdmin() && $borrowing->status === 'approved')
            <div class="rounded-xl bg-white border border-blue-100 p-5 shadow-sm space-y-3">
                <h2 class="font-bold text-slate-900">Penyelesaian Kegiatan</h2>
                <form method="POST" action="{{ route('borrowings.complete', $borrowing) }}">
                    @csrf
                    <button type="submit" class="btn-3d w-full rounded-xl bg-blue-600 py-2 text-sm font-bold text-white hover:bg-blue-700">
                        Tandai Kegiatan Selesai
                    </button>
                </form>
            </div>
        @endif

        @if (in_array($borrowing->status, ['pending', 'approved'], true))
            <div class="rounded-xl bg-white border border-red-100 p-5 shadow-sm">
                <form method="POST" action="{{ route('borrowings.cancel', $borrowing) }}"
                    onsubmit="return confirm('Batalkan pengajuan peminjaman ini?')">
                    @csrf
                    <button type="submit" class="btn-3d w-full rounded-xl bg-red-600 py-2 text-sm font-bold text-white hover:bg-red-700">
                        Batalkan Peminjaman
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
