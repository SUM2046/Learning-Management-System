<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class UpdateOverdueInstallments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'installments:update-overdue';
    protected $description = 'Update overdue installments and calculate late fees';

    public function handle()
    {
        $this->info('Updating overdue installments...');
        
        $overdueInstallments = \App\Models\Installment::overdue()->get();
        $updatedCount = 0;
        
        foreach ($overdueInstallments as $installment) {
            $installment->updateLateFee();
            $installment->update(['status' => 'overdue']);
            $updatedCount++;
        }
        
        $this->info("Updated {$updatedCount} overdue installments.");
        
        return 0;
    }
}
