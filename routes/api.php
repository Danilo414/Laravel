<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PostsController;

Route::get('/posts', [PostsController::class, 'getAllPosts']);

Route::get('/post-detail/{id}', [PostsController::class, 'getPostById']);

Route::post('/create-post', [PostsController::class, 'store']);

Route::post('/update/{id}', [PostsController::class, 'update']);

Route::delete('/delete/{id}', action: [PostsController::class, 'delete']);