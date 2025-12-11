<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Car;
use App\Models\User;
use App\Notifications\CarExpiryNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class SendCarExpiryNotifications extends Command
{
    protected $signature = 'notify:car-expiry';
    protected $description = 'Send MOT/PHV/Road Tax expiry notifications: 15 days before and on expiry date';

    public function handle()
    {
        $today = Carbon::today();
        $in15Days = $today->copy()->addDays(15);
        
        // Get all users to notify
        $users = User::all();
        
        if ($users->isEmpty()) {
            $this->warn('No users found to notify.');
            return Command::SUCCESS;
        }

        $types = ['mot', 'phv', 'road_tax'];
        $notificationsSent = 0;

        foreach ($types as $type) {
            // Find cars expiring TODAY
            $carsExpiringToday = Car::whereNotNull($type)
                ->whereDate($type, $today)
                ->get();

            // Find cars expiring in exactly 15 days
            $carsExpiring15Days = Car::whereNotNull($type)
                ->whereDate($type, $in15Days)
                ->get();

            // Send notifications for cars expiring TODAY
            foreach ($carsExpiringToday as $car) {
                $this->sendNotificationsToAllUsers($users, $car, $type, $car->$type, 0);
                $notificationsSent++;
                $this->info("Sent TODAY expiry notification for {$car->registration_number} ({$type})");
            }

            // Send notifications for cars expiring in 15 days
            foreach ($carsExpiring15Days as $car) {
                $this->sendNotificationsToAllUsers($users, $car, $type, $car->$type, 15);
                $notificationsSent++;
                $this->info("Sent 15-day warning for {$car->registration_number} ({$type})");
            }
        }

        $this->info("Car expiry notifications completed. Total: {$notificationsSent} notifications sent.");
        
        Log::info('Car expiry notifications sent', [
            'total_notifications' => $notificationsSent,
            'users_notified' => $users->count(),
        ]);

        return Command::SUCCESS;
    }

    /**
     * Send notification to all users for a specific car expiry
     */
    private function sendNotificationsToAllUsers($users, Car $car, string $type, $expiryDate, int $daysUntilExpiry): void
    {
        foreach ($users as $user) {
            try {
                $user->notify(new CarExpiryNotification($car, $type, $expiryDate, $daysUntilExpiry));
            } catch (\Exception $e) {
                $this->error("Failed to send notification to {$user->email}: {$e->getMessage()}");
                Log::error('Failed to send car expiry notification', [
                    'user_email' => $user->email,
                    'car_id' => $car->id,
                    'type' => $type,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}
