<?php

namespace App\Models;

use App\Traits\HasIndonesianDates;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermitLetter extends Model
{
    use HasIndonesianDates;

    protected $fillable = [
        'borrowing_id',
        'permit_number',
        'issued_by',
        'issued_at',
        'verification_token',
        'special_notes',
        'equipment_checklist',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
            'equipment_checklist' => 'array',
        ];
    }

    public function borrowing(): BelongsTo
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }
}
