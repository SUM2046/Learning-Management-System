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
        Schema::create('timetable_slots', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('timetable_id');
            $table->string('day_of_week'); // Monday, Tuesday, etc.
            $table->time('start_time');
            $table->time('end_time');
            $table->string('slot_name')->nullable(); // e.g., "Morning Session", "Afternoon Session"
            $table->integer('slot_order')->default(0); // For ordering slots
            $table->boolean('is_break')->default(false); // For break periods
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('timetable_id')->references('id')->on('timetables')->onDelete('cascade');
            
            $table->index(['timetable_id', 'day_of_week', 'start_time']);
            $table->unique(['timetable_id', 'day_of_week', 'start_time', 'end_time'], 'tt_slots_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timetable_slots');
    }
};