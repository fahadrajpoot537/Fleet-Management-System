<?php

namespace App\Observers;

use App\Models\DriverInvoice;
use App\Notifications\InvoiceCreatedNotification;

class DriverInvoiceObserver
{
    /**
     * Handle the DriverInvoice "created" event.
     */
    public function created(DriverInvoice $invoice)
    {
        $driver = $invoice->driver; // Make sure you have driver() relationship in DriverInvoice model
        if ($driver) {
            $driver->notify(new InvoiceCreatedNotification($invoice));
        }
    }
}
