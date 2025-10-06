<?php

namespace App\Console\Schedule;

use Illuminate\Support\Facades\Schedule;

class RoomSchedule
{
    public function __invoke()
    {
        // Dein Command: rooms:reset um 23 Uhr
        Schedule::command('rooms:reset')->dailyAt('23:00');
    }
}
