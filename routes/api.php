<?php

use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\CourseController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->middleware('auth:sanctum')->group(function () {

    Route::apiResource('students', StudentController::class);

    Route::apiResource('courses', CourseController::class);

});