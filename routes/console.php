<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('rooms:reset')->dailyAt('23:00');
