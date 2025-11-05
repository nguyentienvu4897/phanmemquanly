<?php

namespace App\Services\Reports;

use App\Contract;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;

class RevenueCommissionService {

    protected $support_accounting_employees;
    protected $revenue_contracts;
    protected $revenue_invoices;
    protected $revenue_bills;
    protected $commission_contract_employees;
    protected $commission_invoice_employees;
    protected $commission_bill_employees;


    public function __construct($params = [])
    {
        $this->support_accounting_employees = $params['support_accounting_employees'];
        $this->revenue_contracts = $params['revenue_contracts'];
        $this->revenue_invoices = $params['revenue_invoices'];
        $this->revenue_bills = $params['revenue_bills'];
        $this->commission_contract_employees = $params['commission_contract_employees'];
        $this->commission_invoice_employees = $params['commission_invoice_employees'];
        $this->commission_bill_employees = $params['commission_bill_employees'];

    }


    public function summary($collections)
    {
        $summary = [];
        $summary_department = [];
        $summary_employee = [];
        foreach ($collections as $key => $item) {
            $key_contract = $item->contractable_id.'-'.$item->contractable_type;
            $key_spe = $key_contract.'-'.$item->employee_id.'-'.$item->department_id;
            $support_accounting_employee = $this->support_accounting_employees[$key_spe] ?? null;
            if ($item->contract_type != 3) {
                $revenue_contract = $this->revenue_contracts[$item->key_group] ?? null;
                $commission_contract_employee = $this->commission_contract_employees[$item->key_group] ?? null;
                $revenue_calculate_commission_sum = $revenue_contract['actual_sale'] ?? 0;
                $sp_employee = $support_accounting_employee ? $support_accounting_employee->first() : null;
                $has_335_month = floatval($commission_contract_employee['has_335_month'] ?? 0);
                $has_3524_month = floatval($commission_contract_employee['has_3524_month'] ?? 0);
                $has_335_quarter = floatval($commission_contract_employee['has_335_quarter'] ?? 0);
                $has_3524_quarter = floatval($commission_contract_employee['has_3524_quarter'] ?? 0);
            } else {
                $revenue_invoice = $this->revenue_invoices[$item->key_group] ?? null;
                $revenue_bill = $this->revenue_bills[$item->key_group] ?? null;
                $revenue_calculate_commission_sum = ($revenue_invoice['actual_sale'] ?? 0) + ($revenue_bill['actual_sale'] ?? 0);
                $commission_invoice_employee = $this->commission_invoice_employees[$item->key_group] ?? null;
                $commission_bill_employee = $this->commission_bill_employees[$item->key_group] ?? null;

                $has_335_month = floatval($commission_invoice_employee['has_335_month'] ?? 0) + floatval($commission_bill_employee['has_335_month'] ?? 0);
                $has_3524_month = floatval($commission_invoice_employee['has_3524_month'] ?? 0) + floatval($commission_bill_employee['has_3524_month'] ?? 0);
                $has_335_quarter = floatval($commission_invoice_employee['has_335_quarter'] ?? 0) + floatval($commission_bill_employee['has_335_quarter'] ?? 0);
                $has_3524_quarter = floatval($commission_invoice_employee['has_3524_quarter'] ?? 0) + floatval($commission_bill_employee['has_3524_quarter'] ?? 0);

                $export_id = $item->billable_id ?? $item->invoiceable_id ?? null;
                $export_type = $item->billable_type ?? $item->invoiceable_type ?? null;
                if ($export_type == ProductExport::class) {
                    $sp_employee = $support_accounting_employee ? $support_accounting_employee->where('product_export_id', $export_id)->first() : null;
                } else {
                    $sp_employee = $support_accounting_employee ? $support_accounting_employee->where('borrow_sell_id', $export_id)->first() : null;
                }
            }
            $revenue_calculate_commission_month = 0;
            $revenue_calculate_commission_quarter = 0;
            if ($sp_employee) {
                $commission_sale_percent = ($sp_employee->commission_sale_percent_department / 100) * ($sp_employee->commission_sale_percent_employee / 100);
                // tỉ lệ đã chia vào 335 là bao nhiêu
                if (round($has_335_month + $has_3524_month) != 0) {
                    $rate_335_month = round($has_335_month) / round($has_335_month + $has_3524_month);
                    $revenue_calculate_commission_month = $revenue_calculate_commission_sum * $rate_335_month * $commission_sale_percent;
                }
                if (round($has_335_quarter + $has_3524_quarter) != 0) {
                    $rate_335_quarter = round($has_335_quarter) / round($has_335_quarter + $has_3524_quarter);
                    // doanh số tính hoa hồng tháng đã hạch toán vào 335 của nhân viên theo hop dong là bao nhiêu
                    $revenue_calculate_commission_quarter = $revenue_calculate_commission_sum * $rate_335_quarter * $commission_sale_percent;
                }
            }

            if ($revenue_calculate_commission_month == 0 && $revenue_calculate_commission_quarter == 0) {
                $collections->forget($key);
                continue;
            }

            $summary['commission_month'] = ($summary['commission_month'] ?? 0) + $revenue_calculate_commission_month;
            $summary['commission_quarter'] = ($summary['commission_quarter'] ?? 0) + $revenue_calculate_commission_quarter;
            $summary['qty_month'] = ($summary['qty_month'] ?? 0) + ($revenue_calculate_commission_month != 0 ? 1 : 0);
            $summary['qty_quarter'] = ($summary['qty_quarter'] ?? 0) + ($revenue_calculate_commission_quarter != 0 ? 1 : 0);

            if (!isset($summary_department[$item->department_id])) {
                $summary_department[$item->department_id] = [
                    'qty' => 1,
                    'commission_month' => $revenue_calculate_commission_month,
                    'commission_quarter' => $revenue_calculate_commission_quarter
                ];
            } else {
                $summary_department[$item->department_id]['qty'] += 1;
                $summary_department[$item->department_id]['commission_month'] += $revenue_calculate_commission_month;
                $summary_department[$item->department_id]['commission_quarter'] += $revenue_calculate_commission_quarter;
            }

            if (!isset($summary_employee[$item->employee_id])) {
                $summary_employee[$item->employee_id] = [
                    'qty' => 1,
                    'commission_month' => $revenue_calculate_commission_month,
                    'commission_quarter' => $revenue_calculate_commission_quarter
                ];
            } else {
                $summary_employee[$item->employee_id]['qty'] += 1;
                $summary_employee[$item->employee_id]['commission_month'] += $revenue_calculate_commission_month;
                $summary_employee[$item->employee_id]['commission_quarter'] += $revenue_calculate_commission_quarter;
            }

        }
        return [$summary, $summary_department, $summary_employee, $collections];
    }

