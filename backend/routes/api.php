<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\DoctorScheduleController;
use App\Http\Controllers\PoliController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::prefix('admin')->group(function () {
    Route::get('/doctors', [DoctorScheduleController::class, 'adminDoctors']);
    Route::get('/poli', [PoliController::class, 'index']);
    Route::post('/poli', [PoliController::class, 'store']);
    Route::put('/poli/{poli}', [PoliController::class, 'update']);
    Route::delete('/poli/{poli}', [PoliController::class, 'destroy']);

    Route::get('/doctor-schedules', [DoctorScheduleController::class, 'adminIndex']);
    Route::post('/doctor-schedules', [DoctorScheduleController::class, 'adminStore']);
    Route::put('/doctor-schedules/{doctorSchedule}', [DoctorScheduleController::class, 'adminUpdate']);
    Route::delete('/doctor-schedules/{doctorSchedule}', [DoctorScheduleController::class, 'adminDestroy']);
});

Route::prefix('patient')->group(function () {
    Route::get('/doctor-schedules', [DoctorScheduleController::class, 'index']);
    Route::post('/doctor-schedules/choose', [DoctorScheduleController::class, 'choose']);
    Route::get('/queues/active', [DoctorScheduleController::class, 'patientActiveQueue']);
});
