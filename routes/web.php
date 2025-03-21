<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\admin\CategoriesController;
use App\Http\Controllers\admin\TagsController;
use App\Http\Controllers\BlogsController;
use App\Http\Controllers\CommentsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ManagementsController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\ProfilesController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes();
Route::get('/',[BlogsController::class,'blogs'])->name('frontend.home');
Route::get('/blogs/{slug}', [BlogsController::class, 'show'])->name('frontend.singleBlog');
Route::get('/blogs/categories/{category}', [BlogsController::class, 'showByCategory'])->name('frontend.showByCategory');
Route::get('/blogs/users/{user}', [BlogsController::class, 'showByUser'])->name('frontend.showByUser');
Route::get('/blogs/tags/{tag}', [BlogsController::class, 'showByTag'])->name('frontend.showByTag');
Route::post('/comments/reply/{comment}', [CommentsController::class, 'reply'])->name('comments.reply');
Route::post('/comments/{comment}/approve', [CommentsController::class, 'approve'])->name('comments.approve');
Route::post('/comments/{comment}', [CommentsController::class, 'disapprove'])->name('comments.disapprove');

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function(){
    Route::resource('tags',TagsController::class)->except(['show']);
    Route::resource('posts',PostsController::class);
    Route::resource('users',UsersController::class);
    Route::resource('profile',ProfilesController::class);
    Route::get('categories', [CategoriesController::class, 'index'])->name('categories.index');

    Route::get('categories/create', [CategoriesController::class, 'create'])->name('categories.create');

    Route::post('categories', [CategoriesController::class, 'store'])->name('categories.store');

    Route::get('categories/{category}/edit',[CategoriesController::class,'edit'])->name('categories.edit');

    Route::put('categories/{category}', [CategoriesController::class, 'update'])->name('categories.update');

    Route::delete('categories/{category}', [CategoriesController::class, 'destroy'])->name('categories.destroy');

    Route::get( 'dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get( 'notifications', [CommentsController::class, 'notifications'])->name('notifications');

    Route::get( 'management', [ManagementsController::class, 'index'])->name('management.index');

    Route::post('management/{user}', [ManagementsController::class, 'store'])->name('management.store');

    Route::post('management/{user}/remove-admin', [ManagementsController::class, 'destroy'])
    ->name('management.destroy');

});

Route::middleware(['auth'])->group(function(){
    Route::get('/subscriptions',[SubscriptionsController::class,'showPlan'])->name('subscriptions.index');

    Route::get('/subscriptions/{planId}/checkout',[SubscriptionsController::class,'createCheckoutSession'])->name('subscriptions.checkout');

    Route::get('/subscriptions/success/{planId}',[SubscriptionsController::class,'success'])->name('subscription.success');

    Route::get('/subscriptions/cancel',[SubscriptionsController::class,'cancel'])->name('subscription.cancel');
});


Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::resource('subscribers', SubscriberController::class)->only(['store']);

Route::resource('comments', CommentsController::class);
