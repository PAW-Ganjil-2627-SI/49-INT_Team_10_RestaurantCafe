
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;

// Redirect homepage
Route::get('/', function () {
    return redirect()->route('employee.index');
});

// Guest routes
Route::middleware('guest')->group(function () {
   // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});

// ini buat Authenticated routes
Route::middleware('auth')->group(function () {

    // ini buat Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // ini buat Admin and staff can view employees
    Route::get('/employees', [EmployeeController::class, 'index'])
        ->name('employee.index');

    // Admin and staff can view suppliers
    Route::get('/suppliers', [SupplierController::class, 'index'])
        ->name('suppliers.index');

    // Only admin can manage employees
    Route::get('/menu', [MenuController::class, 'index'])
        ->name('menu.index');

    // ini buat akses Only admin jadi can manage employees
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
        Route::get('/menu/create', [MenuController::class, 'create'])
            ->name('menu.create');

        Route::post('/menu', [MenuController::class, 'store'])
            ->name('menu.store');

        Route::get('/menu/{menu}/edit', [MenuController::class, 'edit'])
            ->name('menu.edit');

        Route::put('/menu/{menu}', [MenuController::class, 'update'])
            ->name('menu.update');

        Route::delete('/menu/{menu}', [MenuController::class, 'destroy'])
            ->name('menu.destroy');
    });
});

Route::get('/api/suppliers', function () {
    return \App\Models\Supplier::all();
});