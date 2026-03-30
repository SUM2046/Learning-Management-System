<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Run the comprehensive results seeder
        $this->call(ComprehensiveResultsSeeder::class);
        
        // Run other seeders
        $this->call(TimetableSeeder::class);
        $this->call(InstallmentPlanSeeder::class);
    }
}
