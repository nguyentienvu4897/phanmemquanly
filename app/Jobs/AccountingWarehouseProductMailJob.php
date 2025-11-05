<?php

namespace App\Jobs;

use App\ExcelExports\AccountingWarehouseProductExcel;
use App\ExcelExports\ArrivingReport;
use App\ExcelExports\GeneralProductExcel;
use App\ExcelExports\InventoryByLocationReport;
use App\ExcelExports\MultiWarehouseReport;
use App\ExcelExports\StockCardDetail;
use App\ExcelExports\StockCardDetailExcel;
use App\ExcelExports\StockWareshouseProductExcel;
use App\Mail\AccountingWarehouseProductMail;
use App\Mail\ArrivingReportMail;
use App\Mail\GeneralProductMail;
use App\Mail\InventoryByLocationMail;
use App\Mail\MultiWarehouseMail;
use App\Mail\StockCardDetailMail;
use App\Mail\StockWareshouseProductMail;
use App\Model\Product\Brand;
use App\Model\Product\Group;
use App\Model\Warehouse\StockPosition;
use App\Model\Warehouse\Warehouse;
use App\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class AccountingWarehouseProductMailJob implements ShouldQueue
{
    public $timeout = 300;

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $request;
    protected $filter;
    protected $userIsBoss;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $request, $userIsBoss)
    {
        $this->user = $user;
        $this->request = (object)$request->all();
        $this->filter = $request->all();
        $this->userIsBoss = $userIsBoss;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $request = $this->request;
        $results = Product::accountingWarehouseReportProductSearchData($request);
        $data = $results->get();
        $file = (new AccountingWarehouseProductExcel)
            ->forData($data, $this->filter, $this->user)
            ->download('bao_cao_ton_hang_theo_mat_hang.xlsx')->getFile();

        Mail::to($this->user->email)->send(new AccountingWarehouseProductMail($file));
    }
}
