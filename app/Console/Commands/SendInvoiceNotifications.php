<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Driver;
use App\Models\DriverInvoice;
use App\Notifications\InvoiceCreatedNotification;

class SendInvoiceNotifications extends Command
{
    protected $signature = 'notify:invoices';
    protected $description = 'Send invoice notifications to all drivers';

    public function handle()
    {
        $drivers = Driver::all();

        foreach ($drivers as $driver) {
            $invoice = DriverInvoice::where('driver_id', $driver->id)
                                     ->latest()
                                     ->first();

            if ($invoice) {
                $driver->notify(new InvoiceCreatedNotification($invoice));
                $this->info('Notification sent to: ' . $driver->email);
            }
        }

        $this->info('All notifications processed.');
    }
}
