<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\DriverInvoice;
use Carbon\Carbon;

class InvoiceOverdueNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $invoice;
    protected $daysOverdue;
    protected $penaltyAdded;
    protected $newTotal;

    /**
     * Create a new notification instance.
     */
    public function __construct(DriverInvoice $invoice, int $daysOverdue, float $penaltyAdded, float $newTotal)
    {
        $this->invoice = $invoice;
        $this->daysOverdue = $daysOverdue;
        $this->penaltyAdded = $penaltyAdded;
        $this->newTotal = $newTotal;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        $dueDate = Carbon::parse($this->invoice->due_date)->format('d M Y');
        $invoiceUrl = url('/driver/invoices/' . $this->invoice->id);
        
        $subject = '🚨 OVERDUE: Invoice #' . $this->invoice->invoice_number . ' - £15 Penalty Added';
        
        if ($this->daysOverdue > 1) {
            $subject = '🚨 OVERDUE (' . $this->daysOverdue . ' days): Invoice #' . $this->invoice->invoice_number;
        }
        
        $mailMessage = (new MailMessage)
            ->subject($subject)
            ->greeting('Dear ' . $notifiable->name . ',')
            ->line('Your invoice is now **' . $this->daysOverdue . ' day(s) overdue** and a late fee has been applied.')
            ->line('')
            ->line('**Invoice Details:**')
            ->line('Invoice Number: **' . $this->invoice->invoice_number . '**')
            ->line('Original Due Date: **' . $dueDate . '**')
            ->line('Days Overdue: **' . $this->daysOverdue . ' day(s)**')
            ->line('')
            ->line('**Penalty Breakdown:**')
            ->line('Original Amount: **£' . number_format($this->invoice->subtotal, 2) . '**')
            ->line('Total Penalty Added: **£' . number_format($this->penaltyAdded, 2) . '** (' . $this->daysOverdue . ' days × £15)')
            ->line('')
            ->line('🔴 **NEW TOTAL PAYABLE: £' . number_format($this->newTotal, 2) . '**')
            ->line('')
            ->line('⚠️ **Please note:** An additional **£15** will be added for each day the payment remains outstanding.')
            ->line('')
            ->action('Pay Now to Stop Further Penalties', $invoiceUrl)
            ->line('Please make the payment immediately to avoid additional charges.')
            ->salutation('Best Regards, Arrow Car Hire Team');
        
        return $mailMessage;
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable)
    {
        return [
            'invoice_id' => $this->invoice->id,
            'invoice_number' => $this->invoice->invoice_number,
            'days_overdue' => $this->daysOverdue,
            'penalty_added' => $this->penaltyAdded,
            'new_total' => $this->newTotal,
            'type' => 'overdue_reminder',
        ];
    }
}

