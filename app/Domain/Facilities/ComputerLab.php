<?php

namespace App\Domain\Facilities;

/**
 * Representasi laboratorium komputer kampus beserta spesifikasi perangkat kerja.
 * Pertemuan 3: Property & Method.
 */
class ComputerLab
{
    public string $facilityCode = '';
    public string $name = '';
    public int $capacity = 0;
    public int $pcUnitCount = 40;
    public string $osStack = 'Windows 11 / Ubuntu Dual-Boot';
    public bool $hasProjector = true;
    public bool $hasLocalServer = false;

    /** @var array<int, string> */
    public array $installedSoftware = ['VS Code', 'XAMPP', 'Git', 'Docker'];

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
