<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Post;
use App\Models\StudyProgram;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $publishedNewsCount = Post::query()
            ->where('type', Post::TYPE_NEWS)
            ->where('status', Post::STATUS_PUBLISHED)
            ->count();

        $publishedAnnouncementsCount = Post::query()
            ->where('type', Post::TYPE_ANNOUNCEMENT)
            ->where('status', Post::STATUS_PUBLISHED)
            ->count();

        $draftCount = Post::query()
            ->where('status', Post::STATUS_DRAFT)
            ->count();

        $programsCount = StudyProgram::query()->where('is_active', true)->count();
        $facilitiesCount = Facility::query()->where('is_active', true)->count();

        $recentPosts = Post::query()
            ->with('author')
            ->latest('updated_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'publishedNewsCount',
            'publishedAnnouncementsCount',
            'draftCount',
            'programsCount',
            'facilitiesCount',
            'recentPosts'
        ));
    }
}
