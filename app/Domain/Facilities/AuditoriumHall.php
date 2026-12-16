<?php

namespace App\Domain\Facilities;

/**
 * Representasi auditorium / aula seminar kampus dengan constructor state initialization.
 * Pertemuan 4: Constructor & Destructor.
 */
class AuditoriumHall
{
    public string $facilityCode;
    public string $name;
    public int $capacity;
    public bool $hasStageAudio;
    public float $stageAreaSqm;
    public int $microphoneCount;
    public int $projectorCount;

    public function __construct(
        string $facilityCode,
        string $name,
        int $capacity,
        bool $hasStageAudio = true,
        float $stageAreaSqm = 30.0,
        int $microphoneCount = 4,
        int $projectorCount = 2
    ) {
        $this->facilityCode = $facilityCode;
        $this->name = $name;
        $this->capacity = $capacity;
        $this->hasStageAudio = $hasStageAudio;
        $this->stageAreaSqm = $stageAreaSqm;
        $this->microphoneCount = $microphoneCount;
        $this->projectorCount = $projectorCount;
    }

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
