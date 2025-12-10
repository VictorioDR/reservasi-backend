<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    AuthController,
    BuildingController,
    RoomController,
    ReservationController,
    ReservationLogController,
    FeedbackController,
    UsageReportController,
    UserController,
    ScheduleTemplateController,
    ScheduleExceptionController
};

/* Auth */
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
    Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('reset-password', [AuthController::class, 'resetPassword']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:api');
    Route::get('me', [AuthController::class, 'me'])->middleware('auth:api');
});


/* User */
Route::middleware(['auth:api'])->group(function () {

    Route::apiResource('users', UserController::class);
    Route::apiResource('buildings', BuildingController::class);
    Route::apiResource('rooms', RoomController::class);
    Route::apiResource('reservations', ReservationController::class);
    Route::apiResource('reservation-logs', ReservationLogController::class);
});


/* Admin */
Route::prefix('admin')
    ->middleware(['auth:api', 'checkRole:admin'])
    ->group(function () {
        Route::get('schedules/templates', [ScheduleTemplateController::class, 'index']);
        Route::get('schedules/templates/{id}', [ScheduleTemplateController::class, 'show']);
        Route::post('rooms/{roomId}/schedule-templates', [ScheduleTemplateController::class, 'store']);
        Route::put('schedule-templates/{id}', [ScheduleTemplateController::class, 'update']);
        Route::delete('schedule-templates/{id}', [ScheduleTemplateController::class, 'destroy']);
        Route::get('schedules/exceptions', [ScheduleExceptionController::class, 'index']);
        Route::get('schedules/exceptions/{id}', [ScheduleExceptionController::class, 'show']);
        Route::post('rooms/{roomId}/schedule-exceptions', [ScheduleExceptionController::class, 'store']);
        Route::delete('schedule-exceptions/{id}', [ScheduleExceptionController::class, 'destroy']);
        Route::apiResource('feedbacks', FeedbackController::class);
        Route::apiResource('usage-reports', UsageReportController::class);
    });
