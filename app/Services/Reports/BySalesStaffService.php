<?php
namespace App\Services\Reports;

use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\Accounting\Work;
use App\Model\Customers\WrAccountingService;
use App\Model\Customers\WrServiceContract;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ServiceAccounting;
use App\Model\Sale\SettlementContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BySalesStaffService {

    protected $permissions = [];

    public function __construct($permissions)
    {
        $this->permissions = $permissions;
    }

    public function getData ($request) {
        $department = [];
        $employee = [];
        // Lấy tài khoản 131
        $string_311 = AccountDetail::getAccountChild(131);
        $string_311_ary = explode(',', $string_311);
        // Get firm ids
        $firm_query = AccountDetail::query()->from('account_details as ac')
            ->whereIn('ac.account_id', $string_311_ary)
            ->where('ac.contractable_type', FirmContract::class)
            ->leftJoin('firm_contracts as firm', 'firm.id', '=', 'ac.contractable_id');
            // ->whereNotIn('firm.type', [3,6,10])
            // ->whereDate('firm.created_at', '>', '2023-07-01')
            // ->groupBy('ac.contractable_id');
        if ($request->date_from) {
            $firm_query->where('ac.invoiceable_date_accounting', '>=', $request->date_from  . ' 00:00:00');
        }
        if ($request->date_to) {
            $firm_query->where('ac.invoiceable_date_accounting', '<=', $request->date_to  . ' 23:59:59');
        }

        // if ($request->department_id) {
        //     $firm_query->where('firm.department_id', $request->department_id);
        // }

        // if ($request->employee_id) {
        //     $firm_query->where('ac.employee_id', $request->employee_id);
        // }
        $firm_ids = $firm_query->orderBy('ac.contractable_id')->pluck('ac.contractable_id')->toArray();
        // Get wr ids
        $wr_query = AccountDetail::query()->from('account_details as ac')
            ->whereIn('ac.account_id', $string_311_ary)
            ->where('ac.contractable_type', WrServiceContract::class)
            ->leftJoin('wr_service_contracts as wr', 'wr.id', '=', 'ac.contractable_id');
            // ->where('wr.type', '!=', 4)
            // ->whereDate('wr.created_at', '>', '2023-07-01')
            //->groupBy('ac.contractable_id');
        if ($request->date_from) {
            $wr_query->where('ac.invoiceable_date_accounting', '>=', $request->date_from  . ' 00:00:00');
        }
        if ($request->date_to) {
            $wr_query->where('ac.invoiceable_date_accounting', '<=', $request->date_to  . ' 23:59:59');
        }
        $wr_ids = $wr_query->pluck('ac.contractable_id')->toArray();
        // Truy vấn các đối tượng trước ngày bắt đầu
        $firm_query1 = AccountDetail::query()
            ->from('account_details as ac')
            ->whereIn('ac.account_id', $string_311_ary)
            ->where('ac.contractable_type', FirmContract::class);
            // ->whereNotIn('firm.type', [3,6,10])
            // ->whereDate('firm.created_at', '>', '2023-07-01')
            //->groupBy('ac.contractable_id');

        if ($request->date_from) {
            $firm_query1->where('ac.invoiceable_date_accounting', '<', $request->date_from  . ' 00:00:00');
        }

        $firm_ids1 = $firm_query1->whereIn('ac.contractable_id', $firm_ids)->orderBy('ac.contractable_id')->pluck('ac.contractable_id')->toArray();;

        $wr_query1 = AccountDetail::query()->from('account_details as ac')
            ->whereIn('ac.account_id', $string_311_ary)
            ->where('ac.contractable_type', WrServiceContract::class)
            ->leftJoin('wr_service_contracts as wr', 'wr.id', '=', 'ac.contractable_id');
            // ->where('wr.type', '!=', 4)
            // ->whereDate('wr.created_at', '>', '2023-07-01')
            //->groupBy('ac.contractable_id');
        if ($request->date_from) {
            $wr_query1->where('ac.invoiceable_date_accounting', '<', $request->date_from  . ' 00:00:00');
        }

        $wr_ids1 = $wr_query1->whereIn('ac.contractable_id', $wr_ids)->pluck('ac.contractable_id')->toArray();

        // Get Tổng giá trị trước thuế
        $this->getContractDataDepartment($department, $request, $firm_ids, $wr_ids, $firm_ids1, $wr_ids1);
        $this->getActualRevenueDepartment($department, $request);
        $this->getSupportAccountingDepartment($department, $request, $firm_ids, $wr_ids, $firm_ids1, $wr_ids1);
        $this->getSettlementContractDepartment($department, $request);
        // Get nhân viên
        $this->getContractDataEmployee($employee, $request, $firm_ids, $wr_ids, $firm_ids1, $wr_ids1);
        $this->getActualRevenueEmployee($employee, $request);
        $this->getSupportAccountingEmployee($employee, $request, $firm_ids, $wr_ids, $firm_ids1, $wr_ids1);
        $this->getSettlementContractEmployee($employee, $request);

        foreach ($department as &$de) {
            // Tìm các nhân viên thuộc department_id của từng phần tử trong mảng department
            $el_employee = array_filter($employee, function ($emp) use ($de) {
                return $emp['department_id'] == $de['department_id'];
            });
        
            // Đảm bảo mảng $el_employee được "chỉ số lại" (giống như values() của Collection)
            $de['employee'] = array_values($el_employee);
        }
        return $department;
    }

    public function getDataEmployee ($request) {
        $employee = [];
        // Lấy tài khoản 131
        $string_311 = AccountDetail::getAccountChild(131);
        $string_311_ary = explode(',', $string_311);
        // Get firm ids
        $firm_query = AccountDetail::query()->from('account_details as ac')
            ->whereIn('ac.account_id', $string_311_ary)
            ->where('ac.contractable_type', FirmContract::class);
            // ->leftJoin('firm_contracts as firm', 'firm.id', '=', 'ac.contractable_id')
            // ->whereNotIn('firm.type', [3,6,10])
            // ->whereDate('firm.created_at', '>', '2023-07-01')
            // ->groupBy('ac.contractable_id');
        if ($request->date_from) {
            $firm_query->where('ac.invoiceable_date_accounting', '>=', $request->date_from  . ' 00:00:00');
        }
        if ($request->date_to) {
            $firm_query->where('ac.invoiceable_date_accounting', '<=', $request->date_to  . ' 23:59:59');
        }
        $firm_ids = $firm_query->orderBy('ac.contractable_id')->pluck('ac.contractable_id')->toArray();
        // Get wr ids
        $wr_query = AccountDetail::query()->from('account_details as ac')
            ->whereIn('ac.account_id', $string_311_ary)
            ->where('ac.contractable_type', WrServiceContract::class);
            // ->leftJoin('wr_service_contracts as wr', 'wr.id', '=', 'ac.contractable_id')
            // ->where('wr.type', '!=', 4)
            // ->whereDate('wr.created_at', '>', '2023-07-01')
            //->groupBy('ac.contractable_id');
        if ($request->date_from) {
            $wr_query->where('ac.invoiceable_date_accounting', '>=', $request->date_from  . ' 00:00:00');
        }
        if ($request->date_to) {
            $wr_query->where('ac.invoiceable_date_accounting', '<=', $request->date_to  . ' 23:59:59');
        }
        $wr_ids = $wr_query->pluck('ac.contractable_id')->toArray();

        // Lần đàu tiên trong khoảng thời gian tìm kiếm
        $firm_query1 = AccountDetail::query()->from('account_details as ac')
            ->whereIn('ac.account_id', $string_311_ary)
            ->where('ac.contractable_type', FirmContract::class);
            // ->whereNotIn('firm.type', [3,6,10])
            // ->whereDate('firm.created_at', '>', '2023-07-01')
            // ->groupBy('ac.contractable_id');
        if ($request->date_from) {
            $firm_query1->where('ac.invoiceable_date_accounting', '<', $request->date_from  . ' 00:00:00');
        }
        $firm_ids1 = $firm_query1->whereIn('ac.contractable_id', $firm_ids)->orderBy('ac.contractable_id')->pluck('ac.contractable_id')->toArray();

        $wr_query1 = AccountDetail::query()->from('account_details as ac')
            ->whereIn('ac.account_id', $string_311_ary)
            ->where('ac.contractable_type', WrServiceContract::class);
            //->leftJoin('wr_service_contracts as wr', 'wr.id', '=', 'ac.contractable_id')
            // ->where('wr.type', '!=', 4)
            // ->whereDate('wr.created_at', '>', '2023-07-01')
            //->groupBy('ac.contractable_id');
        if ($request->date_from) {
            $wr_query1->where('ac.invoiceable_date_accounting', '<', $request->date_from  . ' 00:00:00');
        }

        $wr_ids1 = $wr_query1->whereIn('ac.contractable_id', $wr_ids)->pluck('ac.contractable_id')->toArray();

        // Get nhân viên
        $this->getContractDataEmployee($employee, $request, $firm_ids, $wr_ids, $firm_ids1, $wr_ids1);
        $this->getActualRevenueEmployee($employee, $request);
        $this->getSupportAccountingEmployee($employee, $request, $firm_ids, $wr_ids, $firm_ids1, $wr_ids1);
        $this->getSettlementContractEmployee($employee, $request, $firm_ids, $wr_ids);
        return $employee;
    }

    public function getContractDataDepartment(&$department, $request, $firm_ids, $wr_ids, $firm_ids1, $wr_ids1) {
        $m_firm_ids = array_diff($firm_ids, $firm_ids1);
        $firm_contract = FirmContract::fromSub(function($query) use ($request, $m_firm_ids) {
            $query->select([
                'firm.department_id',
                'departments.name',
                DB::raw('SUM(firm.total_before_vat) as total_product_before_vat'),
                DB::raw('JSON_ARRAYAGG(firm.id) as ids'),
                DB::raw('"firm" as contract_type'),
            ])
                ->from('firm_contracts as firm')
                ->join('departments', 'departments.id', '=', 'firm.department_id')
                ->whereIn('firm.id', $m_firm_ids);
                $query = $this->filter($request, $query, 'firm');
                $query = $query->groupBy([
                    'firm.department_id'
                ]);
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();

        foreach ($firm_contract as $item) {
            $ids = json_decode($item['ids'], true);
            unset($item['ids']); // Loại bỏ 'ids' khỏi $item

            // Xử lý 'firm_ids'
            $item['firm_ids'] = array_values(
                array_filter(
                    array_unique($ids),
                    function ($id) {
                        return $id !== null;
                    }
                )
            ) ?? [];

            // Gán 'wr_ids' rỗng
            $item['wr_ids'] = [];

            // Đẩy vào mảng $department
            $department[] = $item;
        }

        $m_wr_ids = array_diff($wr_ids, $wr_ids1);
        $wr_contract = WrServiceContract::fromSub(function($query) use ($request, $m_wr_ids) {
            $query->select([
                'firm.department_id',
                'departments.name',
                DB::raw('SUM(firm.total_before_vat) as total_product_before_vat'),
                DB::raw('JSON_ARRAYAGG(firm.id) as ids'),
                DB::raw('"wr" as contract_type'),
            ])
                ->from('wr_service_contracts as firm')
                ->join('departments', 'departments.id', '=', 'firm.department_id')
                ->whereIn('firm.id', $m_wr_ids);
                $query = $this->filter($request, $query, 'firm');
                $query = $query->groupBy([
                    'firm.department_id'
                ]);
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();

        foreach ($wr_contract as $item) {
            $ids = json_decode($item['ids'], true);
            unset($item['ids']);
            $item['wr_ids'] = array_values(array_filter(array_unique($ids), function($item) {
                return $item !== null;
            })) ?? [];
            // check type
            self::pushDatasDepartment($department, $item);
        }
        return;
    }

    public function getActualRevenueDepartment(&$department, $request) {
        $firm_contract = FirmContract::fromSub(function($query) use ($request) {
            $query->select([
                'ac.employee_department_id as department_id',
                'firm.id as id',
                'ac.contractable_id',
                DB::raw("SUM(CASE WHEN ac.type = 2 THEN money_value_exchange ELSE 0 END) as total_has"),
                DB::raw("SUM(CASE WHEN ac.type = 1 THEN money_value_exchange ELSE 0 END) as total_debt"),
                DB::raw("COALESCE(SUM(CASE WHEN ac.type = 2 THEN money_value_exchange ELSE 0 END), 0) - COALESCE(SUM(CASE WHEN ac.type = 1 THEN money_value_exchange ELSE 0 END), 0) as total_actual_revenue"),
            ])
                ->from('account_details as ac')
                ->join('firm_contracts as firm', 'firm.id', '=', 'ac.contractable_id')
                ->where('ac.contractable_type', FirmContract::class)
                ->whereRaw('ac.employee_id is not null')
                ->where(function ($q) {
                    $q->orWhereIn('ac.account_id', [181, 182, 183, 184, 185, 186, 187])
                        ->orWhereIn('ac.account_id', [192]);
                });
                if ($request->date_from) {
                    $query = $query->where('ac.invoiceable_date_accounting', '>=', $request->date_from . ' 00:00:00');
                }
                if ($request->date_to) {
                   $query = $query->where('ac.invoiceable_date_accounting', '<=', $request->date_to . ' 23:59:59');
                }
                $prefix = 'ac';
                if ($this->permissions['is_all_company']) {

                } else if ($this->permissions['is_company']) {
                    $query->where('firm.company_id', auth()->user()->info->company_id);
                } else if ($this->permissions['is_department']) {
                    $departmentManagement = array_unique(auth()->user()->manage_departments);
                    if ($departmentManagement) {
                        $query->whereIn('ac.employee_department_id', $departmentManagement);
                    } else {
                        $query->where('ac.employee_department_id', auth()->user()->info->department_id);
                    }
                   // $query->where('ac.employee_department_id', auth()->user()->info->department_id);
                } else if ($this->permissions['is_part']) {
                    $query->where('firm.part_id', auth()->user()->info->part_id);
                } else {
                    $query->where($prefix.'.employee_id', auth()->user()->id);
                }
        
                if ($request->company_id) {
                    $query->where('firm.company_id', $request->company_id);
                }
        
                if ($request->department_id) {
                    $query->where('ac.employee_department_id', $request->department_id);
                }
        
                if ($request->part_id) {
                    $query->where('firm.part_id', $request->part_id);
                }
                if ($request->employee_id) {
                    $query->where($prefix.'.employee_id', $request->employee_id);
                }

                $query = $query->groupBy([
                    'firm.id'
                ]);
        }, 'sub')
        ->select(['sub.department_id', 'departments.name', DB::raw('JSON_ARRAYAGG(sub.contractable_id) as ids'), DB::raw("SUM(sub.total_actual_revenue) as total_actual_revenue")])
        ->join('departments', 'departments.id', '=', 'sub.department_id')
        ->groupBy([
            'sub.department_id'
        ])
        ->get()
        ->toArray();
        foreach ($firm_contract as $item) {
            $ids = json_decode($item['ids'], true);
            unset($item['ids']);
            $item['firm_revenue_ids'] = array_values(array_filter(array_unique($ids), function($item) {
                return $item !== null;
            })) ?? [];
            self::pushDatasDepartmentVenue($department, $item);
        }

        $wr_contract = WrServiceContract::fromSub(function($query) use ($request) {
            $query->select([
                'ac.employee_department_id as department_id',
                'firm.id as id',
                'ac.contractable_id',
                DB::raw("SUM(CASE WHEN ac.type = 2 THEN money_value_exchange ELSE 0 END) as total_has"),
                DB::raw("SUM(CASE WHEN ac.type = 1 THEN money_value_exchange ELSE 0 END) as total_debt"),
                DB::raw("COALESCE(SUM(CASE WHEN ac.type = 2 THEN money_value_exchange ELSE 0 END), 0) - COALESCE(SUM(CASE WHEN ac.type = 1 THEN money_value_exchange ELSE 0 END), 0) as total_actual_revenue"),
            ])
                ->from('wr_service_contracts as firm')
                ->join('account_details as ac', 'firm.id', '=', 'ac.contractable_id')
                ->where('ac.contractable_type', WrServiceContract::class)
                ->whereRaw('ac.employee_id is not null')
                ->where(function ($q) {
                    $q->orWhereIn('ac.account_id', [181, 182, 183, 184, 185, 186, 187])
                        ->orWhereIn('ac.account_id', [192]);
                });
                $prefix = 'ac';
                if ($request->date_from) {
                    $query = $query->where('ac.invoiceable_date_accounting', '>=', $request->date_from . ' 00:00:00');
                }
                if ($request->date_to) {
                   $query = $query->where('ac.invoiceable_date_accounting', '<=', $request->date_to  . ' 23:59:59');
                }
                if ($this->permissions['is_all_company']) {

                } else if ($this->permissions['is_company']) {
                    $query->where('firm.company_id', auth()->user()->info->company_id);
                } else if ($this->permissions['is_department']) {
                    $departmentManagement = array_unique(auth()->user()->manage_departments);
                    if ($departmentManagement) {
                        $query->whereIn('ac.employee_department_id', $departmentManagement);
                    } else {
                        $query->where('ac.employee_department_id', auth()->user()->info->department_id);
                    }
                } else if ($this->permissions['is_part']) {
                    $query->where('firm.part_id', auth()->user()->info->part_id);
                } else {
                    $query->where($prefix.'.employee_id', auth()->user()->id);
                }
        
                if ($request->company_id) {
                    $query->where('firm.company_id', $request->company_id);
                }
        
                if ($request->department_id) {
                    $query->where('ac.employee_department_id', $request->department_id);
                }
        
                if ($request->part_id) {
                    $query->where('firm.part_id', $request->part_id);
                }
                if ($request->employee_id) {
                    $query->where($prefix.'.employee_id', $request->employee_id);
                }
                $query = $query->groupBy([
                    'firm.id'
                ]);
        }, 'sub')
        ->select(['sub.department_id', 'departments.name',  DB::raw('JSON_ARRAYAGG(sub.contractable_id) as ids'), DB::raw("SUM(sub.total_actual_revenue) as total_actual_revenue")])
        ->join('departments', 'departments.id', '=', 'sub.department_id')
        ->groupBy([
            'sub.department_id'
        ])
        ->get()
        ->toArray();

        foreach ($wr_contract as $item) {
            $ids = json_decode($item['ids'], true);
            unset($item['ids']);
            $item['wr_revenue_ids'] = array_values(array_filter(array_unique($ids), function($item) {
                return $item !== null;
            })) ?? [];
            // check type
            self::pushDatasDepartmentVenue($department, $item);
        }
        return;
    }

    public function getSupportAccountingDepartment(&$department, $request, $firm_ids, $wr_ids, $firm_ids1, $wr_ids1) {
        $m_firm_ids = array_diff($firm_ids, $firm_ids1);
        $firm_contract = FirmContract::fromSub(function($query) use ($request, $m_firm_ids) {
            $query->select([
                'fd.objectable_name as name',
                'fd.department_id',
                DB::raw('SUM(fe.commission_sale) as commission_sale'),
                DB::raw('JSON_ARRAYAGG(firm.id) as ids'),
                DB::raw('"firm" as contract_type'),
            ])
                ->from('firm_contracts as firm')
                ->join('firm_support_accounting_departments as fd', 'fd.contractable_id', '=', 'firm.id')
                ->join('firm_support_accounting_employees as fe', 'fe.firm_support_accounting_department_id', '=', 'fd.id')
                ->where('fd.contractable_type', FirmContract::class)
                ->whereIn('firm.id', $m_firm_ids);
                $query = $this->filterSearch($request, $query);
                $query = $query->groupBy([
                    'fd.department_id'
                ]);
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();

        foreach ($firm_contract as $item) {
            $ids = json_decode($item['ids'], true);
            unset($item['ids']);
            $item['firm_support_accounting_ids'] = array_values(array_filter(array_unique($ids), function($item) {
                return $item !== null;
            })) ?? [];
            $item['wr_support_accounting_ids'] = [];
            self::pushDatasSupportAccounting($department, $item);
        }

        $m_wr_ids = array_diff($wr_ids, $wr_ids1);
        $wr_contract = WrServiceContract::fromSub(function($query) use ($request, $m_wr_ids) {
            $query->select([
                'fd.objectable_name as name',
                'fd.department_id',
                DB::raw('SUM(fe.commission_sale) as commission_sale'),
                DB::raw('JSON_ARRAYAGG(firm.id) as ids'),
                DB::raw('"wr" as contract_type'),
            ])
                ->from('wr_service_contracts as firm')
                ->join('wr_support_accounting_departments as fd', 'fd.contractable_id', '=', 'firm.id')
                ->join('wr_support_accounting_employees as fe', 'fe.wr_support_accounting_department_id', '=', 'fd.id')
                ->where('fd.contractable_type', WrServiceContract::class)
                ->whereIn('firm.id', $m_wr_ids);
                $query = $this->filterSearch($request, $query);
                $query = $query->groupBy([
                    'fd.department_id'
                ]);
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();
        foreach ($wr_contract as $item) {
            $ids = json_decode($item['ids'], true);
            unset($item['ids']);
            $item['wr_support_accounting_ids'] = array_values(array_filter(array_unique($ids), function($item) {
                return $item !== null;
            })) ?? [];
            self::pushDatasSupportAccounting($department, $item);
        }
        return;
    }

    public function getSettlementContractDepartment(&$department, $request) {
        $firm_contract = FirmContract::fromSub(function($query) use ($request) {
            $query->select([
                'sc.id',
                'sc.department_name as name',
                'scd.department_id',
                DB::raw('sce.commission_sale as settlement_commission_sale'),
                DB::raw('"firm" as contract_type'),
            ])
                ->from('firm_contracts as firm')
                ->join('settlement_contracts as sc', function ($join) {
                    $join->on('firm.id', '=', 'sc.contractable_id')
                        ->where('sc.contractable_type', FirmContract::class)
                        ->where('sc.status', 5);
                })
                ->join('firm_settlement_contract_detail as fscd', function ($join) {
                    $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                        ->where('fscd.type', 2);
                })
                ->join('settlement_contract_departments as scd', 'scd.firm_settlement_contract_detail_id', '=', 'fscd.id')
                ->join('settlement_contract_employees as sce', 'scd.id', '=', 'sce.settlement_contract_department_id');
                //->whereIn('firm.id', $firm_ids);
                if ($request->date_from) {
                    $query = $query->where('sc.date_accounting', '>=', $request->date_from);
                }
                if ($request->date_to) {
                    $query = $query->where('sc.date_accounting', '<=', $request->date_to);
                }

                if ($this->permissions['is_all_company']) {

                } else if ($this->permissions['is_company']) {
                    $query->where('sc.company_id', auth()->user()->info->company_id);
                } else if ($this->permissions['is_department']) {
                    $departmentManagement = array_unique(auth()->user()->manage_departments);
                    if ($departmentManagement) {
                        $query->whereIn('scd.department_id', $departmentManagement);
                    } else {
                        $query->where('scd.department_id', auth()->user()->info->department_id);
                    }
                } else if ($this->permissions['is_part']) {
                    $query->where('sce.part_id', auth()->user()->info->part_id);
                } else {
                    $query->where('sce.employee_id', auth()->user()->id);
                }
        
                if ($request->company_id) {
                    $query->where('sc.company_id', $request->company_id);
                }
        
                if ($request->department_id) {
                    $query->where('scd.department_id', $request->department_id);
                }
        
                if ($request->part_id) {
                    $query->where('sce.part_id', $request->part_id);
                }
                if ($request->employee_id) {
                    $query->where('sce.employee_id', $request->employee_id);
                }
                $query = $query
                ->where('sce.contractable_type', FirmContract::class)
                ->groupBy('sce.contractable_id', 'sce.employee_id');
        }, 'sub')
        ->select([
            'sub.name',
            'sub.department_id',
            'contract_type',
            DB::raw('SUM(settlement_commission_sale) as settlement_commission_sale'),
        ])
        ->groupBy([
            'sub.department_id',
        ])
        ->get()
        ->toArray();

        foreach ($firm_contract as $item) {
            $item['wr_settlement_contract_ids'] = [];
            self::pushDatasSettlementContract($department, $item);
        }

        $wr_contract = WrServiceContract::fromSub(function($query) use ($request) {
            $query->select([
                'sc.id',
                'sc.department_name as name',
                'scd.department_id',
                DB::raw('sce.commission_sale as settlement_commission_sale'),
                DB::raw('"wr" as contract_type'),
            ])
                ->from('wr_service_contracts as firm')
                ->join('settlement_contracts as sc', function ($join) {
                    $join->on('firm.id', '=', 'sc.contractable_id')
                        ->where('sc.contractable_type', WrServiceContract::class)
                        ->where('sc.status', 5);
                })
                ->join('wr_settlement_contract_details as fscd', function ($join) {
                    $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                        ->where('fscd.type', 2);
                })
                ->join('settlement_contract_departments as scd', 'scd.wr_settlement_contract_detail_id', '=', 'fscd.id')
                ->join('settlement_contract_employees as sce', 'scd.id', '=', 'sce.settlement_contract_department_id');
                //->whereIn('firm.id', $wr_ids);
                if ($request->date_from) {
                    $query = $query->where('sc.date_accounting', '>=', $request->date_from);
                }
                if ($request->date_to) {
                    $query = $query->where('sc.date_accounting', '<=', $request->date_to);
                }
                if ($this->permissions['is_all_company']) {

                } else if ($this->permissions['is_company']) {
                    $query->where('sc.company_id', auth()->user()->info->company_id);
                } else if ($this->permissions['is_department']) {
                    $departmentManagement = array_unique(auth()->user()->manage_departments);
                    if ($departmentManagement) {
                        $query->whereIn('scd.department_id', $departmentManagement);
                    } else {
                        $query->where('scd.department_id', auth()->user()->info->department_id);
                    }
                } else if ($this->permissions['is_part']) {
                    $query->where('sce.part_id', auth()->user()->info->part_id);
                } else {
                    $query->where('sce.employee_id', auth()->user()->id);
                }
        
                if ($request->company_id) {
                    $query->where('sc.company_id', $request->company_id);
                }
        
                if ($request->department_id) {
                    $query->where('scd.department_id', $request->department_id);
                }
        
                if ($request->part_id) {
                    $query->where('sce.part_id', $request->part_id);
                }
                if ($request->employee_id) {
                    $query->where('sce.employee_id', $request->employee_id);
                }
                $query = $query->groupBy('sce.contractable_id', 'sce.employee_id');
        }, 'sub')
        ->select([
            'sub.name',
            'sub.department_id',
            'contract_type',
            DB::raw('SUM(settlement_commission_sale) as settlement_commission_sale'),
        ])
        ->groupBy([
            'sub.department_id',
        ])
        ->get()
        ->toArray();

        foreach ($wr_contract as $item) {
            self::pushDatasSettlementContract($department, $item);
        }
        return;
    }


    public function getContractDataEmployee(&$employee, $request, $firm_ids, $wr_ids, $firm_ids1, $wr_ids1) {
        $m_firm_ids = array_diff($firm_ids, $firm_ids1);
        $firm_contract = FirmContract::fromSub(function($query) use ($request, $m_firm_ids) {
            $query->select([
                'firm.department_id',
                'firm.created_by',
                'ef.fullname',
                DB::raw('SUM(firm.total_before_vat) as total_product_before_vat'),
                DB::raw('JSON_ARRAYAGG(firm.id) as ids'),
                DB::raw('"firm" as contract_type'),
            ])
                ->from('firm_contracts as firm')
                ->leftJoin('employees as e', 'e.id', '=', 'firm.created_by')
                ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                ->whereIn('firm.id', $m_firm_ids);
                $query = $this->filter($request, $query, 'firm');
                $query = $query->groupBy([
                    'firm.created_by',
                    'firm.department_id'
                ]);
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();

        foreach ($firm_contract as $item) {
            // Giải mã chuỗi JSON và loại bỏ các giá trị null, đồng thời chỉ số lại mảng
            $ids = json_decode($item['ids'], true);
            unset($item['ids']);
            $item['firm_ids'] = array_values(array_filter(array_unique($ids), function($id) {
                return $id !== null;
            })) ?? [];
            
            // Gán mảng rỗng cho 'wr_ids'
            $item['wr_ids'] = [];
        
            // Thêm phần tử vào mảng $employee
            $employee[] = $item;
        }

        $m_wr_ids = array_diff($wr_ids, $wr_ids1);
        $wr_contract = WrServiceContract::fromSub(function($query) use ($request, $m_wr_ids) {
            $query->select([
                'firm.department_id',
                'firm.created_by',
                'ef.fullname',
                DB::raw('SUM(firm.total_before_vat) as total_product_before_vat'),
                DB::raw('JSON_ARRAYAGG(firm.id) as ids'),
                DB::raw('"wr" as contract_type'),
            ])
                ->from('wr_service_contracts as firm')
                ->leftJoin('employees as e', 'e.id', '=', 'firm.created_by')
                ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                ->whereIn('firm.id', $m_wr_ids);
                $query = $this->filter($request, $query, 'firm');
                $query = $query->groupBy([
                    'firm.created_by',
                    'firm.department_id'
                ]);
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();

        foreach ($wr_contract as $item) {
            $ids = json_decode($item['ids'], true);
            unset($item['ids']);
            $item['wr_ids'] = array_values(array_filter(array_unique($ids), function($item) {
                return $item !== null;
            })) ?? [];
            // check type
            self::pushDatasEmployee($employee, $item);
        }
        return;
    }

    public function getActualRevenueEmployee(&$employee, $request) {
        $firm_contract = FirmContract::fromSub(function($query) use ($request) {
            $query->select([
                'ac.employee_department_id as department_id',
                'ac.employee_id as created_by',
                'firm.id as id',
                'ac.contractable_id',
                DB::raw("SUM(CASE WHEN ac.type = 2 THEN money_value_exchange ELSE 0 END) as total_has"),
                DB::raw("SUM(CASE WHEN ac.type = 1 THEN money_value_exchange ELSE 0 END) as total_debt"),
                DB::raw("COALESCE(SUM(CASE WHEN ac.type = 2 THEN money_value_exchange ELSE 0 END), 0) - COALESCE(SUM(CASE WHEN ac.type = 1 THEN money_value_exchange ELSE 0 END), 0) as total_actual_revenue"),
            ])
                ->from('firm_contracts as firm')
                ->join('account_details as ac', 'firm.id', '=', 'ac.contractable_id')
                ->where('ac.contractable_type', FirmContract::class)
                ->where(function ($q) {
                    $q->orWhereIn('ac.account_id', [181, 182, 183, 184, 185, 186, 187])
                        ->orWhereIn('ac.account_id', [192]);
                });
                if ($request->date_from) {
                    $query = $query->where('ac.invoiceable_date_accounting', '>=', $request->date_from  . ' 00:00:00');
                }
                if ($request->date_to) {
                   $query = $query->where('ac.invoiceable_date_accounting', '<=', $request->date_to  . ' 23:59:59');
                }
                $prefix = 'ac';
                if ($this->permissions['is_all_company']) {

                } else if ($this->permissions['is_company']) {
                    $query->where('firm.company_id', auth()->user()->info->company_id);
                } else if ($this->permissions['is_department']) {
                    $departmentManagement = array_unique(auth()->user()->manage_departments);
                    if ($departmentManagement) {
                        $query->whereIn('ac.employee_department_id', $departmentManagement);
                    } else {
                        $query->where('ac.employee_department_id', auth()->user()->info->department_id);
                    }
                } else if ($this->permissions['is_part']) {
                    $query->where('firm.part_id', auth()->user()->info->part_id);
                } else {
                    $query->where($prefix.'.employee_id', auth()->user()->id);
                }
        
                if ($request->company_id) {
                    $query->where('firm.company_id', $request->company_id);
                }
        
                if ($request->department_id) {
                    $query->where('ac.employee_department_id', $request->department_id);
                }
        
                if ($request->part_id) {
                    $query->where('firm.part_id', $request->part_id);
                }
                if ($request->employee_id) {
                    $query->where($prefix.'.employee_id', $request->employee_id);
                }

                $query = $query->groupBy([
                    'ac.contractable_id',
                    'ac.employee_id'
                ]);
        }, 'sub')
        ->select(['sub.department_id','sub.created_by', 'ef.fullname', DB::raw('JSON_ARRAYAGG(sub.contractable_id) as ids'), DB::raw("SUM(sub.total_actual_revenue) as total_actual_revenue")])
        ->join('employees as e', 'e.id', '=', 'sub.created_by')
        ->join('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
        ->groupBy([
            'sub.created_by',
            'sub.department_id'
        ])
        ->get()
        ->toArray();

        foreach ($firm_contract as $item) {
            $ids = json_decode($item['ids'], true);
            unset($item['ids']);
            $item['firm_revenue_ids'] = array_values(array_filter(array_unique($ids), function($item) {
                return $item !== null;
            })) ?? [];
            self::pushDatasEmployeeVenue($employee, $item);
        }

        $wr_contract = WrServiceContract::fromSub(function($query) use ($request) {
            $query->select([
                'ac.employee_department_id as department_id',
                'ac.employee_id as created_by',
                'firm.id as id',
                'ac.contractable_id',
                DB::raw("SUM(CASE WHEN ac.type = 2 THEN money_value_exchange ELSE 0 END) as total_has"),
                DB::raw("SUM(CASE WHEN ac.type = 1 THEN money_value_exchange ELSE 0 END) as total_debt"),
                DB::raw("COALESCE(SUM(CASE WHEN ac.type = 2 THEN money_value_exchange ELSE 0 END), 0) - COALESCE(SUM(CASE WHEN ac.type = 1 THEN money_value_exchange ELSE 0 END), 0) as total_actual_revenue"),
            ])
                ->from('wr_service_contracts as firm')
                ->join('account_details as ac', 'firm.id', '=', 'ac.contractable_id')
                ->where('ac.contractable_type', WrServiceContract::class)
                ->where(function ($q) {
                    $q->orWhereIn('ac.account_id', [181, 182, 183, 184, 185, 186, 187])
                        ->orWhereIn('ac.account_id', [192]);
                });
                if ($request->date_from) {
                    $query = $query->where('ac.invoiceable_date_accounting', '>=', $request->date_from . ' 00:00:00');
                }
                if ($request->date_to) {
                   $query = $query->where('ac.invoiceable_date_accounting', '<=', $request->date_to  . ' 23:59:59');
                }
                $prefix = 'ac';

                if ($this->permissions['is_all_company']) {

                } else if ($this->permissions['is_company']) {
                    $query->where('firm.company_id', auth()->user()->info->company_id);
                } else if ($this->permissions['is_department']) {
                    $departmentManagement = array_unique(auth()->user()->manage_departments);
                    if ($departmentManagement) {
                        $query->whereIn('ac.employee_department_id', $departmentManagement);
                    } else {
                        $query->where('ac.employee_department_id', auth()->user()->info->department_id);
                    }
                } else if ($this->permissions['is_part']) {
                    $query->where('firm.part_id', auth()->user()->info->part_id);
                } else {
                    $query->where($prefix.'.employee_id', auth()->user()->id);
                }
        
                if ($request->company_id) {
                    $query->where('firm.company_id', $request->company_id);
                }
        
                if ($request->department_id) {
                    $query->where('ac.employee_department_id', $request->department_id);
                }
        
                if ($request->part_id) {
                    $query->where('firm.part_id', $request->part_id);
                }

                if ($request->employee_id) {
                    $query->where($prefix.'.employee_id', $request->employee_id);
                }
                $query = $query->groupBy([
                    'ac.contractable_id',
                    'ac.employee_id'
                ]);
        }, 'sub')
        ->select(['sub.department_id', 'sub.created_by', 'ef.fullname',  DB::raw('JSON_ARRAYAGG(sub.contractable_id) as ids'), DB::raw("SUM(sub.total_actual_revenue) as total_actual_revenue")])
        ->join('employees as e', 'e.id', '=', 'sub.created_by')
        ->join('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
        ->groupBy([
            'sub.created_by',
            'sub.department_id'
        ])
        ->get()
        ->toArray();
        foreach ($wr_contract as $item) {
            $ids = json_decode($item['ids'], true);
            unset($item['ids']);
            $item['wr_revenue_ids'] = array_values(array_filter(array_unique($ids), function($item) {
                return $item !== null;
            })) ?? [];
            // check type
            self::pushDatasEmployeeVenue($employee, $item);
        }
        return;
    }

    public function getSupportAccountingEmployee(&$employee, $request, $firm_ids, $wr_ids, $firm_ids1, $wr_ids1) {
        $m_firm_ids = array_diff($firm_ids, $firm_ids1);
        $firm_contract = FirmContract::fromSub(function($query) use ($request, $m_firm_ids) {
            $query->select([
                'fd.department_id',
                'fe.employee_id as created_by',
                'fe.employee_name as fullname',
                DB::raw('SUM(fe.commission_sale) as commission_sale'),
                DB::raw('JSON_ARRAYAGG(firm.id) as ids'),
                DB::raw('"firm" as contract_type'),
            ])
                ->from('firm_contracts as firm')
                ->join('firm_support_accounting_departments as fd', 'fd.contractable_id', '=', 'firm.id')
                ->join('firm_support_accounting_employees as fe', 'fe.firm_support_accounting_department_id', '=', 'fd.id')
                ->where('fd.contractable_type', FirmContract::class)
                ->whereIn('firm.id', $m_firm_ids);
                $query = $this->filterSearch($request, $query);
                $query = $query->groupBy([
                    'fe.employee_id',
                    'fd.department_id'
                ]);
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();

        foreach ($firm_contract as $item) {
            $ids = json_decode($item['ids'], true);
            unset($item['ids']);
            $item['firm_support_accounting_ids'] = array_values(array_filter(array_unique($ids), function($item) {
                return $item !== null;
            })) ?? [];
            $item['wr_support_accounting_ids'] = [];
            self::pushDatasEmployeeSupportAccounting($employee, $item);
        }

        $m_wr_ids = array_diff($wr_ids, $wr_ids1);
        $wr_contract = WrServiceContract::fromSub(function($query) use ($request, $m_wr_ids) {
            $query->select([
                'fe.employee_id as created_by',
                'fe.employee_name as fullname',
                'fd.department_id',
                DB::raw('SUM(fe.commission_sale) as commission_sale'),
                DB::raw('JSON_ARRAYAGG(firm.id) as ids'),
                DB::raw('"wr" as contract_type'),
            ])
                ->from('wr_service_contracts as firm')
                ->join('wr_support_accounting_departments as fd', 'fd.contractable_id', '=', 'firm.id')
                ->join('wr_support_accounting_employees as fe', 'fe.wr_support_accounting_department_id', '=', 'fd.id')
                ->where('fd.contractable_type', WrServiceContract::class)
                ->whereIn('firm.id', $m_wr_ids);
                $query = $this->filterSearch($request, $query);
                $query = $query->groupBy([
                    'fe.employee_id',
                    'fd.department_id'
                ]);
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();
        foreach ($wr_contract as $item) {
            $ids = json_decode($item['ids'], true);
            unset($item['ids']);
            $item['wr_support_accounting_ids'] = array_values(array_filter(array_unique($ids), function($item) {
                return $item !== null;
            })) ?? [];
            self::pushDatasEmployeeSupportAccounting($employee, $item);
        }
        return;
    }

    public function getSettlementContractEmployee(&$employee, $request) {
        $firm_contract = FirmContract::fromSub(function($query) use ($request) {
            $query->select([
                'sc.id',
                'sce.employee_id as created_by',
                'sce.employee_name as fullname',
                'scd.department_id',
                DB::raw('sce.commission_sale as settlement_commission_sale'),
                DB::raw('"firm" as contract_type'),
            ])
                ->from('firm_contracts as firm')
                ->join('settlement_contracts as sc', function ($join) {
                    $join->on('firm.id', '=', 'sc.contractable_id')
                        ->where('sc.contractable_type', FirmContract::class)
                        ->where('sc.status', 5);
                })
                ->join('firm_settlement_contract_detail as fscd', function ($join) {
                    $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                        ->where('fscd.type', 2);
                })
                ->join('settlement_contract_departments as scd', 'scd.firm_settlement_contract_detail_id', '=', 'fscd.id')
                ->join('settlement_contract_employees as sce', 'scd.id', '=', 'sce.settlement_contract_department_id');
                //->whereIn('firm.id', $firm_ids);
                if ($request->date_from) {
                    $query = $query->where('sc.date_accounting', '>=', $request->date_from);
                }
                if ($request->date_to) {
                    $query = $query->where('sc.date_accounting', '<=', $request->date_to);
                }
                if ($this->permissions['is_all_company']) {

                } else if ($this->permissions['is_company']) {
                    $query->where('sc.company_id', auth()->user()->info->company_id);
                } else if ($this->permissions['is_department']) {
                    $departmentManagement = array_unique(auth()->user()->manage_departments);
                    if ($departmentManagement) {
                        $query->whereIn('scd.department_id', $departmentManagement);
                    } else {
                        $query->where('scd.department_id', auth()->user()->info->department_id);
                    }
                } else if ($this->permissions['is_part']) {
                    $query->where('sce.part_id', auth()->user()->info->part_id);
                } else {
                    $query->where('sce.employee_id', auth()->user()->id);
                }
        
                if ($request->company_id) {
                    $query->where('sc.company_id', $request->company_id);
                }
        
                if ($request->department_id) {
                    $query->where('scd.department_id', $request->department_id);
                }
        
                if ($request->part_id) {
                    $query->where('sce.part_id', $request->part_id);
                }
                if ($request->employee_id) {
                    $query->where('sce.employee_id', $request->employee_id);
                }
                $query = $query->groupBy('sce.contractable_id', 'sce.employee_id');
        }, 'sub')
        ->select([
            'sub.created_by',
            'sub.fullname',
            'sub.department_id',
            'contract_type',
            DB::raw('SUM(settlement_commission_sale) as settlement_commission_sale'),
        ])
        ->groupBy([
            'sub.created_by',
            'sub.department_id'
        ])
        ->get()
        ->toArray();
        foreach ($firm_contract as $item) {
            self::pushDatasEmployeeSettlementContract($employee, $item);
        }

        $wr_contract = WrServiceContract::fromSub(function($query) use ($request) {
            $query->select([
                'sc.id',
                'sce.employee_id as created_by',
                'sce.employee_name as fullname',
                'scd.department_id',
                DB::raw('sce.commission_sale as settlement_commission_sale'),
                DB::raw('"wr" as contract_type'),
            ])
                ->from('wr_service_contracts as firm')
                ->join('settlement_contracts as sc', function ($join) {
                    $join->on('firm.id', '=', 'sc.contractable_id')
                        ->where('sc.contractable_type', WrServiceContract::class)
                        ->where('sc.status', 5);
                })
                ->join('wr_settlement_contract_details as fscd', function ($join) {
                    $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                        ->where('fscd.type', 2);
                })
                ->join('settlement_contract_departments as scd', 'scd.wr_settlement_contract_detail_id', '=', 'fscd.id')
                ->join('settlement_contract_employees as sce', 'scd.id', '=', 'sce.settlement_contract_department_id');
                //->whereIn('firm.id', $wr_ids);
                if ($request->date_from) {
                    $query = $query->where('sc.date_accounting', '>=', $request->date_from);
                }
                if ($request->date_to) {
                    $query = $query->where('sc.date_accounting', '<=', $request->date_to);
                }
                if ($this->permissions['is_all_company']) {

                } else if ($this->permissions['is_company']) {
                    $query->where('sc.company_id', auth()->user()->info->company_id);
                } else if ($this->permissions['is_department']) {
                    $departmentManagement = array_unique(auth()->user()->manage_departments);
                    if ($departmentManagement) {
                        $query->whereIn('scd.department_id', $departmentManagement);
                    } else {
                        $query->where('scd.department_id', auth()->user()->info->department_id);
                    }
                } else if ($this->permissions['is_part']) {
                    $query->where('sce.part_id', auth()->user()->info->part_id);
                } else {
                    $query->where('sce.employee_id', auth()->user()->id);
                }
        
                if ($request->company_id) {
                    $query->where('sc.company_id', $request->company_id);
                }
        
                if ($request->department_id) {
                    $query->where('scd.department_id', $request->department_id);
                }
        
                if ($request->part_id) {
                    $query->where('sce.part_id', $request->part_id);
                }
                if ($request->employee_id) {
                    $query->where('sce.employee_id', $request->employee_id);
                }
                $query = $query->groupBy('sce.contractable_id', 'sce.employee_id');
        }, 'sub')
        ->select([
            'sub.created_by',
            'sub.fullname',
            'sub.department_id',
            'contract_type',
            DB::raw('SUM(settlement_commission_sale) as settlement_commission_sale'),
        ])
        ->groupBy([
            'sub.created_by',
            'sub.department_id'
        ])
        ->get()
        ->toArray();

        foreach ($wr_contract as $item) {
            self::pushDatasEmployeeSettlementContract($employee, $item);
        }
        return;
    }

    public function filter ($request, $query, $prefix = '') {
        if ($this->permissions['is_all_company']) {

        } else if ($this->permissions['is_company']) {
            $query->where($prefix.'.company_id', auth()->user()->info->company_id);
        } else if ($this->permissions['is_department']) {
            $departmentManagement = array_unique(auth()->user()->manage_departments);
            if ($departmentManagement) {
                $query->whereIn($prefix.'.department_id', $departmentManagement);
            } else {
                $query->where($prefix.'.department_id', auth()->user()->info->department_id);
            }
        } else if ($this->permissions['is_part']) {
            $query->where($prefix.'.part_id', auth()->user()->info->part_id);
        } else {
            $query->where($prefix.'.created_by', auth()->user()->id);
        }

        if ($request->company_id) {
            $query->where($prefix.'.company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where($prefix.'.department_id', $request->department_id);
        }

        if ($request->part_id) {
            $query->where($prefix.'.part_id', $request->part_id);
        }
        if ($request->employee_id) {
            $query->where($prefix.'.created_by', $request->employee_id);
        }

        return $query;
    }

    public function filterSearch ($request, $query, $prefix = '') {
        if ($this->permissions['is_all_company']) {

        } else if ($this->permissions['is_company']) {
            $query->where('firm.company_id', auth()->user()->info->company_id);
        } else if ($this->permissions['is_department']) {
            $departmentManagement = array_unique(auth()->user()->manage_departments);
            if ($departmentManagement) {
                $query->whereIn('fd.department_id', $departmentManagement);
            } else {
                $query->where('fd.department_id', auth()->user()->info->department_id);
            }
        } else if ($this->permissions['is_part']) {
            $query->where('fe.part_id', auth()->user()->info->part_id);
        } else {
            $query->where('fe.employee_id',  auth()->user()->id);
        }

        if ($request->company_id) {
            $query->where('firm.company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where('fd.department_id', $request->department_id);
        }

        if ($request->part_id) {
            $query->where('fe.part_id', $request->part_id);
        }
        if ($request->employee_id) {
            $query->where('fe.employee_id', $request->employee_id);
        }

        return $query;
    }

    public static function pushDatasDepartment(&$department, $item)
    {
        // Kiểm tra xem department_id đã tồn tại trong mảng hay chưa
        $foundIndex = null;
        foreach ($department as $index => $dept) {
            if ($dept['department_id'] === $item['department_id']) {
                $foundIndex = $index;
                break;
            }
        }

        if ($foundIndex !== null) {
            // Cập nhật giá trị nếu tồn tại
            $department[$foundIndex]['total_product_before_vat'] += $item['total_product_before_vat'];

            // Hợp nhất firm_ids và wr_ids và loại bỏ các phần tử trùng lặp
            $department[$foundIndex]['firm_ids'] = array_unique(
                array_merge($department[$foundIndex]['firm_ids'] ?? [], $item['firm_ids'] ?? [])
            );
            $department[$foundIndex]['wr_ids'] = array_unique(
                array_merge($department[$foundIndex]['wr_ids'] ?? [], $item['wr_ids'] ?? [])
            );
        } else {
            // Thêm mới nếu không tồn tại
            $item['firm_ids'] = $item['firm_ids'] ?? [];
            $item['wr_ids'] = $item['wr_ids'] ?? [];
            $department[] = $item;
        }
    }

    public static function pushDatasEmployee(&$employee, $item)
    {
        $found = false; // Biến để kiểm tra xem có tìm thấy phần tử không

        foreach ($employee as &$co) {
            // Kiểm tra nếu phần tử trong mảng thỏa mãn điều kiện
            if ($co['department_id'] == $item['department_id'] && $co['created_by'] == $item['created_by']) {
                // Cập nhật thông tin trong phần tử đã tìm thấy
                $co['total_product_before_vat'] = $item['total_product_before_vat'] +  $co['total_product_before_vat'];
                
                // Hợp nhất và loại bỏ trùng lặp các ID
                $co['firm_ids'] = array_unique(array_merge($co['firm_ids'] ?? [], $item['firm_ids'] ?? []));
                $co['wr_ids'] = array_unique(array_merge($co['wr_ids'] ?? [], $item['wr_ids'] ?? []));
                
                $found = true; // Đánh dấu là đã tìm thấy và cập nhật
                break; // Dừng vòng lặp sau khi tìm thấy phần tử
            }
        }

        // Nếu không tìm thấy phần tử nào, thêm phần tử mới vào mảng
        if (!$found) {
            $item['firm_ids'] = [];
            $employee[] = $item; // Thêm phần tử vào mảng
        }

    }

    public static function pushDatasDepartmentVenue(&$department, $item)
    {
        // Tìm kiếm phần tử trong mảng department theo department_id
        $coKey = array_search($item['department_id'], array_column($department, 'department_id'));
        
        if ($coKey !== false) {
            // Nếu tìm thấy, lấy ra phần tử
            $co = &$department[$coKey];

            // Cập nhật tổng doanh thu thực tế
            if (isset($co['total_actual_revenue'])) {
                $co['total_actual_revenue'] += $item['total_actual_revenue'];
            } else {
                $co['total_actual_revenue'] = $item['total_actual_revenue'];
            }

            // Hợp nhất firm_revenue_ids và wr_revenue_ids
            $merged_firm_revenue_ids = array_unique(array_merge($co['firm_revenue_ids'] ?? [], $item['firm_revenue_ids'] ?? []));
            $merged_wr_revenue_ids = array_unique(array_merge($co['wr_revenue_ids'] ?? [], $item['wr_revenue_ids'] ?? []));
            
            // Cập nhật lại firm_revenue_ids và wr_revenue_ids
            $co['firm_revenue_ids'] = $merged_firm_revenue_ids;
            $co['wr_revenue_ids'] = $merged_wr_revenue_ids;
        } else {
            // Nếu không tìm thấy, thêm phần tử mới vào mảng
            $department[] = $item;
        }
    }

    public static function pushDatasEmployeeVenue(&$employee, $item)
    {
        $found = false; // Biến để kiểm tra xem có tìm thấy phần tử không

        foreach ($employee as &$co) {
            // Kiểm tra nếu phần tử trong mảng thỏa mãn điều kiện
            if ($co['department_id'] == $item['department_id'] && $co['created_by'] == $item['created_by']) {
                // Cập nhật thông tin trong phần tử đã tìm thấy
                if (isset($co['total_actual_revenue'])) {
                    $co['total_actual_revenue'] += $item['total_actual_revenue'];  // Cộng thêm doanh thu thực tế
                } else {
                    $co['total_actual_revenue'] = $item['total_actual_revenue'];  // Gán giá trị doanh thu thực tế
                }

                // Hợp nhất và loại bỏ trùng lặp các ID
                $co['firm_revenue_ids'] = array_unique(array_merge($co['firm_revenue_ids'] ?? [], $item['firm_revenue_ids'] ?? []));
                $co['wr_revenue_ids'] = array_unique(array_merge($co['wr_revenue_ids'] ?? [], $item['wr_revenue_ids'] ?? []));

                $found = true; // Đánh dấu là đã tìm thấy và cập nhật
                break; // Dừng vòng lặp sau khi tìm thấy phần tử
            }
        }

        // Nếu không tìm thấy phần tử nào, thêm phần tử mới vào mảng
        if (!$found) {
            // Đảm bảo `firm_revenue_ids` và `wr_revenue_ids` được khởi tạo nếu không có
            $item['firm_revenue_ids'] = $item['firm_revenue_ids'] ?? [];
            $item['wr_revenue_ids'] = $item['wr_revenue_ids'] ?? [];
            
            $employee[] = $item; // Thêm phần tử vào mảng
        }

    }

    public static function pushDatasSupportAccounting(&$department, $item)
    {
       // Tìm kiếm phần tử trong mảng department theo department_id
        $coKey = array_search($item['department_id'], array_column($department, 'department_id'));
        
        if ($coKey !== false) {
            // Nếu tìm thấy, lấy ra phần tử
            $co = &$department[$coKey];

            // Cập nhật commission_sale
            if (isset($co['commission_sale'])) {
                $co['commission_sale'] += $item['commission_sale'];
            } else {
                $co['commission_sale'] = $item['commission_sale'];
            }

            // Hợp nhất firm_support_accounting_ids và wr_support_accounting_ids
            $merged_firm_support_accounting_ids = array_unique(array_merge($co['firm_support_accounting_ids'] ?? [], $item['firm_support_accounting_ids'] ?? []));
            $merged_wr_support_accounting_ids = array_unique(array_merge($co['wr_support_accounting_ids'] ?? [], $item['wr_support_accounting_ids'] ?? []));
            
            // Cập nhật lại firm_support_accounting_ids và wr_support_accounting_ids
            $co['firm_support_accounting_ids'] = $merged_firm_support_accounting_ids;
            $co['wr_support_accounting_ids'] = $merged_wr_support_accounting_ids;
        } else {
            // Nếu không tìm thấy, thêm phần tử mới vào mảng
            $department[] = $item;
        }
    }

    public static function pushDatasEmployeeSupportAccounting(&$employee, $item)
    {
        $found = false; // Biến để kiểm tra xem có tìm thấy phần tử không

        foreach ($employee as &$co) {
            // Kiểm tra nếu phần tử trong mảng thỏa mãn điều kiện
            if ($co['department_id'] == $item['department_id'] && $co['created_by'] == $item['created_by']) {
                // Cập nhật thông tin trong phần tử đã tìm thấy
                if (isset($co['commission_sale'])) {
                    $co['commission_sale'] += $item['commission_sale'];  // Cộng thêm commission sale
                } else {
                    $co['commission_sale'] = $item['commission_sale'];  // Gán giá trị commission sale
                }

                // Hợp nhất và loại bỏ trùng lặp các ID
                $co['firm_support_accounting_ids'] = array_unique(array_merge($co['firm_support_accounting_ids'] ?? [], $item['firm_support_accounting_ids'] ?? []));
                $co['wr_support_accounting_ids'] = array_unique(array_merge($co['wr_support_accounting_ids'] ?? [], $item['wr_support_accounting_ids'] ?? []));

                $found = true; // Đánh dấu là đã tìm thấy và cập nhật
                break; // Dừng vòng lặp sau khi tìm thấy phần tử
            }
        }

        // Nếu không tìm thấy phần tử nào, thêm phần tử mới vào mảng
        if (!$found) {
            // Đảm bảo `firm_support_accounting_ids` và `wr_support_accounting_ids` được khởi tạo nếu không có
            $item['firm_support_accounting_ids'] = $item['firm_support_accounting_ids'] ?? [];
            $item['wr_support_accounting_ids'] = $item['wr_support_accounting_ids'] ?? [];
            
            $employee[] = $item; // Thêm phần tử vào mảng
        }

    }

    public static function pushDatasSettlementContract(&$department, $item)
    {
        // Tìm kiếm phần tử trong mảng department theo department_id
        $coKey = array_search($item['department_id'], array_column($department, 'department_id'));
        
        if ($coKey !== false) {
            // Nếu tìm thấy, lấy ra phần tử
            $co = &$department[$coKey];

            // Cập nhật settlement_commission_sale
            if (isset($co['settlement_commission_sale'])) {
                $co['settlement_commission_sale'] += $item['settlement_commission_sale'];
            } else {
                $co['settlement_commission_sale'] = $item['settlement_commission_sale'];
            }
        } else {
            // Nếu không tìm thấy, thêm phần tử mới vào mảng
            $department[] = $item;
        }
    }

    public static function pushDatasEmployeeSettlementContract(&$employee, $item)
    {
        $found = false; // Biến để kiểm tra xem có tìm thấy phần tử không

        foreach ($employee as &$co) {
            // Kiểm tra nếu phần tử trong mảng thỏa mãn điều kiện
            if ($co['department_id'] == $item['department_id'] && $co['created_by'] == $item['created_by']) {
                // Cập nhật thông tin settlement_commission_sale
                if (isset($co['settlement_commission_sale'])) {
                    $co['settlement_commission_sale'] += $item['settlement_commission_sale'];  // Cộng thêm settlement_commission_sale
                } else {
                    $co['settlement_commission_sale'] = $item['settlement_commission_sale'];  // Gán giá trị settlement_commission_sale
                }

                $found = true; // Đánh dấu là đã tìm thấy và cập nhật
                break; // Dừng vòng lặp sau khi tìm thấy phần tử
            }
        }

        // Nếu không tìm thấy phần tử nào, thêm phần tử mới vào mảng
        if (!$found) {
            // Thêm phần tử mới vào mảng employee
            $employee[] = $item; // Mảng không cần phải là `collect` vì đây là mảng thuần túy
        }

    }

    public function render($data)
    {
        $departments = [];
        foreach ($data as $item) {
            $department_id = $item->department_id;

            if ($department_id) {
                $arr = [
                    'total_after_vat',
                    'revenue_contract',
                    'standard_amount',
                    'standard_amount_export',
                    'standard_amount_exported',
                    'income_money',
                    'income',
                    'incomed',
                    'income_remain'
                ];

                if (isset($departments[$department_id])) {
                    foreach ($arr as $key) {
                        $departments[$department_id][$key] += $item->$key ?? 0;
                    }
                } else {
                    $departments[$department_id]['department_name'] = $item->department_name;
                    foreach ($arr as $key) {
                        $departments[$department_id][$key] = $item->$key ?? 0;
                    }
                    $departments[$department_id]['employees'] = [];
                }

                $employees = $departments[$department_id]['employees'];
                if (isset($employees[$item->employee_id])) {
                    foreach ($arr as $key) {
                        $employees[$item->employee_id][$key] += $item->$key ?? 0;
                    }
                } else {
                    $employees[$item->employee_id]['employee_code'] = $item->employee_code;
                    $employees[$item->employee_id]['employee_name'] = $item->employee_name;
                    foreach ($arr as $key) {
                        $employees[$item->employee_id][$key] = $item->$key ?? 0;
                    }
                    $employees[$item->employee_id]['contracts'] = [];
                }
                $departments[$department_id]['employees'] = $employees;

                $contract['contract_id'] = $item->contract_id;
                $contract['contract_code'] = $item->contract_code;
                $contract['contract_type'] = $item->contract_type;
                $contract['customer_code'] = $item->customer_code;
                $contract['customer_name'] = $item->customer_name;
                foreach ($arr as $key) {
                    $contract[$key] = $item->$key ?? 0;
                }

                array_push($departments[$department_id]['employees'][$item->employee_id]['contracts'], $contract);
            }
        }
        foreach ($departments as $key => $item) {
            $departments[$key]['employees'] = array_values($departments[$key]['employees']);
        }
        return collect(array_values($departments));
    }

    public function getContractData($request, $firm_ids, $wr_ids) {
        $datas = new Collection();
        $firm_contract = FirmContract::fromSub(function($query) use ($request, $firm_ids) {
            $query->select([
                'firm.id',
                'firm.code',
                'firm.customer_id',
                'firm.created_at',
                'firm.created_by',
                'customers.fullname',
                'customers.code as c_code',
                'ef.fullname as e_fullname',
                'ef.code as e_code',
                DB::raw('firm.total_before_vat as total_product_before_vat'),
                DB::raw('"firm" as contract_type'),
            ])
                ->from('firm_contracts as firm')
                ->join('customers', 'customers.id', '=', 'firm.customer_id')
                ->leftJoin('employees as e', 'e.id', '=', 'firm.created_by')
                ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                ->whereIn('firm.id', $firm_ids);
                if ($request->typeName == 1) {
                    $query = $query->where('firm.department_id', $request->id);
                }
                if ($request->typeName == 2) {
                    $query = $query->where('firm.created_by', $request->id);
                }
                $query = $this->filterModal($request, $query, 'firm');
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();
        foreach ($firm_contract as $item) {
            $datas->push(collect($item));
        }
        $wr_contract = WrServiceContract::fromSub(function($query) use ($request, $wr_ids) {
            $query->select([
                'firm.id',
                'firm.code',
                'firm.customer_id',
                'firm.created_at',
                'firm.created_by',
                'customers.fullname',
                'customers.code as c_code',
                'ef.fullname as e_fullname',
                'ef.code as e_code',
                DB::raw('firm.total_before_vat as total_product_before_vat'),
                DB::raw('"wr" as contract_type'),
            ])
                ->from('wr_service_contracts as firm')
                ->join('customers', 'customers.id', '=', 'firm.customer_id')
                ->leftJoin('employees as e', 'e.id', '=', 'firm.created_by')
                ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                ->whereIn('firm.id', $wr_ids);
                if ($request->typeName == 1) {
                    $query = $query->where('firm.department_id', $request->id);
                }
                if ($request->typeName == 2) {
                    $query = $query->where('firm.created_by', $request->id);
                }
                $query = $this->filterModal($request, $query, 'firm');
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();
        foreach ($wr_contract as $item) {
            $item['link'] =  "<a href='" . route('WarrantyRepairContracts.show', $item['id']) . "' title='Xem' target='_blank'>" . $item['code']. "</a>";
            $datas->push(collect($item));
        }
        return $datas;
    }

    public function getActualRevenue($request, $firm_ids, $wr_ids) {
        $datas = new Collection();
        $firm_contract = FirmContract::fromSub(function($query) use ($request, $firm_ids) {
            $query->select([
                'firm.id',
                'firm.code',
                'firm.customer_id',
                'firm.created_at',
                'ac.employee_id as created_by',
                'customers.fullname',
                'customers.code as c_code',
                'ef.fullname as e_fullname',
                'ef.code as e_code',
                'ac.contractable_id',
                DB::raw("SUM(CASE WHEN ac.type = 2 THEN money_value_exchange ELSE 0 END) as total_has"),
                DB::raw("SUM(CASE WHEN ac.type = 1 THEN money_value_exchange ELSE 0 END) as total_debt"),
                DB::raw("COALESCE(SUM(CASE WHEN ac.type = 2 THEN money_value_exchange ELSE 0 END), 0) - COALESCE(SUM(CASE WHEN ac.type = 1 THEN money_value_exchange ELSE 0 END), 0) as total_actual_revenue"),
            ])
                ->from('firm_contracts as firm')
                ->join('account_details as ac', 'firm.id', '=', 'ac.contractable_id')
                ->join('customers', 'customers.id', '=', 'firm.customer_id')
                ->leftJoin('employees as e', 'e.id', '=', 'ac.employee_id')
                ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                ->where('ac.contractable_type', FirmContract::class)
                ->whereIn('firm.id', $firm_ids)
                ->where(function ($q) {
                    $q->orWhereIn('ac.account_id', [181, 182, 183, 184, 185, 186, 187])
                        ->orWhereIn('ac.account_id', [192]);
                });
                if ($request->date_from) {
                    $query = $query->where('ac.invoiceable_date_accounting', '>=', $request->date_from  . ' 00:00:00');
                }
                if ($request->date_to) {
                   $query = $query->where('ac.invoiceable_date_accounting', '<=', $request->date_to  . ' 23:59:59');
                }
                if ($request->typeName == 1) {
                    $query = $query->where('firm.department_id', $request->id);
                }
                if ($request->typeName == 2) {
                    $query = $query->where('ac.employee_id', $request->id);
                }
                if ($request->customer_name) {
                    $query->where('customers.fullname','like', '%' . $request->customer_name . '%');
                }
        
                if ($request->customer_id) {
                    $query->where('customers.id', $request->customer_id);
                }
        
                if ($request->code) {
                    $query->where('firm.code','like', '%' . $request->code . '%');
                }
        
                if ($request->employee_id) {
                    $query->where('ac.employee_id', $request->employee_id);
                }

                if ($request->employee_id_search ?? '') {
                    $query->where('ac.employee_id', $request->employee_id_search);
                }

                $query = $query->groupBy([
                    'firm.id'
                ]);
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();
        foreach ($firm_contract as $item) {
            $datas->push(collect($item));
        }
        $wr_contract = WrServiceContract::fromSub(function($query) use ($request, $wr_ids) {
            $query->select([
                'firm.id',
                'firm.code',
                'firm.customer_id',
                'firm.created_at',
                'ac.employee_id as created_by',
                'customers.fullname',
                'customers.code as c_code',
                'ef.fullname as e_fullname',
                'ef.code as e_code',
                'ac.contractable_id',
                DB::raw("SUM(CASE WHEN ac.type = 2 THEN money_value_exchange ELSE 0 END) as total_has"),
                DB::raw("SUM(CASE WHEN ac.type = 1 THEN money_value_exchange ELSE 0 END) as total_debt"),
                DB::raw("COALESCE(SUM(CASE WHEN ac.type = 2 THEN money_value_exchange ELSE 0 END), 0) - COALESCE(SUM(CASE WHEN ac.type = 1 THEN money_value_exchange ELSE 0 END), 0) as total_actual_revenue"),
            ])
                ->from('wr_service_contracts as firm')
                ->join('account_details as ac', 'firm.id', '=', 'ac.contractable_id')
                ->join('customers', 'customers.id', '=', 'firm.customer_id')
                ->leftJoin('employees as e', 'e.id', '=', 'ac.employee_id')
                ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                ->where('ac.contractable_type', WrServiceContract::class)
                ->whereIn('firm.id', $wr_ids)
                ->where(function ($q) {
                    $q->orWhereIn('ac.account_id', [181, 182, 183, 184, 185, 186, 187])
                        ->orWhereIn('ac.account_id', [192]);
                });
                if ($request->typeName == 1) {
                    $query = $query->where('firm.department_id', $request->id);
                }
                if ($request->typeName == 2) {
                    $query = $query->where('firm.created_by', $request->id);
                }
                if ($request->date_from) {
                    $query = $query->where('ac.invoiceable_date_accounting', '>=', $request->date_from  . ' 00:00:00');
                }
                if ($request->date_to) {
                   $query = $query->where('ac.invoiceable_date_accounting', '<=', $request->date_to  . ' 23:59:59');
                }
                if ($request->customer_name) {
                    $query->where('customers.fullname','like', '%' . $request->customer_name . '%');
                }
        
                if ($request->customer_id) {
                    $query->where('customers.id', $request->customer_id);
                }
        
                if ($request->code) {
                    $query->where('firm.code','like', '%' . $request->code . '%');
                }
        
                if ($request->employee_id) {
                    $query->where('ac.employee_id', $request->employee_id);
                }

                if ($request->employee_id_search ?? '') {
                    $query->where('ac.employee_id', $request->employee_id_search);
                }
                $query = $query->groupBy([
                    'ac.contractable_id'
                ]);
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();

        foreach ($wr_contract as $item) {
            $item['link'] =  "<a href='" . route('WarrantyRepairContracts.show', $item['id']) . "' title='Xem' target='_blank'>" . $item['code']. "</a>";
            $datas->push(collect($item));
        }
        return $datas;
    }

    public function getSupportAccounting($request, $firm_ids, $wr_ids) {
        $datas = new Collection();
        $firm_contract = FirmContract::fromSub(function($query) use ($request, $firm_ids) {
            $query->select([
                'firm.id',
                'firm.code',
                'firm.customer_id',
                'firm.created_at',
                'firm.created_by',
                'customers.fullname',
                'customers.code as c_code',
                'fe.employee_name as e_fullname',
                'fe.employee_code as e_code',
                DB::raw('SUM(fe.commission_sale) as commission_sale'),
                DB::raw('"firm" as contract_type'),
            ])
                ->from('firm_contracts as firm')
                ->join('customers', 'customers.id', '=', 'firm.customer_id')
                ->join('firm_support_accounting_departments as fd', 'fd.contractable_id', '=', 'firm.id')
                ->join('firm_support_accounting_employees as fe', 'fe.firm_support_accounting_department_id', '=', 'fd.id')
                ->where('fd.contractable_type', FirmContract::class)
                ->whereIn('firm.id', $firm_ids);
                if ($request->typeName == 1) {
                    $query = $query->where('fd.department_id', $request->id);
                }
                if ($request->typeName == 2) {
                    $query = $query->where('fe.employee_id', $request->id);
                }
                $query = $this->filterModalSearch($request, $query, 'firm');
                $query = $query->groupBy([
                    'firm.id',
                    'fe.employee_id',
                ]);
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();

        foreach ($firm_contract as $item) {
            $datas->push(collect($item));
        }

        $wr_contract = WrServiceContract::fromSub(function($query) use ($request, $wr_ids) {
            $query->select([
                'firm.id',
                'firm.code',
                'firm.customer_id',
                'firm.created_at',
                'firm.created_by',
                'customers.fullname',
                'customers.code as c_code',
                'fe.employee_name as e_fullname',
                'fe.employee_code as e_code',
                DB::raw('SUM(fe.commission_sale) as commission_sale'),
                DB::raw('"wr" as contract_type'),
            ])
                ->from('wr_service_contracts as firm')
                ->join('customers', 'customers.id', '=', 'firm.customer_id')
                ->join('wr_support_accounting_departments as fd', 'fd.contractable_id', '=', 'firm.id')
                ->join('wr_support_accounting_employees as fe', 'fe.wr_support_accounting_department_id', '=', 'fd.id')
                ->where('fd.contractable_type', WrServiceContract::class)
                ->whereIn('firm.id', $wr_ids);
                if ($request->typeName == 1) {
                    $query = $query->where('fd.department_id', $request->id);
                }
                if ($request->typeName == 2) {
                    $query = $query->where('fe.employee_id', $request->id);
                }
                $query = $this->filterModalSearch($request, $query, 'firm');
                $query = $query->groupBy([
                    'firm.id',
                    'fe.employee_id',
                ]);
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();
        foreach ($wr_contract as $item) {
            $item['link'] =  "<a href='" . route('WarrantyRepairContracts.show', $item['id']) . "' title='Xem' target='_blank'>" . $item['code']. "</a>";
            $datas->push(collect($item));
        }
        return $datas;
    }

    public function getSettlementContract($request) {
        $datas = new Collection();
        $firm_contract = FirmContract::fromSub(function($query) use ($request) {
            $query->select([
                'sc.id as sc_id',
                'sc.code as sc_code',
                'sce.employee_id as created_by',
                'sc.contractable_id as id',
                'sc.contract_code as code',
                'customers.fullname',
                'customers.code as c_code',
                'sce.employee_name as e_fullname',
                'sce.employee_code as e_code',
                DB::raw('sce.commission_sale as settlement_commission_sale'),
                DB::raw('"firm" as contract_type'),
            ])
                ->from('firm_contracts as firm')
                ->join('settlement_contracts as sc', function ($join) {
                    $join->on('firm.id', '=', 'sc.contractable_id')
                        ->where('sc.contractable_type', FirmContract::class)
                        ->where('sc.status', 5);
                })
                ->join('firm_settlement_contract_detail as fscd', function ($join) {
                    $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                        ->where('fscd.type', 2);
                })
                ->join('settlement_contract_departments as scd', 'scd.firm_settlement_contract_detail_id', '=', 'fscd.id')
                ->join('settlement_contract_employees as sce', 'scd.id', '=', 'sce.settlement_contract_department_id')
                ->join('customers', 'customers.id', '=', 'sc.customer_id')
                ->leftJoin('employees as e', 'e.id', '=', 'sc.created_by')
                ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id');
                if ($request->typeName == 1) {
                    $query = $query->where('scd.department_id', $request->id);
                }
                if ($request->typeName == 2) {
                    $query = $query->where('sce.employee_id', $request->id);
                }
                if ($request->customer_name) {
                    $query->where('customers.fullname','like', '%' . $request->customer_name . '%');
                }
        
                if ($request->customer_id) {
                    $query->where('customers.id', $request->customer_id);
                }
        
                if ($request->code) {
                    $query->where('firm.code','like', '%' . $request->code . '%');
                }
        
                if ($request->employee_id) {
                    $query->where('sce.employee_id', $request->employee_id);
                }

                if ($request->employee_id_search ?? '') {
                    $query->where('sce.employee_id', $request->employee_id_search);
                }

                if ($request->date_from) {
                    if ($request->date_from && preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $request->date_from)) {
                        $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
                        $query = $query->where('sc.date_accounting', '>=', $date_from);
                    } else {
                        $query = $query->where('sc.date_accounting', '>=', $request->date_from);
                    }
                    
                }
                if ($request->date_to) {
                    if ($request->date_to && preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $request->date_to)) {
                        $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
                        $query = $query->where('sc.date_accounting', '<=', $date_to);
                    } else {
                        $query = $query->where('sc.date_accounting', '<=', $request->date_to);
                    }
                }

                $query = $query->groupBy([
                    'sc.id',
                ]);
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();

        foreach ($firm_contract as $item) {
            $item['link1'] =  "<a href='" . route('settlementContract.show', $item['sc_id']) . "' title='Xem' target='_blank'>" . $item['sc_code']. "</a>";
            $datas->push(collect($item));
        }

        $wr_contract = WrServiceContract::fromSub(function($query) use ($request) {
            $query->select([
                'sc.id as sc_id',
                'sc.code as sc_code',
                'sce.employee_id as created_by',
                'sc.contractable_id as id',
                'sc.contract_code as code',
                'customers.fullname',
                'customers.code as c_code',
                'sce.employee_name as e_fullname',
                'sce.employee_code as e_code',
                DB::raw('sce.commission_sale as settlement_commission_sale'),
                DB::raw('"wr" as contract_type'),
            ])
                ->from('wr_service_contracts as firm')
                ->join('settlement_contracts as sc', function ($join) {
                    $join->on('firm.id', '=', 'sc.contractable_id')
                        ->where('sc.contractable_type', WrServiceContract::class)
                        ->where('sc.status', 5);
                })
                ->join('wr_settlement_contract_details as fscd', function ($join) {
                    $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                        ->where('fscd.type', 2);
                })
                ->join('settlement_contract_departments as scd', 'scd.wr_settlement_contract_detail_id', '=', 'fscd.id')
                ->join('settlement_contract_employees as sce', 'scd.id', '=', 'sce.settlement_contract_department_id')
                ->join('customers', 'customers.id', '=', 'sc.customer_id');
                if ($request->typeName == 1) {
                    $query = $query->where('sc.department_id', $request->id);
                }
                if ($request->typeName == 2) {
                    $query = $query->where('sc.created_by', $request->id);
                }
                if ($request->employee_id_search ?? '') {
                    $query->where('sce.employee_id', $request->employee_id_search);
                }
                if ($request->customer_name) {
                    $query->where('customers.fullname','like', '%' . $request->customer_name . '%');
                }
        
                if ($request->customer_id) {
                    $query->where('customers.id', $request->customer_id);
                }
        
                if ($request->code) {
                    $query->where('firm.code','like', '%' . $request->code . '%');
                }
                if ($request->employee_id) {
                    $query->where('sce.employee_id', $request->employee_id);
                }

                if ($request->date_from) {
                    $query = $query->where('sc.date_accounting', '>=', $request->date_from);
                }
                if ($request->date_to) {
                    $query = $query->where('sc.date_accounting', '<=', $request->date_to);
                }
                $query = $query->groupBy([
                    'sc.id',
                ]);
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();

        foreach ($wr_contract as $item) {
            $item['link'] =  "<a href='" . route('WarrantyRepairContracts.show', $item['id']) . "' title='Xem' target='_blank'>" . $item['code']. "</a>";
            $item['link1'] =  "<a href='" . route('settlementContract.show', $item['sc_id']) . "' title='Xem' target='_blank'>" . $item['sc_code']. "</a>";
            $datas->push(collect($item));
        }
        return $datas;
    }

    public function filterModal($request, $query, $prefix = '') {
        if ($request->customer_name) {
            $query->where('customers.fullname','like', '%' . $request->customer_name . '%');
        }

        if ($request->customer_id) {
            $query->where('customers.id', $request->customer_id);
        }

        if ($request->code) {
            $query->where($prefix.'.code','like', '%' . $request->code . '%');
        }

        if ($request->employee_id) {
            $query->where($prefix.'.created_by', $request->employee_id);
        }

        return $query;
    }

    public function filterModalSearch ($request, $query, $prefix = '') {
        if ($request->customer_name) {
            $query->where('customers.fullname','like', '%' . $request->customer_name . '%');
        }

        if ($request->customer_id) {
            $query->where('customers.id', $request->customer_id);
        }

        if ($request->code) {
            $query->where($prefix.'.code','like', '%' . $request->code . '%');
        }

        if ($request->employee_id) {
            $query->where('fe.employee_id', $request->employee_id);
        }

        return $query;
    }


    public function getTable($data, $type)
    {
        $rows = '';
        foreach ($data['data'] as $index => $department) {
            $rows .= '<tr style="font-size:17px;">';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (isset($department['total_product_before_vat']) && $department['total_product_before_vat'] != 0 ? formatCurrency($department['total_product_before_vat']) : '-') .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (isset($department['total_actual_revenue']) && $department['total_actual_revenue'] != 0 ? formatCurrency($department['total_actual_revenue']) : '-') .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (isset($department['commission_sale']) && $department['commission_sale'] != 0 ? formatCurrency($department['commission_sale']) : '-') .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (isset($department['settlement_commission_sale']) && $department['settlement_commission_sale'] != 0 ? formatCurrency($department['settlement_commission_sale']) : '-') .'</b></td>';
            $rows .= '</tr>';
            foreach ($department['employee'] as $employeeIndex => $employee) {
                $rows .= '<tr style="font-size:15px;">';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($employeeIndex + 1) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $employee['fullname'] ).'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'. (isset($employee['total_product_before_vat']) && $employee['total_product_before_vat'] != 0 ? formatCurrency($employee['total_product_before_vat']) : '-') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'. (isset($employee['total_actual_revenue']) && $employee['total_actual_revenue'] != 0 ? formatCurrency($employee['total_actual_revenue']) : '-') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'. (isset($employee['commission_sale']) && $employee['commission_sale'] != 0 ? formatCurrency($employee['commission_sale']) : '-') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'. (isset($employee['settlement_commission_sale']) && $employee['settlement_commission_sale'] != 0 ? formatCurrency($employee['settlement_commission_sale']) : '-') .'</td>';
                $rows .= '</tr>';
            }
        }

        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 220px"><b>Nhân viên</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 150px"><b>Tổng giá trị hợp đồng trước thuế</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Doanh số xuất hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>DSTC HĐ có hiệu lực</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>DSTC HĐ quyết toán</b></td>
                </tr>
                <tr style="font-size:17px;">
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center" colspan="2"><b>TỔNG CỘNG</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['total_product_before_vat']) != 0 ? formatCurrency($data['summary']['total_product_before_vat']) : '-') .'</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['total_actual_revenue']) != 0 ? formatCurrency($data['summary']['total_actual_revenue']) : '-') .'</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['commission_sale']) != 0 ? formatCurrency($data['summary']['commission_sale']) : '-') .'</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['settlement_commission_sale']) != 0 ? formatCurrency($data['summary']['settlement_commission_sale']) : '-') .'</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public function getTable4Export($data, $type)
    {
        $rows = '';
        foreach ($data['data'] as $index => $department) {
            $rows .= '<tr style="font-size:17px;">';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (isset($department['total_product_before_vat']) && $department['total_product_before_vat'] != 0 ? $department['total_product_before_vat'] : '-') .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (isset($department['total_actual_revenue']) && $department['total_actual_revenue'] != 0 ? $department['total_actual_revenue'] : '-') .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (isset($department['commission_sale']) && $department['commission_sale'] != 0 ? $department['commission_sale'] : '-') .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (isset($department['settlement_commission_sale']) && $department['settlement_commission_sale'] != 0 ? $department['settlement_commission_sale'] : '-') .'</b></td>';
            $rows .= '</tr>';
            foreach ($department['employee'] as $employeeIndex => $employee) {
                $rows .= '<tr style="font-size:15px;">';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($employeeIndex + 1) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $employee['fullname'] ).'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'. (isset($employee['total_product_before_vat']) && $employee['total_product_before_vat'] != 0 ? $employee['total_product_before_vat'] : '-') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'. (isset($employee['total_actual_revenue']) && $employee['total_actual_revenue'] != 0 ? $employee['total_actual_revenue'] : '-') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'. (isset($employee['commission_sale']) && $employee['commission_sale'] != 0 ? $employee['commission_sale'] : '-') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'. (isset($employee['settlement_commission_sale']) && $employee['settlement_commission_sale'] != 0 ? $employee['settlement_commission_sale'] : '-') .'</td>';
                $rows .= '</tr>';
            }
        }

        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 220px"><b>Nhân viên</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 150px"><b>Tổng giá trị hợp đồng trước thuế</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Doanh số xuất hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>DSTC HĐ có hiệu lực</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>DSTC HĐ quyết toán</b></td>
                </tr>
                <tr style="font-size:17px;">
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center" colspan="2"><b>TỔNG CỘNG</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['total_product_before_vat']) != 0 ? $data['summary']['total_product_before_vat'] : '-') .'</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['total_actual_revenue']) != 0 ? $data['summary']['total_actual_revenue'] : '-') .'</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['commission_sale']) != 0 ? $data['summary']['commission_sale'] : '-') .'</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['settlement_commission_sale']) != 0 ? $data['summary']['settlement_commission_sale'] : '-') .'</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
    public function getTableDetail($data, $summary, $type)
    {
        if ($type == 1) {
            $rows = '';
            foreach ($data as $index => $item) {
                $rows .= '<tr style="font-size:15px;">';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;">'. ($index + 1) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['code']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['c_code']).' - '.str_replace('&', ' &amp; ', $item['fullname']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['e_code']).' - '.str_replace('&', ' &amp; ', $item['e_fullname']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. (isset($item['total_product_before_vat']) && $item['total_product_before_vat'] != 0 ? formatCurrency($item['total_product_before_vat']) : '-') .'</td>';
                $rows .= '</tr>';
            }

            $result = '<table style="width: 100%; table-layout: auto;">
                <thead>
                    <tr>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 220px"><b>Hợp đồng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 280px"><b>Khách hàng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 180px"><b>Nhân viên</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Giá trị trước thuế</b></td>
                    </tr>
                    <tr style="font-size:17px;">
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center" colspan="4"><b>TỔNG CỘNG</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($summary['total_product_before_vat']) != 0 ? formatCurrency($summary['total_product_before_vat']) : '-') .'</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '</tbody>
            </table>';
        }
        if ($type == 2) {
            $rows = '';
            foreach ($data as $index => $item) {
                $rows .= '<tr style="font-size:15px;">';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;">'. ($index + 1) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['code']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['c_code']).' - '.str_replace('&', ' &amp; ', $item['fullname']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['e_code']).' - '.str_replace('&', ' &amp; ', $item['e_fullname']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. (isset($item['total_actual_revenue']) && $item['total_actual_revenue'] != 0 ? formatCurrency($item['total_actual_revenue']) : '-') .'</td>';
                $rows .= '</tr>';
            }

            $result = '<table style="width: 100%; table-layout: auto;">
                <thead>
                    <tr>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 220px"><b>Hợp đồng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 280px"><b>Khách hàng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 180px"><b>Nhân viên</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Doanh số xuất hàng</b></td>
                    </tr>
                    <tr style="font-size:17px;">
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center" colspan="4"><b>TỔNG CỘNG</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($summary['total_actual_revenue']) != 0 ? formatCurrency($summary['total_actual_revenue']) : '-') .'</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '</tbody>
            </table>';
        }
        if ($type == 3) {
            $rows = '';
            foreach ($data as $index => $item) {
                $rows .= '<tr style="font-size:15px;">';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;">'. ($index + 1) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['code']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['c_code']).' - '.str_replace('&', ' &amp; ', $item['fullname']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['e_code']).' - '.str_replace('&', ' &amp; ', $item['e_fullname']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. (isset($item['commission_sale']) && $item['commission_sale'] != 0 ? formatCurrency($item['commission_sale']) : '-') .'</td>';
                $rows .= '</tr>';
            }

            $result = '<table style="width: 100%; table-layout: auto;">
                <thead>
                    <tr>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 220px"><b>Hợp đồng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 280px"><b>Khách hàng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 180px"><b>Nhân viên</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>DSTC</b></td>
                    </tr>
                    <tr style="font-size:17px;">
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center" colspan="4"><b>TỔNG CỘNG</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($summary['commission_sale']) != 0 ? formatCurrency($summary['commission_sale']) : '-') .'</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '</tbody>
            </table>';
        }
        if ($type == 4) {
            $rows = '';
            foreach ($data as $index => $item) {
                $rows .= '<tr style="font-size:15px;">';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;">'. ($index + 1) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['sc_code']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['code']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['c_code']).' - '.str_replace('&', ' &amp; ', $item['fullname']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['e_code']).' - '.str_replace('&', ' &amp; ', $item['e_fullname']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. (isset($item['settlement_commission_sale']) && $item['settlement_commission_sale'] != 0 ? formatCurrency($item['settlement_commission_sale']) : '-') .'</td>';
                $rows .= '</tr>';
            }

            $result = '<table style="width: 100%; table-layout: auto;">
                <thead>
                    <tr>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Số quyết toán</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 220px"><b>Hợp đồng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 280px"><b>Khách hàng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 180px"><b>Nhân viên</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>DSTC</b></td>
                    </tr>
                    <tr style="font-size:17px;">
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center" colspan="5"><b>TỔNG CỘNG</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($summary['settlement_commission_sale']) != 0 ? formatCurrency($summary['settlement_commission_sale']) : '-') .'</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '</tbody>
            </table>';
        }

        return $result;
    }

    public function getTableDetail4Excel($data, $summary, $type)
    {
        if ($type == 1) {
            $rows = '';
            foreach ($data as $index => $item) {
                $rows .= '<tr style="font-size:15px;">';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;">'. ($index + 1) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['code']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['c_code']).' - '.str_replace('&', ' &amp; ', $item['fullname']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['e_code']).' - '.str_replace('&', ' &amp; ', $item['e_fullname']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. (isset($item['total_product_before_vat']) && $item['total_product_before_vat'] != 0 ? $item['total_product_before_vat'] : '-') .'</td>';
                $rows .= '</tr>';
            }

            $result = '<table style="width: 100%; table-layout: auto;">
                <thead>
                    <tr>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 220px"><b>Hợp đồng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 280px"><b>Khách hàng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 180px"><b>Nhân viên</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Giá trị trước thuế</b></td>
                    </tr>
                    <tr style="font-size:17px;">
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center" colspan="4"><b>TỔNG CỘNG</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($summary['total_product_before_vat']) != 0 ? $summary['total_product_before_vat'] : '-') .'</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '</tbody>
            </table>';
        }
        if ($type == 2) {
            $rows = '';
            foreach ($data as $index => $item) {
                $rows .= '<tr style="font-size:15px;">';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;">'. ($index + 1) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['code']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['c_code']).' - '.str_replace('&', ' &amp; ', $item['fullname']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['e_code']).' - '.str_replace('&', ' &amp; ', $item['e_fullname']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. (isset($item['total_actual_revenue']) && $item['total_actual_revenue'] != 0 ? $item['total_actual_revenue'] : '-') .'</td>';
                $rows .= '</tr>';
            }

            $result = '<table style="width: 100%; table-layout: auto;">
                <thead>
                    <tr>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 220px"><b>Hợp đồng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 280px"><b>Khách hàng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 180px"><b>Nhân viên</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Doanh số xuất hàng</b></td>
                    </tr>
                    <tr style="font-size:17px;">
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center" colspan="4"><b>TỔNG CỘNG</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($summary['total_actual_revenue']) != 0 ? $summary['total_actual_revenue'] : '-') .'</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '</tbody>
            </table>';
        }
        if ($type == 3) {
            $rows = '';
            foreach ($data as $index => $item) {
                $rows .= '<tr style="font-size:15px;">';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;">'. ($index + 1) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['code']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['c_code']).' - '.str_replace('&', ' &amp; ', $item['fullname']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['e_code']).' - '.str_replace('&', ' &amp; ', $item['e_fullname']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. (isset($item['commission_sale']) && $item['commission_sale'] != 0 ? $item['commission_sale'] : '-') .'</td>';
                $rows .= '</tr>';
            }

            $result = '<table style="width: 100%; table-layout: auto;">
                <thead>
                    <tr>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 220px"><b>Hợp đồng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 280px"><b>Khách hàng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 180px"><b>Nhân viên</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>DSTC</b></td>
                    </tr>
                    <tr style="font-size:17px;">
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center" colspan="4"><b>TỔNG CỘNG</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($summary['commission_sale']) != 0 ? $summary['commission_sale'] : '-') .'</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '</tbody>
            </table>';
        }
        if ($type == 4) {
            $rows = '';
            foreach ($data as $index => $item) {
                $rows .= '<tr style="font-size:15px;">';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;">'. ($index + 1) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['sc_code']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['code']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['c_code']).' - '.str_replace('&', ' &amp; ', $item['fullname']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['e_code']).' - '.str_replace('&', ' &amp; ', $item['e_fullname']). '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. (isset($item['settlement_commission_sale']) && $item['settlement_commission_sale'] != 0 ? $item['settlement_commission_sale'] : '-') .'</td>';
                $rows .= '</tr>';
            }

            $result = '<table style="width: 100%; table-layout: auto;">
                <thead>
                    <tr>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Số quyết toán</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 220px"><b>Hợp đồng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 280px"><b>Khách hàng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 180px"><b>Nhân viên</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>DSTC</b></td>
                    </tr>
                    <tr style="font-size:17px;">
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center" colspan="5"><b>TỔNG CỘNG</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($summary['settlement_commission_sale']) != 0 ? $summary['settlement_commission_sale'] : '-') .'</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '</tbody>
            </table>';
        }

        return $result;
    }
}
