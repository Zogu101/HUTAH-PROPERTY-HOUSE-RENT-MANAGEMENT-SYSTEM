<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            // --- Primary Key ---
            $table->id(); // Auto-incrementing bigint primary key

            // --- Basic Identity ---
            $table->string('name');                          // Full legal name
            $table->string('email')->unique();               // Must be unique — login identifier
            $table->string('phone')->nullable();             // Phone number — nullable initially
            $table->timestamp('email_verified_at')->nullable(); // NULL until email is verified

            // --- Auth ---
            $table->string('password');                      // Bcrypt hashed — never plain text
            $table->rememberToken();                         // For "Remember Me" 30-day sessions

            // --- Role ---
            // All 3 roles live in one table. The role column tells the system who the user is.
            $table->enum('role', ['super_admin', 'landlord', 'tenant'])->default('tenant');

            // --- Profile ---
            $table->string('profile_photo')->nullable();     // Path to uploaded photo in storage

            // --- Tenant-Specific Fields (null for landlords and admins) ---
            $table->date('date_of_birth')->nullable();       // Used for tenant identity verification
            $table->string('national_id')->nullable();       // Optional — improves tenant screening score

            // --- Tenant Profile Fields for Screening Score ---
            $table->string('income_range')->nullable();      // e.g. "₦100,000 – ₦300,000"
            $table->string('current_address')->nullable();   // Where the tenant currently lives

            // --- Account Status ---
            // is_active: FALSE means suspended (temporary). is_banned: TRUE means permanently banned.
            $table->boolean('is_active')->default(true);
            $table->boolean('is_banned')->default(false);

            // --- Referral System ---
            // Each user gets a unique referral code shown on their profile page
            $table->string('referral_code')->unique()->nullable();
            // Links to the user who referred this person (self-referencing FK to users.id)
            $table->foreignId('referred_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps(); // created_at and updated_at
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
