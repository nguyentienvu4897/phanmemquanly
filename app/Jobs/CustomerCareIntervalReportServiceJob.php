<?php

namespace App\Jobs;

use App\ExcelExports\ArrivingReport;
use App\ExcelExports\CustomerCareIntervalReportServiceExcel;
use App\Mail\ReportForBuyerRequestMail;
use App\Model\Common\CompanyIntervalCustomerCare;
use App\Services\Reports\CustomerCareIntervalReportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Pagination\LengthAwarePaginator;
use Auth;

class CustomerCareIntervalReportServiceJob implements ShouldQueue
{
    public $timeout = 3000;

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $json;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $json)
    {
        $this->user = $user;
        $this->json = $json;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $json = $this->json;
        $result['CHI_TIET'] = (new CustomerCareIntervalReportService())->getTable($json);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo khách hàng theo thời gian chăm sóc';
        $result['COLSPAN'] = count($json['config']) + 2;
        $result['WIDTH'] = 470 + (count($json['config']) * 280);

        $file = (new CustomerCareIntervalReportServiceExcel())
        ->forData($result)
        ->download('bao_cao_khach_hang_theo_thoi_gian_cham_soc.xlsx')->getFile();

        Mail::to($this->user->email)->send(new ReportForBuyerRequestMail($file));
    }
}
