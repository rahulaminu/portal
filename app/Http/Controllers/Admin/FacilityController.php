<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use App\Support\PortalMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $facilities = Facility::query()
            ->when($search !== '', fn ($q) => $q->whereLike('name', "%{$search}%"))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', [
            'facilities' => $facilities,
            'editing' => null,
            'search' => $search,
        ]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Facility::create([
            'name' => $data['name'],
            'slug' => Facility::generateUniqueSlug($data['name']),
            'category' => $data['category'],
            'location' => $data['location'] ?? null,
            'description' => $data['description'],
            'icon' => $data['icon'] ?? 'apartment',
            'image_path' => PortalMedia::upload($request->file('image'), 'facilities'),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Request $request, Facility $facility): View
    {
        $search = trim((string) $request->query('q', ''));
        $facilities = Facility::query()
            ->when($search !== '', fn ($q) => $q->whereLike('name', "%{$search}%"))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', [
            'facilities' => $facilities,
            'editing' => $facility,
            'search' => $search,
        ]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();

        $facility->update([
            'name' => $data['name'],
            'slug' => $data['name'] === $facility->name
                ? $facility->slug
                : Facility::generateUniqueSlug($data['name'], $facility->id),
            'category' => $data['category'],
            'location' => $data['location'] ?? null,
            'description' => $data['description'],
            'icon' => $data['icon'] ?? 'apartment',
            'image_path' => PortalMedia::upload($request->file('image'), 'facilities', $facility->image_path),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        PortalMedia::delete($facility->image_path);
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil dihapus.');
    }
}
