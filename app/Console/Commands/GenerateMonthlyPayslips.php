<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Http\Controllers\PayslipController;
use Illuminate\Http\Request;

class GenerateMonthlyPayslips extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payslips:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Auto-generate monthly payslips for all employees';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Generate payslip for previous month
        $month = Carbon::now()->subMonth()->format('Y-m');
        

        $request = new Request([
            'month' => $month,
        ]);

        $controller = new PayslipController();
        $controller->generateMonthlyPayslips($request);

        $this->info("Payslips generated for month: {$month}");
    }
    
}
