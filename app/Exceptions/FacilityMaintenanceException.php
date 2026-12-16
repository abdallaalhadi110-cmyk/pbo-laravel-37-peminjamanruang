<?php

namespace App\Exceptions;

/**
 * Custom Exception saat fasilitas sedang dalam status maintenance / perbaikan.
 * Pertemuan 11: Exception Handling.
 */
class FacilityMaintenanceException extends BorrowingDomainException
{
    public function __construct(string $facilityName, string $facilityCode)
    {
        parent::__construct(
            "Fasilitas [{$facilityCode}] {$facilityName} sedang dalam pemeliharaan dan tidak dapat dipinjam.",
            [
                'facility_code' => $facilityCode,
                'facility_name' => $facilityName,
            ]
        );
    }

    public function getErrorCategory(): string
    {
        return 'Fasilitas Dalam Pemeliharaan';
    }
}
