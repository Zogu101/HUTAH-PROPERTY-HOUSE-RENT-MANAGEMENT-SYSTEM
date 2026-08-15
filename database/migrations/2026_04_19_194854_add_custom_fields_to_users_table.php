<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * AddCustomFieldsToUsersTable
 * ----------------------------
 * Breeze already created the users table with basic fields:
 * id, name, email, password, remember_token, email_verified_at, timestamps.
 *
 * This migration adds all the extra columns our system needs
 * that Breeze did not know about.
 *
 * We NEVER edit the original migration file after it has been run —
 * instead we always create a new migration to modify existing tables.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            /*
            |----------------------------------------------------------------------
            | SAFE MIGRATION — checks if each column exists before adding it.
            |----------------------------------------------------------------------
            | We use hasColumn() to check first because some columns may have
            | already been created by Breeze's default users migration.
            | This prevents "Duplicate column" errors on any column.
            */

            // Role column — tells the system who the user is
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['super_admin', 'landlord', 'tenant'])
                    ->default('tenant')
                    ->after('email');
            }

            // Phone number
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->after('role');
            }

            // Profile photo path in storage
            if (!Schema::hasColumn('users', 'profile_photo')) {
                $table->string('profile_photo')->nullable()->after('phone');
            }

            // Tenant identity — date of birth
            if (!Schema::hasColumn('users', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable()->after('profile_photo');
            }

            // Tenant identity — national ID number
            if (!Schema::hasColumn('users', 'national_id')) {
                $table->string('national_id')->nullable()->after('date_of_birth');
            }

            // Tenant screening score — income bracket
            if (!Schema::hasColumn('users', 'income_range')) {
                $table->string('income_range')->nullable()->after('national_id');
            }

            // Tenant screening score — current living address
            if (!Schema::hasColumn('users', 'current_address')) {
                $table->string('current_address')->nullable()->after('income_range');
            }

            // Account status — FALSE means suspended
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('current_address');
            }

            // Account status — TRUE means permanently banned
            if (!Schema::hasColumn('users', 'is_banned')) {
                $table->boolean('is_banned')->default(false)->after('is_active');
            }

            // Referral — unique code shown on user's profile to share
            if (!Schema::hasColumn('users', 'referral_code')) {
                $table->string('referral_code')->unique()->nullable()->after('is_banned');
            }

            // Referral — who referred this user (self-referencing FK to users.id)
            if (!Schema::hasColumn('users', 'referred_by')) {
                $table->foreignId('referred_by')
                    ->nullable()
                    ->after('referral_code')
                    ->constrained('users')
                    ->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migration — remove everything we added.
     * This runs when you do: php artisan migrate:rollback
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Drop foreign key first — must happen before dropping the column
            if (Schema::hasColumn('users', 'referred_by')) {
                $table->dropForeign(['referred_by']);
                $table->dropColumn('referred_by');
            }

            // Drop all other added columns only if they exist
            $columns = [
                'role', 'phone', 'profile_photo',
                'date_of_birth', 'national_id',
                'income_range', 'current_address',
                'is_active', 'is_banned', 'referral_code',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};