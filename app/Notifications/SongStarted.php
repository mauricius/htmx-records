<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Song;
use Illuminate\Notifications\Notification;

final class SongStarted extends Notification
{
    /**
     * Create a new notification instance.
     */
    public function __construct(public readonly Song $song)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => "The song {$this->song->name} by {$this->song->artist->name} has started playing.",
        ];
    }
}
