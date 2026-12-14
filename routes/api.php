<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\LessonController;
use App\Http\Controllers\Api\NoteController;
use App\Http\Controllers\Api\GradeController;
 

Route::middleware('auth:sanctum')->group(function () { 
});