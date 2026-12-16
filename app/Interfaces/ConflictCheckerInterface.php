<?php

namespace App\Interfaces;

use App\Domain\Facilities\CampusFacility;
use App\Domain\Scheduling\TimeSlot;

/**
 * Kontrak perilaku pengecekan bentrok jadwal peminjaman dan rekomendasi alternatif.
 * Pertemuan 9: Interface.
 */
interface ConflictCheckerInterface
{
    public function hasConflict(
        CampusFacility $facility,
        int $facilityId,
        TimeSlot $requestedSlot,
        ?int $ignoreBorrowingId = null
    ): bool;

    /**
     * @return array<int, array<string, mixed>>
     */
    public function findConflictingBookings(
        CampusFacility $facility,
        int $facilityId,
        TimeSlot $requestedSlot,
        ?int $ignoreBorrowingId = null
    ): array;

    /**
     * @return array<int, array{start: string, end: string, label: string}>
     */
    public function suggestAlternativeSlots(
        CampusFacility $facility,
        int $facilityId,
        TimeSlot $requestedSlot,
        int $maxSuggestions = 3
    ): array;

    /**
     * @return array<int, array<string, mixed>>
     */
    public function suggestAlternativeFacilities(
        int $excludedFacilityId,
        int $participants,
        TimeSlot $requestedSlot,
        int $maxSuggestions = 3
    ): array;
}
