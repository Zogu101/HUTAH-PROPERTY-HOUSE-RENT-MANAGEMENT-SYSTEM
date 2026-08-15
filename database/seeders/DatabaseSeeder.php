<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * DatabaseSeeder
 * ---------------
 * The master seeder that calls all other seeders in the correct order.
 *
 * ORDER MATTERS:
 *   1. SuperAdminSeeder  → creates the admin user first
 *   2. AmenitiesSeeder   → creates amenities (no dependencies)
 *   3. SettingsSeeder    → creates platform settings (no dependencies)
 *
 * HOW TO RUN ALL SEEDERS:
 *   php artisan db:seed
 *
 * HOW TO RUN A SINGLE SEEDER:
 *   php artisan db:seed --class=SuperAdminSeeder
 *
 * HOW TO FRESH MIGRATE AND RESEED EVERYTHING:
 *   php artisan migrate:fresh --seed
 *   WARNING: migrate:fresh DROPS ALL TABLES and recreates them.
 *   Never run this on a live server with real data.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('');
        $this->command->info('========================================');
        $this->command->info('   Hutah — Seeding Database');
        $this->command->info('========================================');
        $this->command->info('');

        // Step 1 — Create the Super Admin account
        $this->call(SuperAdminSeeder::class);

        // Step 2 — Seed default amenities list
        $this->call(AmenitiesSeeder::class);

        // Step 3 — Seed default platform settings
        $this->call(SettingsSeeder::class);

        $this->command->info('');
        $this->command->info('========================================');
        $this->command->info('   ✓ All seeders completed successfully');
        $this->command->info('========================================');
        $this->command->info('');
    }
}