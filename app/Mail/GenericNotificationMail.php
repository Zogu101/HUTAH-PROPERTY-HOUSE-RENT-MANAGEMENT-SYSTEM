<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

/**
 * GenericNotification
 * --------------------
 * A flexible notification class that stores any notification
 * in the database notifications table.
 *
 * Every notification on Hutah goes through this single class.
 * The 'type' field differentiates them (rent_due, app_approved, etc.)
 *
 * STORED JSON STRUCTURE:
 * {
 *   "type":    "rent_due",
 *   "title":   "Rent Due Tomorrow",
 *   "message": "Your April rent of ₦50,000 is due tomorrow.",
 *   "url":     "/tenant/payments",
 *   "icon":    "ri-money-dollar-circle-line"
 * }
 *
 * Usage:
 *   $user->notify(new GenericNotification(
 *       type: 'rent_due',
 *       title: 'Rent Due Tomorrow',
 *       message: 'Your April rent is due tomorrow.',
 *       url: route('tenant.payments.history'),
 *   ));
 */
class GenericNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string  $type,
        public string  $title,
        public string  $message,
        public ?string $url  = null,
        public string  $icon = 'ri-notification-3-line',
    ) {}

    /**
     * Only use the database channel.
     * Email is handled separately by NotificationService.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * What gets stored in the notifications.data JSON column.
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'type'    => $this->type,
            'title'   => $this->title,
            'message' => $this->message,
            'url'     => $this->url,
            'icon'    => $this->icon,
        ];
    }
}