<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CalculateInvoicePenalties extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:calculate-invoice-penalties';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate daily penalties for unpaid invoices (15$ per day)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Calculating penalties for unpaid invoices...');
        
        $updated = \App\Models\DriverInvoice::calculatePenaltiesForAll();
        
        $this->info("Updated {$updated} invoices with penalties.");
        
        return 0;
    }
}
