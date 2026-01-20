<?php

// use App\Http\Controllers\controller_main;

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class,'all_products'])->name('main');

Route::get('/category/{category}', [CategoryController::class,'get_products'])->name('category.get_products');

Route::get('/posts', [PostController::class, 'index'])->name('post');

Route::post('/posts/create', [PostController::class, 'create'])->name('posts.create');

Route::post('/posts/delete', [PostController::class, 'delete'])->name('posts.delete');