<?php

namespace App\Jobs;

use App\ExcelExports\CostImportServiceExcel;
use App\ExcelExports\OrderProductSaleServiceExcel;
use App\Mail\CostImportServiceMail;
use App\Mail\OrderProductSaleServiceMail;
use App\Services\OrderReports\OrderProductSaleService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class OrderProductSaleServiceMailJob implements ShouldQueue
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
        $results['CHI_TIET'] = (new OrderProductSaleService())->getTablePrint($result, $request, 'export');
        $results['HEADER'] = $this->user->info->company->header;
        $results['TU_NGAY'] = $request->date_from;
        $results['DEN_NGAY'] = $request->date_to;
        $results['count_data'] = $this->count;
        if ($request->type_report == 1) {
            $results['COLSPAN'] = 7;
            $results['WIDTH'] = 1230;
        } else {
            $results['COLSPAN'] = 4;
            $results['WIDTH'] = 800;
        }

        $file = (new OrderProductSaleServiceExcel())
            ->forData($results)
            ->download('bao_cao_doanh_so_dat_hang_nha_cung_cap.xlsx')->getFile();

        Mail::to($this->user->email)->send(new OrderProductSaleServiceMail($file));
    }
}
