<?php
namespace App\Services\Bill;

use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Work;
use App\Model\Sale\SettlementContract;
use App\Model\Sale\SettlementContractEmployee;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use Illuminate\Support\Facades\DB;

class BillCommissionSettlementQuarterService {

    /**
     * @param $contracts
     * @param $item
     * @param $exportables
     * @param $employee
     * @param false $is_lead
     * @param array $params
     */
    public function createDataCommissionQuarterRuleContract(&$contracts, $item, $exportables, $employee, bool $is_lead = false, array $params = [])
    {
        $ad_contract_invoices = $params['ad_contract_invoices'];
        $ad_contract_bills = $params['ad_contract_bills'];
        $ad_employee_invoices = $params['ad_employee_invoices'];
        $ad_employee_bills = $params['ad_employee_bills'];

        foreach ($exportables as $exportable) {
            $key_export = $employee->contractable_id.'-'.$employee->contractable_type.'-'.$exportable->id.'-'.get_class($exportable);
            if (!$is_lead) {
                $employee_id = $employee->employee_id;
            } else {
                $employee_id = $params['department_lead_id'];
            }
            $key_export_employee = $key_export.'-'.$employee_id;
            $ad_contract_invoice = $ad_contract_invoices[$key_export] ?? [];
            $ad_contract_bill = $ad_contract_bills[$key_export] ?? [];
            $ad_employee_invoice = $ad_employee_invoices[$key_export_employee] ?? [];
            $ad_employee_bill = $ad_employee_bills[$key_export_employee] ?? [];
            $item_export = [
                'exportable_id' => $exportable->id,
                'exportable_code' => $exportable->code,
                'exportable_type' => get_class($exportable),
                'exportable_link' => $exportable->link,
                'exportable_request_link' => get_class($exportable) == ProductExport::class ? $exportable->product_export_request->link : $exportable->parent->link,
                'date_accounting' => $exportable->approved_time,
                'diff_employee_amount' => round(($ad_employee_invoice['diff_employee'] ?? 0) + ($ad_employee_bill['diff_employee'] ?? 0)),
                'commission_month_contract' => round(($ad_contract_invoice['commission_month'] ?? 0) + ($ad_contract_bill['commission_month'] ?? 0)),
                'commission_quarter_contract' => round(($ad_contract_invoice['commission_quarter'] ?? 0) + ($ad_contract_bill['commission_quarter'] ?? 0)),
                'commission_month_employee' => round(($ad_employee_invoice['commission_month'] ?? 0) + ($ad_employee_bill['commission_month'] ?? 0)),
                'commission_quarter_employee' => round(($ad_employee_invoice['commission_quarter'] ?? 0) + ($ad_employee_bill['commission_quarter'] ?? 0)),
            ];
            if ($is_lead) {
                $item_export['diff_employee_amount'] = round($item_export['diff_employee_amount'] * $employee->commission_sale_percent / 100);
                $item_export['commission_month_contract'] = round($item_export['commission_month_contract'] * $employee->commission_sale_percent / 100);
                $item_export['commission_quarter_contract'] = round($item_export['commission_quarter_contract'] * $employee->commission_sale_percent / 100);
                $item_export['commission_month_employee'] = round($item_export['commission_month_employee'] * $employee->commission_sale_percent / 100);
                $item_export['commission_quarter_employee'] = round($item_export['commission_quarter_employee'] * $employee->commission_sale_percent / 100);
            }
            if (!$is_lead) {
                $settlementContracts = $params['settlementContracts'];
                $settlementContractEmployees = $params['settlementContractEmployees'];
                $settlementContractDetails = $params['settlementContractDetails'];
                $settlementContractDepartments = $params['settlementContractDepartments'];
                // tính ds thực thu
                if (get_class($exportable) == ProductExport::class) {
                    $settlementContract = $settlementContracts->where('contractable_id', $employee->contractable_id)->where('contractable_type', $employee->contractable_type)
                        ->where('product_export_id', $exportable->id)->first();
                } else {
                    $settlementContract = $settlementContracts->where('contractable_id', $employee->contractable_id)->where('contractable_type', $employee->contractable_type)
                        ->where('borrow_sell_id', $exportable->id)->first();
                }
                if ($settlementContract) {
                    $settlementContractDetail = $settlementContractDetails->where('settlement_contract_id', $settlementContract->id)->where('contractable_id', $employee->contractable_id)->where('contractable_type', $employee->contractable_type)->first();
                    if ($settlementContractDetail) {
                        $settlementContractDepartment = $settlementContractDepartments->where('settlement_contract_detail_id', $settlementContractDetail->id)->first();
                        if ($settlementContractDepartment) {
                            $settlementContractEmployee = $settlementContractEmployees->where('settlement_contract_department_id', $settlementContractDepartment->id)->where('employee_id', $employee->employee_id)->first();
                            $item['actual_sale'] = $settlementContractEmployee->commission_sale ?? 0;
                        }
                    }
                }
            }

            $item = array_merge($item, $item_export);
            array_push($contracts, $item);
        }

    }

    /**
     * @param $date_from
     * @param $date_to
     * @param $account_id
     * @param null $employee_id
     * @param null $type_group
     * @return array
     */
    public function getCostContract($date_from, $date_to, $account_id, $employee_id = null, $type_group = null)
    {
        $works = Work::getByCode();
        $query = AccountDetail::query()
            ->select([
                DB::raw('(SUM(CASE WHEN work_id = '.$works['CLNVKD'].' AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = '.$works['CLNVKD'].' AND type = 1 THEN money_value_exchange ELSE 0 END)) as diff_employee_amount'),
                DB::raw('(SUM(CASE WHEN work_id = '.$works['TNST'].' AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = '.$works['TNST'].' AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_month'),
                DB::raw('(SUM(CASE WHEN work_id = '.$works['TNSQ'].' AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = '.$works['TNSQ'].' AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_quarter'),
            ]);
        if ($employee_id) {
            $query->where('employee_id', $employee_id);
        }
        if ($type_group == 'invoiceable') {
            $query->addSelect([
                DB::raw("CONCAT(contractable_id,'-',contractable_type,'-',invoiceable_id,'-',invoiceable_type) as key_invoiceable")
            ])
                ->whereNotNull('invoiceable_id')
                ->whereIn('invoiceable_type', [ProductExport::class, BorrowSell::class])
                ->groupBy('contractable_id', 'contractable_type', 'invoiceable_id', 'invoiceable_type');
        } else if($type_group == 'billable'){
            $query->addSelect([
                DB::raw("CONCAT(contractable_id,'-',contractable_type,'-',billable_id,'-',billable_type) as key_billable")
            ])
                ->whereNotNull('billable_id')
                ->whereIn('billable_type', [ProductExport::class, BorrowSell::class])
                ->groupBy('contractable_id', 'contractable_type', 'billable_id', 'billable_type');
        } else {
            $query->addSelect([
                DB::raw("CONCAT(contractable_id,'-',contractable_type) as key_contract")
            ])->groupBy('contractable_id', 'contractable_type');
        }
        $data = $query->whereNotNull('work_id')
            ->whereNotNull('contractable_id')
            ->where('invoiceable_date_accounting', '>=', $date_from.' 00:00:00')
            ->where('invoiceable_date_accounting', '<=', $date_to.' 23:59:59')
            ->where('account_id', $account_id)
            ->get();
        if ($type_group == 'invoiceable') {
            return $data->keyBy('key_invoiceable')->toArray();
        } else if ($type_group == 'billable') {
            return $data->keyBy('key_billable')->toArray();
        } else {
            return $data->keyBy('key_contract')->toArray();
        }



    }

}
