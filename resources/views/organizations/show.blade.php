@extends('layouts.app')

@section('title', $organization->name . ' — SIMPRU Kampus')
@section('header', '[' . $organization->code . '] ' . $organization->name)
@section('subheader', $organization->category . ' • Pembina: ' . $organization->advisor_name)

@section('actions')
    <a href="{{ route('organizations.index') }}" class="btn-3d rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
@endsection

@section('content')
<div class="rounded-xl bg-white border border-slate-200 p-5 shadow-sm grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
    <div>
        <div class="text-xs text-slate-400 font-semibold uppercase">Email Kontak</div>
        <div class="font-medium text-slate-800 mt-1">{{ $organization->contact_email }}</div>
    </div>
    <div>
        <div class="text-xs text-slate-400 font-semibold uppercase">Nomor Telepon</div>
        <div class="font-medium text-slate-800 mt-1">{{ $organization->contact_phone }}</div>
    </div>
    <div>
        <div class="text-xs text-slate-400 font-semibold uppercase">Status Verifikasi</div>
        <div class="mt-1 font-semibold {{ $organization->is_verified ? 'text-emerald-700' : 'text-amber-700' }}">
            {{ $organization->is_verified ? 'Terverifikasi Aktif' : 'Menunggu Verifikasi' }}
        </div>
    </div>
</div>

<div class="rounded-xl bg-white border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200">
        <h2 class="font-bold text-slate-900">Riwayat Peminjaman Organisasi</h2>
    </div>
    <div class="divide-y divide-slate-100">
        @forelse ($organization->borrowings as $item)
            <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                <div>
                    <a href="{{ route('borrowings.show', $item) }}" class="font-semibold text-blue-700 hover:underline">{{ $item->event_title }}</a>
                    <div class="text-xs text-slate-500">{{ $item->facility->name }} &bull; {{ $item->start_datetime->format('d M Y H:i') }}</div>
                </div>
                @include('partials.status-badge', ['status' => $item->status])
            </div>
        @empty
            <div class="p-6 text-center text-sm text-slate-500">Belum ada riwayat peminjaman.</div>
        @endforelse
    </div>
</div>
@endsection
