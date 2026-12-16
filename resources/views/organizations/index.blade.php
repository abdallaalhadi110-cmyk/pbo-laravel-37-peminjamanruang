@extends('layouts.app')

@section('title', 'Organisasi Peminjam — SIMPRU Kampus')
@section('header', 'Daftar Organisasi Peminjam')
@section('subheader', 'Himpunan, UKM, BEM, dan unit kemahasiswaan terdaftar')

@section('actions')
    @if (auth()->user()->isAdmin())
        <a href="{{ route('organizations.create') }}"
            class="btn-3d rounded-xl bg-emerald-600 px-4 py-2 text-sm font-bold text-white hover:bg-emerald-700">
            + Tambah Organisasi
        </a>
    @endif
@endsection

@section('content')
<form method="GET" action="{{ route('organizations.index') }}" class="rounded-xl bg-white p-4 border border-blue-100 shadow-xs flex flex-wrap gap-3 items-end">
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
        <button type="submit" class="btn-3d rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Filter</button>
        <a href="{{ route('organizations.index') }}" class="btn-3d rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
    </div>
</form>

<div class="rounded-xl bg-white border border-blue-100 shadow-sm overflow-x-auto">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-blue-50/70 text-xs uppercase text-blue-900">
            <tr>
                <th class="px-5 py-3 text-left">Kode</th>
                <th class="px-5 py-3 text-left">Nama Organisasi</th>
                <th class="px-5 py-3 text-left">Kategori</th>
                <th class="px-5 py-3 text-left">Pembina</th>
                <th class="px-5 py-3 text-center">Peminjaman</th>
                <th class="px-5 py-3 text-center">Verifikasi</th>
                <th class="px-5 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($organizations as $org)
                <tr class="hover:bg-blue-50/30">
                    <td class="px-5 py-3.5 font-mono font-bold text-blue-700">{{ $org->code }}</td>
                    <td class="px-5 py-3.5">
                        <div class="font-semibold text-slate-900">{{ $org->name }}</div>
                        <div class="text-xs text-slate-500">{{ $org->contact_email }} &bull; {{ $org->contact_phone }}</div>
                    </td>
                    <td class="px-5 py-3.5">{{ $org->category }}</td>
                    <td class="px-5 py-3.5 text-slate-600">{{ $org->advisor_name }}</td>
                    <td class="px-5 py-3.5 text-center font-semibold">{{ $org->borrowings_count }}</td>
                    <td class="px-5 py-3.5 text-center">
                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $org->is_verified ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $org->is_verified ? 'Terverifikasi' : 'Belum Verifikasi' }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-2">
                            <a href="{{ route('organizations.show', $org) }}"
                                class="btn-3d btn-3d-sm rounded-lg bg-blue-50 border border-blue-200 px-2.5 py-1 text-xs font-semibold text-blue-700 hover:bg-blue-100">Detail</a>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('organizations.edit', $org) }}"
                                    class="btn-3d btn-3d-sm rounded-lg bg-blue-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-blue-700">Edit</a>
                                <form action="{{ route('organizations.destroy', $org) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Hapus organisasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="btn-3d btn-3d-sm rounded-lg bg-red-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-red-700">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-5 py-8 text-center text-slate-500">Data organisasi belum tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>{{ $organizations->links() }}</div>
@endsection
