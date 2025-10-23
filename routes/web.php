<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AssetController;
use App\Http\Controllers\AuthController;

// 游戏页面路由（无需认证）
Route::get('/game', function () {
    return view('game');
})->name('game.page');

// 魔术链接路由
Route::get('/magic-link/{token}', [AuthController::class, 'handleMagicLink'])->name('magic.link');

// 需要认证的路由
Route::middleware('auth.token')->group(function () {
    Route::get('/', function () {
        return view('hello');
    });

    Route::get('/assets', function () {
        return view('assets');
    });

    Route::get('/assets/create', function () {
        return view('asset-create');
    });
});

// API路由 - 不使用web中间件以避免CSRF问题
Route::prefix('api')->group(function () {
    Route::get('/magic-link', [AuthController::class, 'generateMagicLink']);
    
    Route::get('/providers', [AssetController::class, 'getProviders']);
    Route::get('/providers/search', [AssetController::class, 'searchProviders']);
    Route::get('/accounts/search', [AssetController::class, 'searchAccounts']);
    Route::get('/regions/search', [AssetController::class, 'searchRegions']);
    Route::get('/panel-prefixes', [AssetController::class, 'getPanelPrefixes']);
    Route::get('/filter-options', [AssetController::class, 'getFilterOptions']);
    Route::get('/assets', [AssetController::class, 'index']);
    Route::post('/assets', [AssetController::class, 'store']);
    Route::get('/assets/{id}', [AssetController::class, 'show']);
    Route::put('/assets/{id}', [AssetController::class, 'update']);
    Route::delete('/assets/{id}', [AssetController::class, 'destroy']);
});
