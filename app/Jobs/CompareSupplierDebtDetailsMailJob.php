<?php

namespace App\Jobs;

use App\ExcelExports\CompareSaleSupplierReportDataExcel;
use App\ExcelExports\SaleNationSupplierReportDataExcel;
use App\ExcelExports\SaleReportDataExcel;
use App\ExcelExports\SaleSupplierReportDataExcel;
use App\Mail\CompareSupplierDebtDetailsMail;
use App\Mail\CustomerDebtDetailsMail;
use App\Mail\SupplierDebtDetailsMail;
use App\Mail\SupplierNationDebtDetailsMail;
use App\Services\SaleReport\SaleReportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;

class CompareSupplierDebtDetailsMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $data, $request)
    {
        $this->user = $user;
        $this->data = $data;
        $this->request = $request;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $data = $this->data;
        $request = $this->request;
        $result['TITLE'] = 'Bảng đối chiếu công nợ 1 nhà cung cấp trong nước';
        $html = SaleReportService::getCompareSaleReportSupplierDataTable($data);
        $result['CHI_TIET'] = $html['html'] ?? '';
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['WIDTH'] = 1050;
        $result['COLSPAN'] = 13;
        $result['num'] = $html['num'];

        $file = (new CompareSaleSupplierReportDataExcel())
        ->forData($result, $data, $request)
        ->download('bang_doi_chieu_cong_no_1_ncc_trong_nuoc.xlsx')->getFile();

        Mail::to($this->user->email)->send(new CompareSupplierDebtDetailsMail($file));
    }
}
