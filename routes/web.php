<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\admin\CategoriesController;
use App\Http\Controllers\admin\TagsController;
use App\Http\Controllers\BlogsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UsersController;
use App\Models\Tag;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/',[BlogsController::class,'blogs'])->name('frontend.home');
Route::get('/blogs/{slug}', [BlogsController::class, 'show'])->name('frontend.singleBlog');

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function(){
    Route::resource('tags',TagsController::class)->except(['show']);
    Route::resource('posts',PostsController::class);
    Route::resource('users',UsersController::class);
    Route::get('admin/categories', [CategoriesController::class, 'index'])->name('admin.categories.index');

    Route::get('admin/categories/create', [CategoriesController::class, 'create'])->name('admin.categories.create');

    Route::post('admin/categories', [CategoriesController::class, 'store'])->name('admin.categories.store');

    Route::get('admin/categories/{category}/edit',[CategoriesController::class,'edit'])->name('admin.categories.edit');

    Route::put('admin/categories/{category}', [CategoriesController::class, 'update'])->name('admin.categories.update');

    Route::delete('admin/categories/{category}', [CategoriesController::class, 'destroy'])->name('admin.categories.destroy');

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    });
});
Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
