<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\DriverPayment;
use App\Models\DriverInvoice;
use App\Services\LedgerService;
use App\Models\Booking;

$payments = DriverPayment::whereNotNull('invoice_id')
    ->whereNull('booking_id')
    ->get();

if ($payments->isEmpty()) {
    echo "No orphan payments found.\n";
    exit(0);
}

$ledgerService = new LedgerService();
$updatedBookings = [];

foreach ($payments as $p) {
    $inv = DriverInvoice::find($p->invoice_id);
    if ($inv && $inv->booking_id) {
        $p->booking_id = $inv->booking_id;
        $p->save();
        echo "Updated payment {$p->payment_number} -> booking_id {$inv->booking_id}\n";
        $updatedBookings[$inv->booking_id] = true;
    } else {
        echo "Payment {$p->payment_number} has no invoice booking to attach\n";
    }
}

// Sync ledger for updated bookings
foreach (array_keys($updatedBookings) as $bookingId) {
    $booking = Booking::find($bookingId);
    if ($booking) {
        echo "Syncing ledger for booking {$booking->booking_number}\n";
        $ledgerService->syncBookingLedger($booking);
    }
}

echo "Done.\n";
