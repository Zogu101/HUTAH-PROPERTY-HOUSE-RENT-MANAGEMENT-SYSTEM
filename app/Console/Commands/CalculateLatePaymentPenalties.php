<?php

namespace App\Console\Commands;

use App\Models\RentPayment;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Carbon\Carbon;

/**
 * CalculateLatePaymentPenalties
 * ------------------------------
 * Runs daily to find overdue payments and apply late penalties.
 *
 * WHAT IT DOES:
 *   1. Finds all 'unpaid' payments where due_date has passed
 *   2. Marks them as 'overdue'
 *   3. Calculates the penalty based on the property's penalty settings
 *   4. Updates the penalty_amount on the payment record
 *   5. Notifies the tenant
 *
 * RUN MANUALLY:
 *   php artisan hutah:calculate-penalties
 *
 * SCHEDULED:
 *   Daily at 8:00 AM (set in routes/console.php)
 */
class CalculateLatePaymentPenalties extends Command
{
    protected $signature   = 'hutah:calculate-penalties';
    protected $description = 'Mark overdue payments and calculate late penalties';

    public function __construct(private NotificationService $notifications)
    {
        parent::__construct();
    }

    public function handle(): void
    {
        $this->info('Calculating late payment penalties...');

        /*
        | Find all unpaid payments where the due date has passed.
        | Load lease.property to access penalty settings.
        */
        $overduePayments = RentPayment::where('status', 'unpaid')
            ->where('due_date', '<', Carbon::today())
            ->with(['lease.property', 'tenant'])
            ->get();

        $count = 0;

        foreach ($overduePayments as $payment) {
            $property = $payment->lease?->property;

            if (!$property) continue;

            $daysOverdue = $payment->due_date->diffInDays(now());

            /*
            | Calculate penalty using property settings.
            | If the property has no penalty config, returns 0.
            */
            $penaltyAmount = method_exists($property, 'calculatePenalty')
                ? $property->calculatePenalty($daysOverdue)
                : 0;

            $payment->update([
                'status'         => 'overdue',
                'penalty_amount' => $penaltyAmount,
            ]);

            $this->notifications->send(
                user: $payment->tenant,
                type: 'payment',
                data: [
                    'title'         => 'Rent Payment Overdue',
                    'message'       => "Your {$payment->period_label} rent of ₦" .
                                       number_format($payment->amount_due, 0) .
                                       " is {$daysOverdue} day(s) overdue." .
                                       ($penaltyAmount > 0
                                           ? " A penalty of ₦" . number_format($penaltyAmount, 0) . " has been added."
                                           : ''),
                    'url'           => route('tenant.payments.history'),
                    'email_subject' => 'Action Required: Rent Payment Overdue',
                    'cta_text'      => 'Pay Now',
                ],
            );

            $count++;
        }

        $this->info("Processed {$count} overdue payment(s).");
    }
}