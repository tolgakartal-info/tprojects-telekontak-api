<?php

use App\Http\Controllers\Api\V1\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json([
    'version' => 'v1',
    'status' => 'ok',
]));

//Route::apiResource('/', ContactController::class);