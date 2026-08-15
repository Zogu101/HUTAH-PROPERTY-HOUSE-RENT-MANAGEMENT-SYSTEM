<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bank Accounts Table
 * --------------------
 * Stores landlord payout bank account details.
 * Landlords must add their bank account before they can receive
 * payments from tenants through the platform.
 *
 * RELATIONSHIP:
 *   Belongs to users (landlord) → One-to-One
 *   One landlord HAS ONE bank account.
 *   (We only allow one active payout account per landlord)
 *
 * SECURITY NOTE:
 *   We store ONLY the account number and bank name — never card details,
 *   BVN, or any sensitive financial data. Actual payouts are handled
 *   entirely by Paystack/Monnify APIs.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bank_accounts', function (Blueprint $table) {

            $table->id();

            /*
            | landlord_id → the landlord this account belongs to.
            | unique() enforces the One-to-One relationship —
            | one landlord can only have one bank account record.
            | cascadeOnDelete() cleans up the bank account if the landlord
            | account is ever deleted.
            |
            | RELATIONSHIP: One landlord → One bank account (One-to-One)
            */
            $table->foreignId('landlord_id')
                  ->unique()
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Full name of the Nigerian bank
            // e.g. 'First Bank of Nigeria', 'Guaranty Trust Bank'
            $table->string('bank_name');

            /*
            | bank_code → the short code for the bank used by Paystack API.
            | e.g. '011' for First Bank, '058' for GTB.
            | Needed when initiating transfers via Paystack.
            */
            $table->string('bank_code');

            // 10-digit NUBAN account number
            $table->string('account_number', 10);

            /*
            | account_name → the name on the bank account.
            | This is fetched and VERIFIED via Paystack's account resolution
            | API when the landlord enters their account number.
            | We store it here so the landlord can confirm it is correct.
            */
            $table->string('account_name');

            /*
            | is_verified → TRUE once the account name has been confirmed
            | by the landlord after Paystack resolves it.
            | Unverified accounts cannot receive payouts.
            */
            $table->boolean('is_verified')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bank_accounts');
    }
};