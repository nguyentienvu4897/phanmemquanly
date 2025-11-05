<?php

namespace App\Jobs;

use App\ExcelExports\CostImportServiceExcel;
use App\ExcelExports\ProductByManufactureExcel;
use App\Mail\CostImportServiceMail;
use App\Mail\OrderReportMail;
use App\Services\PrintTemplate\ProductByManufacturePrintService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class CostImportServiceMailJob implements ShouldQueue
{
    public $timeout = 300;

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $request;
    protected $result;
    protected $count_data;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $request, $result, $count_data)
    {
        $this->user = $user;
        $this->request = (object)$request->all();
        $this->result = $result;
        $this->count_data = $count_data;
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
        $results['CHI_TIET'] = (new CostImportService())->getTablePrint($result, 'export');
        $results['HEADER'] = $this->user->info->company->header;
        $results['TU_NGAY'] = $request->date_from;
        $results['DEN_NGAY'] = $request->date_to;
        $results['COLSPAN'] = 11;
        $results['WIDTH'] = 1480;
        $results['count_data'] = $this->count_data;

        $file = (new CostImportServiceExcel())
            ->forData($results)
            ->download('bao_cao_chi_phi_nhap_hang_theo_hop_dong.xlsx')->getFile();

        Mail::to($this->user->email)->send(new CostImportServiceMail($file));
    }
}
