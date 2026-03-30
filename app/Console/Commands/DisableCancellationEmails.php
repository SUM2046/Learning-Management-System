<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class DisableCancellationEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'emails:disable-cancellation {--all : Disable for all users} {--user= : Disable for specific user email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Disable cancellation emails for users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if ($this->option('all')) {
            $count = User::where('cancellation_emails', true)->update(['cancellation_emails' => false]);
            $this->info("Disabled cancellation emails for {$count} users.");
        } elseif ($this->option('user')) {
            $email = $this->option('user');
            $user = User::where('email', $email)->first();
            
            if ($user) {
                $user->update(['cancellation_emails' => false]);
                $this->info("Disabled cancellation emails for user: {$email}");
            } else {
                $this->error("User with email {$email} not found.");
            }
        } else {
            $this->error('Please specify --all or --user=email');
        }
    }
}


