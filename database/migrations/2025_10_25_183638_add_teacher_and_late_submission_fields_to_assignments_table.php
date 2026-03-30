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
        Schema::table('assignments', function (Blueprint $table) {
            // Add teacher_id field (assignments are created by teachers)
            $table->unsignedBigInteger('teacher_id')->nullable()->after('course_id');
            
            // Add late submission fields
            $table->boolean('allow_late_submission')->default(false)->after('type');
            $table->decimal('late_penalty_percentage', 5, 2)->default(0)->after('allow_late_submission');
            
            // Add file upload field
            $table->string('file_path')->nullable()->after('late_penalty_percentage');
            
            // Add status field
            $table->enum('status', ['draft', 'published', 'archived'])->default('published')->after('file_path');
            
            // Add foreign key constraint
            $table->foreign('teacher_id')->references('id')->on('teachers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropForeign(['teacher_id']);
            $table->dropColumn([
                'teacher_id', 
                'allow_late_submission', 
                'late_penalty_percentage', 
                'file_path', 
                'status'
            ]);
        });
    }
};