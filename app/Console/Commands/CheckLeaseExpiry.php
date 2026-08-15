<?php

namespace App\Console\Commands;

use App\Models\Lease;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Carbon\Carbon;

/**
 * CheckLeaseExpiry
 * -----------------
 * Runs daily to manage lease lifecycle automatically.
 *
 * WHAT IT DOES:
 *   1. Sends expiry warnings to both landlord and tenant at 60 and 30 days
 *   2. Automatically expires leases that have passed their end_date
 *   3. Marks the property as 'available' when a lease expires
 *
 * RUN MANUALLY:
 *   php artisan hutah:check-lease-expiry
 *
 * SCHEDULED:
 *   Daily at 7:00 AM (set in routes/console.php)
 */
class CheckLeaseExpiry extends Command
{
    protected $signature   = 'hutah:check-lease-expiry';
    protected $description = 'Send lease expiry warnings and auto-expire ended leases';

    public function __construct(private NotificationService $notifications)
    {
        parent::__construct();
    }

    public function handle(): void
    {
        $this->info('Checking lease expiry...');

        /*
        |----------------------------------------------------------------------
        | STEP 1: Send expiry warnings at 60 and 30 days before end_date
        |----------------------------------------------------------------------
        */
        foreach ([60, 30] as $days) {
            $targetDate = Carbon::today()->addDays($days);

            $leases = Lease::where('status', 'active')
                ->whereDate('end_date', $targetDate)
                ->with(['tenant', 'landlord', 'property'])
                ->get();

            foreach ($leases as $lease) {

                // Notify tenant
                $this->notifications->send(
                    user: $lease->tenant,
                    type: 'lease',
                    data: [
                        'title'         => "Lease Expiring in {$days} Days",
                        'message'       => "Your lease for {$lease->property->title} expires on " .
                                           $lease->end_date->format('d F Y') .
                                           ". Contact your landlord about renewal.",
                        'url'           => route('tenant.lease.show'),
                        'email_subject' => "Lease Expiry Notice: {$days} Days Remaining",
                        'cta_text'      => 'View Lease',
                    ],
                );

                // Notify landlord
                $this->notifications->send(
                    user: $lease->landlord,
                    type: 'lease',
                    data: [
                        'title'         => "Lease Expiring in {$days} Days",
                        'message'       => "The lease for {$lease->property->title} " .
                                           "(tenant: {$lease->tenant->name}) expires on " .
                                           $lease->end_date->format('d F Y') . ".",
                        'url'           => route('landlord.leases.show', $lease),
                        'email_subject' => "Tenant Lease Expiring: {$days} Days Remaining",
                        'cta_text'      => 'View Lease',
                    ],
                );
            }

            $this->info("Sent warnings for {$leases->count()} lease(s) expiring in {$days} days.");
        }

        /*
        |----------------------------------------------------------------------
        | STEP 2: Auto-expire leases that have passed their end_date
        |----------------------------------------------------------------------
        */
        $expiredLeases = Lease::where('status', 'active')
            ->where('end_date', '<', Carbon::today())
            ->with(['property', 'tenant', 'landlord'])
            ->get();

        foreach ($expiredLeases as $lease) {
            // Mark lease as expired
            $lease->update(['status' => 'expired']);

            // Free up the property for new applications
            $lease->property->update(['status' => 'available']);

            // Notify tenant
            $this->notifications->send(
                user: $lease->tenant,
                type: 'lease',
                data: [
                    'title'         => 'Your Lease Has Expired',
                    'message'       => "Your lease for {$lease->property->title} has expired. " .
                                       "Please contact your landlord if you need to discuss renewal.",
                    'url'           => route('tenant.lease.show'),
                    'email_subject' => 'Your Lease Has Expired',
                    'cta_text'      => 'View Details',
                ],
            );

            // Notify landlord
            $this->notifications->send(
                user: $lease->landlord,
                type: 'lease',
                data: [
                    'title'         => 'Lease Expired',
                    'message'       => "The lease for {$lease->property->title} " .
                                       "(tenant: {$lease->tenant->name}) has expired. " .
                                       "The property is now available.",
                    'url'           => route('landlord.leases.show', $lease),
                    'email_subject' => 'Lease Expired — Property Now Available',
                    'cta_text'      => 'View Lease',
                ],
            );
        }

        $this->info("Auto-expired {$expiredLeases->count()} lease(s).");
    }
}