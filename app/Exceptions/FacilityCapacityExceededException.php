<?php

namespace App\Exceptions;

/**
 * Custom Exception saat jumlah peserta melebihi kapasitas ruang atau jumlah PC laboratorium.
 * Pertemuan 11: Exception Handling.
 */
class FacilityCapacityExceededException extends BorrowingDomainException
{
    public function __construct(
        string $facilityName,
        int $requestedParticipants,
        int $maxCapacity,
        string $unitLabel = 'orang'
    ) {
        parent::__construct(
            "Jumlah peserta ({$requestedParticipants} orang) melebihi batas maksimal {$facilityName} ({$maxCapacity} {$unitLabel}).",
            [
                'facility_name' => $facilityName,
                'requested_participants' => $requestedParticipants,
                'max_capacity' => $maxCapacity,
            ]
        );
    }

    public function getErrorCategory(): string
    {
        return 'Kapasitas Ruangan Terlampaui';
    }
}
