<?php

namespace App\Jobs;

use App\ExcelExports\ArrivingReport;
use App\ExcelExports\InventoryByLocationReport;
use App\ExcelExports\MultiWarehouseReport;
use App\ExcelExports\StockCardDetail;
use App\ExcelExports\StockCardDetailExcel;
use App\ExcelExports\StockLocationProductExcel;
use App\Mail\ArrivingReportMail;
use App\Mail\InventoryByLocationMail;
use App\Mail\MultiWarehouseMail;
use App\Mail\StockCardDetailMail;
use App\Mail\StockLocationProductMail;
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

class StockLocationProductMailJob implements ShouldQueue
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
        $datas = StockPosition::warehouseReportLocationGetData($request, true);
        $responses = $datas['stock_positions']->get();
        $products = $datas['products'];
        $acc_com_warehouses = $datas['acc_com_warehouses'];
        $product_ids = $datas['product_ids'];
        $data = StockPosition::warehouseReportLocationSearchData($responses, $products, $acc_com_warehouses, $product_ids, $request);

        $file = (new StockLocationProductExcel)
            ->forData($data, $this->filter, $this->user)
            ->download('bao_cao_ton_kho_theo_vi_tri.xlsx')->getFile();

        Mail::to($this->user->email)->send(new StockLocationProductMail($file));
    }
}
