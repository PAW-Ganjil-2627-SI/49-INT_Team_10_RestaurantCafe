
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AuthController;

// Redirect homepage
Route::get('/', function () {
    return redirect()->route('employee.index');
});

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Admin and staff can view employees
    Route::get('/employees', [EmployeeController::class, 'index'])
        ->name('employee.index');

    // Only admin can manage employees
    Route::middleware('role:admin')->group(function () {

        Route::get('/employees/create', [EmployeeController::class, 'create'])
            ->name('employee.create');

        Route::post('/employees', [EmployeeController::class, 'store'])
            ->name('employee.store');

        Route::get('/employees/{id}/edit', [EmployeeController::class, 'edit'])
            ->name('employee.edit');

        Route::put('/employees/{id}', [EmployeeController::class, 'update'])
            ->name('employee.update');

        Route::delete('/employees/{id}', [EmployeeController::class, 'destroy'])
            ->name('employee.destroy');
    });
});
