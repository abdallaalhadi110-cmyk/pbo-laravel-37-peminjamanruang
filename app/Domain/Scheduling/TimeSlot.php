<?php

namespace App\Domain\Scheduling;

use App\Exceptions\InvalidBorrowingRuleException;
use DateTimeImmutable;

/**
 * Final Value Object untuk rentang waktu peminjaman (tidak dapat di-extend).
 * Pertemuan 10: Final Class.
 */
final class TimeSlot
{
    private DateTimeImmutable $start;
    private DateTimeImmutable $end;

    public function __construct(DateTimeImmutable|string $startDatetime, DateTimeImmutable|string $endDatetime)
    {
        $start = $startDatetime instanceof DateTimeImmutable
            ? $startDatetime
            : new DateTimeImmutable($startDatetime);
        $end = $endDatetime instanceof DateTimeImmutable
            ? $endDatetime
            : new DateTimeImmutable($endDatetime);

        $this->setRange($start, $end);
    }

    private function setRange(DateTimeImmutable $start, DateTimeImmutable $end): void
    {
        if ($end <= $start) {
            throw new InvalidBorrowingRuleException('Waktu selesai harus lebih akhir daripada waktu mulai.');
        }

        $this->start = $start;
        $this->end = $end;
    }

    public function getStart(): DateTimeImmutable
    {
        return $this->start;
    }

    public function getEnd(): DateTimeImmutable
    {
        return $this->end;
    }

    public function getDurationMinutes(): int
    {
        $seconds = $this->end->getTimestamp() - $this->start->getTimestamp();

        return (int) floor($seconds / 60);
    }

    public function getDurationHours(): float
    {
        return round($this->getDurationMinutes() / 60, 2);
    }

    public function overlapsWith(self $other, int $bufferMinutes = 0): bool
    {
        $bufferedStart = $this->start->modify("-{$bufferMinutes} minutes");
        $bufferedEnd = $this->end->modify("+{$bufferMinutes} minutes");

        return $bufferedStart < $other->getEnd() && $bufferedEnd > $other->getStart();
    }

    public function formatRange(): string
    {
        return $this->start->format('d/m/Y H:i') . ' - ' . $this->end->format('H:i');
    }
}
