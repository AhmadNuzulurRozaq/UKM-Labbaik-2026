<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public / Visitor Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/article/{slug}', [HomeController::class, 'show'])->name('article.show');

/*
|--------------------------------------------------------------------------
| Admin / Protected Routes
|--------------------------------------------------------------------------
*/

// Redirect standard Breeze dashboard to our admin dashboard
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Article Management
    Route::get('/articles', [AdminController::class, 'manageArticle'])->name('manageArticle');
    Route::get('/articles/create', [AdminController::class, 'addArticle'])->name('addArticle');
    Route::post('/articles', [AdminController::class, 'storeArticle'])->name('storeArticle');
    Route::get('/articles/{id}/edit', [AdminController::class, 'editArticle'])->name('editArticle');
    Route::put('/articles/{id}', [AdminController::class, 'updateArticle'])->name('updateArticle');
    Route::delete('/articles/{id}', [AdminController::class, 'deleteArticle'])->name('deleteArticle');

    // Category Management
    Route::get('/categories', [AdminController::class, 'manageCategory'])->name('manageCategory');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('storeCategory');
    Route::get('/categories/{id}/edit', [AdminController::class, 'editCategory'])->name('editCategory');
    Route::put('/categories/{id}', [AdminController::class, 'updateCategory'])->name('updateCategory');
    Route::delete('/categories/{id}', [AdminController::class, 'deleteCategory'])->name('deleteCategory');
});

// Profile Management
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
