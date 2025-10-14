<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\BlogCategoryController;
use App\Http\Controllers\API\BlogPostController;
use App\Http\Controllers\API\CommentController;
use App\Http\Controllers\API\LikeController;
use App\Http\Controllers\StudentApiController;
use App\Http\Controllers\TestApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// First API Route for testing

Route::get('/test', [TestApiController::class, 'test'])->name('test-api');

Route::apiResource('/students', StudentApiController::class);

Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::group(['middleware' => 'auth:sanctum'], function(){
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    // Blog Category Routes
    Route::apiResource('categories', BlogCategoryController::class)->middleware(['role:admin']);
    //Blog Posts Routes
    Route::apiResource('posts', BlogPostController::class)->middleware(['role:admin,author']);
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
