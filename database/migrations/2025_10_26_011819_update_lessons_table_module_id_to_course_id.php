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
        // This migration appears to be incomplete or unnecessary
        // The lessons table should have module_id, not course_id
        // Lessons belong to modules, and modules belong to courses
        // No changes needed as the structure is correct
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No changes needed
    }
};
