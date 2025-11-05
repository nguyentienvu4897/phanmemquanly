<?php

namespace App\Jobs;

use App\ExcelExports\ArrivingReport;
use App\ExcelExports\InventoryByLocationReport;
use App\ExcelExports\PrepickIndexExcel;
use App\ExcelExports\ProductByManufactureExcel;
use App\Mail\ArrivingReportMail;
use App\Mail\InventoryByLocationMail;
use App\Mail\OrderReportMail;
use App\Mail\PrepickIndexMail;
use App\Model\Warehouse\StockPosition;
use App\Product;
use App\Services\PrintTemplate\ProductByManufacturePrintService;
use App\Services\Warehouse\PrepickIndexReportService;
use App\Services\Warehouse\WarehouseReportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class OrderReportMailJob implements ShouldQueue
{
    public $timeout = 300;

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $request;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $request)
    {
        $this->user = $user;
        $this->request = (object)$request->all();
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $request = $this->request;
        $user = $this->user;
        list($result, $count) = (new ProductByManufacturePrintService())->getTable4Excel($request, $user);
        $data['CHI_TIET'] = $result;

        $file = (new ProductByManufactureExcel())
            ->forData($data, $request)
            ->download('bao_cao_danh_sach_hang_hoa_theo_hang_sx.xlsx')->getFile();

        Mail::to($this->user->email)->send(new OrderReportMail($file));
        // Mail::to("thangnguyennvt1410@gmail.com")->send(new PrepickIndexMail($file));
    }
}
