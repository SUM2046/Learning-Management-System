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
        Schema::create('timetables', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Spring 2024 Timetable"
            $table->text('description')->nullable();
            $table->unsignedBigInteger('batch_id');
            $table->unsignedBigInteger('semester_id');
            $table->unsignedBigInteger('degree_id');
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['draft', 'active', 'archived'])->default('draft');
            $table->boolean('is_template')->default(false); // For reusable templates
            $table->json('settings')->nullable(); // Additional settings like working days, holidays
            $table->unsignedBigInteger('created_by'); // Admin who created it
            $table->timestamps();

            $table->foreign('batch_id')->references('id')->on('batches')->onDelete('cascade');
            $table->foreign('semester_id')->references('id')->on('semesters')->onDelete('cascade');
            $table->foreign('degree_id')->references('id')->on('degrees')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            
            $table->index(['batch_id', 'semester_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timetables');
    }
};