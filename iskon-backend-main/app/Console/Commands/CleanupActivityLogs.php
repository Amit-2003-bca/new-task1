<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Activitylog\Models\Activity;
use Carbon\Carbon;

class CleanupActivityLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
     protected $signature = 'activitylog:cleanup';
     

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete old activity logs';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // 6 months old logs delete
        $deleted = Activity::where('created_at', '<', Carbon::now()->subMonths(6))
            ->delete();

        $this->info("Deleted {$deleted} old activity logs.");
    }
}
