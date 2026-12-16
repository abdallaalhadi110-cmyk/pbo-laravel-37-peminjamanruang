<?php

namespace App\Domain\Borrowing;

use App\Domain\Scheduling\TimeSlot;
use DateTimeImmutable;

/**
 * Kebijakan operasional peminjaman ruang kampus.
 * Pertemuan 3: Property & Method.
 */
class BorrowingPolicy
{
    public int $minAdvanceHours = 24;
    public int $maxAdvanceDays = 60;
    public int $campusOpenHour = 7;
    public int $campusCloseHour = 21;
    public int $minDurationMinutes = 60;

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
}
