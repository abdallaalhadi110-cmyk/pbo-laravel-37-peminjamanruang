<?php

namespace App\Domain\Borrowing;

use App\Domain\Scheduling\TimeSlot;
use DateTimeImmutable;

/**
 * Kebijakan operasional peminjaman ruang kampus dengan parameter terinisialisasi di __construct.
 * Pertemuan 4: Constructor & Destructor.
 */
class BorrowingPolicy
{
    public int $minAdvanceHours;
    public int $maxAdvanceDays;
    public int $campusOpenHour;
    public int $campusCloseHour;
    public int $minDurationMinutes;

    public function __construct(
        int $minAdvanceHours = 12,
        int $maxAdvanceDays = 60,
        int $campusOpenHour = 7,
        int $campusCloseHour = 21,
        int $minDurationMinutes = 60
    ) {
        $this->minAdvanceHours = $minAdvanceHours;
        $this->maxAdvanceDays = $maxAdvanceDays;
        $this->campusOpenHour = $campusOpenHour;
        $this->campusCloseHour = $campusCloseHour;
        $this->minDurationMinutes = $minDurationMinutes;
    }

    public function isWithinOperatingHours(TimeSlot $slot): bool
    {
        $start = $slot->start;
        $end = $slot->end;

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

        return $slot->start >= $earliest && $slot->start <= $latest;
    }

    public function validateDuration(TimeSlot $slot): bool
    {
        return $slot->getDurationMinutes() >= $this->minDurationMinutes;
    }
}
