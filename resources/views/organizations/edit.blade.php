@extends('layouts.app')

@section('title', 'Edit Organisasi — SIMPRU Kampus')
@section('header', 'Edit Organisasi: ' . $organization->name)

@section('content')
<div class="max-w-2xl rounded-xl bg-white border border-slate-200 p-6 shadow-sm">
    <form method="POST" action="{{ route('organizations.update', $organization) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kode Singkatan</label>
                <input type="text" name="code" value="{{ old('code', $organization->code) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kategori</label>
                <select name="category" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    @foreach (['BEM', 'Himpunan', 'UKM', 'Fakultas'] as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $organization->category) === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Organisasi</label>
            <input type="text" name="name" value="{{ old('name', $organization->name) }}" required
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Dosen Pembina</label>
            <input type="text" name="advisor_name" value="{{ old('advisor_name', $organization->advisor_name) }}" required
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Email Kontak</label>
                <input type="email" name="contact_email" value="{{ old('contact_email', $organization->contact_email) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor HP Kontak</label>
                <input type="text" name="contact_phone" value="{{ old('contact_phone', $organization->contact_phone) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_verified" value="1" @checked(old('is_verified', $organization->is_verified)) class="rounded border-slate-300 text-indigo-600">
            <span>Terverifikasi resmi kampus</span>
        </label>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-3d rounded-xl bg-blue-600 px-5 py-2 text-sm font-bold text-white hover:bg-blue-700">Perbarui</button>
            <a href="{{ route('organizations.index') }}" class="btn-3d rounded-xl border border-slate-300 bg-white px-5 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
        </div>
    </form>
</div>
@endsection
