<?php

namespace App\Domain\Facilities;

use InvalidArgumentException;

/**
 * Representasi laboratorium komputer kampus dengan enkapsulasi data perangkat.
 * Pertemuan 5: Encapsulation.
 */
class ComputerLab
{
    private string $facilityCode;
    private string $name;
    private int $capacity;
    private int $pcUnitCount;
    private string $osStack;
    private bool $hasProjector;
    private bool $hasLocalServer;

    /** @var array<int, string> */
    private array $installedSoftware;

    /**
     * @param  array<int, string>  $installedSoftware
     */
    public function __construct(
        string $facilityCode,
        string $name,
        int $capacity,
        int $pcUnitCount = 40,
        string $osStack = 'Windows 11 / Ubuntu Dual-Boot',
        bool $hasProjector = true,
        bool $hasLocalServer = false,
        array $installedSoftware = ['VS Code', 'XAMPP', 'Git', 'Docker']
    ) {
        if ($capacity <= 0) {
            throw new InvalidArgumentException('Kapasitas laboratorium harus lebih dari 0.');
        }

        $this->facilityCode = strtoupper(trim($facilityCode));
        $this->name = trim($name);
        $this->capacity = $capacity;
        $this->setPcUnitCount($pcUnitCount);
        $this->osStack = trim($osStack) !== '' ? trim($osStack) : 'Windows 11';
        $this->hasProjector = $hasProjector;
        $this->hasLocalServer = $hasLocalServer;
        $this->installedSoftware = $installedSoftware;
    }

    public function getFacilityCode(): string
    {
        return $this->facilityCode;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getCapacity(): int
    {
        return $this->capacity;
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

    /**
     * @return array<int, string>
     */
    public function getLabChecklist(): array
    {
        return [
            "Kesiapan {$this->pcUnitCount} Unit PC ({$this->osStack})",
            'Koneksi Jaringan LAN & Switch Utama',
            $this->hasProjector ? 'Proyektor LCD & Kabel HDMI/Type-C' : 'Monitor Instruktur',
            'Reset Akun Praktikum & Software: ' . $this->getSoftwareSummary(),
        ];
    }
}
