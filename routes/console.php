<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Jobs\CheckLoyaltyPointsJob;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
Schedule::command('loyalty:check')->hourly();
// Ou pour le job
Schedule::job(new CheckLoyaltyPointsJob)->daily();
