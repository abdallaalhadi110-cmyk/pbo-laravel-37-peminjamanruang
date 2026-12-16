<?php

namespace App\Domain\Facilities;

/**
 * Representasi objek ruang auditorium / aula seminar kampus.
 * Pertemuan 1-2: Class & Object.
 */
class AuditoriumHall
{
    public string $facilityCode = '';
    public string $name = '';
    public int $capacity = 0;
    public bool $hasStageAudio = true;
    public float $stageAreaSqm = 30.0;
}
