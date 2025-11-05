<?php

namespace App\Jobs;

use App\ExcelExports\AccountingMultiWarehouseReport;
use App\ExcelExports\InventoryByLocationReport;
use App\ExcelExports\ProductExportRequestDetailExport;
use App\Mail\AccountingMultiWarehouseReportMail;
use App\Mail\InventoryByLocationMail;
use App\Mail\ProductExportRequestDetailMail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\StockPosition;
use App\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AccountingMultiWarehouseReportMailJob implements ShouldQueue
{
    public $timeout = 60000;
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $request;
    protected $filter;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $request, $filter)
    {
        $this->user = $user;
        $this->request = (object)$request->all();
        $this->filter = $filter;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $data = Product::accountingMultiWarehouseReportSearchData($this->request)->get();
        $summary = Product::accountingMultiWarehouseReportSummary($this->request);

        $file =  (new AccountingMultiWarehouseReport)
            ->forData($data, $summary, $this->filter, $this->user)
            ->download('Bao_cao_ton_theo_kho_ke_toan.xlsx')->getFile();
        Mail::to($this->user->email)->send(new AccountingMultiWarehouseReportMail($file));
       // Mail::to("minhth1905@gmail.com")->send(new AccountingMultiWarehouseReportMail($file));
    }
}
