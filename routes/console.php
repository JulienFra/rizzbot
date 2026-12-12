<?php

use Illuminate\Support\Facades\Schedule;

// Deletes expired match profiles (30 days, with their openers) and AI call logs
// older than 12 months. Run by the "scheduler" container (schedule:work).
Schedule::command('model:prune')->dailyAt('03:00');
