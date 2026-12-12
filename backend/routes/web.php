<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\BusController;
use App\Http\Controllers\Admin\CounterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RouteController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('admin.dashboard'));

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/buses', [BusController::class, 'index'])->name('buses.index');
        Route::get('/buses/create', [BusController::class, 'create'])->name('buses.create');
        Route::post('/buses', [BusController::class, 'store'])->name('buses.store');
        Route::get('/buses/{bus}/edit', [BusController::class, 'edit'])->name('buses.edit');
        Route::put('/buses/{bus}', [BusController::class, 'update'])->name('buses.update');
        Route::patch('/buses/{bus}/toggle', [BusController::class, 'toggle'])->name('buses.toggle');
        Route::delete('/buses/{bus}', [BusController::class, 'destroy'])->name('buses.destroy');

        Route::get('/routes', [RouteController::class, 'index'])->name('routes.index');
        Route::get('/counters', [CounterController::class, 'index'])->name('counters.index');
        Route::get('/counters/create', [CounterController::class, 'create'])->name('counters.create');
        Route::post('/counters', [CounterController::class, 'store'])->name('counters.store');
        Route::get('/counters/{counter}/edit', [CounterController::class, 'edit'])->name('counters.edit');
        Route::put('/counters/{counter}', [CounterController::class, 'update'])->name('counters.update');
        Route::patch('/counters/{counter}/toggle', [CounterController::class, 'toggle'])->name('counters.toggle');
        Route::delete('/counters/{counter}', [CounterController::class, 'destroy'])->name('counters.destroy');
        Route::get('/routes/create', [RouteController::class, 'create'])->name('routes.create');
        Route::post('/routes', [RouteController::class, 'store'])->name('routes.store');
        Route::get('/routes/{route}/edit', [RouteController::class, 'edit'])->name('routes.edit');
        Route::put('/routes/{route}', [RouteController::class, 'update'])->name('routes.update');
        Route::patch('/routes/{route}/toggle', [RouteController::class, 'toggle'])->name('routes.toggle');
        Route::delete('/routes/{route}', [RouteController::class, 'destroy'])->name('routes.destroy');

        Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
        Route::get('/schedules/create', [ScheduleController::class, 'create'])->name('schedules.create');
        Route::post('/schedules', [ScheduleController::class, 'store'])->name('schedules.store');
        Route::get('/schedules/{schedule}/edit', [ScheduleController::class, 'edit'])->name('schedules.edit');
        Route::put('/schedules/{schedule}', [ScheduleController::class, 'update'])->name('schedules.update');
        Route::delete('/schedules/{schedule}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');

        Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
        Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export');
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/export-csv', [UserController::class, 'exportCsv'])->name('users.export');
        Route::post('/users/import-csv', [UserController::class, 'importCsv'])->name('users.import');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::get('/promos', [PromoController::class, 'index'])->name('promos.index');
        Route::get('/promos/create', [PromoController::class, 'create'])->name('promos.create');
        Route::post('/promos', [PromoController::class, 'store'])->name('promos.store');
        Route::get('/promos/{promo}/edit', [PromoController::class, 'edit'])->name('promos.edit');
        Route::put('/promos/{promo}', [PromoController::class, 'update'])->name('promos.update');
        Route::patch('/promos/{promo}/toggle', [PromoController::class, 'toggle'])->name('promos.toggle');
        Route::delete('/promos/{promo}', [PromoController::class, 'destroy'])->name('promos.destroy');
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    });
});
