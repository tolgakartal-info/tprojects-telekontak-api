<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/', function () {
        return response()->json([
            'name' => 'TelekontakAPI',
            'version' => 'v1',
            'status' => 'ok',
        ]);
    });

    Route::get('/health', function () {
        return response()->json([
            'version' => 'health',
            'status' => 'ok',
        ]);
    });

    Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
        return $request->user();
    });
});

Route::prefix('v2')->group(function () {
    Route::get('/', function () {
        return response()->json([
            'name' => 'TelekontakAPI',
            'version' => 'v2',
            'status' => 'ok',
        ]);
    });

    Route::get('/health', function () {
        return response()->json([
            'version' => 'v2',
            'status' => 'ok',
        ]);
    });

    Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
        return $request->user();
    });
});