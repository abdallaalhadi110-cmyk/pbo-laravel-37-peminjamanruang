<?php

namespace App\Domain\Facilities;

use App\Domain\Scheduling\TimeSlot;
use App\Exceptions\InvalidBorrowingRuleException;
use InvalidArgumentException;

/**
 * Child class AuditoriumHall dengan method overriding (Polymorphism).
 * Pertemuan 7: Polymorphism.
 */
class AuditoriumHall extends CampusFacility
{
    private bool $hasStageAudio;
    private float $stageAreaSqm;
    private int $microphoneCount;
    private int $projectorCount;

    /**
     * @param  array<string, mixed>  $specifications
     */
    public function __construct(
        string $facilityCode,
        string $name,
        string $buildingName,
        int $capacity,
        int $floor = 1,
        float $hourlyOperationalCost = 250000.0,
        string $status = 'available',
        bool $requiresTechApproval = true,
        array $specifications = [],
        bool $hasStageAudio = true,
        float $stageAreaSqm = 30.0,
        int $microphoneCount = 4,
        int $projectorCount = 2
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

        $this->hasStageAudio = $hasStageAudio;
        $this->setStageAreaSqm($stageAreaSqm);
        $this->setMicrophoneCount($microphoneCount);
        $this->setProjectorCount($projectorCount);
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
        return (int) ceil($this->getCapacity() * 0.20);
    }

    public function getFacilityTypeKey(): string
    {
        return 'auditorium';
    }

    public function getCategoryLabel(): string
    {
        return 'Auditorium / Ruang Seminar';
    }

    public function calculateSetupBufferMinutes(): int
    {
        return 60;
    }

    public function calculateOperationalFee(TimeSlot $slot): float
    {
        $baseFee = parent::calculateOperationalFee($slot);
        $stageAudioFee = $this->hasStageAudio ? 100000.0 : 0.0;

        return round($baseFee + $stageAudioFee, 2);
    }

    protected function validateFacilitySpecificRules(int $participants, TimeSlot $slot): void
    {
        $minParticipants = $this->getMinimumRecommendedParticipants();
        if ($participants < $minParticipants) {
            throw new InvalidBorrowingRuleException(
                "Auditorium {$this->name} memerlukan minimal {$minParticipants} peserta (20% kapasitas) agar efisien."
            );
        }
    }

    /**
     * @return array<int, string>
     */
    public function getDefaultChecklist(): array
    {
        return [
            "Sistem Audio Panggung ({$this->microphoneCount} mikrofon nirkabel)",
            "Proyektor Utama ({$this->projectorCount} unit) & Layar Lebar",
            sprintf('Area Panggung %.1f m2 dalam kondisi bersih dan bebas hambatan', $this->stageAreaSqm),
            'Buffer persiapan 60 menit sebelum & sesudah acara',
        ];
    }
}
