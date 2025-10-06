<?php

use Illuminate\Support\Facades\Schedule;

Schedule::call(function () {
    // du könntest auch direkt Code hier ausführen
})->everyMinute();

// ✅ dein Command
Schedule::command('rooms:reset')->dailyAt('23:00');
