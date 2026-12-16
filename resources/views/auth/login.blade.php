@extends('layouts.guest')

@section('title', 'Masuk — SIMPRU Kampus')

@section('content')
<div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
    <div class="bg-white border-b border-slate-200 px-6 py-5">
        <div class="flex items-center gap-3">
            <div class="h-11 w-11 rounded-xl bg-blue-700 text-white flex items-center justify-center font-extrabold text-lg shadow-xs">SK</div>
            <div>
                <h1 class="text-xl font-bold leading-tight text-blue-950">SIMPRU Kampus</h1>
                <p class="text-xs text-slate-500">Sistem Manajemen Peminjaman Ruang &amp; Fasilitas</p>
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
            <div class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email Kampus</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none"
                    placeholder="nama@kampus.ac.id">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi</label>
                <input id="password" type="password" name="password" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none"
                    placeholder="Masukkan kata sandi">
            </div>

            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600">
                <span>Ingat sesi login saya</span>
            </label>

            <button type="submit"
                class="btn-3d w-full rounded-xl bg-blue-600 py-2.5 text-sm font-bold text-white hover:bg-blue-700">
                Masuk ke Sistem
            </button>
        </form>

        <div class="rounded-xl bg-blue-50/70 border border-blue-100 p-3.5 text-xs text-slate-600 space-y-2">
            <div class="font-semibold text-blue-950">Akun Demo Cepat (Password: <code class="font-mono bg-white border border-blue-200 px-1.5 py-0.5 rounded">password</code>):</div>
            <div class="flex flex-wrap gap-2">
                <button type="button" onclick="fillDemo('admin@kampus.ac.id')"
                    class="btn-3d btn-3d-sm rounded-lg bg-blue-600 text-white px-2.5 py-1 font-semibold hover:bg-blue-700">
                    Admin Sarpras
                </button>
                <button type="button" onclick="fillDemo('hmti@kampus.ac.id')"
                    class="btn-3d btn-3d-sm rounded-lg bg-emerald-600 text-white px-2.5 py-1 font-semibold hover:bg-emerald-700">
                    User HMTI
                </button>
                <button type="button" onclick="fillDemo('bem@kampus.ac.id')"
                    class="btn-3d btn-3d-sm rounded-lg bg-blue-50 border border-blue-200 text-blue-800 px-2.5 py-1 font-semibold hover:bg-blue-100">
                    User BEM-U
                </button>
            </div>
        </div>

        <p class="text-center text-xs text-slate-500">
            Belum memiliki akun perwakilan organisasi?
            <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:underline">Daftar di sini</a>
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
