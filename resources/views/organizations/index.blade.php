@extends('layouts.app')

@section('title', 'Organisasi Peminjam — SIMPRU Kampus')
@section('header', 'Daftar Organisasi Peminjam')
@section('subheader', 'Himpunan, UKM, BEM, dan unit kemahasiswaan terdaftar')

@section('actions')
    @if (auth()->user()->isAdmin())
        <a href="{{ route('organizations.create') }}" class="btn-save-dv">
            + Tambah Organisasi
        </a>
    @endif
@endsection

@section('content')
<form method="GET" action="{{ route('organizations.index') }}" class="dv-card flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-[200px]">
        <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Organisasi</label>
        <input type="text" name="search" value="{{ $search }}" placeholder="Kode, nama organisasi, atau pembina..."
            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500">
    </div>
    <div class="w-44">
        <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori</label>
        <select name="category" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Semua Kategori</option>
            @foreach (['BEM', 'Himpunan', 'UKM', 'Fakultas'] as $cat)
                <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex gap-2">
        <button type="submit" class="btn-primary-dv">Filter</button>
        <a href="{{ route('organizations.index') }}" class="btn-outline-dv">Reset</a>
    </div>
</form>

<div class="dv-card p-0 overflow-x-auto">
    <table class="dv-table">
        <thead>
            <tr>
                <th class="text-left">Kode</th>
                <th class="text-left">Nama Organisasi</th>
                <th class="text-left">Kategori</th>
                <th class="text-left">Pembina</th>
                <th class="text-center">Peminjaman</th>
                <th class="text-center">Verifikasi</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($organizations as $org)
                <tr>
                    <td class="font-mono font-bold text-blue-700">{{ $org->code }}</td>
                    <td>
                        <div class="font-semibold text-slate-900">{{ $org->name }}</div>
                        <div class="text-xs text-slate-500">{{ $org->contact_email }} &bull; {{ $org->contact_phone }}</div>
                    </td>
                    <td>{{ $org->category }}</td>
                    <td class="text-slate-600">{{ $org->advisor_name }}</td>
                    <td class="text-center font-semibold">{{ $org->borrowings_count }}</td>
                    <td class="text-center">
                        <span class="dv-badge {{ $org->is_verified ? 'dv-badge-active' : 'dv-badge-pending' }}">
                            {{ $org->is_verified ? 'Terverifikasi' : 'Belum Verifikasi' }}
                        </span>
                    </td>
                    <td class="text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-2">
                            <a href="{{ route('organizations.show', $org) }}" class="btn-outline-dv btn-sm-dv">Detail</a>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('organizations.edit', $org) }}" class="btn-primary-dv btn-sm-dv">Edit</a>
                                <form action="{{ route('organizations.destroy', $org) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Hapus organisasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger-dv btn-sm-dv">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-8 text-center text-slate-500">Data organisasi belum tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>{{ $organizations->links() }}</div>
@endsection
