<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BookingController;
use App\Http\Controllers\Api\V1\CrewCheckInController;
use App\Http\Controllers\Api\V1\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Publik
    Route::get('/cities', [ScheduleController::class, 'cities']);
    Route::get('/stops', [ScheduleController::class, 'stops']);
    Route::get('/promos', [ScheduleController::class, 'promos']);
    Route::get('/notifications', [ScheduleController::class, 'notifications']);
    Route::get('/schedules', [ScheduleController::class, 'index']);
    Route::get('/schedules/{id}/seats', [ScheduleController::class, 'seats']);

    // Autentikasi
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/send-otp', [AuthController::class, 'sendOtp']);
    Route::post('/auth/verify-otp', [AuthController::class, 'verifyOtp']);
    Route::post('/auth/reset-password', [AuthController::class, 'resetPassword']);
    Route::post('/auth/check-email', [AuthController::class, 'checkEmail']);

    // Terproteksi Sanctum
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::put('/auth/password', [AuthController::class, 'updatePassword']);

        Route::get('/bookings', [BookingController::class, 'index']);
        Route::post('/bookings', [BookingController::class, 'store']);
        Route::get('/bookings/{booking_code}', [BookingController::class, 'show']);
        Route::post('/bookings/{booking_code}/simulate-pay', [BookingController::class, 'simulatePay']);

        Route::get('/crew/schedules/today', [CrewCheckInController::class, 'todaySchedules']);
        Route::post('/crew/check-in', [CrewCheckInController::class, 'checkIn']);
    });
});
