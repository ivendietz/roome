<?php

use App\Http\Controllers\RoomController;
use App\Models\Room;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', static function () {
    return Inertia::render('GroupOverview', ['dashboardModus' => false, 'rooms' =>  Room::all()]);
});

Route::get('/dashboard', static function () {
    return Inertia::render('GroupOverview', ['dashboardModus' => true, 'rooms' =>  Room::all()]);
});

Route::prefix('api/v1/')->group(static function () {
    Route::get('/rooms', [RoomController::class, 'index']);
    Route::get('/rooms/{id}/edit-name', [RoomController::class, 'editName']);
});
