<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Referrals Table
 * ----------------
 * Tracks referrals between users on the platform.
 * When a user shares their referral code and someone registers with it,
 * that referral is recorded here and tracked until the reward is earned.
 *
 * REWARD TRIGGER:
 *   - Landlord referral → reward earned when referred landlord publishes first property
 *   - Tenant referral   → reward earned when referred tenant makes first rent payment
 *
 * REWARD TYPE:
 *   Credits applied as a discount on the next platform service fee transaction.
 *   The reward amount is set by the Super Admin in the settings table.
 *
 * RELATIONSHIPS:
 *   - Belongs to users (referrer_id) → the user WHO referred someone
 *   - Belongs to users (referred_id) → the user WHO WAS referred
 *   Both are SELF-REFERENCING foreign keys pointing to users.id
 *
 * NOTE:
 *   The referred_by column on the users table tells us WHO referred a user.
 *   This referrals table gives us more detail — the status, reward amount,
 *   and whether the qualifying action has been completed.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referrals', function (Blueprint $table) {

            $table->id();

            /*
            | referrer_id → the existing user who shared their referral code.
            | This person earns the reward when conditions are met.
            */
            $table->foreignId('referrer_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            /*
            | referred_id → the new user who registered using the referral code.
            | unique() → one user can only be referred once (cannot be
            | referred by multiple people for multiple rewards).
            */
            $table->foreignId('referred_id')
                  ->unique()
                  ->constrained('users')
                  ->cascadeOnDelete();

            /*
            |------------------------------------------------------------------
            | Referral Status
            |------------------------------------------------------------------
            | 'pending'   → referred user registered but has not yet completed
            |               the qualifying action (publish property / pay rent)
            | 'completed' → qualifying action done — reward has been issued
            | 'expired'   → referred user never completed the qualifying action
            |               within the allowed time window
            */
            $table->enum('status', [
                'pending',
                'completed',
                'expired',
            ])->default('pending');

            /*
            | reward_amount → the credit amount earned by the referrer.
            | Copied from settings at the time the reward is issued,
            | because the admin might change the reward amount later —
            | we want to record what was ACTUALLY earned, not the current rate.
            */
            $table->decimal('reward_amount', 10, 2)->default(0);

            /*
            | reward_applied → whether the referral credit has been
            | applied to an actual transaction (deducted from a service fee).
            | FALSE = credit is available but not yet used
            | TRUE  = credit has been used on a payment
            */
            $table->boolean('reward_applied')->default(false);

            // When the qualifying action was completed and reward issued
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referrals');
    }
};