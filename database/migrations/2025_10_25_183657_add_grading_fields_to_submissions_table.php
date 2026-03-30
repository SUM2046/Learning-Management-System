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
        Schema::table('submissions', function (Blueprint $table) {
            // Add grading fields
            $table->decimal('grade', 5, 2)->nullable()->after('file_path');
            $table->decimal('max_points', 5, 2)->nullable()->after('grade');
            $table->timestamp('graded_at')->nullable()->after('max_points');

            // Add late submission tracking
            $table->boolean('is_late')->default(false)->after('graded_at');
            $table->decimal('late_penalty', 5, 2)->default(0)->after('is_late');
            $table->decimal('final_grade', 5, 2)->nullable()->after('late_penalty');
            $table->text('remarks')->nullable()->after('final_grade');

            // Add feedback field (if not exists)
            if (!Schema::hasColumn('submissions', 'feedback')) {
                $table->text('feedback')->nullable()->after('remarks');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn([
                'grade',
                'max_points',
                'graded_at',
                'is_late',
                'late_penalty',
                'final_grade',
                'remarks'
            ]);
        });
    }
};