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
        Schema::table('installment_plans', function (Blueprint $table) {
            // Remove fixed installment amount
            $table->dropColumn('installment_amount');
            
            // Add interest rate fields
            $table->decimal('interest_rate', 5, 2)->default(0.00)->after('total_installments');
            $table->decimal('processing_fee', 10, 2)->default(0.00)->after('interest_rate');
            $table->boolean('is_default')->default(false)->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('installment_plans', function (Blueprint $table) {
            $table->decimal('installment_amount', 10, 2)->after('total_installments');
            $table->dropColumn(['interest_rate', 'processing_fee', 'is_default']);
        });
    }
};
