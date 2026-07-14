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
        Schema::table('senders', function (Blueprint $table) {
            $table->boolean('status');
        });
        Schema::table('document_types', function (Blueprint $table) {
            $table->boolean('status');
        });
        Schema::table('document_forms', function (Blueprint $table) {
            $table->boolean('status');
        });
        Schema::table('archive_types', function (Blueprint $table) {
            $table->boolean('status');
        });
        Schema::table('demands', function (Blueprint $table) {
            $table->boolean('status');
        });
        Schema::table('results', function (Blueprint $table) {
            $table->boolean('status');
        });
        Schema::table('executive_departments', function (Blueprint $table) {
            $table->boolean('status');
        });
        Schema::table('adressed_people', function (Blueprint $table) {
            $table->boolean('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('senders', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('document_types', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('document_forms', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('archive_types', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('demands', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('results', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('executive_departments', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('adressed_people', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
