<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TeamController;
use App\Models\Room;
use App\Models\Team;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', static function () {
    $rooms = Room::all()->map(function ($room) {
        $room->teams = Team::get()->where('room_id', $room->id);
        return $room;
    });
    return Inertia::render('RoomOverview', ['dashboardModus' => false, 'rooms' => $rooms ]);
});

Route::get('/dashboard', static function () {
    return Inertia::render('RoomOverview', ['dashboardModus' => true, 'rooms' =>  Room::all()]);
});

Route::get('admin/login', static function () {
    return Inertia::render('AdminLogin');
})->name('login');

Route::post('admin/login', [LoginController::class, 'login'])->name('master.login.attempt');
Route::get('admin/logout', [LoginController::class, 'logout'])->name('master.logout');

Route::prefix('admin/')
    ->middleware('master.auth')
    ->group(static function () {
        Route::get('/', [RoomController::class, 'index']);
        Route::prefix("room")->group(static function () {
            Route::get('/', [RoomController::class, 'index'])->name('room.index');
            Route::get('/edit/{id}', [RoomController::class, 'show']);
            Route::put('/edit/{id}', [RoomController::class, 'update']);
            Route::get('create', static function () {
                return Inertia::render('RoomAdminCreate');
            });
            Route::post('create', [RoomController::class, 'store']);
            Route::delete('/delete/{id}', [RoomController::class, 'destroy']);
        });
        Route::prefix("team")->group(static function () {
            Route::get('/', [TeamController::class, 'index'])->name('team.index');
            Route::get('/edit/{id}', [TeamController::class, 'show']);
            Route::put('/edit/{id}', [TeamController::class, 'update']);
            Route::get('create', static function () {
                return Inertia::render('TeamAdminCreate');
            });
            Route::post('create', [TeamController::class, 'store']);
            Route::delete('/delete/{id}', [TeamController::class, 'destroy']);
    });
});
