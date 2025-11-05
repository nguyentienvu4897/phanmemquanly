<?php
namespace App\Services\Reports;

use App\Contract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

class RevenueContractService {

    protected $settlement_contracts;
    protected $revenue_contracts;
    protected $revenue_bills;
    protected $revenue_invoices;
    // protected $product_exports;
    // protected $borrow_sells;
    protected $support_accountings;
    protected $request;
    protected $commission_contract_employees;
    protected $commission_invoice_employees;
    protected $commission_bill_employees;
    protected $commission_contracts;
    protected $commission_invoices;
    protected $commission_bills;
    protected $permissions;

    public function __construct($params)
    {
        $this->settlement_contracts = $params['settlement_contracts'];
        $this->revenue_contracts = $params['revenue_contracts'];
        $this->revenue_bills = $params['revenue_bills'];
        $this->revenue_invoices = $params['revenue_invoices'];
        $this->support_accountings = $params['support_accountings'];
        $this->request = $params['request'];

        $this->commission_contract_employees = $params['commission_contract_employees'] ?? [];
        $this->commission_invoice_employees = $params['commission_invoice_employees'] ?? [];
        $this->commission_bill_employees = $params['commission_bill_employees'] ?? [];

        $this->commission_contracts = $params['commission_contracts'] ?? [];
        $this->commission_invoices = $params['commission_invoices'] ?? [];
        $this->commission_bills = $params['commission_bills'] ?? [];

        $this->permissions = $params['permissions'];
    }

    public function summary($request, $summaries)
    {
        $total = [
            'revenue_contract' => 0,
            'revenue_real_income' => 0,
            'revenue_real_export' => 0,
            'real_income' => 0,
            'temporary_income' => 0,
            'revenue_contract_valid' => 0,
            'qty_record_contract' => 0,
        ];
        foreach ($summaries as $summary) {
            $key_contract = $summary->contractable_id.'-'.$summary->contractable_type;
            $settlement_contract = $this->settlement_contracts[$key_contract] ?? null;
            if ($summary->contract_type == 7 || $summary->contract_type == 8) {
                $revenue_bill = $this->revenue_bills[$summary->key_group] ?? null;
                $revenue_invoice = $this->revenue_invoices[$summary->key_group] ?? null;
                if ($summary->invoiceable_type == ProductExport::class || $summary->invoiceable_type == BorrowSell::class) {
                    $exportable_id = $summary->invoiceable_id ?? null;
                    $exportable_type = $summary->invoiceable_type;
                } else {
                    $exportable_id = $summary->billable_id ?? null;
                    $exportable_type = $summary->billable_type ?? null;
                }
                if (!$exportable_id) continue;
                if ($settlement_contract) {
                    if ($exportable_type == ProductExport::class) {
                        $settlement_contract = $settlement_contract->where('product_export_id', $exportable_id)->first();
                    } else {
                        $settlement_contract = $settlement_contract->where('borrow_sell_id', $exportable_id)->first();
                    }
                }

                $total['revenue_contract'] += $revenue_invoice['amount_after_extra'] ?? 0;
                $total['revenue_real_income'] += $settlement_contract ? (($revenue_bill['actual_sale'] ?? 0) + ($revenue_invoice['actual_sale'] ?? 0)) : 0;
                $total['revenue_real_export'] += ($revenue_bill['revenue_contract'] ?? 0) + ($revenue_invoice['revenue_contract'] ?? 0);
                $temporary_income = ($revenue_bill['temporary_income'] ?? 0) + ($revenue_invoice['temporary_income'] ?? 0);
                $total_131_debt = ($revenue_bill['total_131_debt'] ?? 0) + ($revenue_invoice['total_131_debt'] ?? 0);
                $total['real_income'] += $settlement_contract ? ($temporary_income - $total_131_debt) : 0;
                $total['temporary_income'] += !$settlement_contract ? (($revenue_bill['temporary_income'] ?? 0) + ($revenue_invoice['temporary_income'] ?? 0)) : 0;
            } else {
                $settlement_contract = $settlement_contract ? $settlement_contract[0] : null;

                $revenue_contract = $this->revenue_contracts[$summary->key_group] ?? null;
                $contract = $summary->contractable;
                $total['revenue_contract'] += $revenue_contract['amount_after_extra'] ?? 0;
                $total['revenue_real_income'] += $settlement_contract ? ($revenue_contract['actual_sale'] ?? 0) : 0;
                $total['revenue_real_export'] += $revenue_contract['revenue_contract'] ?? 0;
                $total['real_income'] += $settlement_contract ? (($revenue_contract['temporary_income'] ?? 0) - ($revenue_contract['total_131_debt'] ?? 0)) : 0;
                $total['temporary_income'] += !$settlement_contract ? ($revenue_contract['temporary_income'] ?? 0) : 0;
            }

            if ($summary->contract_type == 7 || $summary->contract_type == 8) continue;
            if ($contract->valid_date) {
                $date = $contract->valid_date;
            } else {
                $date = $contract->approved_date;
            }
            if ($request->date_from && $request->date_to) {
                $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
                $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
                if ($date >= $date_from && $date <= $date_to) {
                    $total['revenue_contract_valid'] += $contract->cost_before_vat;
                    $total['qty_record_contract'] += 1;
                }
            } else {
                $total['revenue_contract_valid'] += $contract->cost_before_vat;
                $total['qty_record_contract'] += 1;
            }
        }
        return $total;
    }

