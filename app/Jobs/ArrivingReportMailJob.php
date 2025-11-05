<?php

namespace App\Jobs;

use App\ExcelExports\ArrivingReport;
use App\ExcelExports\InventoryByLocationReport;
use App\Mail\ArrivingReportMail;
use App\Mail\InventoryByLocationMail;
use App\Model\Warehouse\StockPosition;
use App\Product;
use App\Services\Warehouse\WarehouseReportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class ArrivingReportMailJob implements ShouldQueue
{
    public $timeout = 60000;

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
        $data = Product::getListForReport($this->request)->get();

        $data = (new WarehouseReportService())->getDataArrivingReport($this->request, $data, $this->user);

        $file = (new ArrivingReport())
            ->forData($data)
            ->download('bao_cao_hang_dang_ve.xlsx')->getFile();

//        Mail::to($this->user->email)->send(new ArrivingReportMail($file));
        Mail::to("thangnguyennvt1410@gmail.com")->send(new ArrivingReportMail($file));

    }
}
