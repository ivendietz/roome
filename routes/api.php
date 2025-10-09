<?php

use App\Http\Controllers\Api\RoomApiController;
use App\Http\Controllers\Api\TeamApiController;

Route::apiResource('teams', TeamApiController::class);
Route::apiResource('rooms', RoomApiController::class);
