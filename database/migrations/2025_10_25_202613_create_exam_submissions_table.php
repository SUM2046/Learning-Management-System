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
        Schema::create('exam_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->dateTime('submitted_at')->nullable();
            $table->decimal('grade', 8, 2)->nullable();
            $table->decimal('max_points', 8, 2)->nullable();
            $table->text('feedback')->nullable();
            $table->enum('status', ['submitted', 'graded', 'pending', 'absent'])->default('pending');
            $table->dateTime('graded_at')->nullable();
            $table->string('file_path')->nullable(); // For online exams
            $table->string('attendance_location')->nullable(); // For physical exams
            $table->enum('submission_type', ['online', 'physical'])->nullable();
            $table->boolean('late_submission')->default(false);
            $table->decimal('penalty_points', 8, 2)->default(0.00);
            $table->decimal('final_grade', 8, 2)->nullable();
            $table->timestamps();
            
            // Indexes for better performance
            $table->index(['exam_id', 'status']);
            $table->index(['student_id', 'exam_id']);
            $table->index('submitted_at');
            $table->index('graded_at');
            
            // Unique constraint to prevent duplicate submissions
            $table->unique(['exam_id', 'student_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_submissions');
    }
};