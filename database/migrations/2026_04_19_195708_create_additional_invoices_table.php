<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Additional Invoices Table
 * --------------------------
 * Stores manual invoices raised by landlords for charges
 * beyond regular rent. These appear on the tenant's dashboard
 * as separate outstanding items alongside their rent.
 *
 * EXAMPLES OF USE:
 *   - Electricity bill for February: ₦8,500
 *   - Water bill: ₦3,000
 *   - Repair cost tenant is responsible for: ₦25,000
 *   - Any other agreed charge between landlord and tenant
 *
 * RELATIONSHIPS:
 *   - Belongs to leases         → One lease HAS MANY additional invoices
 *   - Belongs to users/tenant   → invoice is OWED BY a tenant
 *   - Belongs to users/landlord → invoice is RAISED BY a landlord
 *
 * PAYMENT FLOW:
 *   Tenant pays additional invoices the same way as rent —
 *   through Paystack or Monnify. A receipt is generated for each.
 *   Payment is recorded directly on this table (paid_at, status).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('additional_invoices', function (Blueprint $table) {

            $table->id();

            /*
            | lease_id → the active lease this invoice is associated with.
            | We tie invoices to leases (not just properties) because
            | we need to know WHICH tenancy period the charge belongs to.
            | cascadeOnDelete() = invoice records removed if lease is deleted.
            */
            $table->foreignId('lease_id')
                  ->constrained('leases')
                  ->cascadeOnDelete();

            // The tenant who owes this amount
            $table->foreignId('tenant_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // The landlord who created this invoice
            $table->foreignId('landlord_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            /*
            |------------------------------------------------------------------
            | Invoice Details
            |------------------------------------------------------------------
            */

            // Short label describing what the charge is for
            // e.g. 'February Electricity Bill', 'Kitchen Pipe Repair'
            $table->string('title');

            // The amount owed by the tenant for this invoice
            $table->decimal('amount', 10, 2);

            // The deadline by which the tenant must pay this invoice
            $table->date('due_date');

            /*
            | notes → optional additional explanation from the landlord.
            | e.g. "EKEDC bill receipt attached. Please pay before 15th."
            */
            $table->text('notes')->nullable();

            /*
            |------------------------------------------------------------------
            | Payment Status
            |------------------------------------------------------------------
            | 'unpaid' → tenant has not yet paid this invoice
            | 'paid'   → tenant has paid — paid_at is set
            */
            $table->enum('status', ['unpaid', 'paid'])->default('unpaid');

            // Timestamp of when the tenant paid this invoice. NULL if unpaid.
            $table->timestamp('paid_at')->nullable();

            /*
            | payment_reference → gateway reference if paid online.
            | Allows cross-referencing with Paystack/Monnify records.
            */
            $table->string('payment_reference')->nullable();

            /*
            | receipt_pdf_path → path to generated PDF receipt after payment.
            | e.g. 'receipts/invoice_receipt_15.pdf'
            */
            $table->string('receipt_pdf_path')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('additional_invoices');
    }
};