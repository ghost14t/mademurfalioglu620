<?php

use App\Http\Controllers\Api\BlogApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Ek özellik #51: Herkese açık REST API (v1)
Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::get('/blogs', [BlogApiController::class, 'index'])->name('blogs.index');
    Route::get('/blogs/{slug}', [BlogApiController::class, 'show'])->name('blogs.show');
    Route::get('/categories', [BlogApiController::class, 'categories'])->name('categories.index');
    Route::get('/stats', [BlogApiController::class, 'stats'])->name('stats');
});
