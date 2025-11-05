<?php

namespace App\Services\PrintTemplate;

use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Customer;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\SupportAccountingEmployee;
use App\Quotation;
use App\Services\Contracts\SearchContractService;
use App\Services\Reports\RevenueCommissionService;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class RevenueContractValidPrint
{
    public $total = [];

    public function getTable($request)
    {
        $result = $this->getData($request);
        $data = $result['data'];
        $total = $result['total'];

        $table = '';

        if(count($total)) {
            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black" colspan="3">Tổng cộng</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($total['total'] != 0 ? formatCurrency($total['total']) : '-') . '('.$total['qty'].')'.'</td>';
        }

        foreach ($data as $index => $item) {
            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  str_replace('&', ' &amp; ', $item['department_name'] ) . '('.$item['qty'].')'. '</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black"></td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($item['total'] != 0 ? formatCurrency($item['total']) : '-') . '</td>';
            $table = $table . '</tr>';

            if(@$item['employees'] && count($item['employees']) > 0) {
                foreach ($item['employees'] as $i => $employee) {
                    $table = $table . '<tr>';
                    $table = $table . '<td style="text-align: center; border: 1px solid black">' .($index + 1).'.'.($i+1). '</td>';
                    $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' . str_replace('&', ' &amp; ',  $employee['employee_code']. ' - '. $employee['employee_name'] ) .  '('.$employee['qty'].')'. '</td>';
                    $table = $table . '<td style="text-align: left; border: 1px solid black"></td>';
                    $table = $table . '<td style="text-align: right; border: 1px solid black">' . ($employee['total'] != 0 ? formatCurrency($employee['total']) : '-') . '</td>';
                    $table = $table . '</tr>';


                    if(@$employee['contracts'] && count($employee['contracts']) > 0) {
                        foreach ($employee['contracts'] as $idx => $contract) {
                            $table = $table . '<tr>';
                            $table = $table . '<td style="text-align: center; border: 1px solid black">' .($index + 1).'.'.($i + 1).'.'.($idx+1). '</td>';
                            $table = $table . '<td style="text-align: left; border: 1px solid black">' .$contract['contract_code']. '</td>';
                            $table = $table . '<td style="text-align: left; border: 1px solid black">' .$contract['customer_code'] .' - ' .$contract['customer_name']. '</td>';
                            $table = $table . '<td style="text-align: right; border: 1px solid black">' . ($contract['cost_before_vat'] != 0 ? formatCurrency($contract['cost_before_vat']) : '-') . '</td>';
                            $table = $table . '</tr>';
                        }
                    }

                }
            }

        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 60px; border: 1px solid black"><b>STT</b></td>
                <td style="text-align: center; width: 60px; border: 1px solid black"><b>Đơn hàng/Hợp đồng</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>Khách hàng</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>DT hợp đồng hiệu lực trong kỳ</b></td>
            </tr>

            ' . $table . '

            </tbody>
        </table>';

        return $result;
    }

    public function getTable4Excel($request)
    {
        $result = $this->getData($request);
        $data = $result['data'];
        $total = $result['total'];

        $table = '';

        $countContract = 0;
        if(count($total)) {
            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black" colspan="3">Tổng cộng</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($total['total'] != 0 ? ($total['total']) : '-') .'</td>';
        }

        foreach ($data as $index => $item) {
            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  str_replace('&', ' &amp; ', $item['department_name'] ) . '('.$item['qty'].')'.'</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black"></td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($item['total'] != 0 ? ($item['total']) : '-') . '</td>';
            $table = $table . '</tr>';

            if(@$item['employees'] && count($item['employees']) > 0) {
                foreach ($item['employees'] as $i => $employee) {
                    $table = $table . '<tr>';
                    $table = $table . '<td style="text-align: center; border: 1px solid black">' .($index + 1).'.'.($i+1). '</td>';
                    $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' . str_replace('&', ' &amp; ',  $employee['employee_code']. ' - '. $employee['employee_name'] ) . '('.$employee['qty'].')'.'</td>';
                    $table = $table . '<td style="text-align: left; border: 1px solid black"></td>';
                    $table = $table . '<td style="text-align: right; border: 1px solid black">' . ($employee['total'] != 0 ? ($employee['total']) : '-') . '</td>';
                    $table = $table . '</tr>';


                    if(@$employee['contracts'] && count($employee['contracts']) > 0) {
                        $countContract += count($employee['contracts']);
                        foreach ($employee['contracts'] as $idx => $contract) {
                            $table = $table . '<tr>';
                            $table = $table . '<td style="text-align: center; border: 1px solid black">' .($index + 1).'.'.($i + 1).'.'.($idx+1). '</td>';
                            $table = $table . '<td style="text-align: left; border: 1px solid black">' .$contract['contract_code']. '</td>';
                            $table = $table . '<td style="text-align: left; border: 1px solid black">' .str_replace('&', ' &amp; ',  $contract['customer_code']. ' - '. $contract['customer_name'] ) . '</td>';
                            $table = $table . '<td style="text-align: right; border: 1px solid black">' . ($contract['cost_before_vat'] != 0 ? ($contract['cost_before_vat']) : '-') . '</td>';
                            $table = $table . '</tr>';
                        }
                    }

                }
            }

        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 60px; border: 1px solid black"><b>STT</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>Đơn hàng/Hợp đồng</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>Khách hàng</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>DT hợp đồng hiệu lực trong kỳ</b></td>
            </tr>

            ' . $table . '

            </tbody>
        </table>';

        $countRecord = $data->sum(function ($item) {
            return count($item['employees']);
        });

        return [$result, $data->count() + $countRecord + $countContract];
    }

    public function getData($request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh thu hợp đồng hiệu lực của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh thu hợp đồng hiệu lực của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo doanh thu hợp đồng hiệu lực của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo doanh thu hợp đồng hiệu lực của bộ phận'),
        ];
        $all_contract_valids = (new SearchContractService())->searchAllContractValid($request, $permissions);

        //tính tổng
        $summary_departments = [];
        $summary_employees = [];
        $summary = [
            'qty' => 0,
            'total' => 0
        ];
        foreach ($all_contract_valids as $contract) {
            if (!isset($summary_departments[$contract->department_id])) {
                $summary_departments[$contract->department_id] = [
                    'qty' => 1,
                    'total' => $contract->cost_before_vat
                ];
            } else {
                $summary_departments[$contract->department_id]['qty'] += 1;
                $summary_departments[$contract->department_id]['total'] += $contract->cost_before_vat;
            }

            if (!isset($summary_employees[$contract->employee_id])) {
                $summary_employees[$contract->employee_id] = [
                    'qty' => 1,
                    'total' => $contract->cost_before_vat
                ];
            } else {
                $summary_employees[$contract->employee_id]['qty'] += 1;
                $summary_employees[$contract->employee_id]['total'] += $contract->cost_before_vat;
            }
            $summary['qty'] += 1;
            $summary['total'] += $contract->cost_before_vat;
        }

        $collection = $this->renderRevenueContractValid($all_contract_valids, $summary_employees, $summary_departments);

        $result = [
            'data' => $collection,
            'total' => $summary
        ];

        return $result;
    }

    public function renderRevenueContractValid($data, $summary_employees, $summary_departments)
    {
        $departments = [];
        foreach ($data as $contract) {
            if (!isset($departments[$contract->department_id])) {
                $departments[$contract->department_id] = [
                    'department_id' => $contract->department_id,
                    'department_name' => $contract->department_name,
                    'qty' => $summary_departments[$contract->department_id]['qty'] ?? 0,
                    'total' => $summary_departments[$contract->department_id]['total'] ?? 0,
                    'employees' => []
                ];
            }

            $employee = [
                'employee_id' => $contract->employee_id,
                'employee_code' => $contract->employee_code,
                'employee_name' => $contract->employee_name,
                'qty' => $summary_employees[$contract->employee_id]['qty'] ?? 0,
                'total' => $summary_employees[$contract->employee_id]['total'] ?? 0,
                'contracts' => []
            ];

            if (!isset($departments[$contract->department_id]['employees'][$contract->employee_id])) {
                $departments[$contract->department_id]['employees'][$contract->employee_id] = $employee;
            }

            if ($contract->contractable_type == 'contract') {
                $obj = Contract::query()->find($contract->id);
            } else if ($contract->contractable_type == 'service_contract') {
                $obj = ServiceContract::query()->find($contract->id);
            } else {
                $obj = ProjectContract::query()->find($contract->id);
            }
            $item_contract = [
                'contract_id' => $contract->id,
                'contract_link' => $obj->link ?? null,
                'contract_code' => $contract->code,
                'cost_before_vat' => $contract->cost_before_vat,
                'customer_id' => $contract->customer_id,
                'customer_name' => $contract->customer_name,
                'customer_code' => $contract->customer_code,
            ];

            array_push($departments[$contract->department_id]['employees'][$contract->employee_id]['contracts'], $item_contract);


        }
        foreach ($departments as $key => $department) {
            $departments[$key]['employees'] = array_values($department['employees']);
        }
        return collect(array_values($departments));
    }
}
