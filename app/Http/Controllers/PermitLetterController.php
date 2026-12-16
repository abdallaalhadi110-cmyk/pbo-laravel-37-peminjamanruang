<?php

namespace App\Http\Controllers;

use App\Models\PermitLetter;
use App\Services\Permit\PermitLetterGenerator;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermitLetterController extends Controller
{
    public function __construct(
        private readonly PermitLetterGenerator $permitGenerator
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->query('search', ''));

        $permits = PermitLetter::query()
            ->with(['borrowing.facility.building', 'borrowing.organization', 'issuer'])
            ->when(! $user->isAdmin(), function ($q) use ($user): void {
                $q->whereHas('borrowing', function ($bq) use ($user): void {
                    $bq->where('user_id', $user->id);
                    if ($user->organization_id !== null) {
                        $bq->orWhere('organization_id', $user->organization_id);
                    }
                });
            })
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('permit_number', 'like', "%{$search}%")
                        ->orWhereHas('borrowing', fn ($bq) => $bq->where('event_title', 'like', "%{$search}%")
                            ->orWhere('booking_code', 'like', "%{$search}%"));
                });
            })
            ->latest('issued_at')
            ->paginate(10)
            ->withQueryString();

        return view('permits.index', compact('permits', 'search'));
    }

    public function show(Request $request, PermitLetter $permitLetter): View
    {
        $user = $request->user();
        $permitLetter->load(['borrowing.facility.building', 'borrowing.organization', 'borrowing.user', 'issuer']);

        $borrowing = $permitLetter->borrowing;
        if (! $user->isAdmin()) {
            $ownsRecord = $borrowing->user_id === $user->id
                || ($user->organization_id !== null && $borrowing->organization_id === $user->organization_id);
            if (! $ownsRecord) {
                abort(403, 'Anda tidak memiliki hak akses ke surat izin ini.');
            }
        }

        $verificationUrl = route('permits.verify', $permitLetter->verification_token);
        $qrSvg = $this->permitGenerator->renderQrSvg($verificationUrl, 132);
        $domainFacility = $borrowing->facility->toDomainObject();

        return view('permits.show', compact('permitLetter', 'qrSvg', 'verificationUrl', 'domainFacility'));
    }

    public function verify(string $token): View
    {
        $permit = PermitLetter::with(['borrowing.facility.building', 'borrowing.organization', 'issuer'])
            ->where('verification_token', $token)
            ->first();

        $isValid = $permit !== null && in_array($permit->borrowing?->status, ['approved', 'completed'], true);

        return view('permits.verify', compact('permit', 'isValid', 'token'));
    }
}
