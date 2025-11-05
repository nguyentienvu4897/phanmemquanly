<?php

namespace App\Jobs;

use App\ExcelExports\SaleNationSupplierReportDataExcel;
use App\ExcelExports\SaleReportDataExcel;
use App\ExcelExports\SaleSupplierReportDataExcel;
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

class SupplierNationDebtDetailsMailJob implements ShouldQueue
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

        $result['TITLE'] = 'Báo Cáo Chi Tiết Công Nợ Nhà Cung Cấp Nước Ngoài';
        $html = SaleReportService::getSaleNationReportSupplierDataTable($data);
        $result['CHI_TIET'] = $html['html'] ?? '';
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['WIDTH'] = 1050;
        $result['COLSPAN'] = 15;
        $result['num'] = $html['num'];


        $file = (new SaleNationSupplierReportDataExcel())
        ->forData($result, $data, $request)
        ->download('bao_cao_chi_tiet_cong_no_ncc_nuoc_ngoai.xlsx')->getFile();

        Mail::to($this->user->email)->send(new SupplierNationDebtDetailsMail($file));
    }
}
