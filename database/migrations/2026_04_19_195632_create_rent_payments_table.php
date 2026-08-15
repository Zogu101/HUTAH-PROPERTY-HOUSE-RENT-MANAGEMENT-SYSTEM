<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Rent Payments Table
 * --------------------
 * Records every rent payment transaction in the system.
 * This is the financial heart — every naira that flows through
 * the platform is recorded here.
 *
 * RELATIONSHIPS:
 *   - Belongs to leases          → One lease HAS MANY payment records
 *   - Belongs to users/tenant    → payment made BY a tenant
 *   - Belongs to users/landlord  → payment received BY a landlord
 *
 * HOW RECORDS ARE CREATED:
 *   The FIRST payment record is created automatically when a lease is created.
 *   SUBSEQUENT records are created when the previous one is paid or overdue.
 *   A Laravel scheduled job runs daily to check and update statuses.
 *
 * AMOUNT BREAKDOWN (all stored separately for clear reporting):
 *   amount_due    = base rent for the period
 *   penalty_amount = late fee added if payment is overdue
 *   service_fee   = platform's cut
 *   amount_paid   = total actually charged to the tenant
 *                 = amount_due + penalty_amount + service_fee
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rent_payments', function (Blueprint $table) {

            $table->id();

            /*
            | lease_id → which lease this payment belongs to.
            | cascadeOnDelete() = if a lease is deleted, its payment records go.
            */
            $table->foreignId('lease_id')
                  ->constrained('leases')
                  ->cascadeOnDelete();

            // The tenant who made (or owes) the payment
            $table->foreignId('tenant_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // The landlord receiving the payment
            $table->foreignId('landlord_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            /*
            |------------------------------------------------------------------
            | Amount Breakdown
            |------------------------------------------------------------------
            */

            // The base rent amount for this period (locked from lease)
            $table->decimal('amount_due', 10, 2);

            // Late penalty added if payment is past due date.
            // Zero if paid on time. Calculated daily by scheduler.
            $table->decimal('penalty_amount', 10, 2)->default(0);

            // Platform service fee for this transaction.
            // Calculated based on Super Admin's fee settings.
            $table->decimal('service_fee', 10, 2)->default(0);

            // Total amount the tenant actually pays:
            // amount_due + penalty_amount + service_fee
            $table->decimal('amount_paid', 10, 2)->default(0);

            /*
            |------------------------------------------------------------------
            | Period Info
            |------------------------------------------------------------------
            */

            // The date this payment was due
            $table->date('due_date');

            /*
            | period_label → human-readable label for this payment period.
            | e.g. 'April 2025' for monthly, 'Q1 2025' for quarterly.
            | Shown in the tenant's payment history and on the receipt PDF.
            */
            $table->string('period_label');

            /*
            |------------------------------------------------------------------
            | Payment Status
            |------------------------------------------------------------------
            | 'unpaid'         → created but not yet paid (due date not passed)
            | 'paid'           → payment confirmed via gateway verification
            | 'overdue'        → due date passed without payment (set by scheduler)
            | 'partially_paid' → tenant paid some but not full amount (edge case)
            */
            $table->enum('status', [
                'unpaid',
                'paid',
                'overdue',
                'partially_paid',
            ])->default('unpaid');

            /*
            |------------------------------------------------------------------
            | Payment Gateway Info
            |------------------------------------------------------------------
            | Only populated after a successful payment.
            */

            // When the payment was successfully completed. NULL if not yet paid.
            $table->timestamp('paid_at')->nullable();

            // Which gateway the tenant used to pay
            $table->enum('payment_gateway', ['paystack', 'monnify'])->nullable();

            /*
            | payment_reference → the unique transaction ID from the gateway.
            | e.g. 'PAY-20250401-ABC123XYZ' from Paystack.
            | Used to verify the payment server-side after webhook.
            | Unique constraint ensures no duplicate payment records.
            */
            $table->string('payment_reference')->unique()->nullable();

            /*
            | receipt_pdf_path → path to the auto-generated PDF receipt.
            | e.g. 'receipts/receipt_payment_42.pdf'
            | Generated automatically after successful payment.
            | Tenant can download this from their payment history any time.
            */
            $table->string('receipt_pdf_path')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rent_payments');
    }
};