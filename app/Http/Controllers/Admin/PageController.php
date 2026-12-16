<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Support\PortalMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        $pages = Page::query()->orderBy('id')->get();
        $editing = $pages->first();

        return view('admin.pages.index', compact('pages', 'editing'));
    }

    public function edit(Page $page): View
    {
        $pages = Page::query()->orderBy('id')->get();

        return view('admin.pages.index', [
            'pages' => $pages,
            'editing' => $page,
        ]);
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $data = $request->validated();
        $meta = $page->meta ?? [];

        if ($page->slug === 'sambutan') {
            $meta['leader_name'] = $data['leader_name'] ?? '';
            $meta['leader_title'] = $data['leader_title'] ?? '';
        }

        if ($page->slug === 'visi-misi') {
            $meta['vision'] = $data['vision'] ?? '';
            $missions = array_values(array_filter(
                array_map('trim', preg_split("/\r\n|\n|\r/", (string) ($data['missions_text'] ?? '')))
            ));
            $meta['missions'] = $missions;
        }

        $page->update([
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'content' => $data['content'],
            'meta' => $meta,
            'image_path' => PortalMedia::upload($request->file('image'), 'pages', $page->image_path),
            'is_published' => $request->boolean('is_published', true),
        ]);

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('status', "Halaman \"{$page->title}\" berhasil diperbarui.");
    }
}
