<?php

namespace App\Domain\Scheduling;

use DateTimeImmutable;

/**
 * Representasi rentang waktu peminjaman beserta kalkulasi durasi dan deteksi irisan jadwal.
 * Pertemuan 3: Property & Method.
 */
class TimeSlot
{
    public string $startDatetime = '';
    public string $endDatetime = '';

    public function getStart(): DateTimeImmutable
    {
        return new DateTimeImmutable($this->startDatetime);
    }

    public function getEnd(): DateTimeImmutable
    {
        return new DateTimeImmutable($this->endDatetime);
    }

    public function getDurationMinutes(): int
    {
        $seconds = $this->getEnd()->getTimestamp() - $this->getStart()->getTimestamp();

        return (int) floor($seconds / 60);
    }

    public function getDurationHours(): float
    {
        return round($this->getDurationMinutes() / 60, 2);
    }

    public function overlapsWith(self $other, int $bufferMinutes = 0): bool
    {
        $bufferedStart = $this->getStart()->modify("-{$bufferMinutes} minutes");
        $bufferedEnd = $this->getEnd()->modify("+{$bufferMinutes} minutes");

        return $bufferedStart < $other->getEnd() && $bufferedEnd > $other->getStart();
    }

    public function formatRange(): string
    {
        return $this->getStart()->format('d/m/Y H:i') . ' - ' . $this->getEnd()->format('H:i');
    }
}
