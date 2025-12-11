<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Car;
use Carbon\Carbon;

class CarExpiryNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $car;
    protected $type;
    protected $expiry_date;
    protected $daysUntilExpiry;

    public function __construct(Car $car, string $type, $expiry_date, int $daysUntilExpiry)
    {
        $this->car = $car;
        $this->type = $type;
        $this->expiry_date = $expiry_date;
        $this->daysUntilExpiry = $daysUntilExpiry;
    }

    // Specify channels
    public function via($notifiable)
    {
        return ['mail'];
    }

    // Mail content
    public function toMail($notifiable)
    {
        $typeLabel = $this->getTypeLabel();
        $expiryDateFormatted = Carbon::parse($this->expiry_date)->format('d M Y');
        
        // Determine if expiring today or in future
        if ($this->daysUntilExpiry === 0) {
            // Expiring TODAY
            $subject = "🚨 URGENT: Car {$typeLabel} Expiring TODAY - {$this->car->registration_number}";
            $urgencyLine = "⚠️ **THIS {$typeLabel} IS EXPIRING TODAY!**";
            $actionLine = 'Please take immediate action to renew the ' . $typeLabel . '.';
        } else {
            // Expiring in X days
            $subject = "⚠️ Car {$typeLabel} Expiring in {$this->daysUntilExpiry} Days - {$this->car->registration_number}";
            $urgencyLine = "This {$typeLabel} will expire in **{$this->daysUntilExpiry} days**.";
            $actionLine = 'Please ensure timely renewal to avoid any issues.';
        }
        
        return (new MailMessage)
            ->subject($subject)
            ->greeting('Dear ' . $notifiable->name . ',')
            ->line($urgencyLine)
            ->line('')
            ->line('**Car Details:**')
            ->line('Car: **' . $this->car->make_model . '**')
            ->line('Registration: **' . $this->car->registration_number . '**')
            ->line('Plate: **' . $this->car->plate . '**')
            ->line('')
            ->line("**{$typeLabel} Expiry Date: {$expiryDateFormatted}**")
            ->line('')
            ->action('View Car Details', url('/admin/cars/' . $this->car->id))
            ->line($actionLine)
            ->line('Thank you for using Arrow Car Hire!')
            ->salutation('Best Regards, Arrow Car Hire Team');
    }

    /**
     * Get human-readable label for the expiry type
     */
    private function getTypeLabel(): string
    {
        return match($this->type) {
            'mot' => 'MOT',
            'phv' => 'PHV',
            'road_tax' => 'Road Tax',
            default => strtoupper($this->type),
        };
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable)
    {
        return [
            'car_id' => $this->car->id,
            'type' => $this->type,
            'expiry_date' => $this->expiry_date,
            'days_until_expiry' => $this->daysUntilExpiry,
        ];
    }
}
