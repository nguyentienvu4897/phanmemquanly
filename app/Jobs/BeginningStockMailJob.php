<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Mail\BeginningStockMail;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use App\Model\Warehouse\BeginningStock;
use Auth;
use Mail;

class BeginningStockMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected $user;
    protected $filter;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $filter)
    {
        $this->user = $user;
        $this->filter = (object) $filter->all();
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $file = BeginningStock::exportExcel(BeginningStock::searchByFilter($this->filter, $this->user));

        Mail::to($this->user->email)->send(new BeginningStockMail($file));
        unlink($file);
    }
}
