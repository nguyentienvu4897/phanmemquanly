<?php

namespace App\Jobs;

use App\ExcelExports\MarketPlanDepartmentReportExcel;
use App\Mail\SalesPlanDepartmentByCustomerMail;
use App\Mail\SalesPlanDepartmentByEmployeeMail;
use App\Mail\SalesPlanImplementSaleAreaTimeMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Pagination\LengthAwarePaginator;

class SalesPlanImplementSaleAreaTimeMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $result;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $result)
    {
        $this->user = $user;
        $this->result = $result;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $file = (new MarketPlanDepartmentReportExcel())
            ->forData($this->result)
            ->download('bao_cao_thuc_hien_ke_hoach_ban_hang_tung_khu_vuc_theo_thoi_gian.xlsx')->getFile();
        Mail::to($this->user->email)->send(new SalesPlanImplementSaleAreaTimeMail($file));
    }
}
