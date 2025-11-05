<?php
namespace App\Services\Reports;

use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\ClosingEntry;
use App\Model\Accounting\Work;
use App\Model\Common\Department;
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
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CommissionQuarterReportService_ {
    public function getDataDepartment($request, $permissions, $cost_employees)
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
            $query->where('id', $info->department_id);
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

    public function getCostEmployees($request)
    {
        $works = Work::getByCode();
        $query = AccountDetail::query()->with(['contractable.customer', 'contractable.settlement_contract.firm_detail',
            'contractable.support_accounting' => function($q) {
                $q->with(['department_main.employees']);
            }
        ])
            ->select([
                'contractable_id',
                'contractable_type',
                'employee_id',
                DB::raw("(SUM(CASE WHEN work_id = ".$works['TTHHD']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TTHHD']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_month"),
            ])
            ->where('account_id', 117)
            ->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
            ->whereNotNull('contractable_id')
            ->whereNotNull('employee_id');

        $query->groupBy('account_details.contractable_id', 'account_details.contractable_type', 'account_details.employee_id');

        $query = self::filterDate($request, $query);

        if($request->contract_code) {
            $query->where('contractable_code', $request->contract_code);
        }

        if($request->customer_id) {
            $query->whereHasMorph('contractable',  [FirmContract::class, WrServiceContract::class], function ($q) use ($request) {
                $q->where('customer_id', $request->customer_id);
            });
        }

        return $query->get()->groupBy('contractable_id');
    }

    public static function filterDate($request, Builder $query)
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
        $spa_firm_employees = DB::table('firm_support_accounting_employees')
            ->select('id', 'contractable_id', 'contractable_type', 'firm_support_accounting_department_id', 'employee_id', 'commission_sale_percent',
                DB::raw("CONCAT(contractable_id,'-',contractable_type,'-',employee_id) as key_group")
            )
            ->groupBy('contractable_id', 'contractable_type', 'employee_id')->get()->keyBy('key_group');

        $spa_wr_employees = DB::table('wr_support_accounting_employees')
            ->select('id', 'contractable_id', 'contractable_type', 'wr_support_accounting_department_id', 'employee_id', 'commission_sale_percent',
                DB::raw("CONCAT(contractable_id,'-',contractable_type,'-',employee_id) as key_group")
            )
            ->groupBy('contractable_id', 'contractable_type', 'employee_id')->get()->keyBy('key_group');

        $spa_employees = $spa_firm_employees->toBase()->merge($spa_wr_employees);

        $settlementContractEmployees = DB::table('settlement_contract_employees as sc_employee')
            ->select(['sc_employee.id', 'sc_employee.employee_id', 'sc_employee.commission_sale', 'sc_employee.contractable_id', 'sc_employee.contractable_type', 'sc_department.after_commission_percent', 'sc_department.after_commission_percent',
                DB::raw("CONCAT(sc_employee.contractable_id,'-', sc_employee.contractable_type,'-',sc_employee.employee_id) as key_group"),
            ])

            ->leftJoin('settlement_contracts as sc', 'settlement_contract_id', '=', 'sc.id')
            ->leftJoin('settlement_contract_departments as sc_department', 'settlement_contract_department_id', '=', 'sc_department.id')
            ->leftJoin('firm_settlement_contract_detail as sc_detail', 'sc_department.firm_settlement_contract_detail_id', '=', 'sc_detail.id')
            ->where('sc_detail.type', '=', 2)
            ->get()->groupBy('key_group');


        $cost_employees = $params['cost_employees'];

        foreach ($departments as $department) {
            $item = [
                'department_id' => $department->id,
                'department_code' => $department->code,
                'department_name' => $department->name,
                'company_id' => $department->company_id,
                'employees' => []
            ];
            foreach ($department->members as $member) {
                $employee_system = $member->employee_system;
                $contracts = [];

                foreach ($cost_employees->flatten() as $cost_employee) {
                    if($cost_employee->employee_id == $employee_system->id) {
                        list($commission_sale, $thuong_nang_suat_quy_theo_du_toan,
                            $thuong_nang_suat_quy_theo_thuc_te, $thuong_nang_suat_bi_tru_qua_han) = self::getDoanhSoTieuChuan(
                            $cost_employee->contractable, $employee_system->id,
                            $cost_employees, $spa_employees, $settlementContractEmployees,
                            $department);

                        $contracts[] = [
                            'contractable_id' => $cost_employee->contractable_id,
                            'contractable_type' => $cost_employee->contractable_type,
                            'contractable_code' => $cost_employee->contractable->code,
                            'customer' => $cost_employee->contractable->customer->code . ' - ' .$cost_employee->contractable->customer->fullname,
                            'commission_month' => $cost_employee->commission_month,
                            'doanh_so_tieu_chuan' => $commission_sale,
                            'tong_thuong_hop_dong' => $cost_employee->commission_month + $thuong_nang_suat_quy_theo_thuc_te,
                            'thuong_nang_suat_quy_theo_du_toan' => $thuong_nang_suat_quy_theo_du_toan,
                            'thuong_nang_suat_quy_theo_thuc_te' => $thuong_nang_suat_quy_theo_thuc_te,
                            'thuong_nang_suat_bi_tru_qua_han' => $thuong_nang_suat_bi_tru_qua_han,
                        ];
                    }
                }

                $item['employees'][] = [
                    'employee_id' => $employee_system->id,
                    'employee_code' => $member->code,
                    'employee_name' => $member->fullname,
                    'total_commission_month' => array_sum(array_column($contracts, 'commission_month')),
                    'total_doanh_so_tieu_chuan' => array_sum(array_column($contracts, 'doanh_so_tieu_chuan')),
                    'total_thuong_nang_suat_quy_theo_du_toan' => array_sum(array_column($contracts, 'thuong_nang_suat_quy_theo_du_toan')),
                    'total_thuong_nang_suat_quy_theo_thuc_te' => array_sum(array_column($contracts, 'thuong_nang_suat_quy_theo_thuc_te')),
                    'total_thuong_nang_suat_bi_tru_qua_han' => array_sum(array_column($contracts, 'thuong_nang_suat_bi_tru_qua_han')),
                    'total_tong_thuong_hop_dong' => array_sum(array_column($contracts, 'tong_thuong_hop_dong')),
                    'contracts' => $contracts,
                ];

                $item['total_commission_month'] = array_sum(array_column( $item['employees'], 'total_commission_month'));
                $item['total_doanh_so_tieu_chuan'] = array_sum(array_column( $item['employees'], 'total_doanh_so_tieu_chuan'));
                $item['total_thuong_nang_suat_quy_theo_du_toan'] = array_sum(array_column( $item['employees'], 'total_thuong_nang_suat_quy_theo_du_toan'));
                $item['total_thuong_nang_suat_quy_theo_thuc_te'] = array_sum(array_column( $item['employees'], 'total_thuong_nang_suat_quy_theo_thuc_te'));
                $item['total_thuong_nang_suat_bi_tru_qua_han'] = array_sum(array_column( $item['employees'], 'total_thuong_nang_suat_bi_tru_qua_han'));
                $item['total_tong_thuong_hop_dong'] = array_sum(array_column( $item['employees'], 'total_tong_thuong_hop_dong'));
            }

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

    public static function getDoanhSoTieuChuan($contractable, $employee_id,
                                               $cost_employees, $spa_employees,
                                               $settlementContractEmployees, $department)
    {
        // hđ bán hàng
        if(get_class($contractable) == FirmContract::class) {
            // nếu hợp đồng đã quyết toán
            if($contractable->status == FirmContract::DA_QUYET_TOAN) {
                // nếu nv là trưởng phòng
                if($department->department_lead_id == $employee_id) {
                    $ti_le_huong_nv = 100;
                } else {
                    $spa_employee = $spa_employees->filter(function ($item) use ($employee_id, $contractable) {
                        return $item->employee_id == $employee_id && $item->contractable_id == $contractable->id && $item->contractable_type == get_class($contractable);
                    })->first();
                    // tỉ lệ hưởng của nhân viên
                    $ti_le_huong_nv = $spa_employee->commission_sale_percent;
                }

                $key_contract = $contractable->id.'-'.get_class($contractable);
                $key_employee = $key_contract.'-'.$employee_id;


                // tính ds thực thu
                $settlementContractEmployee = $settlementContractEmployees[$key_employee] ?? null;

                // doanh số tiêu chuẩn trên quyết toán hợp đồng
                $commission_sale = $settlementContractEmployee[0]->commission_sale ?? 0;

                // doanh số tiêu chuẩn ns tháng
//                return $commission_sale * $ti_le_huong_nv / 100;

                // % thưởng năng suất theo quý loại dự toán

                $firm_support_accounting = $contractable->support_accounting;
                $department_main = $firm_support_accounting->department_main;

                // % thưởng năng suất quý theo dự toán
                $after_commission_percent = $department_main->after_commission_percent;

//                // % thưởng năng suất quý theo quyết toán
//                $after_commission_percent = $department_main->settlement_after_commission_percent;

                // nếu nv là trưởng phòng
                if($department->department_lead_id == $employee_id) {
                    $after_settlement_employee_percent = $department_main->after_settlement_department_lead_percent;
                    // thưởng năng suất quý theo dự toán
                    $thuong_nang_suat_quy_theo_du_toan = $department_main->after_settlement_department_lead_amount;

                    $thuong_nang_suat_quy_theo_thuc_te = $department_main->after_settlement_department_lead_amount;

                } else {
                    $after_settlement_employee_percent = $department_main->after_settlement_employee_percent;
                    // thưởng năng suất quý theo dự toán
                    $thuong_nang_suat_quy_theo_du_toan = $commission_sale * ($after_commission_percent/100) * ($after_settlement_employee_percent/100);

                    // % thưởng năng suất theo quý loại quyết toán của nhân viên
                    $after_commission_percent_ = $settlementContractEmployees[$key_employee][0]->after_commission_percent ?? 0;

                    // thưởng năng suất quý theo thực tế
                    $thuong_nang_suat_quy_theo_thuc_te = $commission_sale * ($after_commission_percent_/100) * ($after_settlement_employee_percent/100);
                }


                // thưởng năng suất quý bị trừ quá hạn

                //


                $thuong_nang_suat_bi_tru_qua_han = $thuong_nang_suat_quy_theo_du_toan - $thuong_nang_suat_quy_theo_thuc_te;

                return [$commission_sale, $thuong_nang_suat_quy_theo_du_toan, $thuong_nang_suat_quy_theo_thuc_te, $thuong_nang_suat_bi_tru_qua_han];

            } else {
                $cost_employees = $cost_employees->flatten()->toArray();
                $contracts = array_filter($cost_employees, function ($p) use ($contractable) {
                    return $p['contractable_id'] == $contractable->id;
                });

                // tính tổng thưởng năng suất tháng của các nhân viên trên 1 hợp đồng
                $tong_thuong_nang_suat_thang = array_sum(array_column($contracts,'commission_month'));

                // tiền thưởng năng suất của 1 nhân viên
                $tien_thuong_nang_suat_thang = array_values(array_filter($cost_employees, function ($p) use ($contractable, $employee_id) {
                    return $p['contractable_id'] == $contractable->id && $p['employee_id'] == $employee_id;
                }))[0]['commission_month'];

                $support_accounting = $contractable->support_accounting;

                $commission_sale_ = $support_accounting->commission_sale;

                $employees_support_accounting = $support_accounting['department_main']['employees']->toArray();
                $emp_key = array_search($employee_id, array_column($employees_support_accounting, 'employee_id'));
                $employee_support_accounting = $employees_support_accounting[$emp_key];
                // tỉ lệ hưởng của nhân viên
                $ti_le_huong_nv = $employee_support_accounting['commission_sale_percent'];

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
            $contracts = array_filter($cost_employees, function ($p) use ($contractable) {
                return $p['contractable_id'] == $contractable->id;
            });

            // tính tổng thưởng năng suất tháng của các nhân viên trên 1 hợp đồng
            $tong_thuong_nang_suat_thang = array_sum(array_column($contracts,'commission_month'));

            // tiền thưởng năng suất của 1 nhân viên
            $tien_thuong_nang_suat_thang = array_values(array_filter($cost_employees, function ($p) use ($contractable, $employee_id) {
                return $p['contractable_id'] == $contractable->id && $p['employee_id'] == $employee_id;
            }))[0]['commission_month'];

            $support_accounting = (new WarrantyRepairSupportAccountingService())->getAccountingInfo($contractable);


            // lấy ds tiêu chuẩn trên hợp đồng
            $contingency_expense = $support_accounting['contingency_expense_percent'] / 100 * ($support_accounting['before_vat']['repair'] + $support_accounting['before_vat']['product']);
            if($support_accounting['created_at'] <= '2023-07-01') {
                $condition_value = $support_accounting['remaining_quota'] - $contingency_expense;
                if($support_accounting['remaining_quota'] >= 0 && $condition_value >=0) {
                    $commission_sale_ = $support_accounting['net_price']['repair']['total'] + $support_accounting['net_price']['product'];
                } else {
                    $commission_sale_ = $support_accounting['net_price']['repair']['total']
                        + $support_accounting['net_price']['product'] + $support_accounting['remaining_quota'] - $contingency_expense;

                }
            } else {
                $commission_sale_ = $support_accounting['base_commission_sale'] - $contingency_expense + ($support_accounting['remaining_quota'] < 0 ? $support_accounting['remaining_quota'] : 0);
            }


            $employees_support_accounting = $support_accounting['department_main']['employees'];
            $emp_key = array_search($employee_id, array_column($employees_support_accounting, 'employee_id'));
            $employee_support_accounting = $employees_support_accounting[$emp_key];
            // tỉ lệ hưởng của nhân viên
            $ti_le_huong_nv = $employee_support_accounting['commission_sale_percent'];

            $commission_sale = 0;
            if($tong_thuong_nang_suat_thang != 0) {
                $commission_sale = $tien_thuong_nang_suat_thang / $tong_thuong_nang_suat_thang * ($commission_sale_ / $ti_le_huong_nv);
            }

            return $commission_sale;
        }
    }



}
