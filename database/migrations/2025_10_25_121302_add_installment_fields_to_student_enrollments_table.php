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
        Schema::table('student_enrollments', function (Blueprint $table) {
            $table->enum('payment_type', ['full', 'installment'])->default('full')->after('remaining_amount');
            $table->foreignId('installment_plan_id')->nullable()->constrained()->onDelete('set null')->after('payment_type');
            $table->date('first_payment_due')->nullable()->after('installment_plan_id');
            $table->decimal('late_fee_percentage', 5, 2)->default(0.00)->after('first_payment_due');
            $table->decimal('late_fee_fixed', 10, 2)->default(0.00)->after('late_fee_percentage');
            $table->integer('grace_period_days')->default(0)->after('late_fee_fixed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_enrollments', function (Blueprint $table) {
            $table->dropForeign(['installment_plan_id']);
            $table->dropColumn([
                'payment_type',
                'installment_plan_id',
                'first_payment_due',
                'late_fee_percentage',
                'late_fee_fixed',
                'grace_period_days'
            ]);
        });
    }
};
