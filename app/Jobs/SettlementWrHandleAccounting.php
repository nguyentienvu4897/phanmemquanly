<?php

namespace App\Jobs;

use App\Helpers\NotificationHelper;
use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\SettlementContract;
use App\Services\Sale\Firm\Settlement\FirmSettlementContractService;
use App\Services\Sale\Firm\Settlement\SettlemenHandleAdditionalAccountingService;
use App\Services\Sale\WarrantyRepair\Settlement\WrSettlementContractAccountingService;
use App\Services\Sale\WarrantyRepair\Settlement\WrSettlementContractService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;

class SettlementWrHandleAccounting implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $settlement_contract;
    protected $export_detail;
    protected $annex_detail;
    protected $settlement_detail;
    protected $support_detail;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($settlement_contract, $export_detail, $annex_detail, $settlement_detail, $support_detail)
    {
        $this->settlement_contract = $settlement_contract;
        $this->export_detail = $export_detail;
        $this->annex_detail = $annex_detail;
        $this->settlement_detail = $settlement_detail;
        $this->support_detail = $support_detail;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        WrSettlementContractAccountingService::handleAccounting($this->settlement_contract, $this->export_detail, $this->annex_detail, $this->settlement_detail,
        $this->support_detail);
        // Tạo hạch toán bổ sung
        $data = $this->getDataDetail($this->settlement_contract->id);
        SettlemenHandleAdditionalAccountingService::handleAccounting($data);
    }

    public function getDataDetail($id) {
        $object = SettlementContract::query()
            ->with([
                'accounting.account',
                'accounting.refs',
                'accounting.customer',
                'accounting.employee.info',
                'accounting.product',
                'accounting.obj_department',
                'accounting.obj_part',
                'accounting.work',
                'detail',
                'firm_detail',
                'wr_detail',
                'customer' => function ($sql) {
                    $sql->select('id', 'code');
                },
                'employee_create.info',
                'attachments',
                'support_customer_1',
                'support_customer_2'
            ])
            ->findOrFail($id);
        if ($object->firm_detail) {
            $data = FirmSettlementContractService::getDataForShow($object);
        } else if ($object->wr_detail) {
            $data = WrSettlementContractService::getDataForShow($object);
        } else {
            if ($object->contractable_type === FirmContract::class) {
                list($status, $rsl) = FirmSettlementContractService::getDataForSettlementContract($object->contractable_id,
                    $object->calculate_interest);
            } else if ($object->contractable_type === WrServiceContract::class) {
                list($status, $rsl) = WrSettlementContractService::getDataForSettlementContract($object->contractable_id,
                    $object->calculate_interest);
            }
            $data = $object->toArray();
            if (!(($data['payment_due_date'] ?? '')) && ($rsl['payment_due_date'] ?? '')) {
                $data['payment_due_date'] = $rsl['payment_due_date'];
                $object->payment_due_date = $rsl['payment_due_date'];
                $object->save();
            }
            $data['customer_code'] = $rsl['customer_code'] ?? '';
            $data['settlement_info'] = $rsl['settlement_info'] ?? '';
            $data['export_info'] = $rsl['export_info'] ?? '';
            $data['annex_info'] = $rsl['annex_info'] ?? '';
            $data['support_accounting'] = $rsl['support_accounting'] ?? '';
            $data['diff_info'] = $rsl['diff_info'] ?? [];
            $data['settlement_tabs'] = $rsl['settlement_tabs'] ?? [];
            $data['receive_percent'] = $rsl['export_info']['receive_percent'] ?? '';
            if ($object->calculate_interest && $object->handover_date && $object->actual_revenue) {
                $data['days_calculate_interest'] = $rsl['days_calculate_interest'];
            }

            $days_overdue = $object->days_overdue;
            $price_type = $object->contractable->price_type ?: 1;
            $company = Auth::user()->info->company;
            if ($object->contractable_type == WrServiceContract::class) {
                $max_days = $company->overdue_date_max_service;
            } elseif ($price_type == 1) {
                $max_days = $company->overdue_date_max_customer;
            } else {
                $max_days = $company->overdue_date_max_agency;
            }
            $data['disabled_calculate_interest'] = $days_overdue > $max_days || count($data['support_accounting']['departments_support'] ?? []);

            if ($object->status == SettlementContract::DOI_KT_DUYET) {
                $data['date_accounting'] = Carbon::now()->format('Y-m-d');
            }
        }
        $object->getLogApproves($object->id, SettlementContract::class);
        $data['log_approves'] = $object->log_approves;
        return $data;
    }
}
