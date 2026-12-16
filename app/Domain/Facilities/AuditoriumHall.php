<?php

namespace App\Domain\Facilities;

use InvalidArgumentException;

/**
 * Child class AuditoriumHall mewarisi CampusFacility (Inheritance).
 * Pertemuan 6: Inheritance.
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
}
