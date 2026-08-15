<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add category column to amenities table.
 * -----------------------------------------
 * Category groups amenities visually in the property form.
 * e.g. 'Utilities', 'Security', 'Outdoor', 'Interior', 'Parking'
 *
 * nullable() because existing rows won't have a category yet —
 * the AmenitiesSeeder will be updated to fill these in.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('amenities', function (Blueprint $table) {
            /*
            | Add category after the name column.
            | nullable so existing seeded amenities don't break.
            | Default 'General' means uncategorized amenities still group cleanly.
            */
            $table->string('category')->nullable()->default('General')->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('amenities', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }
};