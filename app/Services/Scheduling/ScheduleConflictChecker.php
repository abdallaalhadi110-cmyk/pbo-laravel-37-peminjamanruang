<?php

namespace App\Services\Scheduling;

use App\Domain\Borrowing\BorrowingPolicy;
use App\Domain\Facilities\CampusFacility;
use App\Domain\Scheduling\TimeSlot;
use App\Exceptions\BorrowingDomainException;
use App\Exceptions\ScheduleConflictException;
use App\Interfaces\ConflictCheckerInterface;
use App\Models\Borrowing;
use App\Models\Facility;

/**
 * Implementasi ConflictCheckerInterface terintegrasi Eloquent ORM & mode in-memory untuk testing.
 * Mendeteksi bentrok termasuk buffer persiapan fasilitas dan menyarankan alternatif jadwal/ruangan.
 * Pertemuan 9, 11, 12, 13: Interface, Exception Handling, ORM, & Service Layer.
 */
class ScheduleConflictChecker implements ConflictCheckerInterface
{
    /** @var array<int, array<int, array<string, mixed>>>|null */
    private ?array $inMemoryBookings;

    /**
     * @param  array<int, array<int, array<string, mixed>>>|null  $inMemoryBookings
     */
    public function __construct(?array $inMemoryBookings = null)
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

        if ($this->inMemoryBookings !== null) {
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
                        'organization' => $booking['organization'] ?? '-',
                        'status' => $booking['status'] ?? 'approved',
                        'time_range' => $existingSlot->formatRange(),
                        'buffer_minutes' => $bufferMinutes,
                    ];
                }
            }

            return $conflicts;
        }

        $windowStart = $requestedSlot->getStart()->modify("-{$bufferMinutes} minutes")->modify('-1 day');
        $windowEnd = $requestedSlot->getEnd()->modify("+{$bufferMinutes} minutes")->modify('+1 day');

        $existingBookings = Borrowing::query()
            ->with('organization')
            ->where('facility_id', $facilityId)
            ->whereIn('status', ['pending', 'approved'])
            ->when($ignoreBorrowingId !== null, fn ($q) => $q->where('id', '!=', $ignoreBorrowingId))
            ->where('end_datetime', '>=', $windowStart->format('Y-m-d H:i:s'))
            ->where('start_datetime', '<=', $windowEnd->format('Y-m-d H:i:s'))
            ->orderBy('start_datetime')
            ->get();

        foreach ($existingBookings as $booking) {
            $existingSlot = $booking->toTimeSlot();
            if ($requestedSlot->overlapsWith($existingSlot, $bufferMinutes)) {
                $conflicts[] = [
                    'id' => $booking->id,
                    'booking_code' => $booking->booking_code,
                    'event_title' => $booking->event_title,
                    'organization' => $booking->organization?->name ?? '-',
                    'status' => $booking->status,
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
        $policy = BorrowingPolicy::defaultCampusPolicy();
        $durationMinutes = $requestedSlot->getDurationMinutes();
        $dayStart = $requestedSlot->getStart()->setTime($policy->getCampusOpenHour(), 0);
        $dayEnd = $requestedSlot->getStart()->setTime($policy->getCampusCloseHour(), 0);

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
        if ($this->inMemoryBookings !== null) {
            return [];
        }

        $candidates = Facility::query()
            ->with('building')
            ->where('id', '!=', $excludedFacilityId)
            ->where('status', 'available')
            ->where('capacity', '>=', max(1, $participants))
            ->orderBy('capacity')
            ->get();

        $alternatives = [];

        foreach ($candidates as $facilityModel) {
            try {
                $domainFacility = $facilityModel->toDomainObject();
                $domainFacility->validateBorrowingRules($participants, $requestedSlot);

                if (! $this->hasConflict($domainFacility, $facilityModel->id, $requestedSlot)) {
                    $alternatives[] = [
                        'id' => $facilityModel->id,
                        'code' => $facilityModel->code,
                        'name' => $facilityModel->name,
                        'building' => $facilityModel->building?->name ?? '-',
                        'capacity' => $facilityModel->capacity,
                        'type_label' => $domainFacility->getCategoryLabel(),
                        'buffer_minutes' => $domainFacility->calculateSetupBufferMinutes(),
                    ];

                    if (count($alternatives) >= $maxSuggestions) {
                        break;
                    }
                }
            } catch (BorrowingDomainException) {
                continue;
            }
        }

        return $alternatives;
    }
}
