@extends('layouts.guest')

@section('title', 'Daftar Akun — SIMPRU Kampus')

@section('content')
<div class="bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
    <div class="bg-indigo-600 px-6 py-5 text-white">
        <h1 class="text-lg font-bold">Registrasi Perwakilan Organisasi</h1>
        <p class="text-xs text-indigo-100 mt-0.5">Daftar untuk mengajukan peminjaman ruang &amp; laboratorium kampus</p>
    </div>

    <div class="p-6 space-y-4">
        @if ($errors->any())
            <div class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 space-y-1">
                @foreach ($errors->all() as $err)
                    <div>• {{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email Kampus</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor WhatsApp / HP</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 outline-none"
                    placeholder="0812-xxxx-xxxx">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Organisasi Peminjam</label>
                <select name="organization_id" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 outline-none bg-white">
                    <option value="">-- Pilih Organisasi --</option>
                    @foreach ($organizations as $org)
                        <option value="{{ $org->id }}" @selected(old('organization_id') == $org->id)>
                            [{{ $org->code }}] {{ $org->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
                    <input type="password" name="password" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Ulangi Sandi</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 outline-none">
                </div>
            </div>

            <button type="submit"
                class="w-full rounded-lg bg-indigo-600 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 transition">
                Daftar Akun
            </button>
        </form>

        <p class="text-center text-xs text-slate-500">
            Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:underline">Masuk</a>
        </p>
    </div>
</div>
@endsection
