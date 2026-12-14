<?php

use App\Http\Controllers\Api\V2\ContactController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json([
    'version' => 'v2',
    'status' => 'ok',
]));

/*
Route::apiResource('contacts', ContactController::class);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
*/