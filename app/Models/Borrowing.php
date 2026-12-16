<?php

namespace App\Models;

use App\Domain\Scheduling\TimeSlot;
use App\Traits\HasIndonesianDates;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Borrowing extends Model
{
    use HasIndonesianDates;

    protected $fillable = [
        'booking_code',
        'user_id',
        'organization_id',
        'facility_id',
        'event_title',
        'event_description',
        'participant_count',
        'start_datetime',
        'end_datetime',
        'status',
        'estimated_fee',
        'buffer_minutes',
        'reviewed_by',
        'reviewed_at',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'participant_count' => 'integer',
            'start_datetime' => 'datetime',
            'end_datetime' => 'datetime',
            'estimated_fee' => 'float',
            'buffer_minutes' => 'integer',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function permitLetter(): HasOne
    {
        return $this->hasOne(PermitLetter::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(BorrowingLog::class)->latest();
    }

    public function toTimeSlot(): TimeSlot
    {
        return new TimeSlot(
            $this->start_datetime->toDateTimeImmutable(),
            $this->end_datetime->toDateTimeImmutable()
        );
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Persetujuan',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'cancelled' => 'Dibatalkan',
            'completed' => 'Selesai',
            default => ucfirst($this->status),
        };
    }
}
