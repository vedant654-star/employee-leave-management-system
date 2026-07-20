<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\LeaveTypeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function(){

    Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('registerSave', [AuthController::class, 'register'])->name('registerSave');
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('loginMatch', [AuthController::class, 'login'])->name('loginMatch');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboardPage'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});


Route::middleware(['auth', 'role:Admin'])->group(function () {

    // ADDED ->name('admin.dashboard')
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

});

Route::middleware(['auth', 'role:Manager'])->group(function () {

    // ADDED ->name('manager.dashboard')
    Route::get('/manager/dashboard', function () {
        return view('manager.dashboard');
    })->name('manager.dashboard');

    Route::get('/manager/leave-requests', [App\Http\Controllers\ManagerLeaveController::class, 'index'])
         ->name('manager.leave-requests.index');

         Route::put('/manager/leave-requests/{id}', [App\Http\Controllers\ManagerLeaveController::class, 'update'])
         ->name('manager.leave-requests.update');

});

Route::middleware(['auth', 'role:Employee'])->group(function () {

    // ADDED ->name('employee.dashboard')
    Route::get('/employee/dashboard', function () {
        return view('employee.dashboard');
    })->name('employee.dashboard');

    Route::resource('employee/leave-requests', LeaveRequestController::class)
         ->names('employee.leave-requests');

});

Route::middleware(['auth', 'role:Admin'])->group(function () {

    Route::resource('employees', EmployeeController::class);
    Route::resource('leave-types', LeaveTypeController::class);

});




