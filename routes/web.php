<?php

use App\Http\Controllers\{HomeController,CategoryController,PostController,WriterController,PopularController};

Route::get('/', [HomeController::class,'index'])->name('home');
Route::get('/categories', [CategoryController::class,'index'])->name('categories.index');
Route::get('/category/{slug}', [CategoryController::class,'show'])->name('categories.show');

Route::get('/posts/{slug}', [PostController::class,'show'])->name('posts.show');

Route::get('/writers', [WriterController::class,'index'])->name('writers.index');
Route::get('/writers/{writer}', [WriterController::class,'show'])->name('writers.show');

Route::view('/about', 'about')->name('about');

Route::get('/popular', [PopularController::class,'index'])->name('popular.index'); // optional challenge
