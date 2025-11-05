<?php

namespace App\Jobs;

use App\ExcelExports\ArrivingReport;
use App\ExcelExports\AssignDepartmentBrandReportServiceExcel;
use App\Mail\AssignDepartmentBrandReportServiceMail;
use App\Mail\SummarySaleReportServiceMail;
use App\Services\AssignDepartmentBrand\AssignDepartmentBrandReportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Pagination\LengthAwarePaginator;
use Auth;

class AssignDepartmentBrandReportServiceJob implements ShouldQueue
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
        $result['CHI_TIET'] = (new AssignDepartmentBrandReportService())->getTablePrint($json, $this->type);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo danh sách thương hiệu - hãng sản xuất';
        $result['COLSPAN'] = 6;
        $result['WIDTH'] = 980;
        $file = (new AssignDepartmentBrandReportServiceExcel())
            ->forData($result)
            ->download('bao_cao_danh_sach_thuong_hieu_hang_san_xuat.xlsx')->getFile();

        Mail::to($this->user->email)->send(new AssignDepartmentBrandReportServiceMail($file));
        // Mail::to('nguyentienvu4897@gmail.com')->send(new AssignDepartmentBrandReportServiceMail($file));
    }
}
