<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Member;
use App\Services\BillingService;
use Carbon\Carbon;

class GenerateMonthlyInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'billing:generate {date? : Optional date to generate invoices for (e.g. 2023-10-01)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate monthly invoices for all active members';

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
    public function handle(BillingService $billingService)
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
            $this->info("Starting invoice generation for " . $date->format('F Y') . "...");
        } else {
            $this->info('Starting monthly invoice generation for current month...');
        }
        
        $members = Member::with('membershipPlan')
            ->where('status', 'active')
            ->get();
            
        if ($members->isEmpty()) {
            $this->info('No active members found to bill.');
            return 0;
        }

        $count = $billingService->generateBulk($members, $date);
        
        $this->info("Successfully generated {$count} invoices.");
        
        return 0;
    }
}
