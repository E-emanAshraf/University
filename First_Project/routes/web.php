<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CountController;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\DepartmentsController;
use App\Http\Controllers\DoctorsController;
use App\Http\Controllers\EmployeesController;
use App\Http\Controllers\StudentsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [CountController::class, 'count'])->name("home");

Route::get('/debug-role', function () {
    return 'Current role: ' . session('role');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('doctors', DoctorsController::class);
    Route::resource('students', StudentsController::class);
    Route::resource('employees', EmployeesController::class);
    Route::resource('courses', CoursesController::class);
    Route::resource('departments', DepartmentsController::class);
});

Route::middleware(['auth','editor'])->group(function () {
    Route::resource('doctors', DoctorsController::class)->only(['create', 'store','index']);
    Route::resource('students', StudentsController::class)->only(['create', 'store','index']);
    Route::resource('employees', EmployeesController::class)->only(['create', 'store','index']);
    Route::resource('courses', CoursesController::class)->only(['create', 'store','index']);
    Route::resource('departments', DepartmentsController::class)->only(['create', 'store','index']);
});

Route::middleware(['auth'])->group(function () {
    Route::resource('doctors', DoctorsController::class)->only(['index']);
    Route::resource('students', StudentsController::class)->only(['index']);
    Route::resource('employees', EmployeesController::class)->only(['index']);
    Route::resource('courses', CoursesController::class)->only(['index']);
    Route::resource('departments', DepartmentsController::class)->only(['index']);
});

// =========================================
//  Breeze default routes
// =========================================
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
require __DIR__.'/auth.php';
