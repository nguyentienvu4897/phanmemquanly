<?php
namespace App\Services\Reports;

use App\Model\Common\Province;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Plan\Market\MarketCompanyPlan;
use App\Model\Plan\Market\MarketDepartmentPlan;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PlanDepartmentGroupCustomerReportService {

    public static function getPlanDepartmentReportSearchData($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        // Get Market Plan
        $marketPlanGroupCustomer = self::getMarketPlanGroupCustomers($request, $permissions);
        $marketPlanDepartment = self::getMarketPlanDepartmentGroupCustomers($request, $permissions);
        $marketPlanCustomerGroupCustomer = self::getMarketPlanCustomerGroupCustomers($request, $permissions);
        $marketPlanEmpl = self::getMarketPlanEmployeeGroupCustomers($request, $permissions);
        $datas = new Collection();
        $group = new Collection();
        $department = new Collection();
        $employee = new Collection();
        $customer = new Collection();
        self::getMarketEmplementGroupCustomers($group, $request, $permissions);
        self::getMarketEmplementCustomerGroupCustomers($customer, $request, $permissions);
        self::getMarketEmplementDepartmentGroupCustomers($department, $request, $permissions);
        self::getMarketEmplementEmployeeGroupCustomers($employee, $request, $permissions);

        $datas = static::getProcessMarket($marketPlanGroupCustomer, $group, 'customer_group_id');
        $datas = $datas->map(function ($groupCus) use ($marketPlanCustomerGroupCustomer, $marketPlanDepartment, $marketPlanEmpl, $customer, $department, $employee) {
            $marketPlanDepartmentArry = $marketPlanDepartment->toArray();
            $el_plan = collect($marketPlanDepartmentArry)
                ->where('customer_group_id', $groupCus['customer_group_id'])
                ->values();
            $el_elmt = $department
                ->where('customer_group_id', $groupCus['customer_group_id'])
                ->values();
            $department_after_ary = static::getProcessMarket($el_plan, $el_elmt, 'department_id');
            $groupCus['department'] = $department_after_ary;
            $groupCus['department']->map(function ($de) use ($marketPlanCustomerGroupCustomer, $marketPlanEmpl, $customer, $employee) {
                    $marketPlanEmplAry = $marketPlanEmpl->toArray();
                    $el_plan = collect($marketPlanEmplAry)
                        ->where('customer_group_id', $de['customer_group_id'])
                        ->where('department_id', $de['department_id'])
                        ->values();
                    $el_elmt = $employee
                        ->where('customer_group_id', $de['customer_group_id'])
                        ->where('department_id', $de['department_id'])
                        ->values();
                    $eml_after_ary = static::getProcessMarket($el_plan, $el_elmt, 'created_by');
                    $de['employee'] = $eml_after_ary;
                $de['employee']->map(function ($e) use ($marketPlanCustomerGroupCustomer, $customer) {
                    $marketPlanCustomerGroupCustomerAry = $marketPlanCustomerGroupCustomer->toArray();
                    $el_plan = collect($marketPlanCustomerGroupCustomerAry)
                        ->where('customer_group_id', $e['customer_group_id'])
                        ->where('department_id', $e['department_id'])
                        ->where('created_by', $e['created_by'])
                        ->values();
                    $el_elmt = $customer
                        ->where('customer_group_id', $e['customer_group_id'])
                        ->where('department_id', $e['department_id'])
                        ->where('created_by', $e['created_by'])
                        ->values();
                    $customer_after_ary = static::getProcessMarket($el_plan, $el_elmt, 'customer_id');
                    $e['customer'] = $customer_after_ary;
                    return $e;
                });
                return $de;
            });
            return $groupCus;
        });
        return $datas;
    }

    public static function getPlanDepartmentEmployeeReportSearchData($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        // Get Market Plan
        $marketPlanGroupCustomer = self::getMarketPlanGroupCustomers($request, $permissions);
        $marketPlanCustomerGroupCustomer = self::getMarketPlanCustomerGroupCustomers($request, $permissions);
        $marketPlanEmpl = self::getMarketPlanEmployeeGroupCustomers($request, $permissions);
        $datas = new Collection();
        $group = new Collection();
        $customer = new Collection();
        self::getMarketEmplementGroupCustomers($group, $request, $permissions);
        self::getMarketEmplementCustomerGroupCustomers($customer, $request, $permissions);
        $employee = new Collection();
        self::getMarketEmplementEmployeeGroupCustomers($employee, $request, $permissions);
        $datas = static::getProcessMarket($marketPlanGroupCustomer, $group, 'customer_group_id');
        $datas = $datas->map(function ($groupCus) use ($marketPlanCustomerGroupCustomer, $marketPlanEmpl, $customer, $employee) {
                $marketPlanEmplAry = $marketPlanEmpl->toArray();
                $el_plan = collect($marketPlanEmplAry)
                    ->where('customer_group_id', $groupCus['customer_group_id'])
                    ->values();
                $el_elmt = $employee
                    ->where('customer_group_id', $groupCus['customer_group_id'])
                    ->values();
                $eml_after_ary = static::getProcessMarket($el_plan, $el_elmt, 'created_by');
                $groupCus['employee'] = $eml_after_ary;
                $groupCus['employee']->map(function ($e) use ($marketPlanCustomerGroupCustomer, $customer) {
                $marketPlanCustomerGroupCustomerAry = $marketPlanCustomerGroupCustomer->toArray();
                $el_plan = collect($marketPlanCustomerGroupCustomerAry)
                    ->where('customer_group_id', $e['customer_group_id'])
                    ->where('created_by', $e['created_by'])
                    ->values();
                $el_elmt = $customer
                    ->where('customer_group_id', $e['customer_group_id'])
                    ->where('created_by', $e['created_by'])
                    ->values();
                $customer_after_ary = static::getProcessMarket($el_plan, $el_elmt, 'customer_id');
                $e['customer'] = $customer_after_ary;
                return $e;
            });
            return $groupCus;
        });
        return $datas;
    }

    public static function getMarketEmplementGroupCustomers(&$group, $request, $permissions) {
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function($query) use ($request, $permissions) {
            $query->from('firm_quotations as f')
                ->select(
                    'c.customer_group_id',
                    'c.name',
                    DB::raw('JSON_ARRAYAGG(f.customer_id) as number_customer'),
                    DB::raw('JSON_ARRAYAGG(f.id) as quotations_id'),
                    DB::raw('SUM(f.total_after_vat) as e_product_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_product_order_quantity'),
                )
                ->joinSub(function ($q) {
                    $q->select('c.id as c_id', 'c.fullname', 'cg.name', 'chg.customer_group_id')
                        ->from('customers as c')
                        ->join('customer_has_groups as chg', 'c.id', '=', 'chg.customer_id')
                        ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id');
                }, 'c', 'c.c_id', '=', 'f.customer_id')
                ->where(function($q)     {
                    $q->where('f.status', FirmQuotation::DA_DUYET)
                        ->orWhere('f.status', FirmQuotation::DA_LAP_HD)
                        ->orWhere('f.status', FirmQuotation::KHONG_HIEU_LUC);
                });
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy('c.customer_group_id');
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();

        foreach ($firm_quotations as $item) {
            $quotations_id = json_decode($item['quotations_id'], true);
            $number_customer = json_decode($item['number_customer'], true);
            unset($item['number_customer']);
            $item['e_number_customer_ary'] = array_values(array_filter(array_unique($number_customer),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer'] = count($item['e_number_customer_ary']);
            $item['quotations_id'] = $quotations_id;
            $item['wr_id'] = [];
            $item['e_service_order_quantity_value'] = 0;
            $item['e_service_order_quantity'] = 0;
            $group->push(collect($item));
        }

        $wr_quotations = WrServiceQuotation::fromSub(function($query) use ($request, $permissions) {
            $query->from('wr_service_quotations as f')
                ->select(
                    'c.customer_group_id',
                    'c.name',
                    DB::raw('JSON_ARRAYAGG(f.customer_id) as number_customer'),
                    DB::raw('JSON_ARRAYAGG(f.id) as wr_id'),
                    DB::raw('SUM(f.total_after_vat) as e_service_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_service_order_quantity'),
                )
                ->joinSub(function ($q) {
                    $q->select('c.id as c_id', 'c.fullname', 'cg.name', 'chg.customer_group_id')
                        ->from('customers as c')
                        ->join('customer_has_groups as chg', 'c.id', '=', 'chg.customer_id')
                        ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id');
                }, 'c', 'c.c_id', '=', 'f.customer_id')
                ->where(function($q) {
                    $q->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_INVALID);
                });
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy('c.customer_group_id');
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();
        foreach ($wr_quotations as $item) {
            // check type
            $wr_id = json_decode($item['wr_id'], true);
            $number_customer = json_decode($item['number_customer'], true);
            unset($item['number_customer']);
            $item['e_number_customer_ary'] = array_values(array_filter(array_unique($number_customer),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer'] = count($item['e_number_customer_ary']);
            $item['wr_id'] = $wr_id ?? [];
            self::pushDatasCustomerGroup($group, $item);
        }
        return;
    }

    public static function getMarketEmplementCustomerGroupCustomers(&$customer, $request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function($query) use ($request, $permissions) {
            $query->from('firm_quotations as f')
                ->select(
                    'c.customer_group_id',
                    'f.department_id',
                    'f.created_by',
                    'f.customer_id',
                    'c.fullname as customer_name',
                    'c.code as customer_code',
                    DB::raw('JSON_ARRAYAGG(f.customer_id) as number_customer'),
                    DB::raw('JSON_ARRAYAGG(f.id) as quotations_id'),
                    DB::raw('SUM(f.total_after_vat) as e_product_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_product_order_quantity')
                )
                ->joinSub(function ($q) {
                    $q->select('c.id as c_id', 'c.fullname','c.code', 'cg.name', 'chg.customer_group_id')
                        ->from('customers as c')
                        ->join('customer_has_groups as chg', 'c.id', '=', 'chg.customer_id')
                        ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id');
                }, 'c', 'c.c_id', '=', 'f.customer_id')
                ->where(function($q)     {
                    $q->where('f.status', FirmQuotation::DA_DUYET)
                        ->orWhere('f.status', FirmQuotation::DA_LAP_HD)
                        ->orWhere('f.status', FirmQuotation::KHONG_HIEU_LUC);
                });
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'f.customer_id',
                'f.created_by',
                'f.department_id',
                'c.customer_group_id'
            ]);
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();

        foreach ($firm_quotations as $item) {
            $quotations_id = json_decode($item['quotations_id'], true);
            $number_customer = json_decode($item['number_customer'], true);
            unset($item['number_customer']);
            $item['e_number_customer_ary'] = array_values(array_filter(array_unique($number_customer),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer'] = count($item['e_number_customer_ary']);
            $item['quotations_id'] = $quotations_id;
            $item['wr_id'] = [];
            $item['e_service_order_quantity_value'] = 0;
            $item['e_service_order_quantity'] = 0;
            $customer->push(collect($item));
        }

        $wr_quotations = WrServiceQuotation::fromSub(function($query) use ($request, $permissions) {
            $query->from('wr_service_quotations as f')
                ->select(
                    'c.customer_group_id',
                    'f.department_id',
                    'f.created_by',
                    'f.customer_id',
                    'c.fullname as customer_name',
                    'c.code as customer_code',
                    DB::raw('JSON_ARRAYAGG(f.customer_id) as number_customer'),
                    DB::raw('JSON_ARRAYAGG(f.id) as wr_id'),
                    DB::raw('SUM(f.total_after_vat) as e_service_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_service_order_quantity')
                )
                ->joinSub(function ($q) {
                    $q->select('c.id as c_id', 'c.fullname','c.code', 'cg.name', 'chg.customer_group_id')
                        ->from('customers as c')
                        ->join('customer_has_groups as chg', 'c.id', '=', 'chg.customer_id')
                        ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id');
                }, 'c', 'c.c_id', '=', 'f.customer_id')
                ->where(function($q) {
                    $q->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_INVALID);
                });
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'f.customer_id',
                'f.created_by',
                'f.department_id',
                'c.customer_group_id'
            ]);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();
        foreach ($wr_quotations as $item) {
            // check type
            $wr_id = json_decode($item['wr_id'], true);
            $number_customer = json_decode($item['number_customer'], true);
            unset($item['number_customer']);
            $item['e_number_customer_ary'] = array_values(array_filter(array_unique($number_customer),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer'] = count($item['e_number_customer_ary']);
            $item['wr_id'] = $wr_id ?? [];
            self::pushDatasCustomerCustomerGroup($customer, $item);
        }
    }

    public static function getMarketEmplementDepartmentGroupCustomers(&$department, $request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function($query) use ($request, $permissions) {
            $query->from('firm_quotations as f')
                ->select(
                    'c.customer_group_id',
                    'f.department_id',
                    'departments.name',
                    DB::raw('JSON_ARRAYAGG(f.customer_id) as number_customer'),
                    DB::raw('JSON_ARRAYAGG(f.id) as quotations_id'),
                    DB::raw('SUM(f.total_after_vat) as e_product_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_product_order_quantity')
                )
                ->join('departments', 'departments.id', '=', 'f.department_id')
                ->joinSub(function ($q) {
                    $q->select('c.id as c_id', 'c.fullname', 'cg.name', 'chg.customer_group_id')
                        ->from('customers as c')
                        ->join('customer_has_groups as chg', 'c.id', '=', 'chg.customer_id')
                        ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id');
                }, 'c', 'c.c_id', '=', 'f.customer_id')
                ->where(function($q)     {
                    $q->where('f.status', FirmQuotation::DA_DUYET)
                        ->orWhere('f.status', FirmQuotation::DA_LAP_HD)
                        ->orWhere('f.status', FirmQuotation::KHONG_HIEU_LUC);
                });
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'f.department_id',
                'c.customer_group_id'
            ]);
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();

        foreach ($firm_quotations as $item) {
            $quotations_id = json_decode($item['quotations_id'], true);
            $number_customer = json_decode($item['number_customer'], true);
            unset($item['number_customer']);
            $item['e_number_customer_ary'] = array_values(array_filter(array_unique($number_customer),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer'] = count($item['e_number_customer_ary']);
            $item['quotations_id'] = $quotations_id;
            $item['wr_id'] = [];
            $item['e_service_order_quantity_value'] = 0;
            $item['e_service_order_quantity'] = 0;
            $department->push(collect($item));
        }

        $wr_quotations = WrServiceQuotation::fromSub(function($query) use ($request, $permissions) {
            $query->from('wr_service_quotations as f')
                ->select(
                    'c.customer_group_id',
                    'f.department_id',
                    'departments.name',
                    DB::raw('JSON_ARRAYAGG(f.id) as wr_id'),
                    DB::raw('JSON_ARRAYAGG(f.customer_id) as number_customer'),
                    DB::raw('SUM(f.total_after_vat) as e_service_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_service_order_quantity'),
                )
                ->join('departments', 'departments.id', '=', 'f.department_id')
                ->joinSub(function ($q) {
                    $q->select('c.id as c_id', 'c.fullname', 'cg.name', 'chg.customer_group_id')
                        ->from('customers as c')
                        ->join('customer_has_groups as chg', 'c.id', '=', 'chg.customer_id')
                        ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id');
                }, 'c', 'c.c_id', '=', 'f.customer_id')
                ->where(function($q) {
                    $q->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_INVALID);
                });
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'f.department_id',
                'c.customer_group_id'
            ]);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();
        foreach ($wr_quotations as $item) {
            // check type
            $wr_id = json_decode($item['wr_id'], true);
            $number_customer = json_decode($item['number_customer'], true);
            unset($item['number_customer']);
            $item['e_number_customer_ary'] = array_values(array_filter(array_unique($number_customer),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer'] = count($item['e_number_customer_ary']);
            $item['wr_id'] = $wr_id ?? [];
            self::pushDatasDepartmentCustomerGroup($department, $item);
        }
        return;
    }

    public static function getMarketEmplementEmployeeGroupCustomers(&$employee, $request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function($query) use ($request, $permissions) {
            $query->from('firm_quotations as f')
                ->select(
                    'c.customer_group_id',
                    'f.department_id',
                    'f.created_by',
                    'ef.fullname',
                    DB::raw('JSON_ARRAYAGG(f.id) as quotations_id'),
                    DB::raw('JSON_ARRAYAGG(f.customer_id) as number_customer'),
                    DB::raw('SUM(f.total_after_vat) as e_product_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_product_order_quantity')
                )
                ->leftJoin('employees as e', 'e.id', '=', 'f.created_by')
                ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                ->joinSub(function ($q) {
                    $q->select('c.id as c_id', 'c.fullname', 'cg.name', 'chg.customer_group_id')
                        ->from('customers as c')
                        ->join('customer_has_groups as chg', 'c.id', '=', 'chg.customer_id')
                        ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id');
                }, 'c', 'c.c_id', '=', 'f.customer_id')
                ->where(function($q)     {
                    $q->where('f.status', FirmQuotation::DA_DUYET)
                        ->orWhere('f.status', FirmQuotation::DA_LAP_HD)
                        ->orWhere('f.status', FirmQuotation::KHONG_HIEU_LUC);
                });
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'f.created_by',
                'f.department_id',
                'c.customer_group_id'
            ]);
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();

        foreach ($firm_quotations as $item) {
            $quotations_id = json_decode($item['quotations_id'], true);
            $number_customer = json_decode($item['number_customer'], true);
            unset($item['number_customer']);
            $item['e_number_customer_ary'] = array_values(array_filter(array_unique($number_customer),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer'] = count($item['e_number_customer_ary']);
            $item['quotations_id'] = $quotations_id;
            $item['wr_id'] = [];
            $item['e_service_order_quantity_value'] = 0;
            $item['e_service_order_quantity'] = 0;
            $employee->push(collect($item));
        }

        $wr_quotations = WrServiceQuotation::fromSub(function($query) use ($request, $permissions) {
            $query->from('wr_service_quotations as f')
                ->select(
                    'c.customer_group_id',
                    'f.department_id',
                    'f.created_by',
                    'ef.fullname',
                    DB::raw('JSON_ARRAYAGG(f.customer_id) as number_customer'),
                    DB::raw('JSON_ARRAYAGG(f.id) as wr_id'),
                    DB::raw('SUM(f.total_after_vat) as e_service_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_service_order_quantity')
                )
                ->leftJoin('employees as e', 'e.id', '=', 'f.created_by')
                ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                ->joinSub(function ($q) {
                    $q->select('c.id as c_id', 'c.fullname', 'cg.name', 'chg.customer_group_id')
                        ->from('customers as c')
                        ->join('customer_has_groups as chg', 'c.id', '=', 'chg.customer_id')
                        ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id');
                }, 'c', 'c.c_id', '=', 'f.customer_id')
                ->where(function($q) {
                    $q->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_INVALID);
                });
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'f.created_by',
                'f.department_id',
                'c.customer_group_id'
            ]);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();
        foreach ($wr_quotations as $item) {
            // check type
            $wr_id = json_decode($item['wr_id'], true);
            $number_customer = json_decode($item['number_customer'], true);
            unset($item['number_customer']);
            $item['e_number_customer_ary'] = array_values(array_filter(array_unique($number_customer),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer'] = count($item['e_number_customer_ary']);
            $item['wr_id'] = $wr_id ?? [];
            self::pushDatasEmployeeCustomerGroup($employee, $item);
        }
        return;
    }

    public static function getMarketPlanGroupCustomers($request, $permissions) {
        $sortColumn = $request->sortColumn;
        $order = $request->sortOrder ?? 'DESC';
        return MarketCompanyPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'cus.customer_group_id',
                'cus.name',
                'c.created_at',
                DB::raw('JSON_ARRAYAGG(cu.customer_id) as number_customer'),
                DB::raw('CASE WHEN cu.customer_id is null THEN COUNT(DISTINCT cu.customer_name) ELSE 0 END as number_customer_name'),
                DB::raw('SUM(cu.product_order_quantity) as product_order_quantity'),
                DB::raw('SUM(cu.product_order_quantity_value) as product_order_quantity_value'),
                DB::raw('SUM(cu.service_order_quantity) as service_order_quantity'),
                DB::raw('SUM(cu.service_order_quantity_value) as service_order_quantity_value'),
                DB::raw('SUM(cu.total_order_quantity) as total_order_quantity'),
                DB::raw('SUM(cu.total_order_quantity_value) as total_order_quantity_value')
            ])
            ->from('market_company_plans as c')
            ->join('market_department_plans as d', 'd.market_company_plan_id', '=', 'c.id')
            ->join('market_employee_plans as e', 'e.market_department_plan_id', '=', 'd.id')
            ->join('market_employee_plan_months as m', 'm.market_employee_plan_id', '=', 'e.id')
            ->join('market_employee_plan_provinces as p', 'p.market_employee_plan_month_id', '=', 'm.id')
            ->join('market_employee_plan_customers as cu', 'cu.market_employee_plan_province_id', '=', 'p.id')
            ->joinSub(function ($q) {
                $q->select('c.id', 'c.fullname', 'cg.name', 'chg.customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', '=', 'chg.customer_id')
                    ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id');
            }, 'cus', 'cus.id', '=', 'cu.customer_id')
            ->where('c.status', MarketCompanyPlan::DA_DUYET);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy('cus.customer_group_id');
        }, 'sub')
        ->select(['*'])
        ->orderBy($sortColumn, $order)
        ->get();
    }

    public static function getMarketPlanCustomerGroupCustomers($request, $permissions) {
        $sortColumn = $request->sortColumn;
        $order = $request->sortOrder ?? 'DESC';
        return MarketCompanyPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'cu.customer_name',
                'cu.customer_code',
                'cu.customer_id',
                'cus.customer_group_id',
                'e.created_by',
                'd.department_id',
                'c.created_at',
                DB::raw('JSON_ARRAYAGG(cu.customer_id) as number_customer'),
                DB::raw('CASE WHEN cu.customer_id is null THEN COUNT(DISTINCT cu.customer_name) ELSE 0 END as number_customer_name'),
                DB::raw('SUM(cu.product_order_quantity) as product_order_quantity'),
                DB::raw('SUM(cu.product_order_quantity_value) as product_order_quantity_value'),
                DB::raw('SUM(cu.service_order_quantity) as service_order_quantity'),
                DB::raw('SUM(cu.service_order_quantity_value) as service_order_quantity_value'),
                DB::raw('SUM(cu.total_order_quantity) as total_order_quantity'),
                DB::raw('SUM(cu.total_order_quantity_value) as total_order_quantity_value')
            ])
            ->from('market_company_plans as c')
            ->join('market_department_plans as d', 'd.market_company_plan_id', '=', 'c.id')
            ->join('market_employee_plans as e', 'e.market_department_plan_id', '=', 'd.id')
            ->join('market_employee_plan_months as m', 'm.market_employee_plan_id', '=', 'e.id')
            ->join('market_employee_plan_provinces as p', 'p.market_employee_plan_month_id', '=', 'm.id')
            ->join('market_employee_plan_customers as cu', 'cu.market_employee_plan_province_id', '=', 'p.id')
            ->joinSub(function ($q) {
                $q->select('c.id', 'c.fullname', 'cg.name', 'chg.customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', '=', 'chg.customer_id')
                    ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id');
            }, 'cus', 'cus.id', '=', 'cu.customer_id')
            ->where('c.status', MarketCompanyPlan::DA_DUYET);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy([
                'cu.customer_id',
                'e.created_by',
                'd.department_id',
                'cus.customer_group_id'
            ]);
        }, 'sub')
        ->select(['*'])
        ->orderBy($sortColumn, $order)
        ->get();
    }

    public static function getMarketPlanDepartmentGroupCustomers($request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'province_id';
        $order = $request->sortOrder ?? 'DESC';
        return MarketDepartmentPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'cus.customer_group_id',
                'd.department_id',
                'departments.name',
                'c.approved_time',
                'c.created_at',
                DB::raw('JSON_ARRAYAGG(cu.customer_id) as number_customer'),
                DB::raw('CASE WHEN cu.customer_id is null THEN COUNT(DISTINCT cu.customer_name) ELSE 0 END as number_customer_name'),
                DB::raw('SUM(cu.product_order_quantity) as product_order_quantity'),
                DB::raw('SUM(cu.product_order_quantity_value) as product_order_quantity_value'),
                DB::raw('SUM(cu.service_order_quantity) as service_order_quantity'),
                DB::raw('SUM(cu.service_order_quantity_value) as service_order_quantity_value'),
                DB::raw('SUM(cu.total_order_quantity) as total_order_quantity'),
                DB::raw('SUM(cu.total_order_quantity_value) as total_order_quantity_value'),
            ])
            ->from('market_company_plans as c')
            ->join('market_department_plans as d', 'd.market_company_plan_id', '=', 'c.id')
            ->join('market_employee_plans as e', 'e.market_department_plan_id', '=', 'd.id')
            ->join('market_employee_plan_months as m', 'm.market_employee_plan_id', '=', 'e.id')
            ->join('market_employee_plan_provinces as p', 'p.market_employee_plan_month_id', '=', 'm.id')
            ->join('market_employee_plan_customers as cu', 'cu.market_employee_plan_province_id', '=', 'p.id')
            ->joinSub(function ($q) {
                $q->select('c.id', 'c.fullname', 'cg.name', 'chg.customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', '=', 'chg.customer_id')
                    ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id');
            }, 'cus', 'cus.id', '=', 'cu.customer_id')
            ->join('departments', 'departments.id', '=', 'd.department_id')
            ->where('c.status', MarketCompanyPlan::DA_DUYET);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy([
                'd.department_id',
                'cus.customer_group_id'
            ]);
        }, 'sub')
        ->select(['*'])
        ->orderBy($sortColumn, $order)
        ->get();
    }

    public static function getMarketPlanEmployeeGroupCustomers($request, $permissions) {
        $sortColumn = $request->sortColumn;
        $order = $request->sortOrder ?? 'DESC';
        return MarketDepartmentPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'e.created_by',
                'ef.fullname',
                'cus.customer_group_id',
                'd.department_id',
                'c.approved_time',
                'c.created_at',
                DB::raw('JSON_ARRAYAGG(cu.customer_id) as number_customer'),
                DB::raw('CASE WHEN cu.customer_id is null THEN COUNT(DISTINCT cu.customer_name) ELSE 0 END as number_customer_name'),
                DB::raw('SUM(cu.product_order_quantity) as product_order_quantity'),
                DB::raw('SUM(cu.product_order_quantity_value) as product_order_quantity_value'),
                DB::raw('SUM(cu.service_order_quantity) as service_order_quantity'),
                DB::raw('SUM(cu.service_order_quantity_value) as service_order_quantity_value'),
                DB::raw('SUM(cu.total_order_quantity) as total_order_quantity'),
                DB::raw('SUM(cu.total_order_quantity_value) as total_order_quantity_value'),
            ])
            ->from('market_company_plans as c')
            ->join('market_department_plans as d', 'd.market_company_plan_id', '=', 'c.id')
            ->join('market_employee_plans as e', 'e.market_department_plan_id', '=', 'd.id')
            ->join('market_employee_plan_months as m', 'm.market_employee_plan_id', '=', 'e.id')
            ->join('market_employee_plan_provinces as p', 'p.market_employee_plan_month_id', '=', 'm.id')
            ->join('market_employee_plan_customers as cu', 'cu.market_employee_plan_province_id', '=', 'p.id')
            ->joinSub(function ($q) {
                $q->select('c.id', 'c.fullname', 'cg.name', 'chg.customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', '=', 'chg.customer_id')
                    ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id');
            }, 'cus', 'cus.id', '=', 'cu.customer_id')
            ->leftJoin('employees as ep', 'ep.id', '=', 'e.created_by')
            ->leftJoin('employee_infos as ef', 'ep.employee_info_id', '=', 'ef.id')
            ->where('c.status', MarketCompanyPlan::DA_DUYET);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy([
                'e.created_by',
                'd.department_id',
                'cus.customer_group_id'
            ]);
        }, 'sub')
        ->select(['*'])
        ->orderBy($sortColumn, $order)
        ->get();
    }

    public static function filterSearch($request, $permissions, $query)
    {
        if (isset($request->from_month)) {
            $query->where('m.month', '>=', $request->from_month);
        }
        if (isset($request->to_month)) {
            $query->where('m.month', '<=', $request->to_month);
        }

        if (isset($request->year)) {
            $query->where('m.year', $request->year);
        }

        if ($permissions['is_all_company']) {
        } else if($permissions['is_company']) {
            $query->where('c.company_id', '=', auth()->user()->info->company_id);
        } else if($permissions['is_department']) {
            $query->where('d.department_id', '=', auth()->user()->info->department_id);
        } else if($permissions['is_part']) {
            $query->where('e.part_id', '=', auth()->user()->info->part_id);
        } else {
            $query->where('e.employee_id', '=', auth()->user()->id);
        }

        if ($request->company_id) {
            $query->where('c.company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where('d.department_id', $request->department_id);
        }

        if ($request->part_id) {
            $query->where('e.part_id', $request->part_id);
        }

        if ($request->employee_id) {
            $query->where('e.employee_id', $request->employee_id);
        }

        if ($request->customer_group_id) {
            $query->whereIn('cus.customer_group_id', $request->customer_group_id);
        }
        return $query;
    }

    public static function elementFilterSearch($request, $permissions, $query)
    {
        if (isset($request->from_month)) {
            $query->whereMonth('f.created_at', '>=', $request->from_month);
        }
        if (isset($request->to_month)) {
            $query->whereMonth('f.created_at', '<=', $request->to_month);
        }

        if (isset($request->year)) {
            $query->whereYear('f.created_at', $request->year);
        }

        if ($permissions['is_all_company']) {
        } else if($permissions['is_company']) {
            $query->where('f.company_id', '=', auth()->user()->info->company_id);
        } else if($permissions['is_department']) {
            $query->where('f.department_id', '=', auth()->user()->info->department_id);
        } else if($permissions['is_part']) {
            $query->where('f.part_id', '=', auth()->user()->info->part_id);
        } else {
            $query->where('f.created_by', '=', auth()->user()->id);
        }

        if ($request->company_id) {
            $query->where('f.company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where('f.department_id', $request->department_id);
        }

        if ($request->part_id) {
            $query->where('f.part_id', $request->part_id);
        }

        if ($request->employee_id) {
            $query->where('f.created_by', $request->employee_id);
        }

        if ($request->customer_group_id) {
            $query->whereIn('c.customer_group_id', $request->customer_group_id);
        }

        return $query;
    }

    public static function pushDatasCustomerGroup(&$group, $item) {
        $co = $group->where('customer_group_id', $item['customer_group_id'])->first();
        if ($co) {
            $co['wr_id'] = $item['wr_id'] ;
            $co['e_service_order_quantity'] = $item['e_service_order_quantity'];
            $co['e_service_order_quantity_value'] = $item['e_service_order_quantity_value'];
            $merged_e_number_customer_ary = array_unique(array_merge($co['e_number_customer_ary'] ?? [], $item['e_number_customer_ary']));
            $co['e_number_customer_ary'] = array_values($merged_e_number_customer_ary);
            $co['e_number_customer'] = count($co['e_number_customer_ary']);
        } else {
            $item['quotations_id'] = [];
            $item['e_product_order_quantity_value'] = 0;
            $item['e_product_order_quantity'] = 0;
            $group->push(collect($item));
        }
    }

    public static function pushDatasCustomerCustomerGroup(&$customer, $item) {
        $co = $customer->where('customer_group_id', $item['customer_group_id'])
            ->where('created_by', $item['created_by'])
            ->where('department_id', $item['department_id'])
            ->where('customer_id', $item['customer_id'])
            ->first();
        if ($co) {
            $co['wr_id'] = $item['wr_id'] ;
            $co['e_service_order_quantity'] = $item['e_service_order_quantity'];
            $co['e_service_order_quantity_value'] = $item['e_service_order_quantity_value'];
            $merged_e_number_customer_ary = array_unique(array_merge($co['e_number_customer_ary'] ?? [], $item['e_number_customer_ary']));
            $co['e_number_customer_ary'] = array_values($merged_e_number_customer_ary);
            $co['e_number_customer'] = count($co['e_number_customer_ary']);
        } else {
            $item['quotations_id'] = [];
            $item['e_product_order_quantity_value'] = 0;
            $item['e_product_order_quantity'] = 0;
            $customer->push(collect($item));
        }
    }

    public static function pushDatasDepartmentCustomerGroup(&$department, $item) {
        $co = $department->where('customer_group_id', $item['customer_group_id'])
            ->where('department_id', $item['department_id'])
            ->first();
        if ($co) {
            $co['wr_id'] = $item['wr_id'] ;
            $co['e_service_order_quantity'] = $item['e_service_order_quantity'];
            $co['e_service_order_quantity_value'] = $item['e_service_order_quantity_value'];
            $merged_e_number_customer_ary = array_unique(array_merge($co['e_number_customer_ary'] ?? [], $item['e_number_customer_ary']));
            $co['e_number_customer_ary'] = array_values($merged_e_number_customer_ary);
            $co['e_number_customer'] = count($co['e_number_customer_ary']);
        } else {
            $item['quotations_id'] = [];
            $item['e_product_order_quantity_value'] = 0;
            $item['e_product_order_quantity'] = 0;
            $department->push(collect($item));
        }
    }

    public static function pushDatasEmployeeCustomerGroup(&$employee, $item) {
        $co = $employee->where('customer_group_id', $item['customer_group_id'])
            ->where('department_id', $item['department_id'])
            ->where('created_by', $item['created_by'])
            ->first();
        if ($co) {
            $co['wr_id'] = $item['wr_id'] ;
            $co['e_service_order_quantity'] = $item['e_service_order_quantity'];
            $co['e_service_order_quantity_value'] = $item['e_service_order_quantity_value'];
            $merged_e_number_customer_ary = array_unique(array_merge($co['e_number_customer_ary'] ?? [], $item['e_number_customer_ary']));
            $co['e_number_customer_ary'] = array_values($merged_e_number_customer_ary);
            $co['e_number_customer'] = count($co['e_number_customer_ary']);
        } else {
            $item['quotations_id'] = [];
            $item['e_product_order_quantity_value'] = 0;
            $item['e_product_order_quantity'] = 0;
            $employee->push(collect($item));
        }
    }

    public static function printMarketPlanDepartment($data, $request, $permissions)
    {
        $rows = '';
        if ($permissions['is_all_company'] || $permissions['is_company'] || $permissions['is_department'] || $permissions['is_part']) {
            foreach ($data['data'] as $index => $group_customer) {
                $rows .= '<tr style=" font-size: 15px;">';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left; text-transform: uppercase;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $group_customer['name'] ).' <span style="color: #0000ff; text-transform: none;">( '. formatCurrency($group_customer['number_customer']) . ' khách )</span></b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>KH</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group_customer['product_order_quantity'] != 0 ? formatCurrency($group_customer['product_order_quantity'], 2) : formatCurrency($group_customer['product_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group_customer['product_order_quantity_value'] != 0 ? formatCurrency($group_customer['product_order_quantity_value'], 2) : formatCurrency($group_customer['product_order_quantity_value'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group_customer['service_order_quantity'] != 0 ? formatCurrency($group_customer['service_order_quantity'], 2) : formatCurrency($group_customer['service_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group_customer['service_order_quantity_value'] != 0 ? formatCurrency($group_customer['service_order_quantity_value'], 2) : formatCurrency($group_customer['service_order_quantity_value'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group_customer['total_order_quantity'] != 0 ? formatCurrency($group_customer['total_order_quantity'], 2) : formatCurrency($group_customer['total_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group_customer['total_order_quantity_value'] != 0 ? formatCurrency($group_customer['total_order_quantity_value'], 2) : formatCurrency($group_customer['total_order_quantity_value'])) .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>TH</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group_customer['e_product_order_quantity'] != 0 ? formatCurrency($group_customer['e_product_order_quantity'], 2) : formatCurrency($group_customer['e_product_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group_customer['e_product_order_quantity_value'] != 0 ? formatCurrency($group_customer['e_product_order_quantity_value'], 2) : formatCurrency($group_customer['e_product_order_quantity_value'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group_customer['e_service_order_quantity'] != 0 ? formatCurrency($group_customer['e_service_order_quantity'], 2) : formatCurrency($group_customer['e_service_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group_customer['e_service_order_quantity_value'] != 0 ? formatCurrency($group_customer['e_service_order_quantity_value'], 2) : formatCurrency($group_customer['e_service_order_quantity_value'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group_customer['e_total_order_quantity'] != 0 ? formatCurrency($group_customer['e_total_order_quantity'], 2) : formatCurrency($group_customer['e_total_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group_customer['e_total_order_quantity_value'] != 0 ? formatCurrency($group_customer['e_total_order_quantity_value'], 2) : formatCurrency($group_customer['e_total_order_quantity_value'])) .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ HT</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '. ($group_customer['per_product_order_quantity'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($group_customer['per_product_order_quantity'] != 0 ? formatCurrency($group_customer['per_product_order_quantity'], 2) : formatCurrency($group_customer['product_order_quantity'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '. ($group_customer['per_product_order_quantity_value'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($group_customer['per_product_order_quantity_value'] != 0 ? formatCurrency($group_customer['per_product_order_quantity_value'], 2) : formatCurrency($group_customer['per_product_order_quantity_value'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '. ($group_customer['per_service_order_quantity'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($group_customer['per_service_order_quantity'] != 0 ? formatCurrency($group_customer['per_service_order_quantity'], 2) : formatCurrency($group_customer['per_service_order_quantity'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '. ($group_customer['per_service_order_quantity_value'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($group_customer['per_service_order_quantity_value'] != 0 ? formatCurrency($group_customer['per_service_order_quantity_value'], 2) : formatCurrency($group_customer['per_service_order_quantity_value'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '. ($group_customer['per_total_order_quantity'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($group_customer['per_total_order_quantity'] != 0 ? formatCurrency($group_customer['per_total_order_quantity'], 2) : formatCurrency($group_customer['per_total_order_quantity'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '. ($group_customer['per_total_order_quantity_value'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($group_customer['per_total_order_quantity_value'] != 0 ? formatCurrency($group_customer['per_total_order_quantity_value'], 2) : formatCurrency($group_customer['per_total_order_quantity_value'])) .'%</b></td>';
                $rows .= '</tr>';
                foreach ($group_customer['department'] as $departmentIndex => $department) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: left; color: #0000ff;" rowspan="3"><b>'. ($index + 1).'.'. ($departmentIndex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: left; color: #0000ff;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $department['name']). ' <span style="color: #0000ff;">( '. formatCurrency($department['number_customer']) . ' khách )</span></b></td>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: left; color: #0000ff;"><b>KH</b></td>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['product_order_quantity'] != 0 ? formatCurrency($department['product_order_quantity'], 2) : formatCurrency($department['product_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['product_order_quantity_value'] != 0 ? formatCurrency($department['product_order_quantity_value'], 2) : formatCurrency($department['product_order_quantity_value'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['service_order_quantity'] != 0 ? formatCurrency($department['service_order_quantity'], 2) : formatCurrency($department['service_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['service_order_quantity_value'] != 0 ? formatCurrency($department['service_order_quantity_value'], 2) : formatCurrency($department['service_order_quantity_value'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['total_order_quantity'] != 0 ? formatCurrency($department['total_order_quantity'], 2) : formatCurrency($department['total_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['total_order_quantity_value'] != 0 ? formatCurrency($department['total_order_quantity_value'], 2) : formatCurrency($department['total_order_quantity_value'])) .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: left; color: #0000ff;"><b>TH</b></td>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['e_product_order_quantity'] != 0 ? formatCurrency($department['e_product_order_quantity'], 2) : formatCurrency($department['e_product_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['e_product_order_quantity_value'] != 0 ? formatCurrency($department['e_product_order_quantity_value'], 2) : formatCurrency($department['e_product_order_quantity_value'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['e_service_order_quantity'] != 0 ? formatCurrency($department['e_service_order_quantity'], 2) : formatCurrency($department['e_service_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['e_service_order_quantity_value'] != 0 ? formatCurrency($department['e_service_order_quantity_value'], 2) : formatCurrency($department['e_service_order_quantity_value'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['e_total_order_quantity'] != 0 ? formatCurrency($department['e_total_order_quantity'], 2) : formatCurrency($department['e_total_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['e_total_order_quantity_value'] != 0 ? formatCurrency($department['e_total_order_quantity_value'], 2) : formatCurrency($department['e_total_order_quantity_value'])) .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: left; color: #0000ff;"><b>Tỷ lệ HT</b></td>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff; '. ($department['per_product_order_quantity'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($department['per_product_order_quantity'] != 0 ? formatCurrency($department['per_product_order_quantity'], 2) : formatCurrency($department['product_order_quantity'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff; '. ($department['per_product_order_quantity_value'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($department['per_product_order_quantity_value'] != 0 ? formatCurrency($department['per_product_order_quantity_value'], 2) : formatCurrency($department['per_product_order_quantity_value'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff; '. ($department['per_service_order_quantity'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($department['per_service_order_quantity'] != 0 ? formatCurrency($department['per_service_order_quantity'], 2) : formatCurrency($department['per_service_order_quantity'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff; '. ($department['per_service_order_quantity_value'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($department['per_service_order_quantity_value'] != 0 ? formatCurrency($department['per_service_order_quantity_value'], 2) : formatCurrency($department['per_service_order_quantity_value'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff; '. ($department['per_total_order_quantity'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($department['per_total_order_quantity'] != 0 ? formatCurrency($department['per_total_order_quantity'], 2) : formatCurrency($department['per_total_order_quantity'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff; '. ($department['per_total_order_quantity_value'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($department['per_total_order_quantity_value'] != 0 ? formatCurrency($department['per_total_order_quantity_value'], 2) : formatCurrency($department['per_total_order_quantity_value'])) .'%</b></td>';
                    $rows .= '</tr>';
                    foreach ($department['employee'] as $employeeIndex => $employee) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($index + 1) .'.'. ($departmentIndex + 1).'.'. ($employeeIndex + 1) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $employee['fullname']). ' <span style="color: #0000ff;">( '. formatCurrency($employee['number_customer']) . ' khách )</span></b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;"><b>KH</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['product_order_quantity'] != 0 ? formatCurrency($employee['product_order_quantity'], 2) : formatCurrency($employee['product_order_quantity'])) .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['product_order_quantity_value'] != 0 ? formatCurrency($employee['product_order_quantity_value'], 2) : formatCurrency($employee['product_order_quantity_value'])) .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['service_order_quantity'] != 0 ? formatCurrency($employee['service_order_quantity'], 2) : formatCurrency($employee['service_order_quantity'])) .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['service_order_quantity_value'] != 0 ? formatCurrency($employee['service_order_quantity_value'], 2) : formatCurrency($employee['service_order_quantity_value'])) .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['total_order_quantity'] != 0 ? formatCurrency($employee['total_order_quantity'], 2) : formatCurrency($employee['total_order_quantity'])) .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['total_order_quantity_value'] != 0 ? formatCurrency($employee['total_order_quantity_value'], 2) : formatCurrency($employee['total_order_quantity_value'])) .'</b></td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;"><b>TH</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['e_product_order_quantity'] != 0 ? formatCurrency($employee['e_product_order_quantity'], 2) : formatCurrency($employee['e_product_order_quantity'])) .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['e_product_order_quantity_value'] != 0 ? formatCurrency($employee['e_product_order_quantity_value'], 2) : formatCurrency($employee['e_product_order_quantity_value'])) .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['e_service_order_quantity'] != 0 ? formatCurrency($employee['e_service_order_quantity'], 2) : formatCurrency($employee['e_service_order_quantity'])) .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['e_service_order_quantity_value'] != 0 ? formatCurrency($employee['e_service_order_quantity_value'], 2) : formatCurrency($employee['e_service_order_quantity_value'])) .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['e_total_order_quantity'] != 0 ? formatCurrency($employee['e_total_order_quantity'], 2) : formatCurrency($employee['e_total_order_quantity'])) .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['e_total_order_quantity_value'] != 0 ? formatCurrency($employee['e_total_order_quantity_value'], 2) : formatCurrency($employee['e_total_order_quantity_value'])) .'</b></td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ HT</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '. ($employee['per_product_order_quantity'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($employee['per_product_order_quantity'] != 0 ? formatCurrency($employee['per_product_order_quantity'], 2) : formatCurrency($employee['product_order_quantity'])) .'%</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '. ($employee['per_product_order_quantity_value'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($employee['per_product_order_quantity_value'] != 0 ? formatCurrency($employee['per_product_order_quantity_value'], 2) : formatCurrency($employee['per_product_order_quantity_value'])) .'%</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '. ($employee['per_service_order_quantity'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($employee['per_service_order_quantity'] != 0 ? formatCurrency($employee['per_service_order_quantity'], 2) : formatCurrency($employee['per_service_order_quantity'])) .'%</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '. ($employee['per_service_order_quantity_value'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($employee['per_service_order_quantity_value'] != 0 ? formatCurrency($employee['per_service_order_quantity_value'], 2) : formatCurrency($employee['per_service_order_quantity_value'])) .'%</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '. ($employee['per_total_order_quantity'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($employee['per_total_order_quantity'] != 0 ? formatCurrency($employee['per_total_order_quantity'], 2) : formatCurrency($employee['per_total_order_quantity'])) .'%</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '. ($employee['per_total_order_quantity_value'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($employee['per_total_order_quantity_value'] != 0 ? formatCurrency($employee['per_total_order_quantity_value'], 2) : formatCurrency($employee['per_total_order_quantity_value'])) .'%</b></td>';
                        $rows .= '</tr>';
                        if (isset($request->expand) && $request->expand) {
                            foreach ($employee['customer'] as $customerIndex => $customer) {
                                $rows .= '<tr>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($index + 1) .'.'. ($departmentIndex + 1).'.'. ($employeeIndex + 1) .'.'. ($customerIndex + 1) .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $customer['customer_name'] ).'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;">KH</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['product_order_quantity'] != 0 ? formatCurrency($customer['product_order_quantity'], 2) : formatCurrency($customer['product_order_quantity'])) .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['product_order_quantity_value'] != 0 ? formatCurrency($customer['product_order_quantity_value'], 2) : formatCurrency($customer['product_order_quantity_value'])) .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['service_order_quantity'] != 0 ? formatCurrency($customer['service_order_quantity'], 2) : formatCurrency($customer['service_order_quantity'])) .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['service_order_quantity_value'] != 0 ? formatCurrency($customer['service_order_quantity_value'], 2) : formatCurrency($customer['service_order_quantity_value'])) .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['total_order_quantity'] != 0 ? formatCurrency($customer['total_order_quantity'], 2) : formatCurrency($customer['total_order_quantity'])) .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['total_order_quantity_value'] != 0 ? formatCurrency($customer['total_order_quantity_value'], 2) : formatCurrency($customer['total_order_quantity_value'])) .'</td>';
                                $rows .= '</tr>';
                                $rows .= '<tr>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;">TH</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['e_product_order_quantity'] != 0 ? formatCurrency($customer['e_product_order_quantity'], 2) : formatCurrency($customer['e_product_order_quantity'])) .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['e_product_order_quantity_value'] != 0 ? formatCurrency($customer['e_product_order_quantity_value'], 2) : formatCurrency($customer['e_product_order_quantity_value'])) .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['e_service_order_quantity'] != 0 ? formatCurrency($customer['e_service_order_quantity'], 2) : formatCurrency($customer['e_service_order_quantity'])) .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['e_service_order_quantity_value'] != 0 ? formatCurrency($customer['e_service_order_quantity_value'], 2) : formatCurrency($customer['e_service_order_quantity_value'])) .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['e_total_order_quantity'] != 0 ? formatCurrency($customer['e_total_order_quantity'], 2) : formatCurrency($customer['e_total_order_quantity'])) .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['e_total_order_quantity_value'] != 0 ? formatCurrency($customer['e_total_order_quantity_value'], 2) : formatCurrency($customer['e_total_order_quantity_value'])) .'</td>';
                                $rows .= '</tr>';
                                $rows .= '<tr>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ HT</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right; '. ($customer['per_product_order_quantity'] < 100 ? 'color: #c70808' : '') .'">'. ($customer['per_product_order_quantity'] != 0 ? formatCurrency($customer['per_product_order_quantity'], 2) : formatCurrency($customer['product_order_quantity'])) .'%</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right; '. ($customer['per_product_order_quantity_value'] < 100 ? 'color: #c70808' : '') .'">'. ($customer['per_product_order_quantity_value'] != 0 ? formatCurrency($customer['per_product_order_quantity_value'], 2) : formatCurrency($customer['per_product_order_quantity_value'])) .'%</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right; '. ($customer['per_service_order_quantity'] < 100 ? 'color: #c70808' : '') .'">'. ($customer['per_service_order_quantity'] != 0 ? formatCurrency($customer['per_service_order_quantity'], 2) : formatCurrency($customer['per_service_order_quantity'])) .'%</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right; '. ($customer['per_service_order_quantity_value'] < 100 ? 'color: #c70808' : '') .'">'. ($customer['per_service_order_quantity_value'] != 0 ? formatCurrency($customer['per_service_order_quantity_value'], 2) : formatCurrency($customer['per_service_order_quantity_value'])) .'%</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right; '. ($customer['per_total_order_quantity'] < 100 ? 'color: #c70808' : '') .'">'. ($customer['per_total_order_quantity'] != 0 ? formatCurrency($customer['per_total_order_quantity'], 2) : formatCurrency($customer['per_total_order_quantity'])) .'%</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right; '. ($customer['per_total_order_quantity_value'] < 100 ? 'color: #c70808' : '') .'">'. ($customer['per_total_order_quantity_value'] != 0 ? formatCurrency($customer['per_total_order_quantity_value'], 2) : formatCurrency($customer['per_total_order_quantity_value'])) .'%</td>';
                                $rows .= '</tr>';
                            }
                        }
                    }
                }
            }
        } else {
            foreach ($data['data'] as $departmentIndex => $department) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: left; color: #0000ff;" rowspan="3"><b>'. ($departmentIndex + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: left; color: #0000ff;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $department['name']). ' <span style="color: #0000ff;">( '. formatCurrency($department['number_customer']) . ' khách )</span></b></td>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: left; color: #0000ff;"><b>KH</b></td>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['product_order_quantity'] != 0 ? formatCurrency($department['product_order_quantity'], 2) : formatCurrency($department['product_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['product_order_quantity_value'] != 0 ? formatCurrency($department['product_order_quantity_value'], 2) : formatCurrency($department['product_order_quantity_value'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['service_order_quantity'] != 0 ? formatCurrency($department['service_order_quantity'], 2) : formatCurrency($department['service_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['service_order_quantity_value'] != 0 ? formatCurrency($department['service_order_quantity_value'], 2) : formatCurrency($department['service_order_quantity_value'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['total_order_quantity'] != 0 ? formatCurrency($department['total_order_quantity'], 2) : formatCurrency($department['total_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['total_order_quantity_value'] != 0 ? formatCurrency($department['total_order_quantity_value'], 2) : formatCurrency($department['total_order_quantity_value'])) .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: left; color: #0000ff;"><b>TH</b></td>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['e_product_order_quantity'] != 0 ? formatCurrency($department['e_product_order_quantity'], 2) : formatCurrency($department['e_product_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['e_product_order_quantity_value'] != 0 ? formatCurrency($department['e_product_order_quantity_value'], 2) : formatCurrency($department['e_product_order_quantity_value'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['e_service_order_quantity'] != 0 ? formatCurrency($department['e_service_order_quantity'], 2) : formatCurrency($department['e_service_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['e_service_order_quantity_value'] != 0 ? formatCurrency($department['e_service_order_quantity_value'], 2) : formatCurrency($department['e_service_order_quantity_value'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['e_total_order_quantity'] != 0 ? formatCurrency($department['e_total_order_quantity'], 2) : formatCurrency($department['e_total_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff;"><b>'. ($department['e_total_order_quantity_value'] != 0 ? formatCurrency($department['e_total_order_quantity_value'], 2) : formatCurrency($department['e_total_order_quantity_value'])) .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: left; color: #0000ff;"><b>Tỷ lệ HT</b></td>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff; '. ($department['per_product_order_quantity'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($department['per_product_order_quantity'] != 0 ? formatCurrency($department['per_product_order_quantity'], 2) : formatCurrency($department['product_order_quantity'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff; '. ($department['per_product_order_quantity_value'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($department['per_product_order_quantity_value'] != 0 ? formatCurrency($department['per_product_order_quantity_value'], 2) : formatCurrency($department['per_product_order_quantity_value'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff; '. ($department['per_service_order_quantity'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($department['per_service_order_quantity'] != 0 ? formatCurrency($department['per_service_order_quantity'], 2) : formatCurrency($department['per_service_order_quantity'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff; '. ($department['per_service_order_quantity_value'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($department['per_service_order_quantity_value'] != 0 ? formatCurrency($department['per_service_order_quantity_value'], 2) : formatCurrency($department['per_service_order_quantity_value'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff; '. ($department['per_total_order_quantity'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($department['per_total_order_quantity'] != 0 ? formatCurrency($department['per_total_order_quantity'], 2) : formatCurrency($department['per_total_order_quantity'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; font-style: italic; text-align: right; color: #0000ff; '. ($department['per_total_order_quantity_value'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($department['per_total_order_quantity_value'] != 0 ? formatCurrency($department['per_total_order_quantity_value'], 2) : formatCurrency($department['per_total_order_quantity_value'])) .'%</b></td>';
                $rows .= '</tr>';
                foreach ($department['employee'] as $employeeIndex => $employee) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($departmentIndex + 1).'.'. ($employeeIndex + 1) .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $employee['fullname']). ' <span style="color: #0000ff;">( '. formatCurrency($employee['number_customer']) . ' khách )</span></b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>KH</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['product_order_quantity'] != 0 ? formatCurrency($employee['product_order_quantity'], 2) : formatCurrency($employee['product_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['product_order_quantity_value'] != 0 ? formatCurrency($employee['product_order_quantity_value'], 2) : formatCurrency($employee['product_order_quantity_value'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['service_order_quantity'] != 0 ? formatCurrency($employee['service_order_quantity'], 2) : formatCurrency($employee['service_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['service_order_quantity_value'] != 0 ? formatCurrency($employee['service_order_quantity_value'], 2) : formatCurrency($employee['service_order_quantity_value'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['total_order_quantity'] != 0 ? formatCurrency($employee['total_order_quantity'], 2) : formatCurrency($employee['total_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['total_order_quantity_value'] != 0 ? formatCurrency($employee['total_order_quantity_value'], 2) : formatCurrency($employee['total_order_quantity_value'])) .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>TH</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['e_product_order_quantity'] != 0 ? formatCurrency($employee['e_product_order_quantity'], 2) : formatCurrency($employee['e_product_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['e_product_order_quantity_value'] != 0 ? formatCurrency($employee['e_product_order_quantity_value'], 2) : formatCurrency($employee['e_product_order_quantity_value'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['e_service_order_quantity'] != 0 ? formatCurrency($employee['e_service_order_quantity'], 2) : formatCurrency($employee['e_service_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['e_service_order_quantity_value'] != 0 ? formatCurrency($employee['e_service_order_quantity_value'], 2) : formatCurrency($employee['e_service_order_quantity_value'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['e_total_order_quantity'] != 0 ? formatCurrency($employee['e_total_order_quantity'], 2) : formatCurrency($employee['e_total_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['e_total_order_quantity_value'] != 0 ? formatCurrency($employee['e_total_order_quantity_value'], 2) : formatCurrency($employee['e_total_order_quantity_value'])) .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ HT</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '. ($employee['per_product_order_quantity'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($employee['per_product_order_quantity'] != 0 ? formatCurrency($employee['per_product_order_quantity'], 2) : formatCurrency($employee['product_order_quantity'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '. ($employee['per_product_order_quantity_value'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($employee['per_product_order_quantity_value'] != 0 ? formatCurrency($employee['per_product_order_quantity_value'], 2) : formatCurrency($employee['per_product_order_quantity_value'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '. ($employee['per_service_order_quantity'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($employee['per_service_order_quantity'] != 0 ? formatCurrency($employee['per_service_order_quantity'], 2) : formatCurrency($employee['per_service_order_quantity'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '. ($employee['per_service_order_quantity_value'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($employee['per_service_order_quantity_value'] != 0 ? formatCurrency($employee['per_service_order_quantity_value'], 2) : formatCurrency($employee['per_service_order_quantity_value'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '. ($employee['per_total_order_quantity'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($employee['per_total_order_quantity'] != 0 ? formatCurrency($employee['per_total_order_quantity'], 2) : formatCurrency($employee['per_total_order_quantity'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '. ($employee['per_total_order_quantity_value'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($employee['per_total_order_quantity_value'] != 0 ? formatCurrency($employee['per_total_order_quantity_value'], 2) : formatCurrency($employee['per_total_order_quantity_value'])) .'%</b></td>';
                    $rows .= '</tr>';
                    if (isset($request->expand) && $request->expand) {
                        foreach ($employee['customer'] as $customerIndex => $customer) {
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($departmentIndex + 1).'.'. ($employeeIndex + 1) .'.'. ($customerIndex + 1) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $customer['customer_name'] ).'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">KH</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['product_order_quantity'] != 0 ? formatCurrency($customer['product_order_quantity'], 2) : formatCurrency($customer['product_order_quantity'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['product_order_quantity_value'] != 0 ? formatCurrency($customer['product_order_quantity_value'], 2) : formatCurrency($customer['product_order_quantity_value'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['service_order_quantity'] != 0 ? formatCurrency($customer['service_order_quantity'], 2) : formatCurrency($customer['service_order_quantity'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['service_order_quantity_value'] != 0 ? formatCurrency($customer['service_order_quantity_value'], 2) : formatCurrency($customer['service_order_quantity_value'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['total_order_quantity'] != 0 ? formatCurrency($customer['total_order_quantity'], 2) : formatCurrency($customer['total_order_quantity'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['total_order_quantity_value'] != 0 ? formatCurrency($customer['total_order_quantity_value'], 2) : formatCurrency($customer['total_order_quantity_value'])) .'</td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">TH</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['e_product_order_quantity'] != 0 ? formatCurrency($customer['e_product_order_quantity'], 2) : formatCurrency($customer['e_product_order_quantity'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['e_product_order_quantity_value'] != 0 ? formatCurrency($customer['e_product_order_quantity_value'], 2) : formatCurrency($customer['e_product_order_quantity_value'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['e_service_order_quantity'] != 0 ? formatCurrency($customer['e_service_order_quantity'], 2) : formatCurrency($customer['e_service_order_quantity'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['e_service_order_quantity_value'] != 0 ? formatCurrency($customer['e_service_order_quantity_value'], 2) : formatCurrency($customer['e_service_order_quantity_value'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['e_total_order_quantity'] != 0 ? formatCurrency($customer['e_total_order_quantity'], 2) : formatCurrency($customer['e_total_order_quantity'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($customer['e_total_order_quantity_value'] != 0 ? formatCurrency($customer['e_total_order_quantity_value'], 2) : formatCurrency($customer['e_total_order_quantity_value'])) .'</td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ HT</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '. ($customer['per_product_order_quantity'] < 100 ? 'color: #c70808' : '') .'">'. ($customer['per_product_order_quantity'] != 0 ? formatCurrency($customer['per_product_order_quantity'], 2) : formatCurrency($customer['product_order_quantity'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '. ($customer['per_product_order_quantity_value'] < 100 ? 'color: #c70808' : '') .'">'. ($customer['per_product_order_quantity_value'] != 0 ? formatCurrency($customer['per_product_order_quantity_value'], 2) : formatCurrency($customer['per_product_order_quantity_value'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '. ($customer['per_service_order_quantity'] < 100 ? 'color: #c70808' : '') .'">'. ($customer['per_service_order_quantity'] != 0 ? formatCurrency($customer['per_service_order_quantity'], 2) : formatCurrency($customer['per_service_order_quantity'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '. ($customer['per_service_order_quantity_value'] < 100 ? 'color: #c70808' : '') .'">'. ($customer['per_service_order_quantity_value'] != 0 ? formatCurrency($customer['per_service_order_quantity_value'], 2) : formatCurrency($customer['per_service_order_quantity_value'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '. ($customer['per_total_order_quantity'] < 100 ? 'color: #c70808' : '') .'">'. ($customer['per_total_order_quantity'] != 0 ? formatCurrency($customer['per_total_order_quantity'], 2) : formatCurrency($customer['per_total_order_quantity'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '. ($customer['per_total_order_quantity_value'] < 100 ? 'color: #c70808' : '') .'">'. ($customer['per_total_order_quantity_value'] != 0 ? formatCurrency($customer['per_total_order_quantity_value'], 2) : formatCurrency($customer['per_total_order_quantity_value'])) .'%</td>';
                            $rows .= '</tr>';
                        }
                    }
                }
            }
        }


        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 300px" rowspan="2"><b>Phòng ban</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>Chỉ tiêu</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 190px" colspan="2"><b>Báo giá hàng hóa</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 190px" colspan="2"><b>Báo giá dịch vụ</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 190px" colspan="2"><b>Tổng cộng</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Giá trị</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Giá trị</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Giá trị</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center" colspan="2" rowspan="3"><b>TỔNG CỘNG <span style="color: #0000ff;">( '. formatCurrency($data['total']['number_customer']) . ' khách )</span></b></td>
                    <td style="border: 1px solid black; text-align: left"><b>KH</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['product_order_quantity'] != 0 ? formatCurrency($data['total']['product_order_quantity'], 2) : formatCurrency($data['total']['product_order_quantity'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['product_order_quantity_value'] != 0 ? formatCurrency($data['total']['product_order_quantity_value'], 2) : formatCurrency($data['total']['product_order_quantity_value'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['service_order_quantity'] != 0 ? formatCurrency($data['total']['service_order_quantity'], 2) : formatCurrency($data['total']['service_order_quantity'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['service_order_quantity_value'] != 0 ? formatCurrency($data['total']['service_order_quantity_value'], 2) : formatCurrency($data['total']['service_order_quantity_value'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_order_quantity'] != 0 ? formatCurrency($data['total']['total_order_quantity'], 2) : formatCurrency($data['total']['total_order_quantity'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_order_quantity_value'] != 0 ? formatCurrency($data['total']['total_order_quantity_value'], 2) : formatCurrency($data['total']['total_order_quantity_value'])) .'</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: left"><b>TH</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_product_order_quantity'] != 0 ? formatCurrency($data['total']['e_product_order_quantity'], 2) : formatCurrency($data['total']['e_product_order_quantity'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_product_order_quantity_value'] != 0 ? formatCurrency($data['total']['e_product_order_quantity_value'], 2) : formatCurrency($data['total']['e_product_order_quantity_value'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_service_order_quantity'] != 0 ? formatCurrency($data['total']['e_service_order_quantity'], 2) : formatCurrency($data['total']['e_service_order_quantity'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_service_order_quantity_value'] != 0 ? formatCurrency($data['total']['e_service_order_quantity_value'], 2) : formatCurrency($data['total']['e_service_order_quantity_value'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_order_quantity'] != 0 ? formatCurrency($data['total']['e_total_order_quantity'], 2) : formatCurrency($data['total']['e_total_order_quantity'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_order_quantity_value'] != 0 ? formatCurrency($data['total']['e_total_order_quantity_value'], 2) : formatCurrency($data['total']['e_total_order_quantity_value'])) .'</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: left"><b>Tỷ lệ HT</b></td>
                    <td style="border: 1px solid black; text-align: right; '. ($data['total']['per_product_order_quantity'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($data['total']['per_product_order_quantity'] != 0 ? formatCurrency($data['total']['per_product_order_quantity'], 2) : formatCurrency($data['total']['per_product_order_quantity'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '. ($data['total']['per_product_order_quantity'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($data['total']['per_product_order_quantity_value'] != 0 ? formatCurrency($data['total']['per_product_order_quantity_value'], 2) : formatCurrency($data['total']['per_product_order_quantity_value'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '. ($data['total']['per_product_order_quantity'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($data['total']['per_service_order_quantity'] != 0 ? formatCurrency($data['total']['per_service_order_quantity'], 2) : formatCurrency($data['total']['per_service_order_quantity'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '. ($data['total']['per_product_order_quantity'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($data['total']['per_service_order_quantity_value'] != 0 ? formatCurrency($data['total']['per_service_order_quantity_value'], 2) : formatCurrency($data['total']['per_service_order_quantity_value'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '. ($data['total']['per_product_order_quantity'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($data['total']['per_total_order_quantity'] != 0 ? formatCurrency($data['total']['per_total_order_quantity'], 2) : formatCurrency($data['total']['per_total_order_quantity'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '. ($data['total']['per_product_order_quantity'] < 100 ? 'color: #c70808' : '') .'"><b>'. ($data['total']['per_total_order_quantity_value'] != 0 ? formatCurrency($data['total']['per_total_order_quantity_value'], 2) : formatCurrency($data['total']['per_total_order_quantity_value'])) .'%</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
    public static function getProcessMarket($plans, $elements, $condition) {
        $mergedCollection = new Collection();
        // Iterate through the first collection
        foreach ($plans as $item) {
            // Find the corresponding item in the second collection
            $correspondingItem = $elements->first(function ($item1) use ($item, $condition) {
                return $item1[$condition] === $item[$condition];
            });
            if ($correspondingItem) {
                // Merge the items, keeping the keys from both collections
                $mergedItem = collect($item)->merge($correspondingItem);
                $number_customer = json_decode($mergedItem['number_customer'] ?? '[]', true);
                $number_customer_ary = array_values(array_unique(array_filter(array_merge($number_customer, $mergedItem['e_number_customer_ary'] ?? []), function($item) {
                    return $item !== null;
                }))) ?? [];
                $mergedItem = $mergedItem->toArray();
                $mergedItem['number_customer'] = count($number_customer_ary) + $mergedItem['number_customer_name'] ?? 0;
                $mergedItem['e_total_order_quantity'] = ($mergedItem['e_product_order_quantity'] ?? 0) + ($mergedItem['e_service_order_quantity'] ?? 0);
                $mergedItem['e_total_order_quantity_value'] = ($mergedItem['e_service_order_quantity_value'] ?? 0) + ($mergedItem['e_product_order_quantity_value'] ?? 0);
                // Tính %
                $per_product_order_quantity_value = ((int) $mergedItem['product_order_quantity_value']) ? ($mergedItem['e_product_order_quantity_value'] / $mergedItem['product_order_quantity_value']) * 100 : 0;
                $mergedItem['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
                $per_product_order_quantity = ((int) $mergedItem['product_order_quantity']) ? ($mergedItem['e_product_order_quantity'] / $mergedItem['product_order_quantity']) * 100 : 0;
                $mergedItem['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
                $per_service_order_quantity = ((int) $mergedItem['service_order_quantity']) ? ($mergedItem['e_service_order_quantity'] / $mergedItem['service_order_quantity']) * 100 : 0;
                $mergedItem['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
                $per_service_order_quantity_value = ((int) $mergedItem['service_order_quantity_value']) ? ($mergedItem['e_service_order_quantity_value'] / $mergedItem['service_order_quantity_value']) * 100 : 0;
                $mergedItem['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
                $per_total_order_quantity = ((int) $mergedItem['total_order_quantity']) ? ($mergedItem['e_total_order_quantity'] / $mergedItem['total_order_quantity']) * 100 : 0;
                $mergedItem['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
                $per_total_order_quantity_value = ((int) $mergedItem['total_order_quantity_value']) ? ($mergedItem['e_total_order_quantity_value'] / $mergedItem['total_order_quantity_value']) * 100 : 0;
                $mergedItem['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
            } else {
                $item['e_product_order_quantity_value'] = 0;
                $item['e_product_order_quantity'] = 0;
                $item['e_service_order_quantity_value'] = 0;
                $item['e_service_order_quantity'] = 0;
                $item['e_total_order_quantity'] = 0;
                $item['e_total_order_quantity_value'] = 0;
                $number_customer = json_decode($item['number_customer'] ?? '[]', true);
                $number_customer_ary = array_values(array_unique(array_filter($number_customer, function($item) {
                    return $item !== null;
                }))) ?? [];
                $item['number_customer'] = count($number_customer_ary) + $item['number_customer_name'] ?? 0;
                $per_product_order_quantity_value = ((int) $item['product_order_quantity_value']) ? ($item['e_product_order_quantity_value'] / $item['product_order_quantity_value']) * 100 : 0;
                $item['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
                $per_product_order_quantity = ((int) $item['product_order_quantity']) ? ($item['e_product_order_quantity'] / $item['product_order_quantity']) * 100 : 0;
                $item['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
                $per_service_order_quantity = ((int) $item['service_order_quantity']) ? ($item['e_service_order_quantity'] / $item['service_order_quantity']) * 100 : 0;
                $item['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
                $per_service_order_quantity_value = ((int) $item['service_order_quantity_value']) ? ($item['e_service_order_quantity_value'] / $item['service_order_quantity_value']) * 100 : 0;
                $item['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
                $per_total_order_quantity = ((int) $item['total_order_quantity']) ? ($item['e_total_order_quantity'] / $item['total_order_quantity']) * 100 : 0;
                $item['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
                $per_total_order_quantity_value = ((int) $item['total_order_quantity_value']) ? ($item['e_total_order_quantity_value'] / $item['total_order_quantity_value']) * 100 : 0;
                $item['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
                // If no corresponding item is found, use the item from the first collection
                $mergedItem = $item;
            }
            // Add the merged item to the merged collection
            $mergedCollection->push(collect($mergedItem));
        }

        $filteredCollection = $elements->filter(function ($item) use ($plans, $condition) {
            $departmentId = $item[$condition];
            return !$plans->contains($condition, $departmentId);
        });

         // Iterate through the first collection
         foreach ($filteredCollection as $item) {
            if ($item) {
                $item['product_order_quantity'] = 0;
                $item['product_order_quantity_value'] = 0;
                $item['service_order_quantity'] = 0;
                $item['service_order_quantity_value'] = 0;
                $item['total_order_quantity'] = 0;
                $item['total_order_quantity_value'] = 0;
                $item['number_customer'] = $item['e_number_customer'];
                $item['e_total_order_quantity'] = ($item['e_product_order_quantity'] ?? 0) + ($item['e_service_order_quantity'] ?? 0);
                $item['e_total_order_quantity_value'] = ($item['e_service_order_quantity_value'] ?? 0) + ($item['e_product_order_quantity_value'] ?? 0);
                // Merge the items, keeping the keys from both collections
                $per_product_order_quantity_value = ((int) $item['product_order_quantity_value']) ? ($item['e_product_order_quantity_value'] / $item['product_order_quantity_value']) * 100 : 0;
                $item['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
                $per_product_order_quantity = ((int) $item['product_order_quantity']) ? ($item['e_product_order_quantity'] / $item['product_order_quantity']) * 100 : 0;
                $item['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
                $per_service_order_quantity = ((int) $item['service_order_quantity']) ? ($item['e_service_order_quantity'] / $item['service_order_quantity']) * 100 : 0;
                $item['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
                $per_service_order_quantity_value = ((int) $item['service_order_quantity_value']) ? ($item['e_service_order_quantity_value'] / $item['service_order_quantity_value']) * 100 : 0;
                $item['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
                $per_total_order_quantity = ((int) $item['total_order_quantity']) ? ($item['e_total_order_quantity'] / $item['total_order_quantity']) * 100 : 0;
                $item['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
                $per_total_order_quantity_value = ((int) $item['total_order_quantity_value']) ? ($item['e_total_order_quantity_value'] / $item['total_order_quantity_value']) * 100 : 0;
                $item['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
                $mergedItem = $item;
                // Add the merged item to the merged collection
                $mergedCollection->push($mergedItem);
            }
        }
        return $mergedCollection;
    }
}
