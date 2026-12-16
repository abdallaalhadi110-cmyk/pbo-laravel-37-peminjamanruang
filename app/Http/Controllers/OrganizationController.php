<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrganizationRequest;
use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $category = $request->query('category');

        $organizations = Organization::query()
            ->withCount('borrowings')
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('advisor_name', 'like', "%{$search}%");
                });
            })
            ->when(! empty($category), fn ($q) => $q->where('category', $category))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('organizations.index', compact('organizations', 'search', 'category'));
    }

    public function create(): View
    {
        return view('organizations.create');
    }

    public function store(OrganizationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['code'] = strtoupper(trim($data['code']));
        $data['is_verified'] = $request->boolean('is_verified', true);

        Organization::create($data);

        return redirect()->route('organizations.index')
            ->with('success', 'Organisasi peminjam berhasil ditambahkan.');
    }

    public function show(Organization $organization): View
    {
        $organization->load([
            'borrowings' => fn ($q) => $q->with('facility.building')->latest()->limit(10),
        ]);

        return view('organizations.show', compact('organization'));
    }

    public function edit(Organization $organization): View
    {
        return view('organizations.edit', compact('organization'));
    }

    public function update(OrganizationRequest $request, Organization $organization): RedirectResponse
    {
        $data = $request->validated();
        $data['code'] = strtoupper(trim($data['code']));
        $data['is_verified'] = $request->boolean('is_verified');

        $organization->update($data);

        return redirect()->route('organizations.index')
            ->with('success', 'Data organisasi berhasil diperbarui.');
    }

    public function destroy(Organization $organization): RedirectResponse
    {
        if ($organization->borrowings()->exists()) {
            return back()->with('error', 'Organisasi tidak dapat dihapus karena memiliki riwayat peminjaman.');
        }

        $organization->delete();

        return redirect()->route('organizations.index')
            ->with('success', 'Data organisasi berhasil dihapus.');
    }
}
