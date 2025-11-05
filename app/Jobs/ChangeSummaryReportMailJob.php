<?php

namespace App\Jobs;

use App\ExcelExports\AccountingChangeSummaryExcel;
use App\ExcelExports\ChangeSummaryExcel;
use App\Mail\AccountingChangeSummaryReportMail;
use App\Product;
use App\Services\Warehouse\WarehouseReportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class ChangeSummaryReportMailJob implements ShouldQueue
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
    public function __construct($user, $request, $count)
    {
        $this->user = $user;
        $this->request = (object)$request->all();
        $this->filter = $request->all();
        $this->count = $count;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $result = Product::changeSummaryReportSearchData($this->request, $this->user);
        if ($this->request->template_id == 1) {
            $data['CHI_TIET'] = WarehouseReportService::getTableChangeSummary4Excel($result->get());
        } else {
            $data['CHI_TIET'] = WarehouseReportService::getTableChangeSummary4BasicExcel($result->get());
        }

        $file = (new AccountingChangeSummaryExcel())
            ->forData($data, $this->count, $this->filter, $this->user)
            ->download('bao_cao_tong_hop_xuat_nhap_ton_kho.xlsx')->getFile();;

        // Mail::to('nguyentienvu4897@gmail.com')->send(new AccountingChangeSummaryReportMail($file));
        Mail::to($this->user->email)->send(new AccountingChangeSummaryReportMail($file));
    }
}
