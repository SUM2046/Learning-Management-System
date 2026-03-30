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
        // Drop foreign key constraints first (if they exist)
        try {
            Schema::table('student_enrollments', function (Blueprint $table) {
                $table->dropForeign(['installment_plan_id']);
            });
        } catch (\Exception $e) {
            // Foreign key doesn't exist, continue
        }

        // Drop existing tables
        Schema::dropIfExists('installment_payments');
        Schema::dropIfExists('installments');
        Schema::dropIfExists('installment_plans');

        // Create proper installment_plans table (templates)
        Schema::create('installment_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('total_installments');
            $table->decimal('installment_amount', 10, 2);
            $table->integer('interval_days'); // Days between installments
            $table->decimal('late_fee_percentage', 5, 2)->default(0.00);
            $table->decimal('late_fee_fixed', 10, 2)->default(0.00);
            $table->integer('grace_period_days')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Create installments table (actual student installments)
        Schema::create('installments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_enrollment_id')->constrained()->onDelete('cascade');
            $table->foreignId('installment_plan_id')->constrained()->onDelete('cascade');
            $table->integer('installment_number'); // 1, 2, 3, etc.
            $table->decimal('amount', 10, 2);
            $table->date('due_date');
            $table->date('paid_date')->nullable();
            $table->decimal('paid_amount', 10, 2)->default(0.00);
            $table->decimal('late_fee', 10, 2)->default(0.00);
            $table->enum('status', ['pending', 'paid', 'overdue', 'partial'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['student_enrollment_id', 'installment_number']);
            $table->index(['due_date', 'status']);
        });

        // Re-add foreign key to student_enrollments (only if column doesn't exist)
        if (!Schema::hasColumn('student_enrollments', 'installment_plan_id')) {
            Schema::table('student_enrollments', function (Blueprint $table) {
                $table->foreignId('installment_plan_id')->nullable()->constrained()->onDelete('set null')->after('payment_type');
            });
        } else {
            // Just add the foreign key constraint
            try {
                Schema::table('student_enrollments', function (Blueprint $table) {
                    $table->foreign('installment_plan_id')->references('id')->on('installment_plans')->onDelete('set null');
                });
            } catch (\Exception $e) {
                // Foreign key already exists, continue
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop foreign key constraints
        Schema::table('student_enrollments', function (Blueprint $table) {
            $table->dropForeign(['installment_plan_id']);
            $table->dropColumn('installment_plan_id');
        });

        // Drop tables
        Schema::dropIfExists('installments');
        Schema::dropIfExists('installment_plans');
    }
};
