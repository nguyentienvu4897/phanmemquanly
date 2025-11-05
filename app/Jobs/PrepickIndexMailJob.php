<?php

namespace App\Jobs;

use App\ExcelExports\ArrivingReport;
use App\ExcelExports\InventoryByLocationReport;
use App\ExcelExports\PrepickIndexExcel;
use App\Mail\ArrivingReportMail;
use App\Mail\InventoryByLocationMail;
use App\Mail\PrepickIndexMail;
use App\Model\Warehouse\StockPosition;
use App\Product;
use App\Services\Warehouse\PrepickIndexReportService;
use App\Services\Warehouse\WarehouseReportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class PrepickIndexMailJob implements ShouldQueue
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
        $prepickIndexService = new PrepickIndexReportService();

        list($result, $count) = $prepickIndexService->getTable($this->request);
        $data['CHI_TIET'] = $result;
        $data['COUNT'] = $count;
        $data['HEADER'] = $this->user->info->company->header;

        $file = (new PrepickIndexExcel())
            ->forData($data)
            ->download('danh_sach_hang_giu.xlsx')->getFile();

        Mail::to($this->user->email)->send(new PrepickIndexMail($file));
//        Mail::to("thangnguyennvt1410@gmail.com")->send(new PrepickIndexMail($file));
    }
}
