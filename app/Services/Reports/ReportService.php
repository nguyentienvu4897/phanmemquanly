<?php
namespace App\Services\Reports;

use App\Contract;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Product;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class ReportService{

    public function renderDataBonusBusiness($data_ads, $params = [])
    {
        $data_ad_contracts = $params['dataAdBonusByContract'];
        $data_revenue_contracts = $params['dataRevenueByContract'];
        $contracts = [];
        foreach ($data_ads as $data_ad_employee) {
            $contract = $data_ad_employee->contractable;
            $key_contract = $contract->id . '-' . get_class($contract);
            $data_ad_contract = $data_ad_contracts[$key_contract] ?? null;
            $data_revenue_contract = $data_revenue_contracts[$data_ad_employee->key_group] ?? null;
            $is_settlement = false;
            if (get_class($contract) == Contract::class && $contract->status == Contract::DA_QUYET_TOAN) {
                $is_settlement = true;
            } else if (get_class($contract) == ServiceContract::class && $contract->status == ServiceContract::DA_QUYET_TOAN) {
                $is_settlement = true;
            } else if (get_class($contract) == FirmContract::class && $contract->status == FirmContract::DA_QUYET_TOAN) {
                $is_settlement = true;
            }
            if (!$this->checkHasData($data_ad_contract, ['commission_cost', 'cost_sale', 'extra', 'commission_month', 'commission_quarter', 'diff_employee'])) {
                continue;
            }
            if (!isset($contracts[$key_contract])) {
                $contracts[$key_contract] = [
                    'contract_id' => $contract->id,
                    'contract_code' => $contract->code,
                    'contract_type' => get_class($contract),
                    'revenue_contract' => floatval($contract->cost_before_vat),
                    'commission_cost' => floatval($data_ad_contract['commission_cost'] ?? 0),
                    'cost_sale' => floatval($data_ad_contract['cost_sale'] ?? 0),
                    'extra' => floatval($data_ad_contract['extra'] ?? 0),
                    'commission_month' => floatval($data_ad_contract['commission_month'] ?? 0),
                    'commission_quarter' => floatval($data_ad_contract['commission_quarter'] ?? 0),
                    'diff_employee' => floatval($data_ad_contract['diff_employee'] ?? 0),
                    'customer_code' => $contract->customer->code,
                    'customer_name' => $contract->customer->fullname,
                    'contract_link' => $contract->link,
                    'revenue_real_export' => 0,
                    'revenue_real_income' => 0,
                    'employees' => []
                ];
            }

            if (!$this->checkHasData($data_ad_employee, ['diff_employee', 'commission_month', 'commission_quarter'])) {
                continue;
            }

            $item_employee = [
                'employee_id' => $data_ad_employee->employee_id,
                'employee_code' => $data_ad_employee->obj_employee->info->code ?? null,
                'employee_name' => $data_ad_employee->obj_employee->info->fullname ?? null,
                'department_name' => $data_ad_employee->employee->info->department->name ?? null,
                'diff_employee' => floatval($data_ad_employee->diff_employee ?? 0),
                'commission_month' => floatval($data_ad_employee->commission_month ?? 0),
                'commission_quarter' => floatval($data_ad_employee->commission_quarter ?? 0),
                'revenue_real_export' => floatval($data_revenue_contract['revenue_contract'] ?? 0),
                'revenue_real_income' => $is_settlement ? floatval($data_revenue_contract['actual_sale'] ?? 0) : 0,
            ];

            $contracts[$key_contract]['revenue_real_export'] += floatval($data_revenue_contract['revenue_contract'] ?? 0);
            $contracts[$key_contract]['revenue_real_export'] += $is_settlement ? floatval($data_revenue_contract['actual_sale'] ?? 0) : 0;
            array_push($contracts[$key_contract]['employees'], $item_employee);
        }
        return collect(array_values($contracts));
    }

    public function checkHasData($data, $keys = []) {
        $status = false;
        foreach ($keys as $key) {
            if (isset($data[$key]) && $data[$key] != 0) {

                $status = true;
            }
        }
        return $status;
    }

    public function renderDataBonusBusinessRuleContract($data_ads, $params = [])
    {
        $contracts = [];
        $data_ad_contracts = $params['dataAdBonusByContract'];
        $data_ad_invoices = $params['dataAdBonusByInvoice'] ?? null;
        $data_ad_bills = $params['dataAdBonusByBill'] ?? null;
        $dataRevenueByInvoice = $params['dataAdRevenueByInvoice'] ?? null;
        $dataRevenueByBill = $params['dataAdRevenueByBill'] ?? null;
        $data_ad_bill_employees = $params['dataAdBonusByBillEmployee'] ?? null;
        $data_ad_invoice_employees = $params['dataAdBonusByInvoiceEmployee'] ?? null;
        foreach ($data_ads as $data_ad) {
            $contract = $data_ad->contractable;
            $key_contract = $contract->id.'-'.get_class($contract);
            if (in_array($data_ad->invoiceable_type, [ProductExport::class, BorrowSell::class])) {
                $export = $data_ad->invoiceable;
            } else {
                $export = $data_ad->billable;
            }
            $key_product_export = $key_contract.'-'.$export->id.'-'.get_class($export);
            $key_employee = $key_product_export.'-'.$data_ad->employee_id;
            $data_ad_contract = $data_ad_contracts[$key_contract] ?? null;

            if (!$this->checkHasData($data_ad_contract, ['commission_cost', 'cost_sale', 'extra', 'commission_month', 'commission_quarter', 'diff_employee'])) {
                continue;
            }

            if (!isset($contracts[$key_contract])) {
                $contracts[$key_contract] = [
                    'contract_id' => $contract->id,
                    'contract_code' => $contract->code,
                    'contract_type' => get_class($contract),
                    'is_rule_contract' => true,
                    'commission_cost' => floatval($data_ad_contract['commission_cost'] ?? 0),
                    'cost_sale' => floatval($data_ad_contract['cost_sale'] ?? 0),
                    'extra' => floatval($data_ad_contract['extra'] ?? 0),
                    'commission_month' => floatval($data_ad_contract['commission_month'] ?? 0),
                    'commission_quarter' => floatval($data_ad_contract['commission_quarter'] ?? 0),
                    'diff_employee' => floatval($data_ad_contract['diff_employee'] ?? 0),
                    'customer_code' => $contract->customer->code,
                    'customer_name' => $contract->customer->fullname,
                    'contract_link' => $contract->link,
                    'revenue_real_income' => 0,
                    'revenue_real_export' => 0,
                    'exports' => []
                ];
            }

            $data_ad_invoice = $data_ad_invoices[$key_product_export] ?? null;
            $data_ad_bill = $data_ad_bills[$key_product_export] ?? null;


            $data_sum['commission_cost'] = ($data_ad_invoice['commission_cost'] ?? 0) + ($data_ad_bill['commission_cost'] ?? 0);
            $data_sum['extra'] = ($data_ad_invoice['extra'] ?? 0) + ($data_ad_bill['extra'] ?? 0);
            $data_sum['cost_sale'] = ($data_ad_invoice['cost_sale'] ?? 0) + ($data_ad_bill['cost_sale'] ?? 0);
            $data_sum['diff_employee'] = ($data_ad_invoice['diff_employee'] ?? 0) + ($data_ad_bill['diff_employee'] ?? 0);
            $data_sum['commission_month'] = ($data_ad_invoice['commission_month'] ?? 0) + ($data_ad_bill['commission_month'] ?? 0);
            $data_sum['commission_quarter'] = ($data_ad_invoice['commission_quarter'] ?? 0) + ($data_ad_bill['commission_quarter'] ?? 0);

            if (!$this->checkHasData($data_sum, ['commission_cost', 'cost_sale', 'extra', 'commission_month', 'commission_quarter', 'diff_employee'])) {
                continue;
            }

            $parent = $export->parent;
            if (get_class($export) == ProductExport::class) {
                $date_accounting = $export->approved_time;
            } else {
                $date_accounting = $export->created_at;
            }

            if (!isset($contracts[$key_contract]['exports'][$key_product_export])) {
                $contracts[$key_contract]['exports'][$key_product_export] = [
                    'revenue_contract' => floatval($export->sum_amount_after_extra),
                    'commission_cost' => floatval($data_sum['commission_cost'] ?? 0),
                    'cost_sale' => floatval($data_sum['cost_sale'] ?? 0),
                    'extra' => floatval($data_sum['extra'] ?? 0),
                    'diff_employee' => floatval($data_sum['diff_employee'] ?? 0),
                    'commission_month' => floatval($data_sum['commission_month'] ?? 0),
                    'commission_quarter' => floatval($data_sum['commission_quarter'] ?? 0),
                    'exportable_id' =>  $export->id,
                    'exportable_type' => get_class($export),
                    'exportable_code' => $export->code,
                    'exportable_link' => $export->link,
                    'exportable_request_id' => $parent->id ?? null,
                    'exportable_request_code' => $parent->code ?? null,
                    'exportable_request_link' => $parent->link ?? null,
                    'date_accounting' => Carbon::parse($date_accounting)->format('d/m/Y'),
                    'revenue_real_export' => 0,
                    'revenue_real_income' => 0,
                    'employees' => []
                ];
            }
            $data_ad_bill_employee = $data_ad_bill_employees[$key_employee] ?? null;
            $data_ad_invoice_employee = $data_ad_invoice_employees[$key_employee] ?? null;
            $data_revenue_invoice = $dataRevenueByInvoice[$key_employee] ?? null;
            $data_revenue_bill = $dataRevenueByBill[$key_employee] ?? null;
            $data['diff_employee'] = ($data_ad_invoice_employee['diff_employee'] ?? 0) + ($data_ad_bill_employee['diff_employee'] ?? 0);
            $data['commission_month'] = ($data_ad_invoice_employee['commission_month'] ?? 0) + ($data_ad_bill_employee['commission_month'] ?? 0);
            $data['commission_quarter'] = ($data_ad_invoice_employee['commission_quarter'] ?? 0) + ($data_ad_bill_employee['commission_quarter'] ?? 0);
            $data['revenue_real_export'] = ($data_revenue_invoice['revenue_contract'] ?? 0) + ($data_revenue_bill['revenue_contract'] ?? 0);
            $data['revenue_real_income'] = ($data_revenue_invoice['actual_sale'] ?? 0) + ($data_revenue_bill['actual_sale'] ?? 0);

            if (!$this->checkHasData($data, ['diff_employee', 'commission_month', 'commission_quarter'])) {
                continue;
            }

            $contracts[$key_contract]['exports'][$key_product_export]['employees'][$key_employee] = [
                'employee_id' => $data_ad->employee_id,
                'employee_code' => $data_ad->obj_employee->info->code ?? null,
                'employee_name' => $data_ad->obj_employee->info->fullname ?? null,
                'department_name' => $data_ad->obj_employee->info->department->name ?? null,
                'diff_employee' => floatval($data['diff_employee'] ?? 0),
                'commission_month' => floatval($data['commission_month'] ?? 0),
                'commission_quarter' => floatval($data['commission_quarter'] ?? 0),
                'revenue_real_export' => floatval($data['revenue_real_export'] ?? 0),
                'revenue_real_income' => $export->status == 13 ? floatval($data['revenue_real_income'] ?? 0) : 0,
            ];
            $contracts[$key_contract]['exports'][$key_product_export]['revenue_real_export'] += floatval($data['revenue_real_export'] ?? 0);
            $contracts[$key_contract]['exports'][$key_product_export]['revenue_real_income'] += $export->status == 13 ? floatval($data['revenue_real_income'] ?? 0) : 0;
            $contracts[$key_contract]['revenue_real_export'] += floatval($data['revenue_real_export'] ?? 0);
            $contracts[$key_contract]['revenue_real_income'] += $export->status == 13 ? floatval($data['revenue_real_income'] ?? 0) : 0;
        }

        foreach($contracts as $key => $contract) {
            foreach ($contract['exports'] as $key2 => $export) {
                $contracts[$key]['exports'][$key2]['employees'] = array_values($export['employees']);
            }
            $contracts[$key]['exports'] = array_values($contracts[$key]['exports']);
        }
        return collect(array_values($contracts));
    }

    public function checkHasDataInvoice($data_invoice, $data_bill, $keys = []) {
        $status = false;
        foreach ($keys as $key) {
            if ((($data_invoice[$key] ?? 0) + ($data_bill[$key] ?? 0)) != 0 ) {
                $status = true;
            }
        }
        return $status;
    }

    public function renderDataBonusBusinessDepartments(&$data, $departments, $params, $permissions)
    {
        $cost_employees = $params['cost_employees'];
        $cost_departments = $params['cost_departments'];
        $cost_customers = $params['cost_customers'];
        $support_accounting_departments = $params['support_accounting_departments'];

        foreach ($departments as $department) {
            $contracts = $support_accounting_departments[$department->id] ?? [];
            $cost_department = $cost_departments[$department->id] ?? null;
            $item = [
                'department_id' => $department->id,
                'department_code' => $department->code,
                'department_name' => $department->name,
                'company_id' => $department->company_id,
                'rick_fund' => 0
            ];
            if ($permissions['is_all_company'] || $permissions['is_company'] || $permissions['is_department']) {
                $item['rick_fund'] = $cost_department['rick_fund'] ?? 0;
            }

            $employees = new Collection();
            $members = $department->members;

            foreach ($members as $employee) {
                $employee_system = $employee->employee_system;
                if ($employee_system) {
                    $commission_cost = 0;
                    $cost_sale = 0;
                    $extra = 0;
                    foreach ($contracts as $contract) {
                        if (@$contract['contractable']['employee_create']['id'] == $employee_system->id) {
                            if ($contract['contractable_type'] != ServiceContract::class || $contract['contractable_type'] != ProjectContract::class) {
                                $contract['contractable_type'] = Contract::class;
                            }
                            $key_contract = $contract['contractable_id'] . '-' . $contract['contractable_type'];
                            $cost_customer = $cost_customers[$key_contract] ?? null;
                            $commission_cost += $cost_customer['commission_cost'] ?? 0;
                            $cost_sale += $cost_customer['cost_sale'] ?? 0;
                            $extra += $cost_customer['extra'] ?? 0;
                        }
                    }

                    $cost_employee = $cost_employees[$employee_system->id] ?? null;
                    $item_employee = [
                        'employee_id' => $employee_system->id,
                        'employee_code' => $employee->code,
                        'employee_name' => $employee->fullname,
                        'diff_employee' => $cost_employee ? floatval($cost_employee['diff_employee']) : 0,
                        'commission_month' => $cost_employee ? floatval($cost_employee['commission_month']) : 0,
                        'commission_quarter' => $cost_employee ? floatval($cost_employee['commission_quarter']) : 0,
                        'commission_cost' => floatval($commission_cost),
                        'cost_sale' => floatval($cost_sale),
                        'extra' => floatval($extra)
                    ];
                    $employees->push(collect($item_employee));

                }

            }

            $item['employees'] = $employees;
            $data->push(collect($item));
        }
    }

}
