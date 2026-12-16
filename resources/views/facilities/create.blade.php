@extends('layouts.app')

@section('title', 'Tambah Fasilitas — SIMPRU Kampus')
@section('header', 'Tambah Ruang Seminar / Lab Baru')

@section('content')
<div class="max-w-3xl rounded-xl bg-white border border-slate-200 p-6 shadow-sm">
    <form method="POST" action="{{ route('facilities.store') }}" class="space-y-5">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Gedung</label>
                <select name="building_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    @foreach ($buildings as $bld)
                        <option value="{{ $bld->id }}" @selected(old('building_id') == $bld->id)>{{ $bld->code }} - {{ $bld->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Tipe Kelas Domain (OOP)</label>
                <select id="facility_type" name="facility_type" required onchange="toggleSpecs()"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="auditorium" @selected(old('facility_type') === 'auditorium')>AuditoriumHall (Buffer 60 mnt)</option>
                    <option value="computer_lab" @selected(old('facility_type') === 'computer_lab')>ComputerLab (Buffer 30 mnt)</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kode Ruang</label>
                <input type="text" name="code" value="{{ old('code') }}" required placeholder="AUD-04 / LAB-04"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Ruang / Lab</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kapasitas</label>
                <input type="number" name="capacity" value="{{ old('capacity', 40) }}" min="1" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Lantai</label>
                <input type="number" name="floor" value="{{ old('floor', 1) }}" min="1" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Biaya / Jam (Rp)</label>
                <input type="number" name="hourly_operational_cost" value="{{ old('hourly_operational_cost', 150000) }}" min="0" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Status</label>
                <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="available" @selected(old('status', 'available') === 'available')>Tersedia</option>
                    <option value="maintenance" @selected(old('status') === 'maintenance')>Maintenance</option>
                </select>
            </div>
        </div>

        <div id="specs-auditorium" class="rounded-lg bg-purple-50 border border-purple-200 p-4 space-y-3">
            <div class="text-xs font-bold uppercase text-purple-800">Spesifikasi Khusus AuditoriumHall</div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Luas Panggung (m²)</label>
                    <input type="number" step="0.5" name="stage_area_sqm" value="{{ old('stage_area_sqm', 35) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Mikrofon</label>
                    <input type="number" name="microphone_count" value="{{ old('microphone_count', 4) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Proyektor</label>
                    <input type="number" name="projector_count" value="{{ old('projector_count', 2) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="has_stage_audio" value="1" @checked(old('has_stage_audio', true))>
                <span>Dilengkapi Sistem Tata Suara Panggung</span>
            </label>
        </div>

        <div id="specs-lab" class="hidden rounded-lg bg-sky-50 border border-sky-200 p-4 space-y-3">
            <div class="text-xs font-bold uppercase text-sky-800">Spesifikasi Khusus ComputerLab</div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Unit PC</label>
                    <input type="number" name="pc_unit_count" value="{{ old('pc_unit_count', 40) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Sistem Operasi</label>
                    <input type="text" name="os_stack" value="{{ old('os_stack', 'Windows 11 / Ubuntu Dual-Boot') }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Software Terpasang (pisahkan dengan koma)</label>
                <input type="text" name="installed_software" value="{{ old('installed_software', 'VS Code, XAMPP, Git, Docker') }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            </div>
            <div class="flex flex-wrap gap-4 text-sm text-slate-700">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="has_projector" value="1" @checked(old('has_projector', true))>
                    <span>Proyektor LCD</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="has_local_server" value="1" @checked(old('has_local_server', false))>
                    <span>Server Lokal Lab</span>
                </label>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi Fasilitas</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description') }}</textarea>
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="requires_tech_approval" value="1" @checked(old('requires_tech_approval', true))>
            <span>Memerlukan persetujuan teknis staf pengelola</span>
        </label>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-3d rounded-xl bg-emerald-600 px-5 py-2 text-sm font-bold text-white hover:bg-emerald-700">Simpan Fasilitas</button>
            <a href="{{ route('facilities.index') }}" class="btn-3d rounded-xl border border-slate-300 bg-white px-5 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
        </div>
    </form>
</div>

<script>
    function toggleSpecs() {
        const type = document.getElementById('facility_type').value;
        document.getElementById('specs-auditorium').classList.toggle('hidden', type !== 'auditorium');
        document.getElementById('specs-lab').classList.toggle('hidden', type !== 'computer_lab');
    }
    toggleSpecs();
</script>
@endsection
