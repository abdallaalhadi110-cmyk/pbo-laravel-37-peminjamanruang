@extends('layouts.guest')

@section('title', 'Masuk — SIMPRU Kampus')

@section('content')
<div class="dv-card p-0 overflow-hidden">
    <div class="bg-white border-b border-slate-200 px-6 py-5">
        <div class="flex items-center gap-3">
            <div class="dv-brand-mark">SK</div>
            <h1 class="text-xl font-extrabold leading-tight text-slate-900">SIMPRU Kampus</h1>
        </div>
    </div>

    <div class="p-6 space-y-4">
        @if (session('success'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-sm text-emerald-900 font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-3.5 py-2.5 text-sm text-red-900 font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-800 mb-1.5">Email Kampus</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 focus:border-blue-500 outline-none"
                    placeholder="nama@kampus.ac.id">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-800 mb-1.5">Kata Sandi</label>
                <input id="password" type="password" name="password" required
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 focus:border-blue-500 outline-none"
                    placeholder="Masukkan kata sandi">
            </div>

            <label class="flex items-center gap-2.5 text-sm text-slate-700 font-medium">
                <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-blue-600">
                <span>Ingat sesi login saya</span>
            </label>

            <button type="submit" class="btn-primary-dv w-full py-2.5">
                Masuk ke Sistem
            </button>
        </form>

        <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-sm text-slate-700 space-y-2.5">
            <div class="font-semibold text-slate-900">Akun Demo Cepat (Password: <code class="font-mono bg-white border border-slate-300 px-2 py-0.5 rounded font-bold">password</code>)</div>
            <div class="flex flex-wrap gap-2">
                <button type="button" onclick="fillDemo('admin@kampus.ac.id')" class="btn-primary-dv btn-sm-dv">
                    Admin Sarpras
                </button>
                <button type="button" onclick="fillDemo('hmti@kampus.ac.id')" class="btn-save-dv btn-sm-dv">
                    User HMTI
                </button>
                <button type="button" onclick="fillDemo('bem@kampus.ac.id')" class="btn-outline-dv btn-sm-dv">
                    User BEM-U
                </button>
            </div>
        </div>

        <p class="text-center text-sm text-slate-700">
            Belum memiliki akun?
            <a href="{{ route('register') }}" class="font-bold text-blue-700 hover:underline">Daftar di sini</a>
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
