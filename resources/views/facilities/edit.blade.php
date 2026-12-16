@extends('layouts.app')

@section('title', 'Edit Fasilitas — SIMPRU Kampus')
@section('header', 'Edit Fasilitas: ' . $facility->name)

@section('content')
@php($specs = $facility->specifications ?? [])
<div class="max-w-3xl rounded-xl bg-white border border-slate-200 p-6 shadow-sm">
    <form method="POST" action="{{ route('facilities.update', $facility) }}" class="space-y-5">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Gedung</label>
                <select name="building_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    @foreach ($buildings as $bld)
                        <option value="{{ $bld->id }}" @selected(old('building_id', $facility->building_id) == $bld->id)>{{ $bld->code }} - {{ $bld->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Tipe Kelas Domain (OOP)</label>
                <select id="facility_type" name="facility_type" required onchange="toggleSpecs()"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="auditorium" @selected(old('facility_type', $facility->facility_type) === 'auditorium')>AuditoriumHall (Buffer 60 mnt)</option>
                    <option value="computer_lab" @selected(old('facility_type', $facility->facility_type) === 'computer_lab')>ComputerLab (Buffer 30 mnt)</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kode Ruang</label>
                <input type="text" name="code" value="{{ old('code', $facility->code) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Ruang / Lab</label>
                <input type="text" name="name" value="{{ old('name', $facility->name) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kapasitas</label>
                <input type="number" name="capacity" value="{{ old('capacity', $facility->capacity) }}" min="1" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Lantai</label>
                <input type="number" name="floor" value="{{ old('floor', $facility->floor) }}" min="1" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Biaya / Jam (Rp)</label>
                <input type="number" name="hourly_operational_cost" value="{{ old('hourly_operational_cost', $facility->hourly_operational_cost) }}" min="0" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Status</label>
                <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="available" @selected(old('status', $facility->status) === 'available')>Tersedia</option>
                    <option value="maintenance" @selected(old('status', $facility->status) === 'maintenance')>Maintenance</option>
                </select>
            </div>
        </div>

        <div id="specs-auditorium" class="rounded-lg bg-purple-50 border border-purple-200 p-4 space-y-3">
            <div class="text-xs font-bold uppercase text-purple-800">Spesifikasi Khusus AuditoriumHall</div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Luas Panggung (m²)</label>
                    <input type="number" step="0.5" name="stage_area_sqm" value="{{ old('stage_area_sqm', $specs['stage_area_sqm'] ?? 30) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Mikrofon</label>
                    <input type="number" name="microphone_count" value="{{ old('microphone_count', $specs['microphone_count'] ?? 4) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Proyektor</label>
                    <input type="number" name="projector_count" value="{{ old('projector_count', $specs['projector_count'] ?? 2) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="has_stage_audio" value="1" @checked(old('has_stage_audio', $specs['has_stage_audio'] ?? true))>
                <span>Dilengkapi Sistem Tata Suara Panggung</span>
            </label>
        </div>

        <div id="specs-lab" class="hidden rounded-lg bg-sky-50 border border-sky-200 p-4 space-y-3">
            <div class="text-xs font-bold uppercase text-sky-800">Spesifikasi Khusus ComputerLab</div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Unit PC</label>
                    <input type="number" name="pc_unit_count" value="{{ old('pc_unit_count', $specs['pc_unit_count'] ?? $facility->capacity) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Sistem Operasi</label>
                    <input type="text" name="os_stack" value="{{ old('os_stack', $specs['os_stack'] ?? 'Windows 11 / Ubuntu') }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Software Terpasang</label>
                <input type="text" name="installed_software"
                    value="{{ old('installed_software', is_array($specs['installed_software'] ?? null) ? implode(', ', $specs['installed_software']) : 'VS Code, XAMPP, Git') }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            </div>
            <div class="flex flex-wrap gap-4 text-sm text-slate-700">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="has_projector" value="1" @checked(old('has_projector', $specs['has_projector'] ?? true))>
                    <span>Proyektor LCD</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="has_local_server" value="1" @checked(old('has_local_server', $specs['has_local_server'] ?? false))>
                    <span>Server Lokal Lab</span>
                </label>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi Fasilitas</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $facility->description) }}</textarea>
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="requires_tech_approval" value="1" @checked(old('requires_tech_approval', $facility->requires_tech_approval))>
            <span>Memerlukan persetujuan teknis staf pengelola</span>
        </label>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-3d rounded-xl bg-blue-600 px-5 py-2 text-sm font-bold text-white hover:bg-blue-700">Perbarui</button>
            <a href="{{ route('facilities.index') }}" class="btn-3d rounded-xl border border-slate-300 bg-white px-5 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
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
