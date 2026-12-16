<?php

namespace App\Domain\Facilities;

/**
 * Representasi laboratorium komputer kampus dengan constructor state initialization.
 * Pertemuan 4: Constructor & Destructor.
 */
class ComputerLab
{
    public string $facilityCode;
    public string $name;
    public int $capacity;
    public int $pcUnitCount;
    public string $osStack;
    public bool $hasProjector;
    public bool $hasLocalServer;

    /** @var array<int, string> */
    public array $installedSoftware;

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
        $this->facilityCode = $facilityCode;
        $this->name = $name;
        $this->capacity = $capacity;
        $this->pcUnitCount = $pcUnitCount;
        $this->osStack = $osStack;
        $this->hasProjector = $hasProjector;
        $this->hasLocalServer = $hasLocalServer;
        $this->installedSoftware = $installedSoftware;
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
