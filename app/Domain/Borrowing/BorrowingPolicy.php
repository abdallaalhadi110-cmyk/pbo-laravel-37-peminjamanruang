<?php

namespace App\Domain\Borrowing;

use App\Domain\Scheduling\TimeSlot;
use App\Traits\AuditableActivity;
use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Kebijakan operasional peminjaman ruang kampus dengan static helper & trait.
 * Pertemuan 10: Static, Final, & Trait.
 */
class BorrowingPolicy
{
    use AuditableActivity;

    public const MAX_ACTIVE_PENDING_PER_ORG = 5;

    private int $minAdvanceHours;
    private int $maxAdvanceDays;
    private int $campusOpenHour;
    private int $campusCloseHour;
    private int $minDurationMinutes;

    public function __construct(
        int $minAdvanceHours = 12,
        int $maxAdvanceDays = 60,
        int $campusOpenHour = 7,
        int $campusCloseHour = 21,
        int $minDurationMinutes = 60
    ) {
        if ($minAdvanceHours < 0 || $maxAdvanceDays < 1 || $campusCloseHour <= $campusOpenHour) {
            throw new InvalidArgumentException('Konfigurasi jam operasional atau batas hari kebijakan tidak valid.');
        }

        $this->minAdvanceHours = $minAdvanceHours;
        $this->maxAdvanceDays = $maxAdvanceDays;
        $this->campusOpenHour = $campusOpenHour;
        $this->campusCloseHour = $campusCloseHour;
        $this->minDurationMinutes = max(30, $minDurationMinutes);
    }

    public function getMinAdvanceHours(): int
    {
        return $this->minAdvanceHours;
    }

    public function getMaxAdvanceDays(): int
    {
        return $this->maxAdvanceDays;
    }

    public function getCampusOpenHour(): int
    {
        return $this->campusOpenHour;
    }

    public function getCampusCloseHour(): int
    {
        return $this->campusCloseHour;
    }

    public function getMinDurationMinutes(): int
    {
        return $this->minDurationMinutes;
    }

    public function isWithinOperatingHours(TimeSlot $slot): bool
    {
        $start = $slot->getStart();
        $end = $slot->getEnd();

        if ($start->format('Y-m-d') !== $end->format('Y-m-d')) {
            return false;
        }

        $openTime = $start->setTime($this->campusOpenHour, 0);
        $closeTime = $start->setTime($this->campusCloseHour, 0);

        return $start >= $openTime && $end <= $closeTime;
    }

    public function meetsAdvanceWindow(TimeSlot $slot, ?DateTimeImmutable $now = null): bool
    {
        $now ??= new DateTimeImmutable('now');
        $earliest = $now->modify("+{$this->minAdvanceHours} hours");
        $latest = $now->modify("+{$this->maxAdvanceDays} days");

        return $slot->getStart() >= $earliest && $slot->getStart() <= $latest;
    }

    public function validateDuration(TimeSlot $slot): bool
    {
        return $slot->getDurationMinutes() >= $this->minDurationMinutes;
    }

    public static function defaultCampusPolicy(): self
    {
        return new self();
    }

    public static function generateBookingCode(int $sequence): string
    {
        return self::generateScopedCode('PMJ', $sequence);
    }
}
