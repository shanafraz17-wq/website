<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\BreakingNewsController;
use App\Http\Controllers\Admin\MediaLibraryController;
use App\Http\Controllers\Admin\DomainController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\HomeController;
use App\Models\Category;

Auth::routes();

Route::name('frontend.')->group(function () {
    Route::get('/', [FrontendController::class, 'index'])->name('index');
    Route::get('/article/{article:slug}', [FrontendController::class, 'show'])->name('show');
    Route::get('/article/{article:slug}/amp', [FrontendController::class, 'showAmp'])->name('show.amp');
    Route::get('/category/{category:slug}', [FrontendController::class, 'category'])->name('category');
    Route::get('/search', [FrontendController::class, 'search'])->name('search');

    Route::get('/politics', [FrontendController::class, 'politics'])->name('politics');
    Route::get('/tamil-nadu', [FrontendController::class, 'tamilNadu'])->name('tamil-nadu');
    Route::get('/india', [FrontendController::class, 'india'])->name('india');
    Route::get('/world', [FrontendController::class, 'world'])->name('world');
    Route::get('/sports', [FrontendController::class, 'sports'])->name('sports');
    Route::get('/cinema', [FrontendController::class, 'cinema'])->name('cinema');
    Route::get('/technology', [FrontendController::class, 'technology'])->name('technology');
});

Route::post('/articles/{article}/comments', [CommentController::class, 'store'])->name('comments.store')->middleware('auth');

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'check_role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('tags', TagController::class);

    Route::get('articles', [ArticleController::class, 'index'])->name('articles.index')->middleware('permission:view-articles');
    Route::get('articles/create', [ArticleController::class, 'create'])->name('articles.create')->middleware('permission:create-articles');
    Route::post('articles', [ArticleController::class, 'store'])->name('articles.store')->middleware('permission:create-articles');
    Route::get('articles/{article}', [ArticleController::class, 'show'])->name('articles.show')->middleware('permission:view-articles');
    Route::get('articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit')->middleware('permission:edit-articles');
    Route::put('articles/{article}', [ArticleController::class, 'update'])->name('articles.update')->middleware('permission:edit-articles');
    Route::patch('articles/{article}', [ArticleController::class, 'update']);
    Route::delete('articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy')->middleware('permission:delete-articles');

    Route::post('articles/{article}/submit-for-review', [ArticleController::class, 'submitForReview'])->name('articles.submit-for-review')->middleware('permission:edit-articles');
    Route::post('articles/{article}/approve', [ArticleController::class, 'approve'])->name('articles.approve')->middleware('permission:publish-articles');
    Route::post('articles/{article}/reject', [ArticleController::class, 'reject'])->name('articles.reject')->middleware('permission:publish-articles');
    Route::post('articles/{article}/publish', [ArticleController::class, 'publish'])->name('articles.publish')->middleware('permission:publish-articles');

    Route::resource('breaking-news', BreakingNewsController::class);
    Route::resource('media-library', MediaLibraryController::class);
    Route::resource('domains', DomainController::class);
    Route::resource('settings', SettingController::class);
    Route::resource('activity-logs', ActivityLogController::class);
    Route::post('categories/reorder', [CategoryController::class, 'reorder'])->name('categories.reorder');
});