    public function render($ad_contracts)
    {
        $data = new Collection();

        foreach ($ad_contracts as $ad_contract) {
            $contract = $ad_contract->contractable;
            $key_contract = $contract->id . '-' . $ad_contract->contractable_type;
            $item = [
                'contract_id' => $contract->id,
                'contract_type' => $ad_contract->contractable_type,
                'contract_code' => $contract->code,
                'contract_link' => $contract->link,
                'customer_id' => $ad_contract->contract_customer_id,
                'customer_code' => $ad_contract->customer_code,
                'customer_name' => $ad_contract->customer_name,
                'nvkd' => $ad_contract->employee_name,
                'department_name' => $ad_contract->department_name ?? null,
            ];

            $settlement_contract = $this->settlement_contracts[$key_contract] ?? null;
            $support_accounting = $this->support_accountings[$key_contract] ?? null;
            if ($ad_contract->contract_type == 7 || $ad_contract->contract_type == 8) {
                $revenue_invoice = $this->revenue_invoices[$ad_contract->key_group] ?? null;
                $revenue_bill = $this->revenue_bills[$ad_contract->key_group] ?? null;
                $revenue_calculate_commission_sum = ($revenue_invoice['actual_sale'] ?? 0) + ($revenue_bill['actual_sale'] ?? 0);

                if ($ad_contract->invoiceable_type == ProductExport::class || $ad_contract->invoiceable_type == BorrowSell::class) {
                    $exportable_id = $ad_contract->invoiceable_id;
                    $exportable_type = $ad_contract->invoiceable_type;
                } else {
                    $exportable_id = $ad_contract->billable_id;
                    $exportable_type = $ad_contract->billable_type;
                }
                if (!$exportable_id) continue;
                if ($exportable_type == ProductExport::class) {
                    $support_accounting_export = $support_accounting ? $support_accounting->where('product_export_id', $exportable_id)->first() : null;
                    $settlement_contract = $settlement_contract ? $settlement_contract->where('product_export_id', $exportable_id)->first() : null;
                } else {
                    $support_accounting_export = $support_accounting ? $support_accounting->where('borrow_sell_id', $exportable_id)->first() : null;
                    $settlement_contract = $settlement_contract ? $settlement_contract->where('borrow_sell_id', $exportable_id)->first() : null;
                }
                $key_contract_export = $key_contract.'-'.$exportable_id.'-'.$exportable_type;
                list ($result_revenue_calculate_commission_month, $result_revenue_calculate_commission_quarter) = $this->calculateRevenueCommission($key_contract_export, $revenue_calculate_commission_sum, $support_accounting_export, true);

                $temporary_income = ($revenue_invoice['temporary_income'] ?? 0) + ($revenue_bill['temporary_income'] ?? 0);
                $total_131_debt = ($revenue_invoice['total_131_debt'] ?? 0) + ($revenue_bill['total_131_debt'] ?? 0);
                if ($exportable_type == ProductExport::class) {
                    $exportable = ProductExport::query()->with(['product_export_request'])->find($exportable_id);
                    $export_request_link = $exportable->product_export_request->link;
                } else {
                    $exportable = BorrowSell::query()->with(['parent'])->find($exportable_id);
                    $export_request_link = $exportable->parent->link;
                }
                $item = array_merge($item, [
                    'export_code' => $exportable->code,
                    'export_id' => $exportable->id,
                    'export_link' => $exportable->link,
                    'export_request_code' => $exportable->parent->code ?? null,
                    'export_request_link' => $export_request_link,
                    'revenue_contract' => $exportable->sum_amount_after_extra,
                    'revenue_real_export' => ($revenue_invoice['revenue_contract'] ?? 0) + ($revenue_bill['revenue_contract'] ?? 0),
                    'temporary_income' => !$settlement_contract  ? $temporary_income : 0,
                    'revenue_real_income' => $settlement_contract  ? (($revenue_invoice['actual_sale'] ?? 0) + ($revenue_bill['actual_sale'] ?? 0)) : 0,
                    'real_income' => $settlement_contract  ? ($temporary_income - $total_131_debt) : 0,
                    'revenue_calculate_commission_month' => $result_revenue_calculate_commission_month ?? 0,
                    'revenue_calculate_commission_quarter' => $result_revenue_calculate_commission_quarter ?? 0
                ]);
            } else {
                $revenue_contract = $this->revenue_contracts[$ad_contract->key_group] ?? null;
                $revenue_calculate_commission_sum = $revenue_contract['actual_sale'] ?? 0;
                $support_accounting_contract = $support_accounting ? $support_accounting->first() : null;
                $settlement_contract = $settlement_contract ? $settlement_contract[0] : null;
                list ($result_revenue_calculate_commission_month, $result_revenue_calculate_commission_quarter) = $this->calculateRevenueCommission($key_contract, $revenue_calculate_commission_sum, $support_accounting_contract, false);
                $item = array_merge($item, [
                    'revenue_contract' => $contract->cost_before_vat,
                    'revenue_contract_valid' => $contract->cost_before_vat,
                    'revenue_real_export' => $revenue_contract['revenue_contract'] ?? 0,
                    'temporary_income' => !$settlement_contract ? ($revenue_contract['temporary_income'] ?? 0) : 0,
                    'revenue_real_income' => $settlement_contract ? ($revenue_contract['actual_sale'] ?? 0) : 0,
                    'real_income' => $settlement_contract ? (($revenue_contract['temporary_income'] ?? 0) - ($revenue_contract['total_131_debt'] ?? 0)) : 0,
                    'revenue_calculate_commission_month' => $result_revenue_calculate_commission_month ?? 0,
                    'revenue_calculate_commission_quarter' => $result_revenue_calculate_commission_quarter ?? 0
                ]);


                if ($contract->valid_date) {
                    $date = $contract->valid_date;
                } else {
                    $date = $contract->approved_date;
                }
                if ($this->request->date_from && $this->request->date_to) {
                    $date_from = Carbon::createFromFormat('d/m/Y', $this->request->date_from)->format('Y-m-d');
                    $date_to = Carbon::createFromFormat('d/m/Y', $this->request->date_to)->format('Y-m-d');
                    $item['revenue_contract_valid'] = ($date >= $date_from && $date <= $date_to) ? $contract->cost_before_vat : 0;
                }


            }
            $data->push(collect($item));
        }

        return $data;
    }


