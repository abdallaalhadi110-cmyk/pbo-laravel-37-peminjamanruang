@php
    $badgeClass = match ($status) {
        'approved' => 'dv-badge-approved',
        'pending' => 'dv-badge-pending',
        'rejected' => 'dv-badge-rejected',
        'cancelled' => 'dv-badge-cancelled',
        'completed' => 'dv-badge-completed',
        default => 'dv-badge-cancelled',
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
<span class="dv-badge {{ $badgeClass }}">{{ $label }}</span>
