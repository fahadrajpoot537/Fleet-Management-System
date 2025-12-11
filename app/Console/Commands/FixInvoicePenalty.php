<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\DriverInvoice;
use Carbon\Carbon;

class FixInvoicePenalty extends Command
{
    protected $signature = 'invoice:fix-penalty {invoice_id?}';
    protected $description = 'Fix invoice penalty based on due date (recalculate correctly)';

    public function handle()
    {
        $invoiceId = $this->argument('invoice_id');
        
        if ($invoiceId) {
            $invoice = DriverInvoice::find($invoiceId);
            if (!$invoice) {
                $this->error("Invoice not found!");
                return;
            }
            $this->fixInvoice($invoice);
        } else {
            $this->info("Fixing all overdue invoices...");
            $invoices = DriverInvoice::where('status', '!=', 'paid')
                ->whereNull('paid_date')
                ->whereNotNull('due_date')
                ->get();
            
            foreach ($invoices as $invoice) {
                $this->fixInvoice($invoice);
            }
        }
    }
    
    private function fixInvoice(DriverInvoice $invoice)
    {
        if (!$invoice->due_date) {
            return;
        }
        
        $dueDate = Carbon::parse($invoice->due_date)->startOfDay();
        $today = now()->startOfDay();
        
        if ($today->greaterThan($dueDate)) {
            $daysOverdue = $dueDate->diffInDays($today);
            $correctPenalty = $daysOverdue * 15;
            
            $oldPenalty = $invoice->penalty_amount ?? 0;
            
            $invoice->penalty_amount = $correctPenalty;
            $invoice->penalty_calculated_until = $today;
            
            // Recalculate total
            $invoice->total_amount = $invoice->subtotal 
                + ($invoice->tax ?? 0) 
                + $invoice->penalty_amount 
                - ($invoice->discount ?? 0);
            
            $invoice->save();
            
            $this->info("Invoice {$invoice->invoice_number}: Fixed penalty from {$oldPenalty} to {$correctPenalty} rs ({$daysOverdue} days overdue)");
        }
    }
}

