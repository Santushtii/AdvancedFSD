
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;

// Public home page
Route::get('/', function () {
    return view('welcome');
});

// Routes accessible only to visitors who are NOT logged in
Route::middleware('guest')->group(function () {

    // Display login form
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    // Process login form
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    // Display registration form
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    // Process registration form
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');
});

// Routes accessible only to authenticated users
Route::middleware('auth')->group(function () {

    // Logout must use POST
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get(
    '/courses/search',
    [CourseController::class, 'search']
    )->name('courses.search');

    // Course routes
    Route::resource('courses', CourseController::class);

    Route::get(
    '/students/data',
    [StudentController::class, 'data']
    )->name('students.data');
    
    // Student routes
    Route::resource('students', StudentController::class);
});
