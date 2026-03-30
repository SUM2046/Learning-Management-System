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
        Schema::create('timetable_attendances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('timetable_lesson_id');
            $table->unsignedBigInteger('student_id');
            $table->enum('status', ['present', 'absent', 'late', 'excused'])->default('absent');
            $table->datetime('marked_at')->nullable(); // When attendance was marked
            $table->text('notes')->nullable(); // Reason for absence/excuse
            $table->unsignedBigInteger('marked_by')->nullable(); // Teacher who marked attendance
            $table->timestamps();

            $table->foreign('timetable_lesson_id')->references('id')->on('timetable_lessons')->onDelete('cascade');
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('marked_by')->references('id')->on('users')->onDelete('set null');
            
            $table->unique(['timetable_lesson_id', 'student_id']);
            $table->index(['student_id', 'status']);
            $table->index(['timetable_lesson_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timetable_attendances');
    }
};