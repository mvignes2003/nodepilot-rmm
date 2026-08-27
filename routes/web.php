<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Machine Management routes
    Route::resource('machines', App\Http\Controllers\MachineController::class);

    // Machine Control actions
    Route::middleware(['can:machine_control'])->group(function () {
        Route::post('/machines/{machine}/wake', [App\Http\Controllers\MachineController::class, 'wake'])->name('machines.wake');
        Route::post('/machines/{machine}/restart', [App\Http\Controllers\MachineController::class, 'restart'])->name('machines.restart');
        Route::post('/machines/{machine}/shutdown', [App\Http\Controllers\MachineController::class, 'shutdown'])->name('machines.shutdown');
    });

    // Machine screenshots
    Route::middleware(['can:machine_viewAny'])->group(function () {
        Route::post('/machines/{machine}/screenshot', [App\Http\Controllers\MachineController::class, 'requestScreenshot'])->name('machines.screenshot');
        Route::get('/machines/{machine}/screenshot/latest', [App\Http\Controllers\MachineController::class, 'getLatestScreenshot'])->name('machines.screenshot.latest');
    });

    // Cluster Management routes
    Route::resource('clusters', App\Http\Controllers\ClusterController::class);
    Route::middleware(['can:cluster_control'])->group(function () {
        Route::post('/clusters/{cluster}/wake', [App\Http\Controllers\ClusterController::class, 'wake'])->name('clusters.wake');
        Route::post('/clusters/{cluster}/restart', [App\Http\Controllers\ClusterController::class, 'restart'])->name('clusters.restart');
        Route::post('/clusters/{cluster}/shutdown', [App\Http\Controllers\ClusterController::class, 'shutdown'])->name('clusters.shutdown');
    });

    // Agent Service download route
    Route::get('/agent/download', [App\Http\Controllers\AgentController::class, 'download'])
        ->middleware('can:download agent')
        ->name('agent.download');

    // Impersonation routes
    Route::impersonate();
});

Route::middleware(['auth', 'role:Super Admin'])->group(function () {
    // User Management (Admin only)
    Route::resource('users', UserController::class);

    // Role Management (Super Admin only)
    Route::resource('roles', RoleController::class);

    Route::resource('permissions', PermissionController::class);
});

require __DIR__ . '/auth.php';
