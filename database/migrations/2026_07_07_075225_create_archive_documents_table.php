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
        Schema::create('archive_documents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sender_id')->nullable()->constrained('senders')->nullOnDelete();
            $table->foreignId('document_type_id')->nullable()->constrained('document_types')->nullOnDelete();
            $table->foreignId('document_form_id')->nullable()->constrained('document_forms')->nullOnDelete();
            $table->foreignId('archive_type_id')->nullable()->constrained('archive_types')->nullOnDelete();

            $table->string('incoming_N0')->nullable();
            $table->date('incoming_date')->nullable();

            $table->string('document_N0')->nullable();
            $table->date('document_date')->nullable();

            $table->string('organization')->nullable();
            $table->string('adress')->nullable();
            $table->text('subject')->nullable();

            $table->string('page_count')->nullable();
            $table->string('attachment_count')->nullable();


            $table->foreignId('executive_department_id')->nullable()->constrained('executive_departments')->nullOnDelete();
            $table->foreignId('demand_id')->nullable()->constrained('demands')->nullOnDelete();
            $table->foreignId('result_id')->nullable()->constrained('results')->nullOnDelete();
            $table->foreignId('signer_id')->nullable()->constrained('adressed_people')->nullOnDelete();

            $table->date('last_date')->nullable();
            $table->date('result_date')->nullable();

            $table->boolean('under_control')->default(false);

            $table->text('answer')->nullable();

            $table->string('file')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('archive_documents');
    }
};
