<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use App\Support\PortalMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $testimonials = Testimonial::query()
            ->when($search !== '', fn ($q) => $q->whereLike('name', "%{$search}%"))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.testimonials.index', [
            'testimonials' => $testimonials,
            'editing' => null,
            'search' => $search,
        ]);
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Testimonial::create([
            'name' => $data['name'],
            'role_label' => $data['role_label'],
            'quote' => $data['quote'],
            'photo_path' => PortalMedia::upload($request->file('photo'), 'testimonials'),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(Request $request, Testimonial $testimonial): View
    {
        $search = trim((string) $request->query('q', ''));
        $testimonials = Testimonial::query()
            ->when($search !== '', fn ($q) => $q->whereLike('name', "%{$search}%"))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.testimonials.index', [
            'testimonials' => $testimonials,
            'editing' => $testimonial,
            'search' => $search,
        ]);
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $request->validated();

        $testimonial->update([
            'name' => $data['name'],
            'role_label' => $data['role_label'],
            'quote' => $data['quote'],
            'photo_path' => PortalMedia::upload($request->file('photo'), 'testimonials', $testimonial->photo_path),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        PortalMedia::delete($testimonial->photo_path);
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil dihapus.');
    }
}