    public function calculateRevenueCommission($key, $revenue_calculate_commission_sum, $support_accounting, $is_rule_contract)
    {


        $result_revenue_calculate_commission_month = 0;
        $result_revenue_calculate_commission_quarter = 0;

        // có bao nhiêu phòng ban tham gia vào hợp đồng này

        if ($this->permissions['is_all_company'] || $this->permissions['is_company']) {

            $commission_contract = $this->commission_contracts[$key] ?? null;
            $commission_invoice = $this->commission_invoices[$key] ?? null;
            $commission_bill = $this->commission_bills[$key] ?? null;

            list ($has_335_month, $has_3524_month, $has_335_quarter, $has_3524_quarter) = $this->calculateRevenueAccountCommission($is_rule_contract, $commission_contract, $commission_invoice, $commission_bill);
            if (round($has_335_month + $has_3524_month) != 0) {
                // tỉ lệ chi trả vào tài khoản 335
                $rate_335_month = round($has_335_month) / round($has_335_month + $has_3524_month);
                // doanh số tính hoa hồng tháng đã được hạch toán vào 335
                $result_revenue_calculate_commission_month = $rate_335_month * $revenue_calculate_commission_sum;
            }

            if (round($has_335_quarter + $has_3524_quarter) != 0) {
                $rate_335_quarter = round($has_335_quarter) / round($has_335_quarter + $has_3524_quarter);
                $result_revenue_calculate_commission_quarter = $rate_335_quarter * $revenue_calculate_commission_sum;
            }


        } else if ($this->permissions['is_department']) {
            // có bao nhiêu phòng ban tham gia vào hợp đồng này
            $departments = $support_accounting->departments ?? null;
            // nhân viên đăng nhập thuộc phòng ban nào
            if ($departments) {
                $auth_department_id = auth()->user()->info->department_id;
                foreach ($departments as $department) {
                    if ($department->objectable_type == Department::class && $auth_department_id == $department->objectable_id) {
                        // tỉ lệ chia hoa hồng cho phòng ban đó là bao nhiêu
                        $commission_sale_percent = $department->commission_sale_percent;
                        $employees = $department->employees;
                        // tổng hoa hồng theo 335 và 3524 của tất cả nv trong phòng tham gia là bao nhiêu
                        $sum_has_335_month = 0;
                        $sum_has_3524_month = 0;

                        $sum_has_335_quarter = 0;
                        $sum_has_3524_quarter = 0;

                        foreach ($employees as $employee) {
                            $key_employee = $key . '-' . $employee->employee_id;
                            $commission_employee = $this->commission_contract_employees[$key_employee] ?? null;
                            $commission_employee_invoice = $this->commission_invoice_employees[$key_employee] ?? null;
                            $commission_employee_bill = $this->commission_bill_employees[$key_employee] ?? null;
                            list ($has_335_month, $has_3524_month, $has_335_quarter, $has_3524_quarter) = $this->calculateRevenueAccountCommission($is_rule_contract, $commission_employee, $commission_employee_invoice, $commission_employee_bill);
                            $sum_has_335_month += $has_335_month;
                            $sum_has_3524_month += $has_3524_month;
                            $sum_has_335_quarter += $has_335_quarter;
                            $sum_has_3524_quarter += $has_3524_quarter;
                        }

                        // tỉ lệ đã chia vào 335 là bao nhiêu
                        if (round($sum_has_335_month + $sum_has_3524_month) != 0) {
                            $rate_335_month = round($sum_has_335_month) / round($sum_has_335_month + $sum_has_3524_month);
                            $result_revenue_calculate_commission_month = $revenue_calculate_commission_sum * $rate_335_month * ($commission_sale_percent / 100);
                        }

                        if (round($sum_has_335_quarter + $sum_has_3524_quarter) != 0) {
                            $rate_335_quarter = round($sum_has_335_quarter) / round($sum_has_335_quarter + $sum_has_3524_quarter);
                            // doanh số tính hoa hồng tháng đã hạch toán vào 335 theo phòng này là bao nhiêu
                            $result_revenue_calculate_commission_quarter = $revenue_calculate_commission_sum * $rate_335_quarter * ($commission_sale_percent / 100);
                        }
                    }
                }
            }

        } else if ($this->permissions['is_part']) {
            $departments = $support_accounting->departments ?? null;
            if ($departments) {
                $auth_department_id = auth()->user()->info->department_id;
                $auth_part_id = auth()->user()->info->part_id;
                foreach ($departments as $department) {
                    if ($department->objectable_type == Department::class && $auth_department_id == $department->objectable_id) {
                        // tỉ lệ chia hoa hồng cho phòng ban đó là bao nhiêu
                        $commission_sale_percent = $department->commission_sale_percent;
                        // Tất cả nhân viên của phòng ban
                        $employees = $department->employees;
                        // tổng hoa hồng theo 335 và 3524 của tất cả nv trong phòng tham gia là bao nhiêu
                        $sum_has_335_month = 0;
                        $sum_has_3524_month = 0;

                        $sum_has_335_quarter = 0;
                        $sum_has_3524_quarter = 0;

                        $sum_has_335_month_of_part = 0;
                        $sum_has_335_quarter_of_part = 0;

                        foreach ($employees as $employee) {
                            $key_employee = $key . '-' . $employee->employee_id;
                            $commission_employee = $this->commission_contract_employees[$key_employee] ?? null;
                            $commission_employee_invoice = $this->commission_invoice_employees[$key_employee] ?? null;
                            $commission_employee_bill = $this->commission_bill_employees[$key_employee] ?? null;

                            list ($has_335_month, $has_3524_month, $has_335_quarter, $has_3524_quarter) = $this->calculateRevenueAccountCommission($is_rule_contract, $commission_employee, $commission_employee_invoice, $commission_employee_bill);
                            $sum_has_335_month += $has_335_month;
                            $sum_has_3524_month += $has_3524_month;
                            $sum_has_335_quarter += $has_335_quarter;
                            $sum_has_3524_quarter += $has_3524_quarter;

                            if ($employee->employee->info->part_id == $auth_part_id) {
                                if (!$is_rule_contract) {
                                    if ($commission_employee) {
                                        $sum_has_335_month_of_part += floatval($commission_employee['has_335_month'] ?? 0);
                                        $sum_has_335_quarter_of_part += floatval($commission_employee['has_335_quarter'] ?? 0);
                                    }
                                } else {
                                    if ($commission_employee_invoice) {
                                        $sum_has_335_month_of_part += floatval($commission_employee_invoice['has_335_month'] ?? 0) + floatval($commission_employee_bill['has_335_month'] ?? 0);
                                        $sum_has_335_quarter_of_part += floatval($commission_employee_invoice['has_335_quarter'] ?? 0) + floatval($commission_employee_bill['has_335_quarter'] ?? 0);
                                    }
                                }
                            }
                        }

                        // tỉ lệ đã chia vào 335 là bao nhiêu
                        // tính tỉ lệ 335 của bộ phận trong phòng ban
                        if (round($sum_has_335_month + $sum_has_3524_month) != 0) {
                            $rate_335_month = round($sum_has_335_month_of_part) / round($sum_has_335_month + $sum_has_3524_month);
                            $result_revenue_calculate_commission_month = $revenue_calculate_commission_sum * $rate_335_month * ($commission_sale_percent / 100);
                        }

                        if (round($sum_has_335_quarter + $sum_has_3524_quarter) != 0) {
                            // tính tỉ lệ 335 của bộ phận trong phòng ban
                            $rate_335_quarter = round($sum_has_335_quarter_of_part) / round($sum_has_335_quarter + $sum_has_3524_quarter);
                            // doanh số tính hoa hồng tháng đã hạch toán vào 335 theo phòng này là bao nhiêu
                            $result_revenue_calculate_commission_quarter = $revenue_calculate_commission_sum * $rate_335_quarter * ($commission_sale_percent / 100);
                        }
                    }
                }
            }
        } else {
            $employees = $support_accounting->employees ?? null;
            if ($employees) {
                foreach ($employees as $employee) {
                    if ($employee->employee_id == auth()->user()->id) {
                        $key_employee = $key . '-' . $employee->employee_id;
                        $commission_employee = $this->commission_contract_employees[$key_employee] ?? null;
                        $commission_employee_invoice = $this->commission_invoice_employees[$key_employee] ?? null;
                        $commission_employee_bill = $this->commission_bill_employees[$key_employee] ?? null;
                        // tỉ lệ chia hoa hồng cho phòng nv này là bao nhiêu
                        $department_commission_sale_percent = $employee->support_accounting_department->commission_sale_percent;
                        // tỉ lệ chia hoa hồng cho nv này là bao nhiêu
                        $employee_commission_sale_percent = $employee->commission_sale_percent;
                        // tổng hoa hồng theo 335 va 3524 của nhân viên này là bao nhiêu
                        list ($has_335_month, $has_3524_month, $has_335_quarter, $has_3524_quarter) = $this->calculateRevenueAccountCommission($is_rule_contract, $commission_employee, $commission_employee_invoice, $commission_employee_bill);
                        if (round($has_335_month + $has_3524_month) != 0) {
                            // tỉ lệ đã chia vào 335 là bao nhiêu
                            $rate_335_month = round($has_335_month) / round($has_335_month + $has_3524_month);
                            // doanh số tính hoa hồng tháng đã hạch toán vào 335 theo phòng này là bao nhiêu
                            $result_revenue_calculate_commission_month = $revenue_calculate_commission_sum * $rate_335_month * ($department_commission_sale_percent / 100) * ($employee_commission_sale_percent / 100);
                        }

                        if (round($has_335_quarter + $has_3524_quarter) != 0) {
                            $rate_335_quarter = round($has_335_quarter) / round($has_335_quarter + $has_3524_quarter);
                            $result_revenue_calculate_commission_quarter = $revenue_calculate_commission_sum * $rate_335_quarter * ($department_commission_sale_percent / 100) * ($employee_commission_sale_percent / 100);
                        }
                    }
                }
            }
        }
        return [$result_revenue_calculate_commission_month, $result_revenue_calculate_commission_quarter];
    }

