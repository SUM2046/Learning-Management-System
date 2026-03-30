<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InstallmentPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Monthly Plan',
                'description' => 'Pay monthly installments with low interest',
                'total_installments' => 12,
                'interest_rate' => 2.50,
                'processing_fee' => 50.00,
                'interval_days' => 30,
                'late_fee_percentage' => 2.00,
                'late_fee_fixed' => 25.00,
                'grace_period_days' => 5,
                'is_active' => true,
                'is_default' => true,
            ],
            [
                'name' => 'Quarterly Plan',
                'description' => 'Pay quarterly installments with moderate interest',
                'total_installments' => 4,
                'interest_rate' => 1.50,
                'processing_fee' => 75.00,
                'interval_days' => 90,
                'late_fee_percentage' => 1.50,
                'late_fee_fixed' => 50.00,
                'grace_period_days' => 7,
                'is_active' => true,
                'is_default' => false,
            ],
            [
                'name' => 'Semester Plan',
                'description' => 'Pay per semester with minimal interest',
                'total_installments' => 2,
                'interest_rate' => 1.00,
                'processing_fee' => 100.00,
                'interval_days' => 180,
                'late_fee_percentage' => 1.00,
                'late_fee_fixed' => 100.00,
                'grace_period_days' => 10,
                'is_active' => true,
                'is_default' => false,
            ],
            [
                'name' => 'Bi-Monthly Plan',
                'description' => 'Pay every two months with competitive rates',
                'total_installments' => 6,
                'interest_rate' => 2.00,
                'processing_fee' => 60.00,
                'interval_days' => 60,
                'late_fee_percentage' => 1.75,
                'late_fee_fixed' => 35.00,
                'grace_period_days' => 5,
                'is_active' => true,
                'is_default' => false,
            ],
            [
                'name' => 'Weekly Plan',
                'description' => 'Pay weekly installments for short-term courses',
                'total_installments' => 16,
                'interest_rate' => 3.00,
                'processing_fee' => 25.00,
                'interval_days' => 7,
                'late_fee_percentage' => 2.50,
                'late_fee_fixed' => 15.00,
                'grace_period_days' => 3,
                'is_active' => true,
                'is_default' => false,
            ],
        ];

        foreach ($plans as $plan) {
            \App\Models\InstallmentPlan::create($plan);
        }
    }
}
