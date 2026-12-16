@php
    $badgeClass = match ($status) {
        'approved' => 'bg-emerald-100 text-emerald-800',
        'pending' => 'bg-amber-100 text-amber-800',
        'rejected' => 'bg-rose-100 text-rose-800',
        'cancelled' => 'bg-slate-200 text-slate-700',
        'completed' => 'bg-indigo-100 text-indigo-800',
        default => 'bg-slate-100 text-slate-700',
    };

    $label = match ($status) {
        'approved' => 'Disetujui',
        'pending' => 'Menunggu',
        'rejected' => 'Ditolak',
        'cancelled' => 'Dibatalkan',
        'completed' => 'Selesai',
        default => ucfirst($status),
    };
@endphp
<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badgeClass }}">
    {{ $label }}
</span>
