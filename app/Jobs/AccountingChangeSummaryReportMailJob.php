<?php

namespace App\Jobs;

use App\ExcelExports\AccountingChangeSummaryExcel;
use App\Mail\AccountingChangeSummaryReportDataMail;
use App\Mail\AccountingChangeSummaryReportMail;
use App\Product;
use App\Services\Warehouse\WarehouseReportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class AccountingChangeSummaryReportMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $request;
    protected $count;
    protected $summary;
    protected $filter;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $request, $count, $summary)
    {
        $this->user = $user;
        $this->request = (object)$request->all();
        $this->count = $count;
        $this->summary = $summary;
        $this->filter = $request->all();
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {

        //$result = Product::accountingChangeSummaryReportSearchData($this->request, $this->user);
        $result = Product::accountingChangeSummaryReportSearchData($this->request);
        if ($this->filter['template_id'] == 1) {
            $data['CHI_TIET'] = WarehouseReportService::getTableAccountingChangeSummary4Excel($result->get(), $this->summary);
        } else {
            $data['CHI_TIET'] = WarehouseReportService::getTableAccountingChangeSummary4BasicExcel($result->get(), $this->summary);
        }

        $file = (new AccountingChangeSummaryExcel())
            ->forData($data, $this->count, $this->filter, $this->user)
            ->download('bao_cao_tong_hop_xuat_nhap_ton_ke_toan.xlsx')->getFile();;

        Mail::to($this->user->email)->send(new AccountingChangeSummaryReportDataMail($file));
//        Mail::to("thangnguyennvt1410@gmail.com")->send(new AccountingChangeSummaryReportDataMail($file));
    }
}
