<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\InteractionController;
use App\Http\Controllers\PasswordResetController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CommunityController::class, 'index'])->name('home');
Route::get('/members', [CommunityController::class, 'directory'])->name('members.index');
Route::get('/members/{user}', [CommunityController::class, 'profile'])->name('members.show');
Route::get('/categories', [CommunityController::class, 'categories'])->name('categories.index');
Route::get('/categories/{category:slug}', [CommunityController::class, 'category'])->name('categories.show');
Route::get('/tags', [CommunityController::class, 'tags'])->name('tags.index');
Route::get('/tags/{tag:slug}', [CommunityController::class, 'tag'])->name('tags.show');

Route::view('/hakkinda', 'pages.about')->name('pages.about');
Route::view('/kurallar', 'pages.rules')->name('pages.rules');
Route::view('/gizlilik', 'pages.privacy')->name('pages.privacy');

Route::middleware('guest')->group(function (): void {
    Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'email'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'form'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->middleware('throttle:5,1')->name('password.update');
    Route::get('/register', [AuthController::class, 'create'])->name('register');
    Route::post('/register', [AuthController::class, 'store'])->middleware('throttle:5,1');
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:8,1');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/posts/create', [CommunityController::class, 'create'])->name('posts.create');
    Route::post('/posts', [CommunityController::class, 'store'])->middleware('throttle:10,1')->name('posts.store');
    Route::get('/posts/{post:slug}/edit', [CommunityController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [CommunityController::class, 'update'])->middleware('throttle:20,1')->name('posts.update');
    Route::delete('/posts/{post}', [CommunityController::class, 'destroy'])->name('posts.destroy');
    Route::get('/bookmarks', [CommunityController::class, 'bookmarks'])->name('bookmarks.index');
    Route::post('/members/{user}/follow', [CommunityController::class, 'toggleFollow'])->middleware('throttle:30,1')->name('members.follow');
    Route::post('/posts/{post}/comments', [InteractionController::class, 'comment'])->middleware('throttle:20,1')->name('comments.store');
    Route::post('/posts/{post}/reaction', [InteractionController::class, 'react'])->name('posts.react');
    Route::post('/posts/{post}/bookmark', [InteractionController::class, 'bookmark'])->name('posts.bookmark');
    Route::post('/posts/{post}/tags', [InteractionController::class, 'tag'])->name('posts.tags');
});

Route::middleware('auth')->prefix('admin/community')->name('community.admin.')->group(function (): void {
    Route::get('/members', [CommunityController::class, 'members'])->name('members');
    Route::patch('/members/{user}/role', [CommunityController::class, 'updateRole'])->name('members.role');
    Route::get('/comments/pending', [CommunityController::class, 'pendingComments'])->name('comments.pending');
    Route::patch('/comments/{comment}', [CommunityController::class, 'moderateComment'])->name('comments.moderate');
});

Route::get('/posts/{post:slug}', [CommunityController::class, 'show'])->name('posts.show');
