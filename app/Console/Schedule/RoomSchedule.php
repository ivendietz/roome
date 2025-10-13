<?php

namespace App\Console\Schedule;

use Illuminate\Support\Facades\Schedule;

class RoomSchedule
{
    public function __invoke(): void
    {
        Schedule::command('rooms:reset')->dailyAt('23:00');
    }
}
