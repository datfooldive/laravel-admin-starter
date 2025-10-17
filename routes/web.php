<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes(['register' => false, 'reset' => false, 'email' => false]);

Route::post('/logout', [UserController::class, 'logoutAs'])->name('logout');

Route::group(['middleware' => ['auth']], function () {
    Route::middleware(['can:view_dashboard'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    });

    Route::middleware(['role:superadmin'])->group(function () {
        Route::resource('role', RoleController::class);
        Route::get('role/{role}/permissions/edit', [RoleController::class, 'editPermissions'])->name('role.permissions.edit');
        Route::put('role/{role}/permissions', [RoleController::class, 'updatePermissions'])->name('role.permissions.update');
        Route::resource('permission', PermissionController::class);
        Route::get('menu', [MenuController::class, 'index'])->name('menu.index');
        Route::get('menu/{menu}/edit', [MenuController::class, 'edit'])->name('menu.edit');
        Route::put('menu/{menu}', [MenuController::class, 'update'])->name('menu.update');
        Route::get('menu/{menu}/roles/edit', [MenuController::class, 'editRoles'])->name('menu.roles.edit');
        Route::put('menu/{menu}/roles', [MenuController::class, 'updateRoles'])->name('menu.roles.update');
    });

    Route::middleware(['role:superadmin|admin'])->group(function () {
        Route::resource('user', UserController::class);
        Route::get('user/{user}/login-as', [UserController::class, 'loginAs'])->name('user.login-as');
    });
});
