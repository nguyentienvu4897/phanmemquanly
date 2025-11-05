<?php

namespace App\Services\Sale\Firm\Settlement;


use App\Employee;
use App\Helpers\NotificationHelper;
use App\Jobs\SettlementFirmHandleAccounting;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Work;
use App\Model\Common\Department;
use App\Model\IncomeExpenditure\AdditionAccountingRequest;
use App\Model\IncomeExpenditure\AdditionAccountingRequestBusinessCoordination;
use App\Model\IncomeExpenditure\AdditionAccountingRequestDepartment;
use App\Model\IncomeExpenditure\AdditionAccountingRequestEmployee;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Settlement\FirmSettlementContractDetail;
use App\Model\Sale\SettlementContract;
use App\Model\Sale\SettlementContractDepartment;
use App\Model\Sale\SettlementContractEmployee;
use App\Model\Sale\SettlementContractTab;
use App\Model\Warehouse\ProductImport;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use stdClass;

class SettlemenHandleAdditionalAccountingService
{
    public static function handleAccounting($data)
    {
        $departmentSupport =  Arr::get($data, 'settlement_info.departments_support');
        if (!$departmentSupport) {
            return false;
        }
        $companyData = [];
        foreach ($departmentSupport as $d) {
            $companySupport = Department::where('id', Arr::get($d, 'department_id'))->first();
            if ($companySupport->company_id == $data['company_id']) {
                continue;
            }
            $companyData[$companySupport->company_id][Arr::get($d, 'department_id')] = $d;
        }

        $works = [
            15 => 'Doanh thu hàng hóa',
            13 => 'Thưởng năng suất tháng',
            14 => 'Thưởng năng suất quý',
        ];
        if ($companyData) {
            $result = [];
            foreach ($companyData as $ck => $de) {
                $departmentData = [];
                $result['settlement_contract_id'] = Arr::get($data, 'id');
                $result['settlement_contract_code'] = Arr::get($data, 'code');
                $result['contract_code'] = Arr::get($data, 'contractable.code');
                $result['contract_id'] = Arr::get($data, 'contractable.id');
                $result['contract_type'] = Arr::get($data, 'contractable_type');
                $result['imp_department_id'] = Arr::get($data, 'contractable.department_id');
                $result['imp_company_id'] = Arr::get($data, 'contractable.company_id');
                $result['contract_link'] = Arr::get($data, 'contractable.link');
                // Lấy thông tin phối hợp kinh doanh
                // Lấy doanh thu
                $accouting = Arr::get($data, 'accounting');
                //$debitRevenue = self::getMultipeDataAccount($accouting, '5111', 1);
                $haveRevenue1362 = self::getMultipeDataAccount($accouting, '1362', 2);
                $haveRevenueRef = array_filter($haveRevenue1362, function ($item) {
                    // Kiểm tra nếu 'refs' tồn tại và không rỗng
                    if (isset($item['refs']) && is_array($item['refs'])) {
                        // Lọc qua từng phần tử trong 'refs' để kiểm tra điều kiện identify_number = 5111
                        foreach ($item['refs'] as $ref) {
                            if (isset($ref['identify_number']) && $ref['identify_number'] == 5111) {
                                return true;
                            }
                        }
                    }
                    return false;
                });
                $totalDebitRevenue = 0;
                foreach ($haveRevenueRef as $h) {
                    $department = Department::find($h['employee_department_id']);
                    if ($department && $department->company_id == $ck) {
                        $totalDebitRevenue += $h['money_value_exchange'];
                    }
                }
                // $totalDebitRevenue = array_sum(array_column($debitRevenue, 'money_value_exchange'));
                // $haveRevenue = self::getMultipeDataAccount($accouting, '5212', 2);
                //$totalHaveRevenue = array_sum(array_column($haveRevenue, 'money_value_exchange'));

                $result['revenue'] =  $totalDebitRevenue;
                // Lấy giá vốn
                $cost = self::getMultipeDataAccount($accouting, '632', 2);
                $totalCost = 0;
                foreach ($cost as $c) {
                    $department = Department::find($c['employee_department_id']);
                    if ($department && $department->company_id == $ck) {
                        $totalCost += $c['money_value_exchange'];
                    }
                }
                // $totalCost = array_sum(array_column($cost, 'money_value_exchange'));
                $result['cost'] =  $totalCost;
                // Phòng hỗ trợ
                $departments_support =  Arr::get($data, 'support_accounting.departments_support');
                $monthly_bonus = 0;
                $quarterly_bonus = 0;
                $risk_fund_amount = 0;
                foreach ($de as $dk => $d) {
                    $employeeData = [];
                    $filtered = array_filter($departments_support, function ($item) use ($dk) {
                        return $item['department_id'] == $dk;
                    });
                    // Doanh số từng phòng
                    $revenue = array_filter($haveRevenueRef, function ($item) use ($dk) {
                        return $item['employee_department_id'] == $dk;
                    });
                    // Sử dụng reset để lấy phần tử đầu tiên tìm thấy
                    $de_support = reset($filtered);
                    $revenue = reset($revenue) ?? [];
                    $monthly_bonus += Arr::get($de_support, 'month_amount', 0);
                    $quarterly_bonus += Arr::get($de_support, 'after_commission_amount', 0);
                    $risk_fund_amount += Arr::get($de_support, 'risk_fund_amount', 0);
                    foreach ($works as $kw => $w) {
                        foreach (($de_support['employees'] ?? []) as $emp) {
                            $monney = 0;
                            if ($kw == 15) {
                                $monney = round((($revenue['money_value_exchange'] ?? 0) *  Arr::get($emp, 'commission_sale_percent'))/100);
                            } else if ($kw == 13) {
                                $monney = round((($de_support['month_employee_amount'] ?? 0) *  Arr::get($emp, 'commission_sale_percent'))/100);
                            } else {
                                $monney = round((($de_support['after_settlement_employee_amount'] ?? 0) *  Arr::get($emp, 'commission_sale_percent'))/100);
                            }
                            $employeeData[] = [
                                'employee_id' =>  Arr::get($emp, 'employee_id'),
                                'employee_name' =>  Arr::get($emp, 'employee_name'),
                                'employee_code' =>  Arr::get($emp, 'employee_code'),
                                'commission_sale_percent' => Arr::get($emp, 'commission_sale_percent'),
                                'work_name' => $w,
                                'work_id' =>  $kw,
                                'monney' => $monney,
                                'status' => 1
                            ];
                        }
                        if ($kw == 13) {
                            // Lấy trưởng phòng
                            $departmentLead = Department::with(['department_lead.info'])->find($dk);
                            $employeeData[] = [
                                'employee_id' =>  object_get($departmentLead, 'department_lead.id'),
                                'employee_name' =>  object_get($departmentLead, 'department_lead.info.fullname'),
                                'employee_code' =>  object_get($departmentLead, 'department_lead.info.code'),
                                'commission_sale_percent' => Arr::get($de_support, 'month_department_lead_percent'),
                                'work_name' => $w,
                                'work_id' =>  $kw,
                                'monney' => Arr::get($de_support, 'month_department_lead_amount'),
                                'status' => 1
                            ];
                        } else if ($kw == 14) {
                            // Lấy trưởng phòng
                            $departmentLead = Department::with(['department_lead.info'])->find($dk);
                            $employeeData[] = [
                                'employee_id' =>  object_get($departmentLead, 'department_lead.id'),
                                'employee_name' =>  object_get($departmentLead, 'department_lead.info.fullname'),
                                'employee_code' =>  object_get($departmentLead, 'department_lead.info.code'),
                                'commission_sale_percent' => Arr::get($de_support, 'after_settlement_department_lead_percent'),
                                'work_name' => $w,
                                'work_id' =>  $kw,
                                'monney' => Arr::get($de_support, 'after_settlement_department_lead_amount'),
                                'status' => 1
                            ];
                        }
                    }
                    $departmentData[] = [
                        'support_department_id' => $dk,
                        'support_department_name' => $dk,
                        'support_company_id' =>  Arr::get($de_support, 'objectable_name'),
                        'work_name' => 'Qũy rủi ro phòng',
                        'work_id' =>  6,
                        'monney' => Arr::get($de_support, 'risk_fund_amount'),
                        'status' => 0,
                        'employees' => $employeeData
                    ];
                    // $departmentData[] = [
                    //     'support_department_id' => $dk,
                    //     'support_department_name' => $dk,
                    //     'support_company_id' =>  Arr::get($de_support, 'objectable_name'),
                    //     'work_name' => 'Qũy rủi ro phòng',
                    //     'work_id' =>  6,
                    //     'monney' => Arr::get($de_support, 'risk_fund_amount'),
                    //     'status' => 0,
                    //     'employees' => $employeeData
                    // ];
                }
                $result['monthly_bonus'] = $monthly_bonus;
                $result['quarterly_bonus'] = $quarterly_bonus;
                $result['risk_fund_amount'] = $risk_fund_amount;
                
                $result['type_money_id'] = 1;
                $result['exchange_rate'] = 1;
                $result['customer_id'] =  Arr::get($data, 'customer_id');
                $result['customer_code'] = Arr::get($data, 'customer.code');
                $result['customer_name'] = Arr::get($data, 'customer_name');
                $result['note'] = 'Hạch toán phối hợp bán hàng';
                $result['departments'] = $departmentData;
                $total = $result['revenue'] + $result['cost'] + $result['monthly_bonus'] + $result['quarterly_bonus'] + $result['risk_fund_amount'];
                //$result['total'] =  $result->revenue + $result->cost + $result->monthly_bonus + $result->quarterly_bonus + $result->risk_fund_amount;

                $object = new AdditionAccountingRequest();
                $object->type = 7;
                $object->type_money_id = $result['type_money_id'];
                $object->exchange_rate = $result['exchange_rate'];
                $object->code = randomString();
                $object->settlement_contract_id = $result['settlement_contract_id'];
                $object->settlement_contract_code = $result['settlement_contract_code'];
                $object->contract_code = $result['contract_code'];
                $object->contract_id = $result['contract_id'];
                $object->contract_type = $result['contract_type'];
                $object->imp_department_id = $result['imp_department_id'];
                $object->imp_company_id = $result['imp_company_id'];
                $object->contract_link = $result['contract_link'];
                $object->customer_id = $result['customer_id'];
                $object->customer_code = $result['customer_code'];
                $object->customer_name = $result['customer_name'];
                $object->comment = '';
                $object->note = $result['note'];
                $object->created_at = now();
                $object->send_date = now();
                $object->money = $total;
                $object->status = 2;
                $object->save();
                $object->generateCode();
                self::syncBusinessCoordination($object, $result);
                self::syncDepartment($object, $result);
                $content = "Bạn có một phiếu yêu cầu hạch toán bổ sung cần duyệt từ " . auth()->user()->fullname;
                $url = route("additionAccountingRequest.show", $object->id, false);
                NotificationHelper::sendNotifyWithToDiffrentCompanyPermission('Kế toán', $url, $content, $ck);
                $object->send_date = Carbon::now();
                $object->save();
            }
        }
    }

