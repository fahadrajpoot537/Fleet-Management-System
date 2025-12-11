<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\DriverPayment;

$paymentNumber = 'PAY-2025120003';
$p = DriverPayment::where('payment_number', $paymentNumber)->first();
if (!$p) {
    echo "Payment not found\n";
    exit(0);
}

echo "Found payment:\n";
echo "ID: {$p->id}\n";
echo "driver_id: {$p->driver_id}\n";
echo "booking_id: {$p->booking_id}\n";
echo "invoice_id: {$p->invoice_id}\n";
echo "status: {$p->status}\n";
echo "base_amount: {$p->base_amount}\n";
echo "penalty_amount: {$p->penalty_amount}\n";
echo "total_amount: {$p->total_amount}\n";
echo "paid_date: {$p->paid_date}\n";

// Also show related invoice
if ($p->invoice_id) {
    $inv = App\Models\DriverInvoice::find($p->invoice_id);
    if ($inv) {
        echo "\nRelated Invoice:\n";
        echo "Invoice ID: {$inv->id}\n";
        echo "invoice_number: {$inv->invoice_number}\n";
        echo "total_amount: {$inv->total_amount}\n";
        echo "penalty_amount: {$inv->penalty_amount}\n";
        echo "status: {$inv->status}\n";
    }
}

// Show ledger rows for booking if booking_id present
if ($p->booking_id) {
    $ledgerService = new App\Services\LedgerService();
    $booking = App\Models\Booking::find($p->booking_id);
    if ($booking) {
        $rows = $ledgerService->getTransactionRows($booking);
        echo "\nLedger rows for booking {$booking->booking_number}:\n";
        foreach ($rows as $r) {
            echo "\nDate: " . ($r['date'] ? $r['date']->format('d-m-Y') : 'N/A') . "\n";
            echo "  Desc: " . ($r['description'] ?? '') . "\n";
            echo "  Debit: £" . number_format($r['debit'],2) . " | Credit: £" . number_format($r['credit'],2) . "\n";
            echo "  Paid: £" . number_format($r['paid_amount'],2) . " | Unpaid: £" . number_format($r['unpaid_amount'],2) . " | Balance: £" . number_format($r['balance'],2) . "\n";
        }
    }
}

echo "\nDone\n";
