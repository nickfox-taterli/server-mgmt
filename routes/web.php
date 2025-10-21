<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AssetController;

Route::get('/', function () {
    return view('hello');
});

Route::get('/assets', function () {
    return view('assets');
});

Route::get('/assets/create', function () {
    return view('asset-create');
});

// API路由 - 不使用web中间件以避免CSRF问题
Route::prefix('api')->group(function () {
    Route::get('/providers', [AssetController::class, 'getProviders']);
    Route::get('/providers/search', [AssetController::class, 'searchProviders']);
    Route::get('/accounts/search', [AssetController::class, 'searchAccounts']);
    Route::get('/regions/search', [AssetController::class, 'searchRegions']);
    Route::get('/panel-prefixes', [AssetController::class, 'getPanelPrefixes']);
    Route::get('/assets', [AssetController::class, 'index']);
    Route::post('/assets', [AssetController::class, 'store']);
    Route::get('/assets/{id}', [AssetController::class, 'show']);
    Route::put('/assets/{id}', [AssetController::class, 'update']);
    Route::delete('/assets/{id}', [AssetController::class, 'destroy']);
});
