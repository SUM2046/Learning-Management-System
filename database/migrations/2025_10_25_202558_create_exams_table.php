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
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('type', ['physical', 'online'])->default('online');
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->integer('duration_minutes')->nullable();
            $table->decimal('max_points', 8, 2)->default(100.00);
            $table->string('location')->nullable(); // For physical exams
            $table->string('file_path')->nullable(); // For online exams (PDF)
            $table->enum('status', ['draft', 'published', 'completed'])->default('draft');
            $table->text('instructions')->nullable();
            $table->timestamps();
            
            // Indexes for better performance
            $table->index(['teacher_id', 'status']);
            $table->index(['course_id', 'type']);
            $table->index(['start_time', 'end_time']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};