<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Public homepage
Route::get('/', function () {
    return view('welcome');
});

// Routes for guests (not logged in)
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister']);

    Route::post('/register', [AuthController::class, 'register']);

});

// Routes for authenticated users
Route::middleware('auth')->group(function () {

    Route::get('/students/data', [StudentController::class, 'data'])
    ->name('students.data');
    
    Route::resource('students', StudentController::class);

    Route::get('/courses/search', [CourseController::class, 'search'])
    ->name('courses.search');

    Route::resource('courses', CourseController::class);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
