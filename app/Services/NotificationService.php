<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\GenericNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Notifications\Notification;


/**
 * NotificationService
 * --------------------
 * Central service for sending both in-app and email notifications.
 *
 * HOW IN-APP NOTIFICATIONS WORK:
 *   Laravel's built-in notification system stores notifications in the
 *   'notifications' table. Each notification has:
 *     - type       → the notification class name
 *     - notifiable → who it's for (user)
 *     - data       → JSON payload (title, message, url, icon)
 *     - read_at    → null = unread, timestamp = read
 *
 * HOW EMAIL NOTIFICATIONS WORK:
 *   We use Laravel's Mail facade with simple inline Mailable classes.
 *   Emails are queued so they don't block the request.
 *
 * USAGE:
 *   app(NotificationService::class)->send($user, 'rent_due', [
 *       'title'   => 'Rent Due Tomorrow',
 *       'message' => 'Your rent of ₦50,000 is due tomorrow.',
 *       'url'     => route('tenant.payments.history'),
 *   ]);
 */
class NotificationService
{
    /**
     * Send a notification to a user (both in-app and email).
     *
     * @param User   $user    — Who receives the notification
     * @param string $type    — Notification type key (for grouping/filtering)
     * @param array  $data    — Must contain: title, message. Optional: url, icon, email_subject
     * @param bool   $sendEmail — Whether to also send an email
     */
    public function send(
        User   $user,
        string $type,
        array  $data,
        bool   $sendEmail = true
    ): void {
        /*
        | Store in-app notification using Laravel's database notification channel.
        | The data array is stored as JSON in the notifications table.
        */
        $user->notify(new GenericNotification(
            type:    $type,
            title:   $data['title'],
            message: $data['message'],
            url:     $data['url'] ?? null,
            icon:    $data['icon'] ?? 'ri-notification-3-line',
        ));

        /*
        | Send email notification if requested and user has verified email.
        | We use the MAIL_MAILER from .env — log driver for development.
        */
        if ($sendEmail && $user->hasVerifiedEmail()) {
            try {
                Mail::to($user->email)
                    ->queue(new \App\Mail\GenericNotificationMail(
                        user:    $user,
                        subject: $data['email_subject'] ?? $data['title'],
                        title:   $data['title'],
                        message: $data['message'],
                        url:     $data['url'] ?? null,
                        ctaText: $data['cta_text'] ?? 'View Details',
                    ));
            } catch (\Exception $e) {
                /*
                | Log email failures but don't break the request.
                | In-app notification was already saved above.
                */
                \Log::warning('Email notification failed for user ' . $user->id . ': ' . $e->getMessage());
            }
        }
    }

    /**
     * Send to multiple users at once.
     * Used for announcements and batch reminders.
     *
     * @param \Illuminate\Support\Collection $users
     * @param string $type
     * @param array  $data
     * @param bool   $sendEmail
     */
    public function sendToMany(
        $users,
        string $type,
        array  $data,
        bool   $sendEmail = true
    ): void {
        foreach ($users as $user) {
            $this->send($user, $type, $data, $sendEmail);
        }
    }
}