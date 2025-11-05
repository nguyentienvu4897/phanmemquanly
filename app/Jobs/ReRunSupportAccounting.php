<?php

namespace App\Jobs;

use App\Contract;
use App\Helpers\NotificationHelper;
use App\Model\Accounting\AccountDetail;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccounting;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccountingDepartment;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccountingDepartmentDetail;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccountingEmployee;
use App\Model\Sale\RuleContract;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Services\Sale\Firm\Contract\FirmSupportAccountingService;
use App\Services\Sale\SupportAccountingService;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReRunSupportAccounting implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $employee_ids;
    protected $contract_code;
    protected $product_export_code;
    protected $re_cal_all;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $contract_code = null, $re_cal_all = false)
    {
        $this->user = $user;
        $this->contract_code = $contract_code;
        $this->re_cal_all = $re_cal_all;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        DB::beginTransaction();
        try {
            $firm_contract = FirmContract::where('code', $this->contract_code)->first();
            $support_accounting = FirmSupportAccounting::query()->with(['department_main.employees', 'departments_support.employees'])
            ->where('contractable_id', $firm_contract->id)->first();
            // FirmSupportAccountingDepartmentDetail::query()->where('firm_support_accounting_id', $support_accounting->id)->delete();
            // FirmSupportAccountingDepartment::query()->where('firm_support_accounting_id', $support_accounting->id)->delete();
            // FirmSupportAccountingEmployee::query()->where('firm_support_accounting_id', $support_accounting->id)->delete();
            // $support_accounting->delete();
            if ($firm_contract && $support_accounting) {
                $sp = $support_accounting->toArray();
                $sp['contract_execution_costs'] = json_decode($sp['contract_execution_costs'], true);

                $department_main = $sp['department_main'];
                $department_main['month_part_percent'] = $department_main['month_part_lead_percent'];
                $department_main['month_department_percent'] = $department_main['month_department_lead_percent'];
                $department_main['diff_part_percent'] = $department_main['diff_part_lead_percent'];
                $department_main['diff_department_percent'] = $department_main['diff_department_lead_percent'];

                $departments_support = $sp['departments_support'];
                foreach ($departments_support as $key => $department_support) {
                    $departments_support[$key]['month_part_percent'] = $department_support['month_part_lead_percent'];
                    $departments_support[$key]['month_department_percent'] = $department_support['month_department_lead_percent'];
                    $departments_support[$key]['diff_part_percent'] = $department_support['diff_part_lead_percent'];
                    $departments_support[$key]['diff_department_percent'] = $department_support['diff_department_lead_percent'];
                }

                $sp['department_main'] =  $department_main;
                $sp['departments_support'] =  $departments_support;

                $service = new FirmSupportAccountingService();
                $service->calculate($firm_contract, $sp, true, $this->re_cal_all, $this->user);
                NotificationHelper::sendNotify($this->user, "", "Đã chạy lại dữ liệu hỗ trợ hạch toán thành công.", $this->user->id);

            }
            NotificationHelper::sendNotify($this->user, "", "Chạy lại Thất bại.", $this->user->id);
            DB::commit();
        } catch (Exception $e) {
            Log::info($e);
            DB::rollback();
        }

    }


}
