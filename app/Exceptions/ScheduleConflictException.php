<?php

namespace App\Exceptions;

/**
 * Custom Exception saat jadwal peminjaman bentrok dengan jadwal + buffer persiapan.
 * Membawa data jadwal bentrok sekaligus rekomendasi waktu & ruang pengganti.
 * Pertemuan 11: Exception Handling.
 */
class ScheduleConflictException extends BorrowingDomainException
{
    /** @var array<int, array<string, mixed>> */
    private array $conflictingBookings;

    /** @var array<int, array{start: string, end: string, label: string}> */
    private array $alternativeSlots;

    /** @var array<int, array<string, mixed>> */
    private array $alternativeFacilities;

    private int $bufferMinutes;

    /**
     * @param  array<int, array<string, mixed>>  $conflictingBookings
     * @param  array<int, array{start: string, end: string, label: string}>  $alternativeSlots
     * @param  array<int, array<string, mixed>>  $alternativeFacilities
     */
    public function __construct(
        string $facilityName,
        int $bufferMinutes,
        array $conflictingBookings = [],
        array $alternativeSlots = [],
        array $alternativeFacilities = []
    ) {
        $this->bufferMinutes = $bufferMinutes;
        $this->conflictingBookings = $conflictingBookings;
        $this->alternativeSlots = $alternativeSlots;
        $this->alternativeFacilities = $alternativeFacilities;

        parent::__construct(
            "Jadwal untuk {$facilityName} bentrok dengan peminjaman lain (termasuk buffer persiapan {$bufferMinutes} menit).",
            [
                'facility_name' => $facilityName,
                'buffer_minutes' => $bufferMinutes,
                'conflicting_bookings' => $conflictingBookings,
                'alternative_slots' => $alternativeSlots,
                'alternative_facilities' => $alternativeFacilities,
            ],
            409
        );
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getConflictingBookings(): array
    {
        return $this->conflictingBookings;
    }

    /**
     * @return array<int, array{start: string, end: string, label: string}>
     */
    public function getAlternativeSlots(): array
    {
        return $this->alternativeSlots;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAlternativeFacilities(): array
    {
        return $this->alternativeFacilities;
    }

    public function getBufferMinutes(): int
    {
        return $this->bufferMinutes;
    }

    public function getErrorCategory(): string
    {
        return 'Jadwal Bentrok';
    }
}
