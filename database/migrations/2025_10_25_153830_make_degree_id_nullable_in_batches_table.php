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
        Schema::table('batches', function (Blueprint $table) {
            // Make degree_id nullable to allow batches without degrees (standalone courses only)
            $table->unsignedBigInteger('degree_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('batches', function (Blueprint $table) {
            // Revert degree_id to not nullable
            $table->unsignedBigInteger('degree_id')->nullable(false)->change();
        });
    }
};