<?php

namespace App\Services\Scheduling;

use App\Domain\Facilities\CampusFacility;
use App\Domain\Scheduling\TimeSlot;
use App\Exceptions\ScheduleConflictException;
use App\Interfaces\ConflictCheckerInterface;

/**
 * Implementasi awal ConflictCheckerInterface berbasis domain TimeSlot dan buffer fasilitas.
 * Pertemuan 9: Interface.
 */
class ScheduleConflictChecker implements ConflictCheckerInterface
{
    /** @var array<int, array<int, array<string, mixed>>> */
    private array $inMemoryBookings = [];

    /**
     * @param  array<int, array<int, array<string, mixed>>>  $inMemoryBookings
     */
    public function __construct(array $inMemoryBookings = [])
    {
        $this->inMemoryBookings = $inMemoryBookings;
    }

    public function hasConflict(
        CampusFacility $facility,
        int $facilityId,
        TimeSlot $requestedSlot,
        ?int $ignoreBorrowingId = null
    ): bool {
        return count($this->findConflictingBookings($facility, $facilityId, $requestedSlot, $ignoreBorrowingId)) > 0;
    }

    /**
     * Memastikan tidak ada jadwal bentrok; melempar ScheduleConflictException lengkap dengan alternatif.
     * Pertemuan 11: Exception Handling.
     */
    public function ensureNoConflict(
        CampusFacility $facility,
        int $facilityId,
        int $participants,
        TimeSlot $requestedSlot,
        ?int $ignoreBorrowingId = null
    ): void {
        $conflicts = $this->findConflictingBookings($facility, $facilityId, $requestedSlot, $ignoreBorrowingId);
        if ($conflicts !== []) {
            throw new ScheduleConflictException(
                $facility->getName(),
                $facility->calculateSetupBufferMinutes(),
                $conflicts,
                $this->suggestAlternativeSlots($facility, $facilityId, $requestedSlot),
                $this->suggestAlternativeFacilities($facilityId, $participants, $requestedSlot)
            );
        }
    }

    public function findConflictingBookings(
        CampusFacility $facility,
        int $facilityId,
        TimeSlot $requestedSlot,
        ?int $ignoreBorrowingId = null
    ): array {
        $bufferMinutes = $facility->calculateSetupBufferMinutes();
        $conflicts = [];

        foreach ($this->inMemoryBookings[$facilityId] ?? [] as $booking) {
            if ($ignoreBorrowingId !== null && ($booking['id'] ?? null) === $ignoreBorrowingId) {
                continue;
            }

            $existingSlot = new TimeSlot($booking['start_datetime'], $booking['end_datetime']);
            if ($requestedSlot->overlapsWith($existingSlot, $bufferMinutes)) {
                $conflicts[] = [
                    'id' => $booking['id'] ?? null,
                    'booking_code' => $booking['booking_code'] ?? '-',
                    'event_title' => $booking['event_title'] ?? 'Kegiatan Terjadwal',
                    'time_range' => $existingSlot->formatRange(),
                    'buffer_minutes' => $bufferMinutes,
                ];
            }
        }

        return $conflicts;
    }

    public function suggestAlternativeSlots(
        CampusFacility $facility,
        int $facilityId,
        TimeSlot $requestedSlot,
        int $maxSuggestions = 3
    ): array {
        $suggestions = [];
        $durationMinutes = $requestedSlot->getDurationMinutes();
        $dayStart = $requestedSlot->getStart()->setTime(7, 0);
        $dayEnd = $requestedSlot->getStart()->setTime(21, 0);

        $cursor = $dayStart;
        while ($cursor->modify("+{$durationMinutes} minutes") <= $dayEnd) {
            $candidate = new TimeSlot($cursor, $cursor->modify("+{$durationMinutes} minutes"));
            if (! $this->hasConflict($facility, $facilityId, $candidate)) {
                $suggestions[] = [
                    'start' => $candidate->getStart()->format('Y-m-d\TH:i'),
                    'end' => $candidate->getEnd()->format('Y-m-d\TH:i'),
                    'label' => $candidate->formatRange(),
                ];

                if (count($suggestions) >= $maxSuggestions) {
                    break;
                }
            }

            $cursor = $cursor->modify('+60 minutes');
        }

        return $suggestions;
    }

    public function suggestAlternativeFacilities(
        int $excludedFacilityId,
        int $participants,
        TimeSlot $requestedSlot,
        int $maxSuggestions = 3
    ): array {
        return [];
    }
}
