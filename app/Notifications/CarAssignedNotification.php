<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Car;
use App\Models\Driver;

class CarAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $car;
    protected $driver;

    /**
     * Create a new notification instance.
     */
    public function __construct(Car $car, Driver $driver)
    {
        $this->car = $car;
        $this->driver = $driver;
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
        return (new MailMessage)
            ->subject('Car Assigned: ' . $this->car->make_model)
            ->greeting('Dear ' . $this->driver->name . ',')
            ->line('A car has been assigned to you:')
            ->line('Car: ' . $this->car->make_model . ' (' . $this->car->registration_number . ')')
            ->line('Please check your dashboard for details.')
            ->action('View Car', url('/admin/cars/' . $this->car->id))
            ->line('Thank you for using Arrow Car Hire!');
    }

    /**
     * Get the array representation of the notification (optional).
     */
    public function toArray($notifiable)
    {
        return [
            'car_id' => $this->car->id,
            'driver_id' => $this->driver->id,
            'type' => 'assigned',
        ];
    }
}
