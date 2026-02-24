<?php

namespace App\Console\Commands;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Console\Command;

class MarkOverdueInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mark-overdue-invoices';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'marks overdue invoices (where due_date < today and status is
still pending)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Invoice::where('status', InvoiceStatus::Pending)
            ->whereDate('due_date', '<', Carbon::today())
            ->update(['status' => InvoiceStatus::Overdue]);
    }
}
