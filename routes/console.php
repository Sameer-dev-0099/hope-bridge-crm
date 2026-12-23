<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('tasks:send-daily-digest')
    ->dailyAt('08:00')
    ->withoutOverlapping();