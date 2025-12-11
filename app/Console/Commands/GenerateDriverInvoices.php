<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\InvoiceGenerationService;

class GenerateDriverInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoices:generate {--driver-id= : Generate invoice for specific driver only}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Auto-generate invoices for all drivers based on their charge type (weekly/monthly)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $service = new InvoiceGenerationService();

        if ($driverId = $this->option('driver-id')) {
            // Generate for specific driver
            $this->info("Generating invoice for driver ID: {$driverId}...");
            $invoice = $service->generateInvoiceForDriverManually($driverId);
            
            if ($invoice) {
                $this->info("Invoice generated successfully: {$invoice->invoice_number}");
            } else {
                $this->warn("No invoice generated. Invoice may already exist for this period or driver has no active booking.");
            }
        } else {
            // Generate for all drivers
            $this->info("Generating invoices for all drivers...");
            $results = $service->generateInvoicesForAllDrivers();
            
            $this->info("Generated: {$results['generated']} invoices");
            $this->warn("Skipped: {$results['skipped']} drivers");
            
            if (!empty($results['errors'])) {
                $this->error("Errors:");
                foreach ($results['errors'] as $error) {
                    $this->error("  - {$error}");
                }
            }
        }
    }
}
