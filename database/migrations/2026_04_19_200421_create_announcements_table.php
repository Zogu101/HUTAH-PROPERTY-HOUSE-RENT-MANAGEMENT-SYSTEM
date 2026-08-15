<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Announcements Table
 * --------------------
 * Stores platform-wide announcements created by the Super Admin.
 * Announcements are broadcast to all landlords, all tenants, or everyone.
 * They appear as in-app notifications and are also sent by email.
 *
 * EXAMPLES:
 *   - "We are upgrading our payment system on Saturday. Brief downtime expected."
 *   - "New feature: You can now download annual rent reports as PDF."
 *   - "Public holiday notice: Support will be unavailable on December 25th."
 *
 * RELATIONSHIP:
 *   - Belongs to users (created_by_id) → announcement WRITTEN BY Super Admin
 *
 * NOTE ON DELIVERY:
 *   The actual sending (email + in-app notification) is handled by a
 *   queued job triggered when the announcement is saved.
 *   This table stores the announcement content and targeting info.
 *   Individual delivery records live in the notifications table (Laravel built-in).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {

            $table->id();

            // The Super Admin who composed this announcement
            $table->foreignId('created_by_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Short headline for the announcement
            // e.g. 'Scheduled Maintenance on Saturday'
            $table->string('title');

            // The full announcement message body
            $table->text('body');

            /*
            | target_audience → who should receive this announcement.
            | 'landlords' → sent only to all landlord accounts
            | 'tenants'   → sent only to all tenant accounts
            | 'all'       → sent to every user on the platform
            */
            $table->enum('target_audience', [
                'landlords',
                'tenants',
                'all',
            ])->default('all');

            /*
            | is_sent → FALSE until the queued job successfully
            | dispatches the announcement to all recipients.
            | TRUE once sending is complete.
            | Prevents accidental duplicate sending.
            */
            $table->boolean('is_sent')->default(false);

            // When the announcement was actually sent out to recipients
            $table->timestamp('sent_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};