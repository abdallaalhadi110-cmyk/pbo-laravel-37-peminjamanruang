<?php

namespace App\Http\Controllers;

use App\Exceptions\BorrowingDomainException;
use App\Exceptions\ScheduleConflictException;
use App\Http\Requests\StoreBorrowingRequest;
use App\Models\Borrowing;
use App\Models\Facility;
use App\Models\Organization;
use App\Services\BorrowingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BorrowingController extends Controller
{
    public function __construct(
        private readonly BorrowingService $borrowingService
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status');
        $facilityId = $request->query('facility_id');

        $borrowings = Borrowing::query()
            ->with(['facility.building', 'organization', 'user', 'permitLetter'])
            ->when(! $user->isAdmin(), function ($q) use ($user): void {
                $q->where(function ($sub) use ($user): void {
                    $sub->where('user_id', $user->id);
                    if ($user->organization_id !== null) {
                        $sub->orWhere('organization_id', $user->organization_id);
                    }
                });
            })
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('booking_code', 'like', "%{$search}%")
                        ->orWhere('event_title', 'like', "%{$search}%")
                        ->orWhereHas('facility', fn ($fq) => $fq->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('organization', fn ($oq) => $oq->where('name', 'like', "%{$search}%"));
                });
            })
            ->when(! empty($status), fn ($q) => $q->where('status', $status))
            ->when(! empty($facilityId), fn ($q) => $q->where('facility_id', (int) $facilityId))
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $facilities = Facility::orderBy('name')->get();

        return view('borrowings.index', compact('borrowings', 'facilities', 'search', 'status', 'facilityId'));
    }

    public function create(Request $request): View
    {
        $user = $request->user();
        $facilities = Facility::with('building')->orderBy('status')->orderBy('name')->get();

        $organizations = $user->isAdmin()
            ? Organization::where('is_verified', true)->orderBy('name')->get()
            : Organization::where('id', $user->organization_id)->get();

        $selectedFacilityId = $request->query('facility_id');

        return view('borrowings.create', compact('facilities', 'organizations', 'selectedFacilityId'));
    }

    public function store(StoreBorrowingRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        if (! $user->isAdmin() && $user->organization_id !== null && (int) $data['organization_id'] !== $user->organization_id) {
            abort(403, 'Anda hanya dapat mengajukan peminjaman atas nama organisasi Anda.');
        }

        try {
            $borrowing = $this->borrowingService->submitBorrowing($user, $data);

            return redirect()->route('borrowings.show', $borrowing)
                ->with('success', "Pengajuan {$borrowing->booking_code} berhasil dikirim dan menunggu persetujuan Admin.");
        } catch (ScheduleConflictException $e) {
            return back()
                ->withInput()
                ->with('conflict_alert', [
                    'category' => $e->getErrorCategory(),
                    'message' => $e->getMessage(),
                    'buffer_minutes' => $e->getBufferMinutes(),
                    'conflicts' => $e->getConflictingBookings(),
                    'alternative_slots' => $e->getAlternativeSlots(),
                    'alternative_facilities' => $e->getAlternativeFacilities(),
                ]);
        } catch (BorrowingDomainException $e) {
            return back()
                ->withInput()
                ->with('domain_error', [
                    'category' => $e->getErrorCategory(),
                    'message' => $e->getMessage(),
                ]);
        }
    }

    public function show(Request $request, Borrowing $borrowing): View
    {
        $this->authorizeView($request, $borrowing);
        $borrowing->load(['facility.building', 'organization', 'user', 'reviewer', 'permitLetter', 'logs.actor']);
        $domainFacility = $borrowing->facility->toDomainObject();

        return view('borrowings.show', compact('borrowing', 'domainFacility'));
    }

    public function approve(Request $request, Borrowing $borrowing): RedirectResponse
    {
        $validated = $request->validate([
            'special_notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->borrowingService->approveBorrowing(
                $borrowing,
                $request->user(),
                $validated['special_notes'] ?? null
            );

            return redirect()->route('borrowings.show', $borrowing)
                ->with('success', 'Peminjaman disetujui dan Surat Izin Resmi telah diterbitkan.');
        } catch (ScheduleConflictException $e) {
            return back()->with('conflict_alert', [
                'category' => $e->getErrorCategory(),
                'message' => $e->getMessage(),
                'buffer_minutes' => $e->getBufferMinutes(),
                'conflicts' => $e->getConflictingBookings(),
                'alternative_slots' => $e->getAlternativeSlots(),
                'alternative_facilities' => $e->getAlternativeFacilities(),
            ]);
        } catch (BorrowingDomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function reject(Request $request, Borrowing $borrowing): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
        ]);

        try {
            $this->borrowingService->rejectBorrowing($borrowing, $request->user(), $validated['rejection_reason']);

            return redirect()->route('borrowings.show', $borrowing)
                ->with('success', 'Pengajuan peminjaman telah ditolak.');
        } catch (BorrowingDomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function cancel(Request $request, Borrowing $borrowing): RedirectResponse
    {
        $this->authorizeView($request, $borrowing);

        try {
            $this->borrowingService->cancelBorrowing($borrowing, $request->user());

            return redirect()->route('borrowings.show', $borrowing)
                ->with('success', 'Peminjaman berhasil dibatalkan.');
        } catch (BorrowingDomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function complete(Request $request, Borrowing $borrowing): RedirectResponse
    {
        try {
            $this->borrowingService->completeBorrowing($borrowing, $request->user());

            return redirect()->route('borrowings.show', $borrowing)
                ->with('success', 'Peminjaman ditandai selesai.');
        } catch (BorrowingDomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(Borrowing $borrowing): RedirectResponse
    {
        $borrowing->delete();

        return redirect()->route('borrowings.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }

    private function authorizeView(Request $request, Borrowing $borrowing): void
    {
        $user = $request->user();
        if ($user->isAdmin()) {
            return;
        }

        $ownsRecord = $borrowing->user_id === $user->id
            || ($user->organization_id !== null && $borrowing->organization_id === $user->organization_id);

        if (! $ownsRecord) {
            abort(403, 'Anda tidak memiliki izin mengakses data peminjaman ini.');
        }
    }
}
