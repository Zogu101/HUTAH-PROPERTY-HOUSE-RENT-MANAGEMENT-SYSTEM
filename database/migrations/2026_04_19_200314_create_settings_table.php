<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Settings Table
 * ---------------
 * Stores global platform configuration managed by the Super Admin.
 * Works as a simple key-value store — each row is one setting.
 *
 * WHY KEY-VALUE?
 *   Instead of having one row with 20 columns (fee_type, fee_value,
 *   fee_payer, referral_reward...), we store each setting as its own
 *   row with a key and value. This means adding new settings never
 *   requires a new migration — just insert a new row.
 *
 * EXAMPLES OF SETTINGS STORED HERE:
 *   key: 'service_fee_type'    value: 'percentage'
 *   key: 'service_fee_value'   value: '2.5'
 *   key: 'service_fee_payer'   value: 'tenant'
 *   key: 'referral_reward'     value: '500'
 *   key: 'landlord_approval'   value: 'auto'  (auto or manual)
 *
 * HOW TO USE IN CODE:
 *   // Get a setting:
 *   $feeType = Setting::where('key', 'service_fee_type')->value('value');
 *
 *   // Or create a helper (we will do this later):
 *   setting('service_fee_type') // returns 'percentage'
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {

            $table->id();

            /*
            | key → the unique name of this setting.
            | Must be unique — you cannot have two rows for 'service_fee_type'.
            | Use snake_case for consistency.
            | e.g. 'service_fee_type', 'service_fee_value', 'referral_reward'
            */
            $table->string('key')->unique();

            /*
            | value → the current value of this setting.
            | Always stored as text — cast to the right type in your code.
            | e.g. '2.5' stored as text, cast to float when used in calculations.
            | NULL means the setting exists but has no value configured yet.
            */
            $table->text('value')->nullable();

            /*
            | description → explains what this setting does.
            | Shown in the Super Admin settings panel so the admin
            | understands what they are changing.
            | e.g. 'The percentage charged per rent payment as platform fee.'
            */
            $table->string('description')->nullable();

            /*
            | group → organizes settings into sections in the admin panel.
            | e.g. 'fees', 'referrals', 'notifications', 'general'
            | Makes the settings page easier to navigate.
            */
            $table->string('group')->default('general');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};