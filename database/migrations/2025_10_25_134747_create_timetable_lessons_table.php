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
        Schema::create('timetable_lessons', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('timetable_id');
            $table->unsignedBigInteger('timetable_slot_id');
            $table->unsignedBigInteger('course_id');
            $table->unsignedBigInteger('lesson_id');
            $table->unsignedBigInteger('teacher_id');
            $table->string('room')->nullable(); // Classroom/venue
            $table->enum('lesson_type', ['lecture', 'lab', 'tutorial', 'seminar', 'exam'])->default('lecture');
            $table->integer('max_students')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['scheduled', 'ongoing', 'completed', 'cancelled', 'rescheduled'])->default('scheduled');
            $table->datetime('actual_start_time')->nullable(); // When teacher actually started
            $table->datetime('actual_end_time')->nullable(); // When teacher actually ended
            $table->datetime('rescheduled_to')->nullable(); // For rescheduled lessons
            $table->text('reschedule_reason')->nullable();
            $table->timestamps();

            $table->foreign('timetable_id')->references('id')->on('timetables')->onDelete('cascade');
            $table->foreign('timetable_slot_id')->references('id')->on('timetable_slots')->onDelete('cascade');
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            $table->foreign('lesson_id')->references('id')->on('lessons')->onDelete('cascade');
            $table->foreign('teacher_id')->references('id')->on('teachers')->onDelete('cascade');
            
            $table->index(['timetable_id', 'status']);
            $table->index(['teacher_id', 'status']);
            $table->index(['course_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timetable_lessons');
    }
};