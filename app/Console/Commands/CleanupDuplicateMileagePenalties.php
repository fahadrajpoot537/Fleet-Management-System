<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\InvoicePenalty;
use App\Models\DriverInvoice;

class CleanupDuplicateMileagePenalties extends Command
{
    protected $signature = 'invoice:cleanup-duplicate-mileage-penalties {invoice_id?}';
    protected $description = 'Remove duplicate mileage penalty entries from invoices';

    public function handle()
    {
        $invoiceId = $this->argument('invoice_id');
        
        if ($invoiceId) {
            $invoices = DriverInvoice::where('id', $invoiceId)->get();
        } else {
            $invoices = DriverInvoice::all();
        }
        
        $totalDeleted = 0;
        
        foreach ($invoices as $invoice) {
            // Get all mileage penalties for this invoice
            $mileagePenalties = InvoicePenalty::where('invoice_id', $invoice->id)
                ->where('reason', 'like', '%Extra Mileage%')
                ->orderBy('id', 'asc')
                ->get();
            
            if ($mileagePenalties->count() > 1) {
                $this->info("Invoice #{$invoice->invoice_number} has {$mileagePenalties->count()} mileage penalties");
                
                // Keep the first one, delete the rest
                $firstPenalty = $mileagePenalties->first();
                $duplicates = $mileagePenalties->skip(1);
                
                $combinedAmount = $mileagePenalties->sum('amount');
                
                // Update first penalty with combined amount
                $firstPenalty->amount = $combinedAmount;
                $firstPenalty->save();
                
                // Delete duplicates
                foreach ($duplicates as $duplicate) {
                    $duplicate->delete();
                    $totalDeleted++;
                }
                
                $this->info("  - Kept first penalty (ID: {$firstPenalty->id}), deleted {$duplicates->count()} duplicates");
            }
        }
        
        $this->info("Total duplicate penalties deleted: {$totalDeleted}");
        
        return 0;
    }
}

