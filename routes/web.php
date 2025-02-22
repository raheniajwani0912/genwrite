<?php

use App\Http\Controllers\admin\CategoriesController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('admin/categories', [CategoriesController::class, 'index']);
Route::get('admin/categories/create', [CategoriesController::class, 'create']);
Route::post('admin/categories', [CategoriesController::class, 'store']);

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
});
