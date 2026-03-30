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
        Schema::table('timetable_lessons', function (Blueprint $table) {
            $table->enum('delivery_mode', ['physical', 'online', 'hybrid'])->default('physical')->after('lesson_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('timetable_lessons', function (Blueprint $table) {
            $table->dropColumn('delivery_mode');
        });
    }
};