<?php

namespace App\Providers;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use App\Policies\AdminOnlyPolicy;
use App\Policies\PostPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Post::class, PostPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Page::class, AdminOnlyPolicy::class);
        Gate::policy(StudyProgram::class, AdminOnlyPolicy::class);
        Gate::policy(Facility::class, AdminOnlyPolicy::class);
        Gate::policy(HeroSlide::class, AdminOnlyPolicy::class);
        Gate::policy(Testimonial::class, AdminOnlyPolicy::class);
        Gate::policy(SiteLink::class, AdminOnlyPolicy::class);

        View::composer(['components.navbar', 'components.footer'], function ($view): void {
            $links = Schema::hasTable('site_links')
                ? SiteLink::active()->get()->groupBy('group')
                : collect();

            $view->with('topbarLinks', $links->get(SiteLink::GROUP_TOPBAR, collect()));
            $view->with('footerLinks', $links->get(SiteLink::GROUP_FOOTER, collect()));
        });
    }
}
