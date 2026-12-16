<?php

namespace App\Domain\Facilities;

/**
 * Representasi objek laboratorium komputer kampus.
 * Pertemuan 1-2: Class & Object.
 */
class ComputerLab
{
    public string $facilityCode = '';
    public string $name = '';
    public int $capacity = 0;
    public int $pcUnitCount = 40;
    public string $osStack = 'Windows 11 / Ubuntu Dual-Boot';
}