    public static function syncBusinessCoordination($object, $result) {
        $data = new AdditionAccountingRequestBusinessCoordination();
        $data->parent_id = $object->id;
        $data->revenue = $result['revenue'];
        $data->cost = $result['cost'];
        $data->monthly_bonus = $result['monthly_bonus'];
        $data->quarterly_bonus = $result['quarterly_bonus'];
        $data->risk_fund_amount = $result['risk_fund_amount'];
        $data->save();
    }

    public static function syncDepartment($object, $result) {
        foreach ($result['departments'] as $de) {
            $data = new AdditionAccountingRequestDepartment();
            $data->parent_id = $object->id;
            $data->support_department_id = $de['support_department_id'];
            $data->support_department_name = $de['support_department_name'];
            $data->support_company_id = $de['support_company_id'];
            $data->work_name = $de['work_name'];
            $data->work_id = $de['work_id'];
            $data->monney = $de['monney'];
            $data->status = $de['status'];
            $data->save();
            foreach ($de['employees'] as $emp) {
                $employee = new AdditionAccountingRequestEmployee();
                $employee->addition_accounting_request_id = $object->id;
                $employee->parent_id = $data->id;
                $employee->employee_id = $emp['employee_id'];
                $employee->employee_name = $emp['employee_name'];
                $employee->employee_code = $emp['employee_code'];
                $employee->commission_sale_percent = $emp['commission_sale_percent'];
                $employee->work_name = $emp['work_name'];
                $employee->work_id = $emp['work_id'];
                $employee->monney = $emp['monney'];
                $employee->status = $emp['status'];
                $employee->save();
            }
        }
    }

    public static function getDataAccount($account, $identify_number, $type = null) {
        $result = [];
        foreach ($account as $item) {
            if ($type) {
                if ($item['identify_number'] == $identify_number && $item['type'] == $type) {
                    $result = $item;
                    break;
                }
            } else {
                if ($item['identify_number'] == $identify_number) {
                    $result = $item;
                    break;
                }
            }
            
        }
        return $result;
    }

    public static function getMultipeDataAccount($account, $identify_number, $type = null) {
        $result = [];
        foreach ($account as $item) {
            if ($type) {
                if ($item['identify_number'] == $identify_number && $item['type'] == $type) {
                    $result[] = $item;
                }
            } else {
                if ($item['identify_number'] == $identify_number) {
                    $result[] = $item;
                }
            }
            
        }
        return $result;
    }
}
