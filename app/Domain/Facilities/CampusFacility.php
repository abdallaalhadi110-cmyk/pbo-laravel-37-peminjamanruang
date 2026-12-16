<?php

namespace App\Domain\Facilities;

/**
 * Representasi entitas fasilitas/ruangan kampus dengan inisialisasi via __construct.
 * Pertemuan 4: Constructor & Destructor.
 */
class CampusFacility
{
    public string $facilityCode;
    public string $name;
    public string $buildingName;
    public int $capacity;
    public int $floor;
    public float $hourlyOperationalCost;
    public string $status;
    public bool $requiresTechApproval;

    /** @var array<string, mixed> */
    public array $specifications;

    /**
     * @param  array<string, mixed>  $specifications
     */
    public function __construct(
        string $facilityCode,
        string $name,
        string $buildingName,
        int $capacity,
        int $floor = 1,
        float $hourlyOperationalCost = 0.0,
        string $status = 'available',
        bool $requiresTechApproval = false,
        array $specifications = []
    ) {
        $this->facilityCode = $facilityCode;
        $this->name = $name;
        $this->buildingName = $buildingName;
        $this->capacity = $capacity;
        $this->floor = $floor;
        $this->hourlyOperationalCost = $hourlyOperationalCost;
        $this->status = $status;
        $this->requiresTechApproval = $requiresTechApproval;
        $this->specifications = $specifications;
    }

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
