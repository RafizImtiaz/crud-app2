<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// Public routes (accessible without authentication)
Route::get('/', function () {
    return view('welcome');
});

Route::get('posts', [PostController::class, 'index'])->name('posts.index');
Route::get('posts/{post}', [PostController::class, 'show'])->name('posts.show');

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Post CRUD routes (customized to avoid public index/show overlap)
    Route::resource('posts', PostController::class)->except(['index', 'show']);
    Route::post('posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('posts/{id}/force', [PostController::class, 'forceDestroy'])->name('posts.forceDestroy');
    Route::post('posts/{id}/restore', [PostController::class, 'restore'])->name('posts.restore');

    // Admin panel routes
    Route::prefix('admin')->group(function () {
        Route::get('users', [AdminController::class, 'users'])->name('admin.users');
        Route::get('users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
        Route::patch('users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
        Route::delete('users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
        Route::patch('users/{user}/role', [AdminController::class, 'updateRole'])->name('admin.updateRole');

        // Unified post management with filter option
        Route::get('posts/manage', [AdminController::class, 'managePosts'])->name('admin.posts.manage');
        Route::get('posts', [AdminController::class, 'posts'])->name('admin.posts'); // Default to all posts
        Route::get('archived', [AdminController::class, 'archivedPosts'])->name('admin.archived');
        Route::get('editor-posts', [AdminController::class, 'editorPosts'])->name('admin.editor.posts');
        // Inside Route::prefix('admin')->group(function () { ...
        Route::get('editor-posts', [AdminController::class, 'editorPosts'])->name('admin.editor.posts');
        Route::get('posts/{post}/edit', [AdminController::class, 'editPost'])->name('admin.posts.edit');
        Route::delete('posts/{post}', [AdminController::class, 'destroyPost'])->name('admin.posts.destroy');
        // ... existing routes ...
    });
});

require __DIR__.'/auth.php';
