<?php

namespace App\Domain\Facilities;

use InvalidArgumentException;

/**
 * Representasi auditorium kampus dengan atribut terenkapsulasi.
 * Pertemuan 5: Encapsulation.
 */
class AuditoriumHall
{
    private string $facilityCode;
    private string $name;
    private int $capacity;
    private bool $hasStageAudio;
    private float $stageAreaSqm;
    private int $microphoneCount;
    private int $projectorCount;

    public function __construct(
        string $facilityCode,
        string $name,
        int $capacity,
        bool $hasStageAudio = true,
        float $stageAreaSqm = 30.0,
        int $microphoneCount = 4,
        int $projectorCount = 2
    ) {
        if ($capacity <= 0) {
            throw new InvalidArgumentException('Kapasitas auditorium harus lebih dari 0.');
        }

        $this->facilityCode = strtoupper(trim($facilityCode));
        $this->name = trim($name);
        $this->capacity = $capacity;
        $this->hasStageAudio = $hasStageAudio;
        $this->setStageAreaSqm($stageAreaSqm);
        $this->setMicrophoneCount($microphoneCount);
        $this->setProjectorCount($projectorCount);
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

    public function hasStageAudio(): bool
    {
        return $this->hasStageAudio;
    }

    public function getStageAreaSqm(): float
    {
        return $this->stageAreaSqm;
    }

    public function setStageAreaSqm(float $stageAreaSqm): void
    {
        if ($stageAreaSqm < 0) {
            throw new InvalidArgumentException('Luas panggung tidak boleh negatif.');
        }
        $this->stageAreaSqm = $stageAreaSqm;
    }

    public function getMicrophoneCount(): int
    {
        return $this->microphoneCount;
    }

    public function setMicrophoneCount(int $microphoneCount): void
    {
        if ($microphoneCount < 0) {
            throw new InvalidArgumentException('Jumlah mikrofon tidak boleh negatif.');
        }
        $this->microphoneCount = $microphoneCount;
    }

    public function getProjectorCount(): int
    {
        return $this->projectorCount;
    }

    public function setProjectorCount(int $projectorCount): void
    {
        if ($projectorCount < 0) {
            throw new InvalidArgumentException('Jumlah proyektor tidak boleh negatif.');
        }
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
