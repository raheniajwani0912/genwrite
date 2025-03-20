<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        $this->authorize('viewAny',Post::class);
        $this->authorize('viewAny',Category::class);
        $this->authorize('viewAny',Tag::class);
        $postsCount = Post::count();
        $categoryCount = Category::count();
        $tagCount = Tag::count();

        $categories = Category::withCount('posts')->get();
        $labels = $categories->pluck('name')->toArray();
        $data = $categories->pluck('posts_count')->toArray();

        return view('admin.dashboard', compact([
            'postsCount',
            'categoryCount',
            'tagCount',
            'labels',
            'data'
        ]));
    }
}
