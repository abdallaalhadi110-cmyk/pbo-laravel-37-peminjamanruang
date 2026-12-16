<?php

namespace App\Services;

use App\Domain\Borrowing\AuditSessionTracker;
use App\Domain\Borrowing\BorrowingPolicy;
use App\Domain\Scheduling\TimeSlot;
use App\Exceptions\InvalidBorrowingRuleException;
use App\Interfaces\ConflictCheckerInterface;
use App\Interfaces\PermitGeneratorInterface;
use App\Models\Borrowing;
use App\Models\BorrowingLog;
use App\Models\Facility;
use App\Models\Organization;
use App\Models\User;
use App\Traits\AuditableActivity;
use Illuminate\Support\Facades\DB;

/**
 * Service Layer utama yang mengorkestrasi logika PBO peminjaman ruang, validasi aturan bisnis,
 * pengecekan jadwal bentrok, serta penerbitan surat izin.
 * Pertemuan 4, 10, 11, 13: Lifecycle Tracker, Trait, Custom Exception, Service Layer.
 */
class BorrowingService
{
    use AuditableActivity;

    public function __construct(
        private readonly ConflictCheckerInterface $conflictChecker,
        private readonly PermitGeneratorInterface $permitGenerator,
        private readonly BorrowingPolicy $policy = new BorrowingPolicy()
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function submitBorrowing(User $user, array $data): Borrowing
    {
        $tracker = new AuditSessionTracker('submit_borrowing');

        $organization = Organization::findOrFail((int) $data['organization_id']);
        if (! $organization->is_verified) {
            throw new InvalidBorrowingRuleException(
                "Organisasi {$organization->name} belum terverifikasi untuk mengajukan peminjaman."
            );
        }

        $activePendingCount = Borrowing::where('organization_id', $organization->id)
            ->where('status', 'pending')
            ->count();

        if ($activePendingCount >= BorrowingPolicy::MAX_ACTIVE_PENDING_PER_ORG) {
            throw new InvalidBorrowingRuleException(
                "Organisasi {$organization->name} telah mencapai batas maksimal {$activePendingCount} pengajuan pending."
            );
        }

        $facilityModel = Facility::with('building')->findOrFail((int) $data['facility_id']);
        $domainFacility = $facilityModel->toDomainObject();
        $tracker->record('Hydrated domain facility: ' . $domainFacility->getFacilityCode());

        $slot = new TimeSlot((string) $data['start_datetime'], (string) $data['end_datetime']);

        if (! $this->policy->isWithinOperatingHours($slot)) {
            throw new InvalidBorrowingRuleException(
                sprintf(
                    'Jam peminjaman harus di hari yang sama antara pukul %02d:00 hingga %02d:00 WIB.',
                    $this->policy->getCampusOpenHour(),
                    $this->policy->getCampusCloseHour()
                )
            );
        }

        if (! $this->policy->validateDuration($slot)) {
            throw new InvalidBorrowingRuleException(
                "Durasi peminjaman minimal {$this->policy->getMinDurationMinutes()} menit."
            );
        }

        $participants = (int) $data['participant_count'];
        $domainFacility->validateBorrowingRules($participants, $slot);
        $tracker->record('Validated facility-specific rules');

        $this->conflictChecker->ensureNoConflict(
            $domainFacility,
            $facilityModel->id,
            $participants,
            $slot
        );
        $tracker->record('Verified zero schedule/buffer conflict');

        $estimatedFee = $domainFacility->calculateOperationalFee($slot);
        $bufferMinutes = $domainFacility->calculateSetupBufferMinutes();

        return DB::transaction(function () use ($user, $organization, $facilityModel, $data, $slot, $estimatedFee, $bufferMinutes, $tracker): Borrowing {
            $nextSeq = (int) (Borrowing::max('id') ?? 0) + 1;
            $bookingCode = BorrowingPolicy::generateBookingCode($nextSeq);

            $borrowing = Borrowing::create([
                'booking_code' => $bookingCode,
                'user_id' => $user->id,
                'organization_id' => $organization->id,
                'facility_id' => $facilityModel->id,
                'event_title' => trim((string) $data['event_title']),
                'event_description' => $data['event_description'] ?? null,
                'participant_count' => (int) $data['participant_count'],
                'start_datetime' => $slot->getStart()->format('Y-m-d H:i:s'),
                'end_datetime' => $slot->getEnd()->format('Y-m-d H:i:s'),
                'status' => 'pending',
                'estimated_fee' => $estimatedFee,
                'buffer_minutes' => $bufferMinutes,
            ]);

            $auditEntry = $this->buildAuditEntry(
                'SUBMITTED',
                "Pengajuan {$bookingCode} untuk {$facilityModel->name} berhasil dibuat.",
                ['estimated_fee' => $estimatedFee, 'buffer_minutes' => $bufferMinutes]
            );

            BorrowingLog::create([
                'borrowing_id' => $borrowing->id,
                'actor_id' => $user->id,
                'action' => $auditEntry['action'],
                'description' => $auditEntry['description'],
                'metadata' => $auditEntry['context'],
            ]);

            $tracker->record("Saved borrowing {$bookingCode}");

            return $borrowing;
        });
    }

    public function approveBorrowing(Borrowing $borrowing, User $admin, ?string $specialNotes = null): Borrowing
    {
        if ($borrowing->status !== 'pending') {
            throw new InvalidBorrowingRuleException('Hanya peminjaman berstatus Menunggu Persetujuan yang dapat disetujui.');
        }

        $borrowing->loadMissing('facility.building');
        $domainFacility = $borrowing->facility->toDomainObject();
        $slot = $borrowing->toTimeSlot();

        $domainFacility->validateBorrowingRules($borrowing->participant_count, $slot);

        $this->conflictChecker->ensureNoConflict(
            $domainFacility,
            $borrowing->facility_id,
            $borrowing->participant_count,
            $slot,
            $borrowing->id
        );

        return DB::transaction(function () use ($borrowing, $admin, $specialNotes): Borrowing {
            $borrowing->update([
                'status' => 'approved',
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
                'rejection_reason' => null,
            ]);

            $permit = $this->permitGenerator->issueForBorrowing($borrowing, $admin, $specialNotes);

            BorrowingLog::create([
                'borrowing_id' => $borrowing->id,
                'actor_id' => $admin->id,
                'action' => 'APPROVED',
                'description' => "Peminjaman disetujui dan Surat Izin {$permit->permit_number} diterbitkan.",
                'metadata' => ['permit_number' => $permit->permit_number],
            ]);

            return $borrowing->fresh(['facility.building', 'organization', 'permitLetter']);
        });
    }

    public function rejectBorrowing(Borrowing $borrowing, User $admin, string $reason): Borrowing
    {
        if ($borrowing->status !== 'pending') {
            throw new InvalidBorrowingRuleException('Hanya peminjaman berstatus pending yang dapat ditolak.');
        }

        $trimmedReason = trim($reason);
        if ($trimmedReason === '') {
            throw new InvalidBorrowingRuleException('Alasan penolakan wajib diisi.');
        }

        return DB::transaction(function () use ($borrowing, $admin, $trimmedReason): Borrowing {
            $borrowing->update([
                'status' => 'rejected',
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
                'rejection_reason' => $trimmedReason,
            ]);

            BorrowingLog::create([
                'borrowing_id' => $borrowing->id,
                'actor_id' => $admin->id,
                'action' => 'REJECTED',
                'description' => "Pengajuan ditolak: {$trimmedReason}",
                'metadata' => ['reason' => $trimmedReason],
            ]);

            return $borrowing->fresh();
        });
    }

    public function cancelBorrowing(Borrowing $borrowing, User $actor): Borrowing
    {
        if (! in_array($borrowing->status, ['pending', 'approved'], true)) {
            throw new InvalidBorrowingRuleException('Peminjaman yang sudah selesai/ditolak tidak dapat dibatalkan.');
        }

        return DB::transaction(function () use ($borrowing, $actor): Borrowing {
            $borrowing->update(['status' => 'cancelled']);

            BorrowingLog::create([
                'borrowing_id' => $borrowing->id,
                'actor_id' => $actor->id,
                'action' => 'CANCELLED',
                'description' => "Peminjaman dibatalkan oleh {$actor->name}.",
            ]);

            return $borrowing->fresh();
        });
    }

    public function completeBorrowing(Borrowing $borrowing, User $admin): Borrowing
    {
        if ($borrowing->status !== 'approved') {
            throw new InvalidBorrowingRuleException('Hanya peminjaman berstatus Disetujui yang dapat ditandai selesai.');
        }

        return DB::transaction(function () use ($borrowing, $admin): Borrowing {
            $borrowing->update(['status' => 'completed']);

            BorrowingLog::create([
                'borrowing_id' => $borrowing->id,
                'actor_id' => $admin->id,
                'action' => 'COMPLETED',
                'description' => 'Kegiatan peminjaman ruangan telah selesai dilaksanakan.',
            ]);

            return $borrowing->fresh();
        });
    }
}
