<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ConfigController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\MasterDataLokasiController;
use App\Http\Controllers\MasterSatuanController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Redirect root to login if not authenticated, otherwise to home
Route::get('/', function () {
    return auth()->check() ? redirect('/home') : redirect('/login');
});

// Authentication routes with guest middleware
Auth::routes(['register' => false]);

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('permissions', PermissionController::class);
    Route::resource('lokasi', MasterDataLokasiController::class);
    Route::resource('satuan', MasterSatuanController::class);
    
    // Configuration routes
    Route::get('configs', [ConfigController::class, 'index'])->name('configs.index');
    Route::post('configs', [ConfigController::class, 'update'])->name('configs.update');
    Route::get('configs/seed', [ConfigController::class, 'seed'])->name('configs.seed');
});
