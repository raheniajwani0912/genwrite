<?php

namespace App\Providers;

use App\Http\Controllers\admin\PostsController;
use App\Http\Controllers\admin\TagsController;
use App\Models\Category;
use App\Models\Management;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use App\Observers\PostObserver;
use App\Policies\CategoryPolicy;
use App\Policies\ManagementPolicy;
use App\Policies\PostPolicy;
use App\Policies\TagPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Post::observe(PostObserver::class);
        Gate::policy(Post::class,PostPolicy::class);
        Gate::policy(Category::class,CategoryPolicy::class);
        Gate::policy(Tag::class,TagPolicy::class);
        Gate::policy(User::class,UserPolicy::class);
        Gate::policy(Management::class,ManagementPolicy::class);
    }
}
