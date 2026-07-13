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
        Schema::create('archive_document_adressed_person', function (Blueprint $table) {
            $table->id();

    $table->foreignId('archive_document_id')
        ->constrained('archive_documents')
        ->cascadeOnDelete();

    $table->foreignId('adressed_person_id')
        ->constrained('adressed_people')
        ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('archive_document_adressed_person');
    }
};
