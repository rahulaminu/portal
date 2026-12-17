<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function home(): View
    {
        $slides = HeroSlide::active()->get();
        $welcomePage = Page::query()->where('slug', 'sambutan')->where('is_published', true)->first();
        $news = Post::published()
            ->ofType(Post::TYPE_NEWS)
            ->latest('published_at')
            ->limit(4)
            ->get();
        $announcements = Post::published()
            ->ofType(Post::TYPE_ANNOUNCEMENT)
            ->latest('published_at')
            ->limit(3)
            ->get();
        $programs = StudyProgram::active()->limit(4)->get();
        $facilities = Facility::active()->limit(4)->get();
        $testimonials = Testimonial::active()->limit(3)->get();

        return view('portal.home', compact(
            'slides',
            'welcomePage',
            'news',
            'announcements',
            'programs',
            'facilities',
            'testimonials'
        ));
    }

    public function profile(): View
    {
        $visionPage = Page::query()->where('slug', 'visi-misi')->where('is_published', true)->first();
        $welcomePage = Page::query()->where('slug', 'sambutan')->where('is_published', true)->first();

        return view('portal.profile', compact('visionPage', 'welcomePage'));
    }

    public function programs(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $degree = trim((string) $request->query('jenjang', ''));

        $programs = StudyProgram::active()
            ->when($search !== '', fn ($query) => $query->where(fn ($q) => $q
                ->whereLike('name', "%{$search}%")
                ->orWhereLike('faculty', "%{$search}%")
                ->orWhereLike('code', "%{$search}%")
                ->orWhereLike('description', "%{$search}%")
            ))
            ->when($degree !== '', fn ($query) => $query->where('degree', $degree))
            ->paginate(9)
            ->withQueryString();

        return view('portal.programs', compact('programs', 'search', 'degree'));
    }

    public function facilities(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $facilities = Facility::active()
            ->when($search !== '', fn ($query) => $query->where(fn ($q) => $q
                ->whereLike('name', "%{$search}%")
                ->orWhereLike('category', "%{$search}%")
                ->orWhereLike('description', "%{$search}%")
            ))
            ->paginate(8)
            ->withQueryString();

        return view('portal.facilities', compact('facilities', 'search'));
    }

    public function posts(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $type = trim((string) $request->query('tipe', ''));

        $posts = Post::published()
            ->with('author')
            ->when(in_array($type, [Post::TYPE_NEWS, Post::TYPE_ANNOUNCEMENT], true), fn ($q) => $q->where('type', $type))
            ->when($search !== '', fn ($query) => $query->where(fn ($q) => $q
                ->whereLike('title', "%{$search}%")
                ->orWhereLike('excerpt', "%{$search}%")
                ->orWhereLike('content', "%{$search}%")
                ->orWhereLike('category', "%{$search}%")
            ))
            ->latest('published_at')
            ->paginate(8)
            ->withQueryString();

        $activePost = $posts->first();

        return view('portal.posts', compact('posts', 'activePost', 'search', 'type'));
    }

    public function showPost(Request $request, Post $post): View
    {
        if ($post->status !== Post::STATUS_PUBLISHED && ! $request->user()) {
            abort(404);
        }

        $post->load('author');
        $search = trim((string) $request->query('q', ''));
        $type = trim((string) $request->query('tipe', ''));

        $posts = Post::published()
            ->with('author')
            ->when(in_array($type, [Post::TYPE_NEWS, Post::TYPE_ANNOUNCEMENT], true), fn ($q) => $q->where('type', $type))
            ->when($search !== '', fn ($query) => $query->where(fn ($q) => $q
                ->whereLike('title', "%{$search}%")
                ->orWhereLike('excerpt', "%{$search}%")
                ->orWhereLike('category', "%{$search}%")
            ))
            ->latest('published_at')
            ->paginate(8)
            ->withQueryString();

        return view('portal.posts', [
            'posts' => $posts,
            'activePost' => $post,
            'search' => $search,
            'type' => $type,
        ]);
    }
}
