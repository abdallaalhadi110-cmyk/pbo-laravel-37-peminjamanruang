<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Facility;
use App\Services\Report\FacilityReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly FacilityReportService $reportService
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $orgScope = $user->isAdmin() ? null : $user->organization_id;

        $stats = $this->reportService->getDashboardStats($orgScope);

        $recentBorrowings = Borrowing::query()
            ->with(['facility.building', 'organization', 'permitLetter'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id)->orWhere('organization_id', $user->organization_id))
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        $pendingApprovals = $user->isAdmin()
            ? Borrowing::with(['facility.building', 'organization', 'user'])
                ->where('status', 'pending')
                ->orderBy('start_datetime')
                ->limit(5)
                ->get()
            : collect();

        $upcomingSchedule = Borrowing::with(['facility.building', 'organization'])
            ->where('status', 'approved')
            ->where('start_datetime', '>=', now())
            ->orderBy('start_datetime')
            ->limit(5)
            ->get();

        $highlightedFacilities = Facility::with('building')
            ->orderBy('status')
            ->orderByDesc('capacity')
            ->limit(4)
            ->get();

        return view('dashboard', compact(
            'stats',
            'recentBorrowings',
            'pendingApprovals',
            'upcomingSchedule',
            'highlightedFacilities'
        ));
    }
}
