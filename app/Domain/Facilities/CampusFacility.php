<?php

namespace App\Domain\Facilities;

use App\Domain\Scheduling\TimeSlot;
use InvalidArgumentException;

/**
 * Parent class fasilitas kampus yang diturunkan ke AuditoriumHall dan ComputerLab.
 * Pertemuan 6: Inheritance.
 */
class CampusFacility
{
    private string $facilityCode;
    protected string $name;
    protected string $buildingName;
    private int $capacity;
    protected int $floor;
    private float $hourlyOperationalCost;
    protected string $status;
    protected bool $requiresTechApproval;

    /** @var array<string, mixed> */
    protected array $specifications;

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
        $this->setFacilityCode($facilityCode);
        $this->setName($name);
        $this->setBuildingName($buildingName);
        $this->setCapacity($capacity);
        $this->setFloor($floor);
        $this->setHourlyOperationalCost($hourlyOperationalCost);
        $this->setStatus($status);
        $this->requiresTechApproval = $requiresTechApproval;
        $this->specifications = $specifications;
    }

    public function getFacilityCode(): string
    {
        return $this->facilityCode;
    }

    protected function setFacilityCode(string $facilityCode): void
    {
        $trimmed = strtoupper(trim($facilityCode));
        if ($trimmed === '') {
            throw new InvalidArgumentException('Kode fasilitas tidak boleh kosong.');
        }
        $this->facilityCode = $trimmed;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $trimmed = trim($name);
        if ($trimmed === '') {
            throw new InvalidArgumentException('Nama fasilitas tidak boleh kosong.');
        }
        $this->name = $trimmed;
    }

    public function getBuildingName(): string
    {
        return $this->buildingName;
    }

    public function setBuildingName(string $buildingName): void
    {
        $this->buildingName = trim($buildingName);
    }

    public function getCapacity(): int
    {
        return $this->capacity;
    }

    public function setCapacity(int $capacity): void
    {
        if ($capacity <= 0) {
            throw new InvalidArgumentException('Kapasitas ruangan harus lebih dari 0.');
        }
        $this->capacity = $capacity;
    }

    public function getFloor(): int
    {
        return $this->floor;
    }

    public function setFloor(int $floor): void
    {
        if ($floor < 1) {
            throw new InvalidArgumentException('Lantai gedung minimal bernilai 1.');
        }
        $this->floor = $floor;
    }

    public function getHourlyOperationalCost(): float
    {
        return $this->hourlyOperationalCost;
    }

    public function setHourlyOperationalCost(float $hourlyOperationalCost): void
    {
        if ($hourlyOperationalCost < 0) {
            throw new InvalidArgumentException('Biaya operasional per jam tidak boleh negatif.');
        }
        $this->hourlyOperationalCost = $hourlyOperationalCost;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        if (! in_array($status, ['available', 'maintenance'], true)) {
            throw new InvalidArgumentException("Status fasilitas tidak valid: {$status}");
        }
        $this->status = $status;
    }

    public function requiresTechApproval(): bool
    {
        return $this->requiresTechApproval;
    }

    /**
     * @return array<string, mixed>
     */
    public function getSpecifications(): array
    {
        return $this->specifications;
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    public function canAccommodate(int $participants): bool
    {
        return $participants > 0 && $participants <= $this->capacity;
    }

    public function getCategoryLabel(): string
    {
        return 'Fasilitas Kampus Umum';
    }

    public function calculateSetupBufferMinutes(): int
    {
        return 15;
    }

    public function calculateEstimatedFee(float $durationHours): float
    {
        if ($durationHours <= 0) {
            return 0.0;
        }

        return round($durationHours * $this->hourlyOperationalCost, 2);
    }

    /**
     * Metode polimorfik yang dapat di-override oleh setiap jenis fasilitas.
     */
    public function calculateOperationalFee(TimeSlot $slot): float
    {
        return $this->calculateEstimatedFee($slot->getDurationHours());
    }

    /**
     * Validasi aturan khusus fasilitas (template + polymorphic hook).
     */
    public function validateBorrowingRules(int $participants, TimeSlot $slot): void
    {
        $this->validateBaseConstraints($participants, $slot);
        $this->validateFacilitySpecificRules($participants, $slot);
    }

    protected function validateFacilitySpecificRules(int $participants, TimeSlot $slot): void
    {
        // Perilaku dasar; di-override oleh subclass sesuai karakteristik ruang.
    }

    public function validateBaseConstraints(int $participants, TimeSlot $slot): void
    {
        if (! $this->isAvailable()) {
            throw new InvalidArgumentException("Ruangan {$this->name} sedang dalam masa pemeliharaan.");
        }

        if (! $this->canAccommodate($participants)) {
            throw new InvalidArgumentException(
                "Jumlah peserta ({$participants}) melebihi kapasitas maksimal {$this->name} ({$this->capacity} orang)."
            );
        }

        if ($slot->getDurationMinutes() < 60) {
            throw new InvalidArgumentException('Durasi peminjaman minimal 60 menit.');
        }
    }

    /**
     * @return array<int, string>
     */
    public function getDefaultChecklist(): array
    {
        return [
            'Kebersihan ruangan sebelum dan sesudah acara',
            'Pengecekan kunci akses dan pencahayaan ruangan',
        ];
    }

    public function getFacilitySummary(): string
    {
        return sprintf(
            '[%s] %s (%s - Gedung %s, Lt. %d) - Kapasitas %d orang',
            $this->facilityCode,
            $this->name,
            $this->getCategoryLabel(),
            $this->buildingName !== '' ? $this->buildingName : '-',
            $this->floor,
            $this->capacity
        );
    }
}
