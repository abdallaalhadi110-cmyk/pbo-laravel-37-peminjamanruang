<?php

namespace App\Http\Controllers;

use App\Http\Requests\BuildingRequest;
use App\Models\Building;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BuildingController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status');

        $buildings = Building::query()
            ->withCount('facilities')
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('area_zone', 'like', "%{$search}%");
                });
            })
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        return view('buildings.index', compact('buildings', 'search', 'status'));
    }

    public function create(): View
    {
        return view('buildings.create');
    }

    public function store(BuildingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['code'] = strtoupper(trim($data['code']));
        $data['is_active'] = $request->boolean('is_active', true);

        Building::create($data);

        return redirect()->route('buildings.index')
            ->with('success', 'Data gedung berhasil ditambahkan.');
    }

    public function show(Building $building): View
    {
        $building->load(['facilities' => fn ($q) => $q->orderBy('code')]);

        return view('buildings.show', compact('building'));
    }

    public function edit(Building $building): View
    {
        return view('buildings.edit', compact('building'));
    }

    public function update(BuildingRequest $request, Building $building): RedirectResponse
    {
        $data = $request->validated();
        $data['code'] = strtoupper(trim($data['code']));
        $data['is_active'] = $request->boolean('is_active');

        $building->update($data);

        return redirect()->route('buildings.index')
            ->with('success', 'Data gedung berhasil diperbarui.');
    }

    public function destroy(Building $building): RedirectResponse
    {
        if ($building->facilities()->exists()) {
            return back()->with('error', 'Gedung tidak dapat dihapus karena masih memiliki fasilitas ruangan.');
        }

        $building->delete();

        return redirect()->route('buildings.index')
            ->with('success', 'Data gedung berhasil dihapus.');
    }
}
