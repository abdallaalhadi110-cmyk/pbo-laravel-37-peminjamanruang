<?php

namespace App\Http\Controllers;

use App\Http\Requests\FacilityRequest;
use App\Models\Building;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $buildingId = $request->query('building_id');
        $facilityType = $request->query('facility_type');
        $status = $request->query('status');
        $minCapacity = $request->query('min_capacity');

        $facilities = Facility::query()
            ->with('building')
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when(! empty($buildingId), fn ($q) => $q->where('building_id', (int) $buildingId))
            ->when(! empty($facilityType), fn ($q) => $q->where('facility_type', $facilityType))
            ->when(! empty($status), fn ($q) => $q->where('status', $status))
            ->when(! empty($minCapacity), fn ($q) => $q->where('capacity', '>=', (int) $minCapacity))
            ->orderBy('code')
            ->paginate(9)
            ->withQueryString();

        $buildings = Building::orderBy('name')->get();

        return view('facilities.index', compact(
            'facilities',
            'buildings',
            'search',
            'buildingId',
            'facilityType',
            'status',
            'minCapacity'
        ));
    }

    public function create(): View
    {
        $buildings = Building::where('is_active', true)->orderBy('name')->get();

        return view('facilities.create', compact('buildings'));
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $payload = $this->buildFacilityPayload($request);
        Facility::create($payload);

        return redirect()->route('facilities.index')
            ->with('success', 'Fasilitas ruangan berhasil ditambahkan.');
    }

    public function show(Facility $facility): View
    {
        $facility->load([
            'building',
            'borrowings' => fn ($q) => $q->with('organization')
                ->whereIn('status', ['approved', 'pending'])
                ->where('end_datetime', '>=', now())
                ->orderBy('start_datetime'),
        ]);

        $domainFacility = $facility->toDomainObject();

        return view('facilities.show', compact('facility', 'domainFacility'));
    }

    public function edit(Facility $facility): View
    {
        $buildings = Building::orderBy('name')->get();

        return view('facilities.edit', compact('facility', 'buildings'));
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $payload = $this->buildFacilityPayload($request);
        $facility->update($payload);

        return redirect()->route('facilities.show', $facility)
            ->with('success', 'Data fasilitas ruangan berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        if ($facility->borrowings()->whereIn('status', ['pending', 'approved'])->exists()) {
            return back()->with('error', 'Fasilitas memiliki jadwal peminjaman aktif dan tidak dapat dihapus.');
        }

        $facility->delete();

        return redirect()->route('facilities.index')
            ->with('success', 'Data fasilitas berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function buildFacilityPayload(FacilityRequest $request): array
    {
        $validated = $request->validated();
        $type = $validated['facility_type'];

        $specifications = $type === 'auditorium'
            ? [
                'has_stage_audio' => $request->boolean('has_stage_audio', true),
                'stage_area_sqm' => (float) ($validated['stage_area_sqm'] ?? 30.0),
                'microphone_count' => (int) ($validated['microphone_count'] ?? 4),
                'projector_count' => (int) ($validated['projector_count'] ?? 2),
            ]
            : [
                'pc_unit_count' => (int) ($validated['pc_unit_count'] ?? $validated['capacity']),
                'os_stack' => (string) ($validated['os_stack'] ?? 'Windows 11 / Ubuntu Dual-Boot'),
                'has_projector' => $request->boolean('has_projector', true),
                'has_local_server' => $request->boolean('has_local_server', false),
                'installed_software' => collect(explode(',', (string) ($validated['installed_software'] ?? 'VS Code, XAMPP, Git')))
                    ->map(fn (string $item) => trim($item))
                    ->filter()
                    ->values()
                    ->all(),
            ];

        return [
            'building_id' => (int) $validated['building_id'],
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'facility_type' => $type,
            'capacity' => (int) $validated['capacity'],
            'floor' => (int) $validated['floor'],
            'hourly_operational_cost' => (float) $validated['hourly_operational_cost'],
            'requires_tech_approval' => $request->boolean('requires_tech_approval', true),
            'status' => $validated['status'],
            'description' => $validated['description'] ?? null,
            'specifications' => $specifications,
        ];
    }
}
