<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Property Expenses Table
 * ------------------------
 * Landlords log their own out-of-pocket costs per property.
 * This is NOT about what tenants pay — it is about what
 * the LANDLORD spends on the property themselves.
 *
 * PURPOSE:
 *   Allows landlords to see their TRUE profit per property:
 *   Net Profit = Total Rent Collected - Total Expenses Logged
 *
 * EXAMPLES:
 *   - Roof repair: ₦150,000 paid to contractor
 *   - Annual property tax: ₦80,000
 *   - Agency fee to find current tenant: ₦30,000
 *   - New water heater installation: ₦45,000
 *
 * RELATIONSHIPS:
 *   - Belongs to properties     → One property HAS MANY expenses
 *   - Belongs to users/landlord → expense RECORDED BY a landlord
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_expenses', function (Blueprint $table) {

            $table->id();

            /*
            | property_id → which property this expense was for.
            | cascadeOnDelete() = expenses are removed if property is deleted.
            */
            $table->foreignId('property_id')
                  ->constrained('properties')
                  ->cascadeOnDelete();

            // The landlord recording this expense
            $table->foreignId('landlord_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            /*
            |------------------------------------------------------------------
            | Expense Details
            |------------------------------------------------------------------
            */

            // What the expense was for
            // e.g. 'Roof Repair', 'Annual Property Tax', 'Agency Fee'
            $table->string('title');

            /*
            | category → helps with grouping in financial reports.
            | Stored as a string (not enum) so landlords can enter
            | custom categories beyond the defaults.
            | Default suggestions: Repairs, Maintenance, Tax, Agency Fee,
            | Utilities, Insurance, Furnishing, Legal, Other
            */
            $table->string('category');

            // Amount spent in Naira
            $table->decimal('amount', 10, 2);

            // The actual date the expense was incurred (not when it was logged)
            $table->date('expense_date');

            /*
            | receipt_path → optional uploaded proof of expense.
            | e.g. contractor invoice, tax receipt, bank transfer screenshot.
            | Stored as file path in storage.
            | e.g. 'expenses/receipts/expense_8_receipt.pdf'
            */
            $table->string('receipt_path')->nullable();

            // Any additional context the landlord wants to note
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_expenses');
    }
};