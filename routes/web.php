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

Route::get('/room/{id}', static function () {
    return Inertia::render('GroupAdminEdit', ['room' =>  Room::find(request()->id)]);
});

Route::prefix('api/v1/')->group(static function () {
    Route::prefix('room')->group(static function () {
        Route::get('/', [RoomController::class, 'index']);
        Route::post('/', [RoomController::class, 'store']);
        Route::get('/{id}', [RoomController::class, 'show']);
        Route::put('/{id}', [RoomController::class, 'update']);
        Route::delete('/{id}', [RoomController::class, 'destroy']);
    });
});