    public function calculateRevenueAccountCommission($is_rule_contract, $data, $data_invoice, $data_bill)
    {
        $has_335_month = 0;
        $has_3524_month = 0;
        $has_335_quarter = 0;
        $has_3524_quarter = 0;
        if (!$is_rule_contract) {
            if ($data) {
                $has_335_month += floatval($data['has_335_month'] ?? 0);
                $has_3524_month += floatval($data['has_3524_month'] ?? 0);
                $has_335_quarter += floatval($data['has_335_quarter'] ?? 0);
                $has_3524_quarter += floatval($data['has_3524_quarter'] ?? 0);
            }

        } else {
            if ($data_invoice) {
                $has_335_month += floatval($data_invoice['has_335_month'] ?? 0) + floatval($data_bill['has_335_month'] ?? 0);
                $has_3524_month += floatval($data_invoice['has_3524_month'] ?? 0) + floatval($data_bill['has_3524_month'] ?? 0);
                $has_335_quarter += floatval($data_invoice['has_335_quarter'] ?? 0) + floatval($data_bill['has_335_quarter'] ?? 0);
                $has_3524_quarter += floatval($data_invoice['has_3524_quarter'] ?? 0) + floatval($data_bill['has_3524_quarter'] ?? 0);
            }
        }

        return [$has_335_month, $has_3524_month, $has_335_quarter, $has_3524_quarter];
    }
}
