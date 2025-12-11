<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule auto invoice generation
// Run daily at 2 AM to generate invoices for all drivers
Schedule::command('invoices:generate')
    ->dailyAt('02:00')
    ->timezone('Asia/Karachi')
    ->withoutOverlapping();
