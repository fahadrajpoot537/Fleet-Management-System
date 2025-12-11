<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\DriverInvoice;

class InvoiceDueReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $invoice;

    /**
     * Create a new notification instance.
     */
    public function __construct(DriverInvoice $invoice)
    {
        $this->invoice = $invoice;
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
        $dueDate = \Carbon\Carbon::parse($this->invoice->due_date)->format('d M Y');
        $invoiceUrl = url('/driver/invoices/' . $this->invoice->id);
        
        return (new MailMessage)
            ->subject('⚠️ Payment Due Tomorrow - Invoice #' . $this->invoice->invoice_number)
            ->greeting('Dear ' . $notifiable->name . ',')
            ->line('This is a friendly reminder that your invoice payment is due tomorrow.')
            ->line('')
            ->line('**Invoice Details:**')
            ->line('Invoice Number: **' . $this->invoice->invoice_number . '**')
            ->line('Total Amount: **£' . number_format($this->invoice->total_amount, 2) . '**')
            ->line('Due Date: **' . $dueDate . '**')
            ->line('')
            ->line('⚠️ **IMPORTANT:** If payment is not received by the due date, a late fee of **£15 per day** will be added to your invoice.')
            ->line('')
            ->action('Pay Now', $invoiceUrl)
            ->line('Please ensure timely payment to avoid additional charges.')
            ->line('Thank you for your prompt attention to this matter.')
            ->salutation('Best Regards, Arrow Car Hire Team');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable)
    {
        return [
            'invoice_id' => $this->invoice->id,
            'invoice_number' => $this->invoice->invoice_number,
            'amount' => $this->invoice->total_amount,
            'due_date' => $this->invoice->due_date,
            'type' => 'due_reminder',
        ];
    }
}