    public function renderRevenueCommission($data, $summary_department, $summary_employee)
    {
        $departments = [];
        foreach ($data as $item) {

            if (!isset($departments[$item->department_id])) {
                $departments[$item->department_id] = [
                    'department_id' => $item->department_id,
                    'department_name' => $item->department_name,
                    'qty' => $summary_department[$item->department_id]['qty'] ?? 0,
                    'commission_month' => $summary_department[$item->department_id]['commission_month'] ?? 0,
                    'commission_quarter' => $summary_department[$item->department_id]['commission_quarter'] ?? 0,
                    'employees' => []
                ];
            }

            if (!isset($departments[$item->department_id]['employees'][$item->employee_id])) {
                $departments[$item->department_id]['employees'][$item->employee_id] = [
                    'employee_id' => $item->employee_id,
                    'employee_code' => $item->employee_code,
                    'employee_name' => $item->employee_name,
                    'qty' => $summary_employee[$item->employee_id]['qty'] ?? 0,
                    'commission_month' => $summary_employee[$item->employee_id]['commission_month'] ?? 0,
                    'commission_quarter' => $summary_employee[$item->employee_id]['commission_quarter'] ?? 0,
                    'contracts' => []
                ];
            }
            if ($item->contractable_type == FirmContract::class) {
                $contract = FirmContract::query()->find($item->contractable_id);
            }

            $contract = [
                'contract_id' => $item->contractable_id,
                'contract_code' => $contract->code ?? '',
                'contract_link' => $contract->link ?? '',
                'customer_code' => $item->customer_code,
                'customer_name' => $item->customer_name
            ];

            $key_contract = $item->contractable_id.'-'.$item->contractable_type;
            $key_spe = $key_contract.'-'.$item->employee_id.'-'.$item->department_id;
            $support_accounting_employee = $this->support_accounting_employees[$key_spe] ?? null;
            if ($item->contract_type != 3) {
                $revenue_contract = $this->revenue_contracts[$item->key_group] ?? null;
                $commission_contract_employee = $this->commission_contract_employees[$item->key_group] ?? null;
                $revenue_calculate_commission_sum = $revenue_contract['actual_sale'] ?? 0;
                $sp_employee = $support_accounting_employee ? $support_accounting_employee->first() : null;
                $has_335_month = floatval($commission_contract_employee['has_335_month'] ?? 0);
                $has_3524_month = floatval($commission_contract_employee['has_3524_month'] ?? 0);
                $has_335_quarter = floatval($commission_contract_employee['has_335_quarter'] ?? 0);
                $has_3524_quarter = floatval($commission_contract_employee['has_3524_quarter'] ?? 0);
            } else {
                $revenue_invoice = $this->revenue_invoices[$item->key_group] ?? null;
                $revenue_bill = $this->revenue_bills[$item->key_group] ?? null;
                $revenue_calculate_commission_sum = ($revenue_invoice['actual_sale'] ?? 0) + ($revenue_bill['actual_sale'] ?? 0);
                $commission_invoice_employee = $this->commission_invoice_employees[$item->key_group] ?? null;
                $commission_bill_employee = $this->commission_bill_employees[$item->key_group] ?? null;

                $has_335_month = floatval($commission_invoice_employee['has_335_month'] ?? 0) + floatval($commission_bill_employee['has_335_month'] ?? 0);
                $has_3524_month = floatval($commission_invoice_employee['has_3524_month'] ?? 0) + floatval($commission_bill_employee['has_3524_month'] ?? 0);
                $has_335_quarter = floatval($commission_invoice_employee['has_335_quarter'] ?? 0) + floatval($commission_bill_employee['has_335_quarter'] ?? 0);
                $has_3524_quarter = floatval($commission_invoice_employee['has_3524_quarter'] ?? 0) + floatval($commission_bill_employee['has_3524_quarter'] ?? 0);

                $export_id = $item->billable_id ?? $item->invoiceable_id ?? null;
                $export_type = $item->billable_type ?? $item->invoiceable_type ?? null;
                if ($export_type == ProductExport::class) {
                    $export = ProductExport::query()->with(['parent'])->find($export_id);
                    $sp_employee = $support_accounting_employee ? $support_accounting_employee->where('product_export_id', $export_id)->first() : null;
                } else {
                    $export = BorrowSell::query()->with(['parent'])->find($export_id);
                    $sp_employee = $support_accounting_employee ? $support_accounting_employee->where('borrow_sell_id', $export_id)->first() : null;
                }
                $contract['export_link'] = $export ? $export->link : null;
                $contract['export_requestable_link'] = $export->parent->link;
            }

            if ($sp_employee) {
                $commission_sale_percent = ($sp_employee->commission_sale_percent_department / 100) * ($sp_employee->commission_sale_percent_employee / 100);
                // tỉ lệ đã chia vào 335 là bao nhiêu
                if (round($has_335_month + $has_3524_month) != 0) {
                    $rate_335_month = round($has_335_month) / round($has_335_month + $has_3524_month);
                    $revenue_calculate_commission_month = $revenue_calculate_commission_sum * $rate_335_month * $commission_sale_percent;
                }
                if (round($has_335_quarter + $has_3524_quarter) != 0) {
                    $rate_335_quarter = round($has_335_quarter) / round($has_335_quarter + $has_3524_quarter);
                    // doanh số tính hoa hồng tháng đã hạch toán vào 335 của nhân viên theo hop dong là bao nhiêu
                    $revenue_calculate_commission_quarter = $revenue_calculate_commission_sum * $rate_335_quarter * $commission_sale_percent;
                }
            }

            $contract = array_merge($contract, [
                'revenue_calculate_commission_month' => $revenue_calculate_commission_month ?? 0,
                'revenue_calculate_commission_quarter' => $revenue_calculate_commission_quarter ?? 0
            ]);
            array_push($departments[$item->department_id]['employees'][$item->employee_id]['contracts'], $contract);
        }

        foreach ($departments as $key => $department) {
            $departments[$key]['employees'] = array_values($department['employees']);
        }
        return collect(array_values($departments));

    }

}
