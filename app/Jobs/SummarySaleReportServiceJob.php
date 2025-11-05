<?php

namespace App\Jobs;

use App\ExcelExports\ArrivingReport;
use App\ExcelExports\CustomerCareIntervalReportServiceExcel;
use App\ExcelExports\SummarySaleReportServiceExcel;
use App\Mail\ReportForBuyerRequestMail;
use App\Mail\SummarySaleReportServiceMail;
use App\Model\Common\CompanyIntervalCustomerCare;
use App\Services\Reports\CustomerCareIntervalReportService;
use App\Services\Reports\SummarySaleReportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Pagination\LengthAwarePaginator;
use Auth;

class SummarySaleReportServiceJob implements ShouldQueue
{
    public $timeout = 3000;

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $json;
    protected $type;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $json, $type)
    {
        $this->user = $user;
        $this->json = $json;
        $this->type = $type;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $json = $this->json;
        $type = $this->type;
        $result['CHI_TIET'] = (new SummarySaleReportService())->getTable4Excel($json, $type);
        $result['HEADER'] = $this->user->info->company->header;
        $count = count($json['data']);

        if ($type == 'all') {
            $result['TITLE'] = 'Báo cáo tổng hợp bán hàng';
            $result['COLSPAN'] = 15;
            $result['WIDTH'] = 1890;
            $file =  (new SummarySaleReportServiceExcel())
            ->forData($result, $count)
            ->download('bao_cao_tong_hop_ban_hang.xlsx')->getFile();
        } else {
            $result['TITLE'] = 'Báo cáo bán hàng theo mặt hàng';
            $result['COLSPAN'] = 12;
            $result['WIDTH'] = 1530;
            $file =  (new SummarySaleReportServiceExcel())
                ->forData($result, $count)
                ->download('bao_cao_ban_hang_theo_mat_hang.xlsx')->getFile();
        }

        Mail::to($this->user->email)->send(new SummarySaleReportServiceMail($file, $type));
        // Mail::to('nguyentienvu4897@gmail.com')->send(new SummarySaleReportServiceMail($file, $type));
    }
}
