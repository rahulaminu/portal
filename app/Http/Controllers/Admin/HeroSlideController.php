<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;
use App\Support\PortalMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $slides = HeroSlide::query()
            ->when($search !== '', fn ($q) => $q->whereLike('title', "%{$search}%"))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.hero-slides.index', [
            'slides' => $slides,
            'editing' => null,
            'search' => $search,
        ]);
    }

    public function store(HeroSlideRequest $request): RedirectResponse
    {
        $data = $request->validated();

        HeroSlide::create([
            'badge' => $data['badge'] ?? null,
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'button_label' => $data['button_label'] ?? null,
            'button_url' => $data['button_url'] ?? null,
            'image_path' => PortalMedia::upload($request->file('image'), 'hero-slides'),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.hero-slides.index')->with('status', 'Slide hero berhasil ditambahkan.');
    }

    public function edit(Request $request, HeroSlide $heroSlide): View
    {
        $search = trim((string) $request->query('q', ''));
        $slides = HeroSlide::query()
            ->when($search !== '', fn ($q) => $q->whereLike('title', "%{$search}%"))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.hero-slides.index', [
            'slides' => $slides,
            'editing' => $heroSlide,
            'search' => $search,
        ]);
    }

    public function update(HeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        $data = $request->validated();

        $heroSlide->update([
            'badge' => $data['badge'] ?? null,
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'button_label' => $data['button_label'] ?? null,
            'button_url' => $data['button_url'] ?? null,
            'image_path' => PortalMedia::upload($request->file('image'), 'hero-slides', $heroSlide->image_path),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.hero-slides.index')->with('status', 'Slide hero berhasil diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        PortalMedia::delete($heroSlide->image_path);
        $heroSlide->delete();

        return redirect()->route('admin.hero-slides.index')->with('status', 'Slide hero berhasil dihapus.');
    }
}
