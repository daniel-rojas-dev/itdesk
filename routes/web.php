<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\TechnicianController;
use Illuminate\Support\Facades\Route;

// Guest routes (Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
});

// Logout (any authenticated user)
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Authenticated & active routes
Route::middleware(['auth', 'active'])->group(function () {
    // Role-aware dashboard entry point
    Route::get('/', [IndexController::class, 'index'])->name('dashboard');

    // Employee module
    Route::prefix('employee')
        ->name('employee.')
        ->middleware('role:employee')
        ->group(function () {
            Route::get('/assets', [EmployeeController::class, 'assets'])->name('assets.index');

            Route::get('/tickets', [EmployeeController::class, 'tickets'])->name('tickets.index');
            Route::get('/tickets/create', [EmployeeController::class, 'createTicket'])->name('tickets.create');
            Route::post('/tickets', [EmployeeController::class, 'storeTicket'])->name('tickets.store');
            Route::get('/tickets/{ticket}', [EmployeeController::class, 'showTicket'])->name('tickets.show');
            Route::post('/tickets/{ticket}/comments', [EmployeeController::class, 'storeComment'])->name('tickets.comments.store');
        });

    // Technician & Admin operations module
    Route::prefix('tech')
        ->name('tech.')
        ->middleware('role:technician,admin')
        ->group(function () {
            // Killer feature: quick serial lookup
            Route::get('/serial-lookup', [TechnicianController::class, 'lookupSerial'])->name('serial-lookup');

            // Ticket queue & handling
            Route::get('/tickets', [TechnicianController::class, 'tickets'])->name('tickets.index');
            Route::get('/tickets/{ticket}', [TechnicianController::class, 'showTicket'])->name('tickets.show');
            Route::put('/tickets/{ticket}', [TechnicianController::class, 'updateTicket'])->name('tickets.update');
            Route::post('/tickets/{ticket}/comments', [TechnicianController::class, 'storeComment'])->name('tickets.comments.store');

            // Hardware assets CRUD
            Route::get('/assets', [TechnicianController::class, 'assets'])->name('assets.index');
            Route::get('/assets/create', [TechnicianController::class, 'createAsset'])->name('assets.create');
            Route::post('/assets', [TechnicianController::class, 'storeAsset'])->name('assets.store');
            Route::get('/assets/{asset}/edit', [TechnicianController::class, 'editAsset'])->name('assets.edit');
            Route::put('/assets/{asset}', [TechnicianController::class, 'updateAsset'])->name('assets.update');
            Route::delete('/assets/{asset}', [TechnicianController::class, 'destroyAsset'])->name('assets.destroy');

            //Reports
            Route::get('/assets/{asset}/pdf', [TechnicianController::class, 'assetSheetPdf'])->name('assets.pdf');
        });

    // Admin module
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {
            // Users
            Route::get('/users', [AdminController::class, 'users'])->name('users.index');
            Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
            Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
            Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
            Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
            Route::patch('/users/{user}/toggle-status', [AdminController::class, 'toggleUserStatus'])->name('users.toggle-status');

            // Departments
            Route::get('/departments', [AdminController::class, 'departments'])->name('departments.index');
            Route::post('/departments', [AdminController::class, 'storeDepartment'])->name('departments.store');
            Route::put('/departments/{department}', [AdminController::class, 'updateDepartment'])->name('departments.update');
            Route::delete('/departments/{department}', [AdminController::class, 'destroyDepartment'])->name('departments.destroy');

            // PDF Reports
            Route::get('/reports', [AdminController::class, 'reports'])->name('reports.index');
            Route::get('/reports/tickets', [AdminController::class, 'ticketsReport'])->name('reports.tickets');
            Route::get('/reports/assets', [AdminController::class, 'assetsReport'])->name('reports.assets');
        });
});