<?php

namespace App\Jobs;

use App\ExcelExports\CostImportServiceExcel;
use App\ExcelExports\ImportProductSaleServiceExcel;
use App\ExcelExports\OrderProductSaleServiceExcel;
use App\Mail\CostImportServiceMail;
use App\Mail\ImportProductSaleServiceMail;
use App\Mail\OrderProductSaleServiceMail;
use App\Services\OrderReports\ImportProductSaleService;
use App\Services\OrderReports\OrderProductSaleService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class ImportProductSaleServiceMailJob implements ShouldQueue
{
    public $timeout = 300;

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $request;
    protected $result;
    protected $count;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $request, $result, $count)
    {
        $this->user = $user;
        $this->request = (object)$request->all();
        $this->result = $result;
        $this->count = $count;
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
        $results['CHI_TIET'] = (new ImportProductSaleService())->getTablePrint($result, $request, 'export');
        $results['HEADER'] = $this->user->info->company->header;
        $results['TU_NGAY'] = $request->date_from;
        $results['DEN_NGAY'] = $request->date_to;
        $results['count_data'] = $this->count;
        if ($request->type_report == 1) {
            $results['COLSPAN'] = 8;
            $results['WIDTH'] = 1370;
        } else {
            $results['COLSPAN'] = 5;
            $results['WIDTH'] = 930;
        }

        $file = (new ImportProductSaleServiceExcel())
            ->forData($results)
            ->download('bao_cao_doanh_so_nhap_mua_hang.xlsx')->getFile();

        Mail::to($this->user->email)->send(new ImportProductSaleServiceMail($file));
    }
}
