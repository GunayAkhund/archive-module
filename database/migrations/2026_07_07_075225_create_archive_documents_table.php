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
            $table->foreignId('senedi_gonderen_id')->constrained()->cascadeOnDelete();
            $table->foreignId('document_type_id')->constrained()->cascadeOnDelete();
            $table->string('daxilolma_N0')->nullable();
            $table->date('daxilolma_tarixi')->nullable();
            $table->string('senedin_N0')->nullable();
            $table->date('senedin_tarixi')->nullable();
            $table->string('gonderen_ad')->nullable();
            $table->string('unvan')->nullable();
            $table->text('mezmun')->nullable();
            $table->foreignId('document_form_id')->constrained()->cascadeOnDelete();
            $table->foreignId('archive_type_id')->constrained()->cascadeOnDelete();
            $table->string('sehife_sayi');
            $table->string('elave_sayi');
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
