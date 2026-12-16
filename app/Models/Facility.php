<?php

namespace App\Models;

use App\Domain\Facilities\CampusFacility;
use App\Domain\Facilities\FacilityFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Facility extends Model
{
    protected $fillable = [
        'building_id',
        'code',
        'name',
        'facility_type',
        'capacity',
        'floor',
        'specifications',
        'hourly_operational_cost',
        'requires_tech_approval',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'floor' => 'integer',
            'specifications' => 'array',
            'hourly_operational_cost' => 'float',
            'requires_tech_approval' => 'boolean',
        ];
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    /**
     * Jembatan Eloquent Model -> Domain Object (Pertemuan 12: Relasi Objek & Database).
     */
    public function toDomainObject(): CampusFacility
    {
        return FacilityFactory::fromModel($this);
    }
}
