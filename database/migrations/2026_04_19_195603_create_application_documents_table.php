<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Application Documents Table
 * ----------------------------
 * Stores supporting documents uploaded with a rental application.
 * e.g. ID card, employment letter, utility bill, bank statement.
 *
 * RELATIONSHIP:
 *   Belongs to rental_applications → One-to-Many
 *   One application can have MANY supporting documents.
 *   One document BELONGS TO one application.
 *
 * WHY SEPARATE TABLE?
 *   Same reason as property_photos — an application can have
 *   multiple documents (your scope says up to 5 files).
 *   Storing file paths in separate rows is cleaner than
 *   having doc1, doc2... doc5 columns in the applications table.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_documents', function (Blueprint $table) {

            $table->id();

            /*
            | application_id → links this document to its application.
            | cascadeOnDelete() → when an application is deleted,
            | all its documents are deleted from the DB automatically.
            | Remember to also delete the actual files from storage.
            */
            $table->foreignId('application_id')
                  ->constrained('rental_applications')
                  ->cascadeOnDelete();

            /*
            | path → file location in Laravel storage.
            | e.g. 'application-documents/app_12_id_card.pdf'
            */
            $table->string('path');

            /*
            | original_name → the filename the user uploaded.
            | e.g. 'John_Doe_ID_Card.pdf'
            | We store this separately because we rename files on upload
            | to avoid conflicts and special characters in file names.
            | This is what we display to the landlord reviewing the application.
            */
            $table->string('original_name');

            /*
            | document_type → optional label for what kind of document this is.
            | e.g. 'id_card', 'employment_letter', 'utility_bill', 'other'
            | Helps landlords quickly identify what they are looking at.
            */
            $table->string('document_type')->nullable();

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_documents');
    }
};