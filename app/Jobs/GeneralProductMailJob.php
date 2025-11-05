<?php

namespace App\Jobs;

use App\ExcelExports\ArrivingReport;
use App\ExcelExports\GeneralProductExcel;
use App\ExcelExports\InventoryByLocationReport;
use App\ExcelExports\MultiWarehouseReport;
use App\ExcelExports\StockCardDetail;
use App\ExcelExports\StockCardDetailExcel;
use App\Mail\ArrivingReportMail;
use App\Mail\GeneralProductMail;
use App\Mail\InventoryByLocationMail;
use App\Mail\MultiWarehouseMail;
use App\Mail\StockCardDetailMail;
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

class GeneralProductMailJob implements ShouldQueue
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
        $results = Product::warehouseReportGeneralSearchData($request);
        $data = $results->get();
        $file = (new GeneralProductExcel)
            ->forData($data, $this->filter, $this->user)
            ->download('bao_cao_ton_kho_tong_hop_mat_hang.xlsx')->getFile();

        Mail::to($this->user->email)->send(new GeneralProductMail($file));
    }
}
