<?php

namespace App\Domain\Facilities;

/**
 * Representasi entitas fasilitas/ruangan kampus dengan property & method proses bisnis.
 * Pertemuan 3: Property & Method.
 */
class CampusFacility
{
    public string $facilityCode = '';
    public string $name = '';
    public string $buildingName = '';
    public int $capacity = 0;
    public int $floor = 1;
    public float $hourlyOperationalCost = 0.0;
    public string $status = 'available';
    public bool $requiresTechApproval = false;

    /** @var array<string, mixed> */
    public array $specifications = [];

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    public function canAccommodate(int $participants): bool
    {
        return $participants > 0 && $participants <= $this->capacity;
    }

    public function calculateEstimatedFee(float $durationHours): float
    {
        if ($durationHours <= 0) {
            return 0.0;
        }

        return round($durationHours * $this->hourlyOperationalCost, 2);
    }

    public function getFacilitySummary(): string
    {
        return sprintf(
            '[%s] %s (Gedung %s, Lt. %d) - Kapasitas %d orang',
            $this->facilityCode,
            $this->name,
            $this->buildingName !== '' ? $this->buildingName : '-',
            $this->floor,
            $this->capacity
        );
    }
}
