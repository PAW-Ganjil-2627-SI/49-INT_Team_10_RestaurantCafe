
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\SupplierController;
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

    // Admin and staff can view suppliers
    Route::get('/suppliers', [SupplierController::class, 'index'])
        ->name('suppliers.index');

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

        Route::get('/suppliers/create', [SupplierController::class, 'create'])
            ->name('suppliers.create');

        Route::post('/suppliers', [SupplierController::class, 'store'])
            ->name('suppliers.store');

        Route::get('/suppliers/{supplier}/edit', [SupplierController::class, 'edit'])
            ->name('suppliers.edit');

        Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])
            ->name('suppliers.update');

        Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])
            ->name('suppliers.destroy');
    });
});

Route::get('/api/suppliers', function () {
    return \App\Models\Supplier::all();
});