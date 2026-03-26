<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TimeLogController;
use App\Http\Controllers\TrainerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('permission:view_dashboard')
        ->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Trainers CRUD
    Route::get('/trainers', [TrainerController::class, 'index'])
        ->middleware('permission:view_trainers')
        ->name('trainers.index');
    Route::get('/trainers/create', [TrainerController::class, 'create'])
        ->middleware('permission:create_trainer')
        ->name('trainers.create');
    Route::post('/trainers', [TrainerController::class, 'store'])
        ->middleware('permission:create_trainer')
        ->name('trainers.store');
    Route::get('/trainers/{trainer}/edit', [TrainerController::class, 'edit'])
        ->middleware('permission:edit_trainer')
        ->name('trainers.edit');
    Route::put('/trainers/{trainer}', [TrainerController::class, 'update'])
        ->middleware('permission:edit_trainer')
        ->name('trainers.update');
    Route::delete('/trainers/{trainer}', [TrainerController::class, 'destroy'])
        ->middleware('permission:delete_trainer')
        ->name('trainers.destroy');

    // Roles CRUD
    Route::get('/roles', [RoleController::class, 'index'])
        ->middleware('permission:view_roles')
        ->name('roles.index');
    Route::get('/roles/create', [RoleController::class, 'create'])
        ->middleware('permission:create_role')
        ->name('roles.create');
    Route::post('/roles', [RoleController::class, 'store'])
        ->middleware('permission:create_role')
        ->name('roles.store');
    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])
        ->middleware('permission:edit_role')
        ->name('roles.edit');
    Route::put('/roles/{role}', [RoleController::class, 'update'])
        ->middleware('permission:edit_role')
        ->name('roles.update');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
        ->middleware('permission:delete_role')
        ->name('roles.destroy');

    // Permissions CRUD
    Route::get('/permissions', [PermissionController::class, 'index'])
        ->middleware('permission:view_permissions')
        ->name('permissions.index');
    Route::get('/permissions/create', [PermissionController::class, 'create'])
        ->middleware('permission:create_permission')
        ->name('permissions.create');
    Route::post('/permissions', [PermissionController::class, 'store'])
        ->middleware('permission:create_permission')
        ->name('permissions.store');
    Route::get('/permissions/{permission}/edit', [PermissionController::class, 'edit'])
        ->middleware('permission:edit_permission')
        ->name('permissions.edit');
    Route::put('/permissions/{permission}', [PermissionController::class, 'update'])
        ->middleware('permission:edit_permission')
        ->name('permissions.update');
    Route::delete('/permissions/{permission}', [PermissionController::class, 'destroy'])
        ->middleware('permission:delete_permission')
        ->name('permissions.destroy');

    // Time logs
    Route::get('/trainers/{trainer}/time-logs', [TimeLogController::class, 'index'])
        ->middleware('permission:view_logs')
        ->name('trainers.time-logs.index');
    Route::get('/trainers/{trainer}/time-logs/create', [TimeLogController::class, 'create'])
        ->middleware('permission:create_time_log')
        ->name('trainers.time-logs.create');
    Route::post('/trainers/{trainer}/time-logs', [TimeLogController::class, 'store'])
        ->middleware('permission:create_time_log')
        ->name('trainers.time-logs.store');
    Route::get('/time-logs/{timeLog}/edit', [TimeLogController::class, 'edit'])
        ->middleware('permission:edit_time_log')
        ->name('time-logs.edit');
    Route::put('/time-logs/{timeLog}', [TimeLogController::class, 'update'])
        ->middleware('permission:edit_time_log')
        ->name('time-logs.update');
    Route::delete('/time-logs/{timeLog}', [TimeLogController::class, 'destroy'])
        ->middleware('permission:delete_time_log')
        ->name('time-logs.destroy');
});

require __DIR__.'/auth.php';
