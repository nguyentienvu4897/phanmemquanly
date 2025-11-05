<?php

namespace App\Jobs;

use App\Mail\BeginningAccountingStockMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Mail\BeginningStockMail;
use App\Model\Warehouse\BeginningAccountingStock;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use App\Model\Warehouse\BeginningStock;
use Auth;
use Mail;

class BeginningAccountingStockMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected $email;
    protected $filter;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($email, $filter)
    {
        $this->email = $email;
        $this->filter = (object) $filter->all();
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $file = BeginningAccountingStock::exportExcel(BeginningAccountingStock::searchByFilter($this->filter));
        Mail::to($this->email)->send(new BeginningAccountingStockMail($file));
        unlink($file);
    }
}
