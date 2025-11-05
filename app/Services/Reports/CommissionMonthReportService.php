<?php
namespace App\Services\Reports;

use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\ClosingEntry;
use App\Model\Accounting\Work;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Part;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrSupportAccounting\WrSupportAccountingEmployee;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Settlement\FirmSettlementContractDetail;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccounting;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccountingEmployee;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\SettlementContract;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImportDetail;
use App\Services\Sale\Firm\Contract\FirmSupportAccountingService;
use App\Services\Sale\Firm\Settlement\FirmSettlementContractService;
use App\Services\Sale\WarrantyRepairSupportAccountingService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CommissionMonthReportService {
    public function commissionMonthSearchData($request)
    {

        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của bộ phận'),
        ];

        $cost_employees = $this->getCostEmployees($request);

        $params = compact([
            'cost_employees',
        ]);

        $departments = $this->getDataDepartment($request, $permissions, $cost_employees);


        $data = collect();

        $this->renderDataBonusBusinessDepartments($data, $departments, $params, $permissions);

        if ($request->per_page && $request->current_page) {
            $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        } else {
            $paginate = $data;
        }

        $total = [];

        foreach ($data as $item) {
            $total['commission_month'] = ($total['commission_month'] ?? 0) + ($item['total_commission_month'] ?? 0);
            $total['doanh_so_tieu_chuan'] = ($total['doanh_so_tieu_chuan'] ?? 0) + ($item['total_doanh_so_tieu_chuan'] ?? 0);
        }

        return $data = [
            'data' => $paginate,
            'total' => $total
        ];
    }

    public function getDataDepartment_($request, $permissions, $cost_employees)
    {
        $user = auth()->user();
        $info = $user->info;
        $employee_ids = $cost_employees->flatten()->pluck('employee_id')->unique()->toArray();

        $query = Department::query()
            ->with([
                'parts',
                'members' => function ($q) use ($request, $user, $permissions, $employee_ids) {
                    $q->whereHas('employee_system', function ($sql) use ($request, $user, $permissions, $employee_ids) {
                        if (!($permissions['is_all_company'] || $permissions['is_company'] || $permissions['is_department'] || $permissions['is_part'])) {
                            $sql->where('id', $user->id);
                        }
                        if ($permissions['is_part'] && $user->info->part_id) {
                            $sql->whereHas('info', function ($q) use ($user) {
                                $q->where('part_id', $user->info->part_id);
                            });
                        }
                        if ($request->employee_id) {
                            $sql->where('id', $request->employee_id);
                        }

                        $sql->whereIn('id', $employee_ids);

                    })->get();
                },
                'members.employee_system'
            ])
            ->where('status', 1);

        $query = $query->whereHas('members', function ($sql) use ($request, $user, $employee_ids) {
            $sql->whereHas('employee_system', function ($q) use ($request, $user, $employee_ids) {
                $q->whereIn('id', $employee_ids);
            });
        });

        if ($permissions['is_all_company']) {
        } else if ($permissions['is_company']) {
            $query->where('company_id', $info->company_id);
        } else if ($permissions['is_department']) {
            $department_ids = EmployeeManageDepartment::query()
            ->where('employee_id', auth()->user()->id)
            ->pluck('department_id')
            ->toArray();
            $query->whereIn('id', $department_ids);
        } else if ($permissions['is_part']) {
            $query->whereHas('parts', function ($q) use ($request, $info) {
                $q->where('id', $info->part_id);
            });
        } else {
            $query->whereHas('members', function ($sql) use ($request, $user) {
                $sql->whereHas('employee_system', function ($q) use ($request, $user) {
                    $q->where('id', $user->id);
                });
            });
        }


        if ($request->company_id) {
            $query->where('company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where('id', $request->department_id);
        }

        if ($request->part_id) {
            $query->whereHas('parts', function ($q) use ($request) {
                $q->where('id', $request->part_id);
            });
        }

        if ($request->employee_id) {
            $query->whereHas('members', function ($sql) use ($request) {
                $sql->whereHas('employee_system', function ($q) use ($request) {
                    $q->where('id', $request->employee_id);
                });
            });
        }


        return $query->get();
    }

    public function getDataDepartment($request, $permissions, $cost_employees)
    {
        $user = auth()->user();
        $info = $user->info;
        $employee_ids = $cost_employees->flatten()->pluck('employee_id')->unique()->toArray();

        $query = DB::table('departments')
            ->select(['departments.*', 'ei.id as employee_info_id', 'emp.id as employee_id', 'ei.fullname as employee_name',  'ei.code as employee_code'])
            ->leftJoin('employee_infos as ei', 'ei.department_id', 'departments.id')
            ->leftJoin('employees as emp', 'emp.employee_info_id', 'ei.id')
            ->leftJoin('parts', 'parts.department_id', 'departments.id')
            ->whereIn('emp.id', $employee_ids)
            ->where('departments.status', 1);


        if (!($permissions['is_all_company'] || $permissions['is_company'] || $permissions['is_department'] || $permissions['is_part'])) {
            $query->where('emp.id', $user->id);
        }

        if ($permissions['is_part'] && $user->info->part_id) {
            $query->where('ei.part_id', $user->info->part_id);
        }

        if ($request->employee_id) {
            $query->where('emp.id', $request->employee_id);
        }


        if ($permissions['is_all_company']) {
        } else if ($permissions['is_company']) {
            $query->where('departments.company_id', $info->company_id);
        } else if ($permissions['is_department']) {
            $department_ids = EmployeeManageDepartment::query()
                ->where('employee_id', auth()->user()->id)
                ->pluck('department_id')
                ->toArray();
            $query->whereIn('departments.id', $department_ids);
        } else if ($permissions['is_part']) {
            $query->where('parts.id', $info->part_id);
        } else {
            $query->where('emp.id', $user->id);
        }

        if ($request->company_id) {
            $query->where('departments.company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where('departments.id', $request->department_id);
        }

        if ($request->part_id) {
            $query->where('parts.id', $request->part_id);
        }

        if ($request->employee_id) {
            $query->where('emp.id', $request->employee_id);
        }

        $departments = $query->get();

        $departments = $departments->groupBy('id')->map(function ($dep) {
           $department = [
               'id' => $dep[0]->id,
               'code' =>  $dep[0]->code,
               'name' =>  $dep[0]->name,
               'company_id' =>  $dep[0]->company_id,
               'department_lead_id' =>  $dep[0]->department_lead_id,
               'employees' => $dep
           ];

           return $department;
        });


        return $departments;
    }

    public function getCostEmployees($request)
    {
        $works = Work::getByCode();
        $firm_contract = AccountDetail::fromSub(function($query) use ($request, $works) {
            $query->select([
                'contractable_id',
                'contractable_type',
                'contractable_code',
                'employee_id',
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_month"),
            ])
                ->from('account_details')
                ->where('account_id', 117)
                ->where('contractable_type', FirmContract::class)
                ->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
                ->whereNotNull('contractable_id')
                ->whereNotNull('employee_id');
            $query = $this->filterDate($request, $query);
            $query->groupBy(['contractable_id', 'contractable_type', 'contractable_code', 'employee_id']);
        }, 'sub')
            ->joinSub(function($q) {
                $q->select('frc.*', 'c.code as customer_code', 'sp.commission_sale')
                    ->from('firm_contracts as frc')
                    ->leftjoin('customers as c', 'c.id', '=', 'frc.customer_id')
                    ->leftJoin('firm_support_accounting as sp', 'frc.id', '=' , 'sp.contractable_id')
                ;
            }, 'frc', 'frc.id', '=', 'sub.contractable_id')
            ->join('departments as d', 'd.id', '=', 'frc.department_id')
            ->leftJoinSub(function ($query) {
                $query->select('fs.contractable_id', DB::raw("SUM(fs.commission_sale) as commission_sale"))
                    ->from('firm_settlement_contract_detail as fs')
                    ->where('type', 2)
                    ->where('contractable_type', FirmContract::class)
                    ->groupBy('fs.contractable_id');
            }, 'fs', function ($join) {
                $join->on('fs.contractable_id', '=', 'frc.id');
            })
            ->select('sub.*', 'frc.customer_name', 'frc.customer_code', 'frc.customer_id', 'frc.department_id', 'frc.status as contract_status', 'frc.commission_sale');

        if ($request->customer_id) {
            $firm_contract = $firm_contract->where('customer_id', $request->customer_id);
        }

        if($request->contract_code) {
            $firm_contract = $firm_contract->where('contractable_code', $request->contract_code);
        }

        $wr_service_contract = AccountDetail::fromSub(function($query) use ($request, $works) {
            $query->select([
                'contractable_id',
                'contractable_type',
                'contractable_code',
                'employee_id',
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_month"),
            ])
                ->from('account_details')
                ->where('account_id', 117)
                ->where('contractable_type', WrServiceContract::class)
                ->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
                ->whereNotNull('contractable_id')
                ->whereNotNull('employee_id');
            $query = $this->filterDate($request, $query);
            $query->groupBy(['contractable_id', 'contractable_type', 'contractable_code', 'employee_id']);
        }, 'sub')
//            ->join('wr_service_contracts as frc', 'frc.id', '=', 'sub.contractable_id')
            ->joinSub(function($q) {
                $q->select('frc.*', 'sp.commission_sale')
                    ->from('wr_service_contracts as frc')
                    ->leftjoin('customers as c', 'c.id', '=', 'frc.customer_id')
                    ->leftJoin('wr_support_accounting as sp', 'frc.id', '=' , 'sp.contractable_id')
                ;
            }, 'frc', 'frc.id', '=', 'sub.contractable_id')
            ->join('departments as d', 'd.id', '=', 'frc.department_id')
            ->select('sub.*', 'frc.customer_name','frc.customer_code', 'frc.customer_id', 'frc.department_id', 'frc.status as contract_status', 'frc.commission_sale');

        if ($request->customer_id) {
            $wr_service_contract = $wr_service_contract->where('customer_id', $request->customer_id);
        }

        if($request->contract_code) {
            $wr_service_contract = $wr_service_contract->where('contractable_code', $request->contract_code);
        }

        $unionQuery = $firm_contract->unionAll($wr_service_contract);

        return $unionQuery->get();
    }

    public static function filterDate($request, $query)
    {
        if (isset($request->date_from)) {
            $date_from = \Carbon\Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d 00:00:00');
            $query->where('account_details.invoiceable_date_accounting', '>=', $date_from);
        }
        if (isset($request->date_to)) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d 23:59:59');
            $query->where('account_details.invoiceable_date_accounting', '<=', $date_to);
        }
        if (isset($request->year)) {
            $query->whereYear('account_details.invoiceable_date_accounting', $request->year);
        }

        if (isset($request->month)) {
            $query->whereMonth('account_details.invoiceable_date_accounting', $request->month);
        }

        return $query;
    }

    public function renderDataBonusBusinessDepartments(&$data, $departments, $params, $permissions)
    {
        $spa_firm_employees = FirmSupportAccountingEmployee::query()
            ->select('id', 'contractable_id', 'contractable_type', 'firm_support_accounting_department_id', 'employee_id', 'commission_sale_percent',
                DB::raw("CONCAT(contractable_id,'-',contractable_type,'-',employee_id) as key_group")
            )
            ->groupBy('contractable_id', 'contractable_type', 'employee_id')->get()->keyBy('key_group');

        $spa_wr_employees = WrSupportAccountingEmployee::query()
            ->select('id', 'contractable_id', 'contractable_type', 'wr_support_accounting_department_id', 'employee_id', 'commission_sale_percent',
                DB::raw("CONCAT(contractable_id,'-',contractable_type,'-',employee_id) as key_group")
            )
            ->groupBy('contractable_id', 'contractable_type', 'employee_id')->get()->keyBy('key_group');

        $spa_employees = $spa_firm_employees->toBase()->merge($spa_wr_employees);

        $settlementContractEmployees = DB::table('settlement_contract_employees as sc_employee')
            ->select(['sc_employee.id', 'sc_employee.employee_id', 'sc_employee.commission_sale', 'sc_employee.contractable_id', 'sc_employee.contractable_type',
                DB::raw("CONCAT(sc_employee.contractable_id,'-', sc_employee.contractable_type,'-',sc_employee.employee_id) as key_group"),
            ])
            ->leftJoin('settlement_contracts as sc', 'sc_employee.settlement_contract_id', '=', 'sc.id')
            ->leftJoin('settlement_contract_departments as sc_department', 'settlement_contract_department_id', '=', 'sc_department.id')
            ->leftJoin('firm_settlement_contract_detail as sc_detail', 'sc_department.firm_settlement_contract_detail_id', '=', 'sc_detail.id')
            ->where('sc_detail.type', '=', 2)
            ->get()->groupBy('key_group');

        $firm_support_accounting = FirmSupportAccounting::query()->select('contractable_id', 'commission_sale')->get();

        $cost_employees = $params['cost_employees'];

        foreach ($departments as $department) {
            $item = [
                'department_id' => $department['id'],
                'department_code' => $department['code'],
                'department_name' => $department['name'],
                'company_id' => $department['company_id'],
                'employees' => []
            ];

            foreach ($department['employees'] as $member) {

                $contracts = [];

                foreach ($cost_employees->flatten() as $cost_employee) {
                    if($cost_employee->employee_id == $member->employee_id && $cost_employee->commission_month != 0) {
                        $contracts[] = [
                            'contractable_id' => $cost_employee->contractable_id,
                            'contractable_type' => $cost_employee->contractable_type,
                            'contractable_code' => $cost_employee->contractable_code,
                            'customer' => $cost_employee->customer_code . ' - ' .$cost_employee->customer_name,
                            'commission_month' => $cost_employee->commission_month,
                            'doanh_so_tieu_chuan' => self::getDoanhSoTieuChuan($cost_employee, $member->employee_id, $cost_employees, $spa_employees, $settlementContractEmployees, $department, $firm_support_accounting)
                        ];
                    }
                }

                $item['employees'][] = [
                    'employee_id' => $member->employee_id,
                    'employee_code' => $member->employee_code,
                    'employee_name' => $member->employee_name,
                    'total_commission_month' => array_sum(array_column($contracts, 'commission_month')),
                    'total_doanh_so_tieu_chuan' => array_sum(array_column($contracts, 'doanh_so_tieu_chuan')),
                    'contracts' => $contracts,
                ];

                $item['total_commission_month'] = array_sum(array_column( $item['employees'], 'total_commission_month'));
                $item['total_doanh_so_tieu_chuan'] = array_sum(array_column( $item['employees'], 'total_doanh_so_tieu_chuan'));
            }

//            foreach ($department->members as $member) {
//                $employee_system = $member->employee_system;
//                $contracts = [];
//
//                foreach ($cost_employees->flatten() as $cost_employee) {
//                    if($cost_employee->employee_id == $employee_system->id && $cost_employee->commission_month != 0) {
//                        $contracts[] = [
//                            'contractable_id' => $cost_employee->contractable_id,
//                            'contractable_type' => $cost_employee->contractable_type,
//                            'contractable_code' => $cost_employee->contractable_code,
//                            'customer' => $cost_employee->customer_code . ' - ' .$cost_employee->customer_name,
//                            'commission_month' => $cost_employee->commission_month,
//                            'doanh_so_tieu_chuan' => self::getDoanhSoTieuChuan($cost_employee, $employee_system->id, $cost_employees, $spa_employees, $settlementContractEmployees, $department, $firm_support_accounting)
//                        ];
//                    }
//                }
//
//                $item['employees'][] = [
//                    'employee_id' => $employee_system->id,
//                    'employee_code' => $member->code,
//                    'employee_name' => $member->fullname,
//                    'total_commission_month' => array_sum(array_column($contracts, 'commission_month')),
//                    'total_doanh_so_tieu_chuan' => array_sum(array_column($contracts, 'doanh_so_tieu_chuan')),
//                    'contracts' => $contracts,
//                ];
//
//                $item['total_commission_month'] = array_sum(array_column( $item['employees'], 'total_commission_month'));
//                $item['total_doanh_so_tieu_chuan'] = array_sum(array_column( $item['employees'], 'total_doanh_so_tieu_chuan'));
//            }

            $data->push(collect($item));

        }




    }

    public function getDetailByEmployee($request) {
        $works = Work::getByCode();
        $query = AccountDetail::query()->with(['contractable', 'invoiceable'])
            ->select([
                'contractable_id',
                'contractable_type',
                'invoiceable_id',
                'invoiceable_type',
                'employee_id',
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_month"),
            ])
            ->where('account_id', 117)
            ->where('employee_id', $request->employee_id)
            ->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
            ->whereNotNull('contractable_id')
            ->whereNotNull('employee_id');

        $query->groupBy('account_details.contractable_id', 'account_details.contractable_type', 'account_details.invoiceable_id', 'account_details.invoiceable_type');

        if($request->contract_code) {
            $query->where('contractable_code', $request->contract_code);
        }

        if($request->invoiceable_code) {
            $query->where('invoiceable_code', $request->invoiceable_code);
        }

        $query = self::filterDate($request, $query);

        $data = $query->get()->groupBy('contractable_id');

        $data = $data->map(function ($item) {
            return [
                'contractable_id' => $item[0]->contractable_id,
                'contractable_type' => $item[0]->contractable_type,
                'contractable_code' => $item[0]->contractable->code,
                'invoices' => $item
            ];
        })->map(function ($item) {
            foreach ($item['invoices'] as $invoice) {
                unset($invoice['contractable_id']);
                unset($invoice['contractable_type']);
                $products = [];
                if($invoice['invoiceable_type'] == ProductExport::class) {
                    $productExportDetail = ProductExportDetail::query()->with(['product'])
                        ->where('parent_id', $invoice['invoiceable_id'])->get();
                    foreach ($productExportDetail as $detail) {
                        $products[] = [
                            'product_id' => $detail->product_id,
                            'product_name' => $detail->product->name,
                            'product_code' => $detail->product->code,
                            'qty' => $detail->qty,
                            'price' => $detail->price,
                        ];
                    }
                } elseif ($invoice['invoiceable_type'] == ProductImport::class) {
                    $productImportDetail = ProductImportDetail::query()->with(['product'])
                        ->where('parent_id', $invoice['invoiceable_id'])->get();
                    foreach ($productImportDetail as $detail) {
                        $products[] = [
                            'product_id' => $detail->product_id,
                            'product_name' => $detail->product->name,
                            'product_code' => $detail->product->code,
                            'qty' => $detail->qty,
                            'price' => $detail->supplier_price
                        ];
                    }
                }
                $invoice['invoiceable_code'] = $invoice->invoiceable->code;
                $invoice['products'] = $products;
            }

            return $item;
        });

        return $data;
    }

    public static function getDoanhSoTieuChuan($cost_employee, $employee_id,
                                               $cost_employees, $spa_employees,
                                               $settlementContractEmployees, $department, $firm_support_accounting)
    {
        // hđ bán hàng
        if($cost_employee->contractable_type == FirmContract::class) {

            // nếu hợp đồng đã quyết toán
            if($cost_employee->contract_status == FirmContract::DA_QUYET_TOAN) {

                $key_contract = $cost_employee->contractable_id.'-'.$cost_employee->contractable_type;
                $key_employee = $key_contract.'-'.$employee_id;

                // tính ds thực thu
                $settlementContractEmployee = $settlementContractEmployees[$key_employee] ?? null;

                // doanh số tiêu chuẩn trên quyết toán hợp đồng
                $commission_sale = $settlementContractEmployee[0]->commission_sale ?? 0;

                // doanh số tiêu chuẩn ns tháng
//                return $commission_sale * $ti_le_huong_nv / 100;
                return $commission_sale;

            } else {
                $cost_employees = $cost_employees->flatten()->toArray();
                $contracts = array_filter($cost_employees, function ($p) use ($cost_employee) {
                    return $p['contractable_id'] == $cost_employee->contractable_id;
                });

                // tính tổng thưởng năng suất tháng của các nhân viên trên 1 hợp đồng
                $tong_thuong_nang_suat_thang = array_sum(array_column($contracts,'commission_month'));

                // tiền thưởng năng suất của 1 nhân viên
                $tien_thuong_nang_suat_thang = array_values(array_filter($cost_employees, function ($p) use ($cost_employee, $employee_id) {
                    return $p['contractable_id'] == $cost_employee->contractable_id && $p['employee_id'] == $employee_id;
                }))[0]['commission_month'];

                $commission_sale_ = $cost_employee->commission_sale;


                if($department['department_lead_id'] == $employee_id) {
                    $ti_le_huong_nv = 100;
                } else {
                    $spa_employee = $spa_employees->filter(function ($item) use ($employee_id, $cost_employee) {
                        return $item->employee_id == $employee_id &&
                            $item->contractable_id == $cost_employee->contractable_id
                            && $item->contractable_type == $cost_employee->contractable_type;
                    })->first();
                    // tỉ lệ hưởng của nhân viên
                    $ti_le_huong_nv = $spa_employee->commission_sale_percent;
                }

                $commission_sale = 0;
                if($tong_thuong_nang_suat_thang != 0) {
                    $commission_sale = $tien_thuong_nang_suat_thang / $tong_thuong_nang_suat_thang * ($commission_sale_ / $ti_le_huong_nv);
                }

                return $commission_sale;
            }
        }

        // hđ dịch vụ
        else {
            // nếu hđ đã có quyết toán

            // nếu chưa có quyết toán
            $cost_employees = $cost_employees->flatten()->toArray();
            $contracts = array_filter($cost_employees, function ($p) use ($cost_employee) {
                return $p['contractable_id'] == $cost_employee->contractable_id;
            });

            // tính tổng thưởng năng suất tháng của các nhân viên trên 1 hợp đồng
            $tong_thuong_nang_suat_thang = array_sum(array_column($contracts,'commission_month'));

            // tiền thưởng năng suất của 1 nhân viên
            $tien_thuong_nang_suat_thang = array_values(array_filter($cost_employees, function ($p) use ($cost_employee, $employee_id) {
                return $p['contractable_id'] == $cost_employee->contractable_id && $p['employee_id'] == $employee_id;
            }))[0]['commission_month'];

            $commission_sale_ = $cost_employee->commission_sale;

            if($department['department_lead_id'] == $employee_id) {
                $ti_le_huong_nv = 100;
            } else {
                $spa_employee = $spa_employees->filter(function ($item) use ($employee_id, $cost_employee) {
                    return $item->employee_id == $employee_id &&
                        $item->contractable_id == $cost_employee->contractable_id
                        && $item->contractable_type == $cost_employee->contractable_type;
                })->first();
                // tỉ lệ hưởng của nhân viên
                $ti_le_huong_nv = $spa_employee->commission_sale_percent;
            }

            $commission_sale = 0;
            if($tong_thuong_nang_suat_thang != 0) {
                $commission_sale = $tien_thuong_nang_suat_thang / $tong_thuong_nang_suat_thang * ($commission_sale_ / $ti_le_huong_nv);
            }

            return $commission_sale;
        }
    }

    public static function printListData($data, $request)
    {
        $rows = '';
        foreach ($data['data'] as $index => $department) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left" colspan="2"><b>'. str_replace('&', ' &amp; ', $department['department_code']).' - '. str_replace('&', ' &amp; ', $department['department_name']) .'</b></td>';
            // $rows .= '<td style="border: 1px solid black; text-align: left"></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($department['total_doanh_so_tieu_chuan'] != 0 ? formatCurrency($department['total_doanh_so_tieu_chuan']) : '-') .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($department['total_commission_month'] != 0 ? formatCurrency($department['total_commission_month']) : '-') .'</b></td>';
            $rows .= '</tr>';
            foreach ($department['employees'] as $employeeIndex => $employee) {
                $rows .= '<tr>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; color: #1abc9c; text-align: left;">'. ($index + 1).'.'. ($employeeIndex + 1) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; color: #1abc9c; text-align: left;">'. str_replace('&', ' &amp; ', $employee['employee_code'] ).' - '.str_replace('&', ' &amp; ', $employee['employee_name'] ).'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; color: #1abc9c; text-align: left;"></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; color: #1abc9c; text-align: right"><b>'. ($employee['total_doanh_so_tieu_chuan'] != 0 ? formatCurrency($employee['total_doanh_so_tieu_chuan']) : '-') .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; color: #1abc9c; text-align: right"><b>'. ($employee['total_commission_month'] != 0 ? formatCurrency($employee['total_commission_month']) : '-') .'</b></td>';
                $rows .= '</tr>';
                if (isset($request->expand) && $request->expand) {
                    foreach ($employee['contracts'] as $contractIndex => $contract) {
                        $rows .= '<tr>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($employeeIndex + 1).'.'. ($contractIndex + 1) .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $contract['contractable_code'] ) .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $contract['customer'] ) .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($contract['doanh_so_tieu_chuan'] != 0 ? formatCurrency($contract['doanh_so_tieu_chuan']) : '-') .'</b></td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($contract['commission_month'] != 0 ? formatCurrency($contract['commission_month']) : '-') .'</b></td>';
                        $rows .= '</tr>';
                    }
                }
            }
        }

        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 250px"><b>Nhân viên</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 450px"><b>Khách hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 180px"><b>DS tiêu chuẩn tính thưởng NS tháng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 180px"><b>Thưởng năng suất tháng</b></td>
                </tr>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center" colspan="3"><b>Tổng cộng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['doanh_so_tieu_chuan']) .'</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['commission_month']) .'</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
