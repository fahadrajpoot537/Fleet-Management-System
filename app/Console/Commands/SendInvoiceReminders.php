<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\DriverInvoice;
use App\Notifications\InvoiceDueReminderNotification;
use App\Notifications\InvoiceOverdueNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class SendInvoiceReminders extends Command
{
    protected $signature = 'invoices:send-reminders';
    protected $description = 'Send invoice reminders: 1 day before due date and daily for overdue invoices';

    public function handle()
    {
        $this->info('Starting invoice reminder notifications...');
        
        $dueRemindersSent = $this->sendDueReminders();
        $overdueRemindersSent = $this->sendOverdueReminders();
        
        $this->info("Due date reminders sent: {$dueRemindersSent}");
        $this->info("Overdue reminders sent: {$overdueRemindersSent}");
        $this->info('Invoice reminder notifications completed.');
        
        Log::info('Invoice reminders sent', [
            'due_reminders' => $dueRemindersSent,
            'overdue_reminders' => $overdueRemindersSent,
        ]);
        
        return Command::SUCCESS;
    }

    /**
     * Send reminders for invoices due tomorrow (1 day before due date)
     */
    private function sendDueReminders(): int
    {
        $tomorrow = Carbon::tomorrow()->startOfDay();
        $count = 0;
        
        // Find invoices with due date tomorrow that are not paid
        $invoices = DriverInvoice::with('driver')
            ->whereDate('due_date', $tomorrow)
            ->where('status', '!=', 'paid')
            ->whereNull('paid_date')
            ->get();
        
        foreach ($invoices as $invoice) {
            $driver = $invoice->driver;
            
            if (!$driver || !$driver->email) {
                $this->warn("Skipping invoice {$invoice->invoice_number}: No driver or email found");
                continue;
            }
            
            try {
                $driver->notify(new InvoiceDueReminderNotification($invoice));
                $this->info("Due reminder sent to {$driver->email} for invoice {$invoice->invoice_number}");
                $count++;
            } catch (\Exception $e) {
                $this->error("Failed to send due reminder to {$driver->email}: {$e->getMessage()}");
                Log::error('Failed to send due reminder', [
                    'invoice_id' => $invoice->id,
                    'driver_email' => $driver->email,
                    'error' => $e->getMessage(),
                ]);
            }
        }
        
        return $count;
    }

    /**
     * Send daily reminders for overdue invoices (after due date)
     */
    private function sendOverdueReminders(): int
    {
        $today = Carbon::today();
        $count = 0;
        
        // Find overdue invoices that are not paid
        $invoices = DriverInvoice::with('driver')
            ->where('due_date', '<', $today)
            ->where('status', '!=', 'paid')
            ->whereNull('paid_date')
            ->get();
        
        foreach ($invoices as $invoice) {
            $driver = $invoice->driver;
            
            if (!$driver || !$driver->email) {
                $this->warn("Skipping invoice {$invoice->invoice_number}: No driver or email found");
                continue;
            }
            
            try {
                // Calculate days overdue
                $dueDate = Carbon::parse($invoice->due_date)->startOfDay();
                $daysOverdue = $dueDate->diffInDays($today);
                
                if ($daysOverdue <= 0) {
                    continue; // Not actually overdue yet
                }
                
                // Calculate penalty (£15 per day)
                $dailyPenaltyRate = $invoice->daily_penalty_rate ?? 15;
                $penaltyAmount = $daysOverdue * $dailyPenaltyRate;
                
                // Calculate new total
                $newTotal = $invoice->subtotal + ($invoice->tax ?? 0) + $penaltyAmount - ($invoice->discount ?? 0);
                
                // Update invoice penalty if needed (optional - you might already have this in a separate command)
                if ($invoice->penalty_amount != $penaltyAmount) {
                    $invoice->penalty_amount = $penaltyAmount;
                    $invoice->total_amount = $newTotal;
                    $invoice->penalty_calculated_until = $today;
                    
                    if ($invoice->status !== 'overdue') {
                        $invoice->status = 'overdue';
                    }
                    
                    $invoice->save();
                }
                
                // Send notification
                $driver->notify(new InvoiceOverdueNotification($invoice, $daysOverdue, $penaltyAmount, $newTotal));
                $this->info("Overdue reminder sent to {$driver->email} for invoice {$invoice->invoice_number} ({$daysOverdue} days overdue)");
                $count++;
                
            } catch (\Exception $e) {
                $this->error("Failed to send overdue reminder to {$driver->email}: {$e->getMessage()}");
                Log::error('Failed to send overdue reminder', [
                    'invoice_id' => $invoice->id,
                    'driver_email' => $driver->email ?? 'N/A',
                    'error' => $e->getMessage(),
                ]);
            }
        }
        
        return $count;
    }
}

