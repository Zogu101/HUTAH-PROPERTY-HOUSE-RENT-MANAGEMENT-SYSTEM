<?php

namespace App\Console\Commands;

use App\Models\RentPayment;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Carbon\Carbon;

/**
 * SendRentReminders
 * ------------------
 * Runs daily to send rent payment reminders to tenants.
 *
 * REMINDERS SENT AT:
 *   - 7 days before due date  → "Rent due in 7 days"
 *   - 3 days before due date  → "Rent due in 3 days"
 *   - 1 day before due date   → "Rent due tomorrow"
 *   - On the due date itself  → "Rent due today"
 *
 * RUN MANUALLY:
 *   php artisan hutah:send-rent-reminders
 *
 * SCHEDULED:
 *   Daily at 9:00 AM (set in routes/console.php)
 */
class SendRentReminders extends Command
{
    protected $signature   = 'hutah:send-rent-reminders';
    protected $description = 'Send rent payment reminders to tenants';

    public function __construct(private NotificationService $notifications)
    {
        parent::__construct();
    }

    public function handle(): void
    {
        $this->info('Sending rent reminders...');

        /*
        | We check for payments due exactly 7, 3, 1, or 0 days from today.
        | This means each tenant gets a reminder at each milestone.
        */
        $reminderDays = [7, 3, 1, 0];
        $count        = 0;

        foreach ($reminderDays as $days) {
            $targetDate = Carbon::today()->addDays($days);

            $payments = RentPayment::where('status', 'unpaid')
                ->whereDate('due_date', $targetDate)
                ->with(['tenant', 'lease.property'])
                ->get();

            foreach ($payments as $payment) {
                $daysText = match($days) {
                    0       => 'today',
                    1       => 'tomorrow',
                    default => "in {$days} days",
                };

                $this->notifications->send(
                    user: $payment->tenant,
                    type: 'payment',
                    data: [
                        'title'         => "Rent Due {$daysText}",
                        'message'       => "Your {$payment->period_label} rent of ₦" .
                                           number_format($payment->totalDue(), 0) .
                                           " is due {$daysText}. Pay on time to avoid penalties.",
                        'url'           => route('tenant.payments.history'),
                        'email_subject' => "Rent Reminder: Payment Due {$daysText}",
                        'cta_text'      => 'Pay Now',
                    ],
                );

                $count++;
            }
        }

        $this->info("Sent {$count} reminder(s).");
    }
}