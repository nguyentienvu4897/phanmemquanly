<?php

namespace App\Jobs;

use App\ExcelExports\ArrivingReport;
use App\ExcelExports\AssignDepartmentBrandReportServiceExcel;
use App\ExcelExports\AssignEmployeeBrandReportServiceExcel;
use App\Mail\AssignDepartmentBrandReportServiceMail;
use App\Mail\AssignEmployeeBrandReportServiceMail;
use App\Mail\SummarySaleReportServiceMail;
use App\Services\AssignDepartmentBrand\AssignDepartmentBrandReportService;
use App\Services\AssignDepartmentBrand\AssignEmployeeBrandReportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Pagination\LengthAwarePaginator;
use Auth;

class AssignEmployeeBrandReportServiceJob implements ShouldQueue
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
        $result['CHI_TIET'] = (new AssignEmployeeBrandReportService())->getTablePrint($json, $this->type);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo thương hiệu - hãng sản xuất theo nhân viên, phòng ban phụ trách';
        $result['COLSPAN'] = 5;
        $result['WIDTH'] = 980;
        $file = (new AssignEmployeeBrandReportServiceExcel())
            ->forData($result)
            ->download('bao_cao_thuong_hieu_hang_san_xuat_theo_nhan_vien_phong_ban_phu_trach.xlsx')->getFile();

        Mail::to($this->user->email)->send(new AssignEmployeeBrandReportServiceMail($file));
        // Mail::to('nguyentienvu4897@gmail.com')->send(new AssignDepartmentBrandReportServiceMail($file));
    }
}
