<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', static function () {
    return Inertia::render('GroupOverview', ['dashboardModus' => false]);
});

Route::get('/dashboard', static function () {
    return Inertia::render('GroupOverview', ['dashboardModus' => true]);
});
