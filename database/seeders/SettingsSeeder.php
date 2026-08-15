<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

/**
 * SettingsSeeder
 * ---------------
 * Populates the settings table with all default platform configuration.
 * The Super Admin can change any of these from the admin panel later.
 *
 * These are the settings the system REQUIRES to function correctly
 * from day one. Without them, service fee calculations and other
 * features would fail or return null.
 *
 * HOW TO RUN JUST THIS SEEDER:
 *   php artisan db:seed --class=SettingsSeeder
 */
class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [

            /*
            |------------------------------------------------------------------
            | Service Fee Settings
            |------------------------------------------------------------------
            | These control how much the platform charges per rent payment
            | and who pays the fee.
            */
            [
                'key'         => 'service_fee_type',
                'value'       => 'percentage',
                // 'percentage' = X% of rent amount
                // 'fixed'      = flat ₦X per transaction
                'description' => 'How the platform service fee is calculated: percentage or fixed amount.',
                'group'       => 'fees',
            ],
            [
                'key'         => 'service_fee_value',
                'value'       => '2.5',
                // 2.5 means 2.5% of the rent amount per transaction
                // If type is 'fixed', this would be the naira amount e.g. '500'
                'description' => 'The service fee value. If type is percentage, enter e.g. 2.5 for 2.5%. If fixed, enter the naira amount e.g. 500.',
                'group'       => 'fees',
            ],
            [
                'key'         => 'service_fee_payer',
                'value'       => 'tenant',
                // 'tenant'   = fee added on top of rent at checkout
                // 'landlord' = fee deducted from landlord payout
                'description' => 'Who pays the service fee: tenant (added to their payment) or landlord (deducted from payout).',
                'group'       => 'fees',
            ],

            /*
            |------------------------------------------------------------------
            | Referral Reward Settings
            |------------------------------------------------------------------
            */
            [
                'key'         => 'referral_reward_amount',
                'value'       => '500',
                // ₦500 credit applied as discount on next service fee
                'description' => 'The reward amount in Naira credited to a user when their referral completes a qualifying action.',
                'group'       => 'referrals',
            ],
            [
                'key'         => 'referral_reward_enabled',
                'value'       => 'true',
                'description' => 'Whether the referral reward system is active. Set to false to disable referral rewards.',
                'group'       => 'referrals',
            ],

            /*
            |------------------------------------------------------------------
            | Landlord Registration Settings
            |------------------------------------------------------------------
            */
            [
                'key'         => 'landlord_approval_mode',
                'value'       => 'auto',
                // 'auto'   = landlord account is active immediately after registration
                // 'manual' = Super Admin must approve landlord before they can list
                'description' => 'How landlord accounts are approved: auto (immediate) or manual (Super Admin must approve).',
                'group'       => 'general',
            ],

            /*
            |------------------------------------------------------------------
            | Platform Identity Settings
            |------------------------------------------------------------------
            */
            [
                'key'         => 'platform_name',
                'value'       => 'Hutah',
                'description' => 'The public name of this platform shown in emails and notifications.',
                'group'       => 'general',
            ],
            [
                'key'         => 'platform_email',
                'value'       => 'support@hutah.com',
                'description' => 'The support email address shown to users.',
                'group'       => 'general',
            ],
            [
                'key'         => 'platform_phone',
                'value'       => '08000000000',
                'description' => 'The support phone number shown to users.',
                'group'       => 'general',
            ],

            /*
            |------------------------------------------------------------------
            | Notification Settings
            |------------------------------------------------------------------
            */
            [
                'key'         => 'rent_reminder_days',
                'value'       => '7,3,0',
                // Comma-separated days before due date to send reminders
                // 7 = 7 days before, 3 = 3 days before, 0 = on the due date
                'description' => 'Comma-separated number of days before rent due date to send reminders to tenants.',
                'group'       => 'notifications',
            ],
            [
                'key'         => 'lease_expiry_warning_days',
                'value'       => '30',
                // Send lease expiry warning 30 days before end date
                'description' => 'How many days before lease expiry to send renewal warning notifications.',
                'group'       => 'notifications',
            ],
        ];

        /*
        | Loop through settings and insert each one.
        | firstOrCreate() ensures we never create duplicates
        | if this seeder is run more than once.
        */
        foreach ($settings as $setting) {
            Setting::firstOrCreate(
                ['key' => $setting['key']], // Search by key
                $setting                    // Values to set if creating
            );
        }

        $this->command->info('✓ ' . count($settings) . ' platform settings seeded successfully.');
    }
}