<?php

use App\Http\Controllers\Dashboard\CategoryController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
});


Route::post('/crear', [CategoryController::class, 'crear'])->name('crear');

Route::group(['middleware' => [
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
]], function () {

    Route::get('/category', [CategoryController::class, 'category'])->name('category');
    Route::get('/category-create', [CategoryController::class, 'categoryCreate'])->name('categoryCreate');
    Route::post('/category-create', [CategoryController::class, 'categoryCreate'])->name('categoryCreate');
    Route::get('/update-category/{id}', [CategoryController::class, 'updatecategory'])->name('updatecategory');
    Route::put('/update-category/{id}', [CategoryController::class, 'updatecategory'])->name('updatecategory');
    Route::delete('/delete-category/{id}', [CategoryController::class, 'deleteCategory'])->name('deleteCategory');
});
