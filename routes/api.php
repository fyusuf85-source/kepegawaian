<?php

use App\Http\Controllers\Api\AttendanceSyncController;
use Illuminate\Support\Facades\Route;

Route::middleware('attendance.device')->post('/v1/attendance/sync', [AttendanceSyncController::class, 'sync']);
