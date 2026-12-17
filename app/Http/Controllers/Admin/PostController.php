<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Support\PortalMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Post::class);

        $type = $this->resolveType($request);
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $posts = Post::query()
            ->with('author')
            ->where('type', $type)
            ->when($search !== '', fn ($q) => $q->whereLike('title', "%{$search}%"))
            ->when(in_array($status, [Post::STATUS_DRAFT, Post::STATUS_PUBLISHED], true), fn ($q) => $q->where('status', $status))
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'editing' => null,
            'type' => $type,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        Gate::authorize('create', Post::class);

        $type = $this->resolveType($request);
        $data = $request->validated();

        $post = Post::create([
            'user_id' => $request->user()->id,
            'type' => $type,
            'title' => $data['title'],
            'slug' => Post::generateUniqueSlug($data['title']),
            'category' => $data['category'],
            'excerpt' => $data['excerpt'] ?? null,
            'content' => $data['content'],
            'status' => $data['status'],
            'published_at' => $data['status'] === Post::STATUS_PUBLISHED
                ? ($data['published_at'] ?? now())
                : null,
            'image_path' => PortalMedia::upload($request->file('image'), 'posts'),
        ]);

        return redirect()
            ->route($this->routeName($type, 'index'))
            ->with('status', ($type === Post::TYPE_ANNOUNCEMENT ? 'Pengumuman' : 'Berita')." \"{$post->title}\" berhasil ditambahkan.");
    }

    public function edit(Request $request, Post $post): View
    {
        Gate::authorize('update', $post);

        $type = $post->type;
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $posts = Post::query()
            ->with('author')
            ->where('type', $type)
            ->when($search !== '', fn ($q) => $q->whereLike('title', "%{$search}%"))
            ->when(in_array($status, [Post::STATUS_DRAFT, Post::STATUS_PUBLISHED], true), fn ($q) => $q->where('status', $status))
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'editing' => $post,
            'type' => $type,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        Gate::authorize('update', $post);

        $data = $request->validated();
        $publishedAt = $data['status'] === Post::STATUS_PUBLISHED
            ? ($data['published_at'] ?? $post->published_at ?? now())
            : null;

        $post->update([
            'title' => $data['title'],
            'slug' => $data['title'] === $post->title
                ? $post->slug
                : Post::generateUniqueSlug($data['title'], $post->id),
            'category' => $data['category'],
            'excerpt' => $data['excerpt'] ?? null,
            'content' => $data['content'],
            'status' => $data['status'],
            'published_at' => $publishedAt,
            'image_path' => PortalMedia::upload($request->file('image'), 'posts', $post->image_path),
        ]);

        return redirect()
            ->route($this->routeName($post->type, 'index'))
            ->with('status', ($post->type === Post::TYPE_ANNOUNCEMENT ? 'Pengumuman' : 'Berita').' berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);

        $type = $post->type;
        PortalMedia::delete($post->image_path);
        $post->delete();

        return redirect()
            ->route($this->routeName($type, 'index'))
            ->with('status', ($type === Post::TYPE_ANNOUNCEMENT ? 'Pengumuman' : 'Berita').' berhasil dihapus.');
    }

    private function resolveType(Request $request): string
    {
        return $request->routeIs('admin.announcements.*')
            ? Post::TYPE_ANNOUNCEMENT
            : Post::TYPE_NEWS;
    }

    private function routeName(string $type, string $action): string
    {
        $prefix = $type === Post::TYPE_ANNOUNCEMENT ? 'admin.announcements' : 'admin.posts';

        return "{$prefix}.{$action}";
    }
}
