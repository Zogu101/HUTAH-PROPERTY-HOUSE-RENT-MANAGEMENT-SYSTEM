<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

/**
 * SuperAdminSeeder
 * -----------------
 * Creates the Super Admin account.
 *
 * The Super Admin is NOT created through the public registration form.
 * This seeder is the ONLY way to create the admin account — run it
 * once during initial setup and never again.
 *
 * HOW TO RUN JUST THIS SEEDER:
 *   php artisan db:seed --class=SuperAdminSeeder
 *
 * IMPORTANT: Change the email and password below before running
 * in production. Never use these defaults on a live server.
 */
class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        /*
        | updateOrCreate() is used instead of create() so that running
        | this seeder a second time does not create a duplicate admin.
        | It will UPDATE the existing record if the email already exists,
        | or CREATE a new one if it does not.
        |
        | First argument  → the column(s) to search by (email)
        | Second argument → the values to set/update
        */
        User::updateOrCreate(
            [
                // Search for an existing user with this email
                'email' => 'admin@hutah.com',
            ],
            [
                // These values are set on create OR updated if record exists
                'name'              => 'Hutah Admin',
                'email'             => 'admin@hutah.com',
                'phone'             => '08000000000',
                'password'          => Hash::make('Admin@12345'),
                /*
                | IMPORTANT: Change this password immediately after first login.
                | The password must meet your system's rules:
                |   ✓ Minimum 8 characters
                |   ✓ At least one uppercase letter
                |   ✓ At least one lowercase letter
                |   ✓ At least one number
                |   ✓ At least one special character
                */

                'role'              => 'super_admin',

                /*
                | The admin's email is pre-verified — we set this to now()
                | so the admin is not locked out waiting for a verification email.
                | Regular landlords and tenants must verify their email first.
                */
                'email_verified_at' => now(),

                'is_active'         => true,
                'is_banned'         => false,

                /*
                | Generate a unique referral code for the admin.
                | Str::upper(Str::random(8)) produces something like 'HUTAHADMN'
                | The admin can share this but it is mainly for landlords/tenants.
                */
                'referral_code'     => 'HUTAH-ADMIN',
            ]
        );

        // Output a confirmation message in the terminal
        $this->command->info('✓ Super Admin account created successfully.');
        $this->command->info('  Email:    admin@hutah.com');
        $this->command->info('  Password: Admin@12345');
        $this->command->warn('  ⚠ Remember to change the password after first login!');
    }
}