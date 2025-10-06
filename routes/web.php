<?php

use App\Http\Controllers\RoomController;
use App\Models\Room;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', static function () {
    return Inertia::render('RoomOverview', ['dashboardModus' => false, 'rooms' =>  Room::all()]);
});

Route::get('/dashboard', static function () {
    return Inertia::render('RoomOverview', ['dashboardModus' => true, 'rooms' =>  Room::all()]);
});

Route::prefix('admin/room')->group(static function () {
    Route::get('/', [RoomController::class, 'index'])->name('room.index');
    Route::get('/edit/{id}', [RoomController::class, 'show']);
    Route::put('/edit/{id}', [RoomController::class, 'update']);
    Route::get('create', static function () {
        return Inertia::render('RoomAdminCreate');
    });
    Route::post('create', [RoomController::class, 'store']);
    Route::delete('/delete/{id}', [RoomController::class, 'destroy']);
});
