<?php

namespace App\Jobs;

use App\ExcelExports\CostImportServiceExcel;
use App\ExcelExports\OrderProductSaleServiceExcel;
use App\ExcelExports\ProductConfirmWarrantyServiceExcel;
use App\Mail\CostImportServiceMail;
use App\Mail\OrderProductSaleServiceMail;
use App\Mail\ProductConfirmWarrantyServiceMail;
use App\Services\OrderReports\OrderProductSaleService;
use App\Services\OrderReports\ProductConfirmWarrantyService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class ProductConfirmWarrantyServiceMailJob implements ShouldQueue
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
        $request = $this->request;
        $result = $this->result;
        $results['CHI_TIET'] = (new ProductConfirmWarrantyService())->getTablePrint($result);
        $results['HEADER'] = $this->user->info->company->header;
        $results['TU_NGAY'] = $request->date_from;
        $results['DEN_NGAY'] = $request->date_to;
        $results['COLSPAN'] = 13;
        $results['WIDTH'] = 2260;

        $file = (new ProductConfirmWarrantyServiceExcel())
            ->forData($results)
            ->download('bao_cao_hang_hoa_da_xac_nhan_bao_hanh.xlsx')->getFile();

        Mail::to($this->user->email)->send(new ProductConfirmWarrantyServiceMail($file));
    }
}
