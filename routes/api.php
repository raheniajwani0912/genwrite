<?php

use App\Http\Controllers\admin\PostsController;
use Illuminate\Support\Facades\Route;

Route::post('/posts/{token}/generate-ai', [PostsController::class, 'generateAI'])->name('admin.posts.generateAI');
