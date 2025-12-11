<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule)
    {
        // ============================================
        // DAILY SCHEDULED TASKS
        // ============================================
        
        // 1. Car MOT/PHV/Road Tax expiry notifications (15 days before & on expiry date)
        //    Sends email to ALL users about expiring car documents
        $schedule->command('notify:car-expiry')->dailyAt('08:00');
        
        // 2. Auto-generate invoices for drivers (weekly/monthly based on booking)
        $schedule->command('invoices:generate')->dailyAt('08:30');
        
        // 3. Calculate daily penalties for overdue invoices (£15/day)
        $schedule->command('app:calculate-invoice-penalties')->dailyAt('09:00');
        
        // 4. Send invoice due date reminders (1 day before) and overdue reminders (daily)
        //    - 1 day before: Warning about £15 penalty
        //    - After due date: Daily reminder with penalty amount
        $schedule->command('invoices:send-reminders')->dailyAt('09:30');
        
        // 5. Process queued emails/notifications
        $schedule->command('queue:work --stop-when-empty')->everyFiveMinutes();
    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
    }
}
