<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $links = SiteLink::query()
            ->when($search !== '', fn ($q) => $q->whereLike('label', "%{$search}%"))
            ->orderBy('group')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.site-links.index', [
            'links' => $links,
            'editing' => null,
            'search' => $search,
        ]);
    }

    public function store(SiteLinkRequest $request): RedirectResponse
    {
        $data = $request->validated();

        SiteLink::create([
            'label' => $data['label'],
            'url' => $data['url'],
            'group' => $data['group'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan berhasil ditambahkan.');
    }

    public function edit(Request $request, SiteLink $siteLink): View
    {
        $search = trim((string) $request->query('q', ''));
        $links = SiteLink::query()
            ->when($search !== '', fn ($q) => $q->whereLike('label', "%{$search}%"))
            ->orderBy('group')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.site-links.index', [
            'links' => $links,
            'editing' => $siteLink,
            'search' => $search,
        ]);
    }

    public function update(SiteLinkRequest $request, SiteLink $siteLink): RedirectResponse
    {
        $data = $request->validated();

        $siteLink->update([
            'label' => $data['label'],
            'url' => $data['url'],
            'group' => $data['group'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan berhasil diperbarui.');
    }

    public function destroy(SiteLink $siteLink): RedirectResponse
    {
        $siteLink->delete();

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan berhasil dihapus.');
    }
}
