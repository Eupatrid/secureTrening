<?php

use App\RMVC\Route\Route;
use App\Http\Controller\PostController;
use App\Http\Controller\WatchController;

Route::get('/posts',[PostController::class, "index"])->name('post.index')->middleware('auth');
Route::get('/watch',[WatchController::class, "index"])->name('watch.index')->middleware('auth');
Route::post('/watch/insert',[WatchController::class, "store"])->name('watch.store')->middleware('auth');
Route::post('/posts',[PostController::class, "store"])->name('post.store')->middleware('auth');
Route::get('/posts/{post}',[PostController::class, "show"])->name('post.show')->middleware('auth');
Route::get('/api/names',  [WatchController::class, 'listNames'])->middleware('auth');
Route::get('/api/person', [WatchController::class, 'findByName'])->middleware('auth');