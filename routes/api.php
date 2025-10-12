<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\BlogCategoryController;
use App\Http\Controllers\API\BlogPostController;
use App\Http\Controllers\TestApiController;
use App\Http\Controllers\StudentApiController;
use App\Http\Controllers\API\CommentController;
use App\Http\Controllers\API\LikeController;

Route::get('/test', [TestApiController::class, 'test'])->name('test-api');
Route::apiResource('students', StudentApiController::class);

Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Public routes
Route::get('categories', [BlogCategoryController::class, 'index']);
Route::get('posts', [BlogPostController::class, 'index']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::apiResource('categories', BlogCategoryController::class)->except(['index']);
    Route::apiResource('posts', BlogPostController::class)->except(['index'])->middleware(['role:admin,author']);
    Route::post('/blog-post-image/{post}', [BlogPostController::class, 'blogPostImage'])->name('blog-post-image')->middleware(['role:admin,author']);
    Route::post('/post/react', [LikeController::class, 'react'])->name('react');

    Route::apiResource('comments', CommentController::class);

    Route::get('comments', [CommentController::class, 'index'])->name('index')->middleware(['role:admin']);

    Route::post('/comments/change-status', [CommentController::class, 'changeStatus'])->name('changeStatus')->middleware(['role:admin']);

    Route::get('comments/{comment}', [CommentController::class, 'destroy'])->name('destroy')->middleware(['role:admin']);



});

Route::get('categories', [BlogCategoryController::class, 'index']);
Route::get('posts', [BlogPostController::class, 'index']);
Route::get('/post/reactions/{post}', [LikeController::class, 'reactions'])->name('reactions');
Route::get('/comments/{comment}', [CommentController::class, 'show']);
