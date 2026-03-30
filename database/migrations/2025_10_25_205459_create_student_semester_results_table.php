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
        Schema::create('student_semester_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->foreignId('semester_id')->constrained()->onDelete('cascade');
            $table->foreignId('degree_id')->constrained()->onDelete('cascade');
            $table->decimal('percentage', 5, 2); // e.g., 85.50
            $table->string('letter_grade', 2); // A+, A, A-, B+, B, B-, C+, C, C-, D+, D, E
            $table->decimal('gpa_points', 3, 2); // e.g., 4.00, 3.70, 3.30, etc.
            $table->integer('credits_earned')->default(0); // Course credits earned
            $table->enum('status', ['pass', 'fail']); // Pass/Fail status
            $table->text('remarks')->nullable(); // Additional remarks
            $table->timestamps();

            // Unique constraint to prevent duplicate results
            $table->unique(['student_id', 'course_id', 'semester_id', 'degree_id'], 'unique_student_course_semester');
            
            // Indexes for better performance
            $table->index(['student_id', 'semester_id']);
            $table->index(['course_id', 'semester_id']);
            $table->index(['degree_id', 'semester_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_semester_results');
    }
};