<?php

namespace App\Services\Report;

use App\Models\Borrowing;
use App\Models\Building;
use App\Models\Facility;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Service rekapitulasi laporan peminjaman ruang dan utilisasi fasilitas kampus.
 * Pertemuan 13: Service Layer.
 */
class FacilityReportService
{
    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function generateSummary(array $filters = []): array
    {
        $query = $this->filteredQuery($filters);
        $bookings = $query->orderByDesc('start_datetime')->get();

        $approvedOrCompleted = $bookings->whereIn('status', ['approved', 'completed']);

        $byFacility = $bookings
            ->groupBy('facility_id')
            ->map(function (Collection $group): array {
                /** @var Borrowing $first */
                $first = $group->first();

                return [
                    'facility_code' => $first->facility?->code ?? '-',
                    'facility_name' => $first->facility?->name ?? '-',
                    'building_name' => $first->facility?->building?->name ?? '-',
                    'facility_type' => $first->facility?->facility_type ?? '-',
                    'total_bookings' => $group->count(),
                    'approved_count' => $group->whereIn('status', ['approved', 'completed'])->count(),
                    'total_participants' => $group->sum('participant_count'),
                    'total_fee' => $group->whereIn('status', ['approved', 'completed'])->sum('estimated_fee'),
                ];
            })
            ->sortByDesc('total_bookings')
            ->values();

        $byOrganization = $bookings
            ->groupBy('organization_id')
            ->map(function (Collection $group): array {
                /** @var Borrowing $first */
                $first = $group->first();

                return [
                    'organization_code' => $first->organization?->code ?? '-',
                    'organization_name' => $first->organization?->name ?? '-',
                    'category' => $first->organization?->category ?? '-',
                    'total_bookings' => $group->count(),
                    'approved_count' => $group->whereIn('status', ['approved', 'completed'])->count(),
                ];
            })
            ->sortByDesc('total_bookings')
            ->values();

        return [
            'totals' => [
                'all' => $bookings->count(),
                'approved' => $bookings->where('status', 'approved')->count(),
                'completed' => $bookings->where('status', 'completed')->count(),
                'pending' => $bookings->where('status', 'pending')->count(),
                'rejected' => $bookings->where('status', 'rejected')->count(),
                'cancelled' => $bookings->where('status', 'cancelled')->count(),
                'estimated_revenue' => $approvedOrCompleted->sum('estimated_fee'),
                'total_participants' => $approvedOrCompleted->sum('participant_count'),
            ],
            'by_facility' => $byFacility,
            'by_organization' => $byOrganization,
            'bookings' => $bookings,
        ];
    }

    /**
     * @return array<string, int>
     */
    public function getDashboardStats(?int $organizationId = null): array
    {
        $baseQuery = Borrowing::query()
            ->when($organizationId !== null, fn (Builder $q) => $q->where('organization_id', $organizationId));

        return [
            'buildings_count' => Building::where('is_active', true)->count(),
            'facilities_count' => Facility::count(),
            'available_facilities_count' => Facility::where('status', 'available')->count(),
            'organizations_count' => Organization::where('is_verified', true)->count(),
            'total_borrowings' => (clone $baseQuery)->count(),
            'pending_borrowings' => (clone $baseQuery)->where('status', 'pending')->count(),
            'approved_borrowings' => (clone $baseQuery)->where('status', 'approved')->count(),
            'upcoming_approved' => (clone $baseQuery)
                ->where('status', 'approved')
                ->where('start_datetime', '>=', now())
                ->count(),
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function filteredQuery(array $filters): Builder
    {
        return Borrowing::query()
            ->with(['facility.building', 'organization', 'user', 'permitLetter'])
            ->when(! empty($filters['date_from']), fn (Builder $q) => $q->whereDate('start_datetime', '>=', $filters['date_from']))
            ->when(! empty($filters['date_to']), fn (Builder $q) => $q->whereDate('start_datetime', '<=', $filters['date_to']))
            ->when(! empty($filters['status']), fn (Builder $q) => $q->where('status', $filters['status']))
            ->when(! empty($filters['building_id']), function (Builder $q) use ($filters): void {
                $q->whereHas('facility', fn (Builder $fq) => $fq->where('building_id', (int) $filters['building_id']));
            })
            ->when(! empty($filters['facility_type']), function (Builder $q) use ($filters): void {
                $q->whereHas('facility', fn (Builder $fq) => $fq->where('facility_type', $filters['facility_type']));
            })
            ->when(! empty($filters['organization_id']), fn (Builder $q) => $q->where('organization_id', (int) $filters['organization_id']));
    }
}
