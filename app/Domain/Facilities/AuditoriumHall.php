<?php

namespace App\Domain\Facilities;

/**
 * Representasi auditorium / aula seminar dengan property dan method khusus acara besar.
 * Pertemuan 3: Property & Method.
 */
class AuditoriumHall
{
    public string $facilityCode = '';
    public string $name = '';
    public int $capacity = 0;
    public bool $hasStageAudio = true;
    public float $stageAreaSqm = 30.0;
    public int $microphoneCount = 4;
    public int $projectorCount = 2;

    public function hasStageSupport(): bool
    {
        return $this->hasStageAudio && $this->stageAreaSqm > 0;
    }

    public function getMinimumRecommendedParticipants(): int
    {
        return (int) ceil($this->capacity * 0.25);
    }

    /**
     * @return array<int, string>
     */
    public function getAuditoriumChecklist(): array
    {
        return [
            "Sistem Audio Panggung ({$this->microphoneCount} mikrofon nirkabel)",
            "Proyektor Utama ({$this->projectorCount} unit) & Layar Lebar",
            'Meja Registrasi & Kursi Tamu VIP',
            'Pengecekan AC Sentral & Pencahayaan Panggung',
        ];
    }
}
