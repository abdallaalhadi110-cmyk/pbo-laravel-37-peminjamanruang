@extends('layouts.guest')

@section('title', 'Masuk — SIMPRU Kampus')

@section('content')
<div class="bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
    <div class="bg-indigo-600 px-6 py-6 text-white">
        <div class="flex items-center gap-3">
            <div class="h-11 w-11 rounded-xl bg-white/20 flex items-center justify-center font-extrabold text-lg">SK</div>
            <div>
                <h1 class="text-xl font-bold leading-tight">SIMPRU Kampus</h1>
                <p class="text-xs text-indigo-100">Sistem Manajemen Peminjaman Ruang &amp; Fasilitas</p>
            </div>
        </div>
    </div>

    <div class="p-6 space-y-5">
        @if (session('success'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email Kampus</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none"
                    placeholder="nama@kampus.ac.id">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi</label>
                <input id="password" type="password" name="password" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none"
                    placeholder="Masukkan kata sandi">
            </div>

            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600">
                <span>Ingat sesi login saya</span>
            </label>

            <button type="submit"
                class="w-full rounded-lg bg-indigo-600 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 transition shadow-sm">
                Masuk ke Sistem
            </button>
        </form>

        <div class="rounded-xl bg-slate-50 border border-slate-200 p-3.5 text-xs text-slate-600 space-y-2">
            <div class="font-semibold text-slate-700">Akun Demo Cepat (Password: <code class="font-mono bg-slate-200 px-1 rounded">password</code>):</div>
            <div class="flex flex-wrap gap-2">
                <button type="button" onclick="fillDemo('admin@kampus.ac.id')"
                    class="rounded-md bg-amber-100 text-amber-900 px-2.5 py-1 font-medium hover:bg-amber-200">
                    Admin Sarpras
                </button>
                <button type="button" onclick="fillDemo('hmti@kampus.ac.id')"
                    class="rounded-md bg-emerald-100 text-emerald-900 px-2.5 py-1 font-medium hover:bg-emerald-200">
                    User HMTI
                </button>
                <button type="button" onclick="fillDemo('bem@kampus.ac.id')"
                    class="rounded-md bg-sky-100 text-sky-900 px-2.5 py-1 font-medium hover:bg-sky-200">
                    User BEM-U
                </button>
            </div>
        </div>

        <p class="text-center text-xs text-slate-500">
            Belum memiliki akun perwakilan organisasi?
            <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:underline">Daftar di sini</a>
        </p>
    </div>
</div>

<script>
    function fillDemo(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password';
    }
</script>
@endsection
