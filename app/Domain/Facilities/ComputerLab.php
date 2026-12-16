<?php

namespace App\Domain\Facilities;

use App\Domain\Scheduling\TimeSlot;
use App\Exceptions\FacilityCapacityExceededException;
use App\Exceptions\InvalidBorrowingRuleException;
use InvalidArgumentException;

/**
 * Child class ComputerLab dengan method overriding (Polymorphism).
 * Pertemuan 7: Polymorphism.
 */
class ComputerLab extends CampusFacility
{
    private int $pcUnitCount;
    private string $osStack;
    private bool $hasProjector;
    private bool $hasLocalServer;

    /** @var array<int, string> */
    private array $installedSoftware;

    /**
     * @param  array<string, mixed>  $specifications
     * @param  array<int, string>  $installedSoftware
     */
    public function __construct(
        string $facilityCode,
        string $name,
        string $buildingName,
        int $capacity,
        int $floor = 2,
        float $hourlyOperationalCost = 150000.0,
        string $status = 'available',
        bool $requiresTechApproval = true,
        array $specifications = [],
        int $pcUnitCount = 40,
        string $osStack = 'Windows 11 / Ubuntu Dual-Boot',
        bool $hasProjector = true,
        bool $hasLocalServer = false,
        array $installedSoftware = ['VS Code', 'XAMPP', 'Git', 'Docker']
    ) {
        parent::__construct(
            $facilityCode,
            $name,
            $buildingName,
            $capacity,
            $floor,
            $hourlyOperationalCost,
            $status,
            $requiresTechApproval,
            $specifications
        );

        $this->setPcUnitCount($pcUnitCount);
        $this->osStack = trim($osStack) !== '' ? trim($osStack) : 'Windows 11';
        $this->hasProjector = $hasProjector;
        $this->hasLocalServer = $hasLocalServer;
        $this->installedSoftware = $installedSoftware;
    }

    public function getPcUnitCount(): int
    {
        return $this->pcUnitCount;
    }

    public function setPcUnitCount(int $pcUnitCount): void
    {
        if ($pcUnitCount <= 0) {
            throw new InvalidArgumentException('Jumlah unit PC di laboratorium minimal 1.');
        }
        $this->pcUnitCount = $pcUnitCount;
    }

    public function getOsStack(): string
    {
        return $this->osStack;
    }

    public function hasProjector(): bool
    {
        return $this->hasProjector;
    }

    public function hasLocalServer(): bool
    {
        return $this->hasLocalServer;
    }

    /**
     * @return array<int, string>
     */
    public function getInstalledSoftware(): array
    {
        return $this->installedSoftware;
    }

    public function hasSufficientWorkstations(int $participants): bool
    {
        return $participants > 0 && $participants <= $this->pcUnitCount;
    }

    public function getSoftwareSummary(): string
    {
        return implode(', ', $this->installedSoftware);
    }

    public function getFacilityTypeKey(): string
    {
        return 'computer_lab';
    }

    public function getCategoryLabel(): string
    {
        return 'Laboratorium Komputer';
    }

    public function calculateSetupBufferMinutes(): int
    {
        return 30;
    }

    public function calculateOperationalFee(TimeSlot $slot): float
    {
        $baseFee = parent::calculateOperationalFee($slot);
        $serverSurcharge = $this->hasLocalServer ? 50000.0 : 0.0;

        return round($baseFee + $serverSurcharge, 2);
    }

    protected function validateFacilitySpecificRules(int $participants, TimeSlot $slot): void
    {
        if (! $this->hasSufficientWorkstations($participants)) {
            throw new FacilityCapacityExceededException(
                $this->name,
                $participants,
                $this->pcUnitCount,
                'unit PC'
            );
        }

        if ($slot->getDurationMinutes() > 240) {
            throw new InvalidBorrowingRuleException(
                'Peminjaman Laboratorium Komputer dibatasi maksimal 4 jam (240 menit) per sesi.'
            );
        }
    }

    /**
     * @return array<int, string>
     */
    public function getDefaultChecklist(): array
    {
        return [
            "Kesiapan {$this->pcUnitCount} Unit PC ({$this->osStack})",
            'Koneksi Jaringan LAN & Switch Utama aktif',
            $this->hasProjector ? 'Proyektor LCD & Kabel HDMI/Type-C tersedia' : 'Monitor Instruktur aktif',
            'Software terpasang: ' . $this->getSoftwareSummary(),
            'Buffer reset sistem 30 menit sebelum & sesudah sesi',
        ];
    }
}
