<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use Carbon\Carbon;

class CleanupPendingTransactions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'transactions:cleanup';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Delete pending transactions that are older than 5 minutes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = Transaction::whereIn('status', ['pending', '2'])
            ->where('created_at', '<', Carbon::now()->subMinutes(5))
            ->delete();

        $this->info("Successfully deleted {$count} expired pending transactions.");
    }
}
