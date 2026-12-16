@extends('layouts.guest')

@section('title', 'Verifikasi Surat Izin — SIMPRU Kampus')

@section('content')
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-200 {{ $isValid ? 'bg-emerald-50 text-emerald-900' : 'bg-red-50 text-red-900' }}">
        <div class="text-xs uppercase tracking-wider font-semibold opacity-90">Portal Verifikasi Surat Izin Digital</div>
        <h1 class="text-lg font-extrabold mt-1">
            {{ $isValid ? 'SURAT IZIN SAH & TERVERIFIKASI' : 'SURAT IZIN TIDAK VALID / DIBATALKAN' }}
        </h1>
    </div>

    <div class="p-6 space-y-4 text-sm text-slate-700">
        @if ($permit)
            <div class="rounded-lg bg-slate-50 border border-slate-200 p-4 space-y-2">
                <div>
                    <span class="text-xs text-slate-400 block">Nomor Surat</span>
                    <strong class="font-mono text-slate-900">{{ $permit->permit_number }}</strong>
                </div>
                <div>
                    <span class="text-xs text-slate-400 block">Acara &amp; Organisasi</span>
                    <strong class="text-slate-900">{{ $permit->borrowing->event_title }}</strong>
                    <div class="text-xs text-slate-500">{{ $permit->borrowing->organization->name }}</div>
                </div>
                <div>
                    <span class="text-xs text-slate-400 block">Fasilitas &amp; Waktu</span>
                    <strong class="text-indigo-700">{{ $permit->borrowing->facility->name }}</strong>
                    <div class="text-xs text-slate-600">
                        {{ $permit->borrowing->start_datetime->format('d M Y, H:i') }} - {{ $permit->borrowing->end_datetime->format('H:i') }} WIB
                    </div>
                </div>
                <div>
                    <span class="text-xs text-slate-400 block">Status Peminjaman</span>
                    @include('partials.status-badge', ['status' => $permit->borrowing->status])
                </div>
            </div>
        @else
            <p class="text-rose-700">Token verifikasi <code class="font-mono bg-rose-50 px-1">{{ substr($token, 0, 18) }}...</code> tidak ditemukan di database kampus.</p>
        @endif

        <a href="{{ route('login') }}" class="btn-3d block text-center rounded-xl bg-blue-600 py-2.5 text-xs font-bold text-white hover:bg-blue-700">
            Buka Aplikasi SIMPRU Kampus
        </a>
    </div>
</div>
@endsection
