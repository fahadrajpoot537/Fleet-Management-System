<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\DriverInvoice;

class InvoiceCreatedNotification extends Notification implements ShouldQueue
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
        // Format due date properly
        $dueDate = \Carbon\Carbon::parse($this->invoice->due_date)->format('d M Y');
        
        // Create a public-facing URL for driver to view invoice
        // You may need to create a separate driver portal route
        $invoiceUrl = url('/driver/invoices/' . $this->invoice->id);
        
        return (new MailMessage)
            ->subject('New Invoice Created - Invoice #' . $this->invoice->invoice_number)
            ->greeting('Dear ' . $notifiable->name . ',')
            ->line('A new invoice has been created for your booking.')
            ->line('**Invoice Details:**')
            ->line('Invoice Number: **' . $this->invoice->invoice_number . '**')
            ->line('Amount: **£' . number_format($this->invoice->total_amount, 2) . '**')
            ->line('Due Date: **' . $dueDate . '**')
            ->line('Status: **' . ucfirst($this->invoice->status) . '**')
            ->action('View Invoice', $invoiceUrl)
            ->line('Please make the payment by the due date to avoid any late fees.')
            ->line('Thank you for choosing Arrow Car Hire!')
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
        ];
    }
}