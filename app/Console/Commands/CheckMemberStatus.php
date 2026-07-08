<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\MemberStatusService;
use Carbon\Carbon;

class CheckMemberStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'member:check-status {date? : Optional date to check against (e.g. 2023-10-01)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check and suspend members whose subscription has expired';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(MemberStatusService $statusService)
    {
        $dateArg = $this->argument('date');
        $date = null;
        
        if ($dateArg) {
            try {
                $date = Carbon::parse($dateArg);
            } catch (\Exception $e) {
                $this->error('Invalid date format. Please use YYYY-MM-DD format.');
                return 1;
            }
            $this->info("Checking member status for " . $date->format('F d, Y') . "...");
        } else {
            $this->info('Checking member status for today...');
        }

        $count = $statusService->checkAndUpdateStatus($date);
        
        $this->info("Successfully suspended {$count} members whose subscriptions have expired.");
        
        return 0;
    }
}
