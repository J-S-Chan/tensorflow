<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

// 博客系统路由
Route::resource('posts', PostController::class)->except(['create', 'show']);
Route::get('posts/create', [PostController::class, 'create'])->name('posts.create');
Route::get('posts/{slug}', [PostController::class, 'show'])->name('posts.show');

// 首页重定向到博客列表
Route::redirect('/', '/posts');

// 健康检查路由（可选）
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'message' => '系统运行正常',
        'timestamp' => now()->toDateTimeString()
    ]);
});