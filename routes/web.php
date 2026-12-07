<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/post/{post}', [PostController::class, 'show'])->name('post.show');

Route::middleware('auth')->group(function () {
    Route::get('/add-post', [PostController::class, 'create'])->name('post.create');
    Route::post('/add-post', [PostController::class, 'store'])->name('post.store');
    Route::post('/post/{post}/comment', [CommentController::class, 'store'])->name('comment.store');
    Route::get('/home', [HomeController::class, 'index'])->name('home');
});

Auth::routes();
