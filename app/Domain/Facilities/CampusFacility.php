<?php

namespace App\Domain\Facilities;

/**
 * Representasi entitas fasilitas/ruangan kampus secara umum.
 * Pertemuan 1-2: Class & Object.
 */
class CampusFacility
{
    public string $facilityCode = '';
    public string $name = '';
    public int $capacity = 0;
    public int $floor = 1;
    public float $hourlyOperationalCost = 0.0;
    public string $status = 'available';
}
