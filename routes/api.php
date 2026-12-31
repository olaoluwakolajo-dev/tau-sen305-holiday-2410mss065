<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\PostController;
use App\Http\Controllers\Api\V1\CommentController;

Route::prefix('v1')->name('api.v1.')->group(function () {

    // Health check
    Route::get('/health', function () {
        return response()->json([
            'success' => true,
            'message' => 'TAU SEN 305 API is running.',
        ]);
    })->name('health');

    // Public categories
    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');

    // Public posts
    Route::get('/posts', [PostController::class, 'index'])
        ->name('posts.index');

    Route::get('/posts/{id}', [PostController::class, 'show'])
        ->name('posts.show');

    // Authentication
    Route::prefix('auth')->name('auth.')->group(function () {

        Route::post('/register', [AuthController::class, 'register'])
            ->name('register');

        Route::post('/login', [AuthController::class, 'login'])
            ->name('login');

        Route::middleware('auth:api')->group(function () {

            Route::get('/me', [AuthController::class, 'me'])
                ->name('me');

            Route::post('/refresh', [AuthController::class, 'refresh'])
                ->name('refresh');

            Route::post('/logout', [AuthController::class, 'logout'])
                ->name('logout');
        });
    });

    // Protected post and comment management
    Route::middleware('auth:api')->group(function () {

        // Posts
        Route::post('/posts', [PostController::class, 'store'])
            ->name('posts.store');

        Route::put('/posts/{post}', [PostController::class, 'update'])
            ->name('posts.update');

        Route::patch('/posts/{post}', [PostController::class, 'update'])
            ->name('posts.patch');

        Route::delete('/posts/{post}', [PostController::class, 'destroy'])
            ->name('posts.destroy');

        // Comments
        Route::post('/posts/{post}/comments', [CommentController::class, 'store'])
            ->name('comments.store');

        Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
            ->name('comments.destroy');
    });
});

