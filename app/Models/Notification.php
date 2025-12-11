<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'link',
        'is_read',
        'data',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'data' => 'array',
    ];

    /**
     * Get the user that owns the notification.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Send notification to all users.
     */
    public static function notifyAll(string $type, string $title, string $message, ?string $link = null, ?array $data = null): void
    {
        $users = \App\Models\User::all();
        foreach ($users as $user) {
            self::create([
                'user_id' => $user->id,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'link' => $link,
                'data' => $data,
            ]);
        }
    }

    /**
     * Send notification to a specific user.
     */
    public static function notifyUser(int $userId, string $type, string $title, string $message, ?string $link = null, ?array $data = null): void
    {
        self::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'link' => $link,
            'data' => $data,
        ]);
    }
}
