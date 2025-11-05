<?php

namespace App\Jobs;

use App\ExcelExports\CostImportServiceExcel;
use App\ExcelExports\ProductByManufactureExcel;
use App\ExcelExports\WarningProductDeliveryServiceExcel;
use App\Mail\CostImportServiceMail;
use App\Mail\OrderReportMail;
use App\Mail\WarningProductDeliveryServiceMail;
use App\Services\OrderReports\WarningProductDeliveryService;
use App\Services\PrintTemplate\ProductByManufacturePrintService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class WarningProductDeliveryServiceMailJob implements ShouldQueue
{
    public $timeout = 300;

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $request;
    protected $result;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $request, $result)
    {
        $this->user = $user;
        $this->request = (object)$request->all();
        $this->result = $result;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $result = $this->result;
        $results['CHI_TIET'] = (new WarningProductDeliveryService())->getTablePrint($result);
        $results['HEADER'] = $this->user->info->company->header;
        $results['COLSPAN'] = 10;
        $results['WIDTH'] = 1620;

        $file = (new WarningProductDeliveryServiceExcel())
            ->forData($results)
            ->download('canh_bao_hang_can_giao.xlsx')->getFile();

        Mail::to($this->user->email)->send(new WarningProductDeliveryServiceMail($file));
    }
}
