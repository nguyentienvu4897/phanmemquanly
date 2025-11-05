<?php

namespace App\Jobs;

use App\ExcelExports\ArrivingReport;
use App\ExcelExports\InventoryByLocationReport;
use App\ExcelExports\MultiWarehouseReport;
use App\ExcelExports\ReportForBuyerExcel;
use App\ExcelExports\ReportForBuyerExcelRequest;
use App\ExcelExports\StockCardDetail;
use App\ExcelExports\StockCardDetailExcel;
use App\Mail\ArrivingReportMail;
use App\Mail\InventoryByLocationMail;
use App\Mail\MultiWarehouseMail;
use App\Mail\ReportForBuyerMail;
use App\Mail\ReportForBuyerRequestMail;
use App\Mail\StockCardDetailMail;
use App\Model\Order\InlandOrderRequest;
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

class ReportForBuyerRequestMailJob implements ShouldQueue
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
        $response = InlandOrderRequest::reportForBuyerRequestSearchData($request);
        $data = $response->get();
        $summary =  $response->get()->toArray();
        $data->sum_qty = $summary ? collect($summary)->sum('p_qty') : 0;
        $data->sum_supplier_price = $summary ? collect($summary)->sum('p_supplier_price') : 0;
        $data->sum_total_supplier_price = $summary ? collect($summary)->sum('total_supplier_price') : 0;
        $data->sum_suggest_price = $summary ? collect($summary)->sum('p_suggest_price') : 0;
        $data->sum_total_suggest_price = $summary ? collect($summary)->sum('total_suggest_price') : 0;
        $data->sum_diff_price = $summary ? collect($summary)->sum('diff_price') : 0;

        $file = (new ReportForBuyerExcelRequest)
            ->forData($data, $this->filter, $this->user)
            ->download('bao_cao_tong_hop_duyet_gia_hang_mua_ngoai.xlsx')->getFile();

        Mail::to($this->user->email)->send(new ReportForBuyerRequestMail($file));
    }
}
