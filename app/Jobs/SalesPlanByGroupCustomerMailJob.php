<?php

namespace App\Jobs;

use App\ExcelExports\MarketPlanDepartmentReportExcel;
use App\Mail\SalesPlanDepartmentByGroupCustomerMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Pagination\LengthAwarePaginator;

class SalesPlanByGroupCustomerMailJob implements ShouldQueue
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
            ->download('bao_cao_thuc_hien_ke_hoach_ban_hang_theo_nhom_khach_hang_chi_tiet_theo_phong_ban.xlsx')->getFile();
        Mail::to($this->user->email)->send(new SalesPlanDepartmentByGroupCustomerMail($file));
    }
}
