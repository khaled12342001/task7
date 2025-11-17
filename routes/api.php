<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\Admin\PostAdminController;
use App\Http\Controllers\Api\Admin\CategoryAdminController;
use App\Http\Controllers\Api\Admin\CommentAdminController;
use App\Http\Controllers\Api\CommentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//AUTH

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);
//GLOBALCONTENT
Route::get('/posts', [PostController::class, 'index']);
 Route::get('/posts/{id}', [PostController::class, 'show']);


Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout',[AuthController::class,'logout']);

    // USER 
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    //  COMMENTS FOR USERS 
    Route::post('/posts/{postId}/comments', [CommentController::class, 'store']);
    Route::delete('/comments/{id}', [CommentController::class, 'destroy']);

    // Comments Admin
    Route::get('/admin/comments', [CommentAdminController::class, 'index']);
    Route::put('/admin/comments/{id}/approve', [CommentAdminController::class, 'approve']);
    Route::delete('/admin/comments/{id}', [CommentAdminController::class, 'destroy']);

    //  ADMIN POSTS
    Route::get('/admin/posts', [PostAdminController::class, 'index']);
    Route::post('/admin/posts', [PostAdminController::class, 'store']);
    Route::put('/admin/posts/{id}', [PostAdminController::class, 'update']);
    Route::delete('/admin/posts/{id}', [PostAdminController::class, 'destroy']);

    // ADMIN CATEGORY 
   
    Route::post('/admin/categories', [CategoryAdminController::class, 'store']);
    Route::get('/admin/categories', [CategoryAdminController::class, 'index']);
    Route::put('/admin/categories/{id}', [CategoryAdminController::class, 'update']);
    Route::delete('/admin/categories/{id}', [CategoryAdminController::class, 'destroy']);

});