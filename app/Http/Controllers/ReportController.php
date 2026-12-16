<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Organization;
use App\Services\Report\FacilityReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(
        private readonly FacilityReportService $reportService
    ) {}

    public function index(Request $request): View
    {
        $filters = $this->extractFilters($request);
        $report = $this->reportService->generateSummary($filters);

        $buildings = Building::orderBy('name')->get();
        $organizations = Organization::orderBy('name')->get();

        return view('reports.index', compact('report', 'filters', 'buildings', 'organizations'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $filters = $this->extractFilters($request);
        $report = $this->reportService->generateSummary($filters);
        $filename = 'laporan-peminjaman-ruang-' . date('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($report): void {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'Kode Booking',
                'Organisasi',
                'Nama Kegiatan',
                'Fasilitas',
                'Gedung',
                'Mulai',
                'Selesai',
                'Peserta',
                'Status',
                'Biaya Operasional (Rp)',
            ]);

            foreach ($report['bookings'] as $booking) {
                fputcsv($handle, [
                    $booking->booking_code,
                    $booking->organization?->name ?? '-',
                    $booking->event_title,
                    $booking->facility?->name ?? '-',
                    $booking->facility?->building?->name ?? '-',
                    $booking->start_datetime->format('Y-m-d H:i'),
                    $booking->end_datetime->format('Y-m-d H:i'),
                    $booking->participant_count,
                    $booking->status_label,
                    (int) $booking->estimated_fee,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function extractFilters(Request $request): array
    {
        $user = $request->user();

        return [
            'date_from' => $request->query('date_from'),
            'date_to' => $request->query('date_to'),
            'status' => $request->query('status'),
            'building_id' => $request->query('building_id'),
            'facility_type' => $request->query('facility_type'),
            'organization_id' => $user->isAdmin()
                ? $request->query('organization_id')
                : $user->organization_id,
        ];
    }
}
