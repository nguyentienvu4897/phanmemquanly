<?php
namespace App\Services\Reports;

use App\Model\Customers\WrServiceQuotation;
use App\Model\Plan\Market\MarketCompanyPlan;
use App\Model\Plan\Market\MarketDepartmentPlan;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PlanDepartmentCustomerReportService {

    public static function getPlanDepartmentReportSearchData($request, $permissions = [])
    {
        if (empty($permissions)) {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng bộ phận'),
            ];
        }

        // Get Market Plan
        $marketPlan = self::getMarketPlanCompany($request, $permissions);
        $marketPlanDepartment = self::getMarketPlanDepartment($request, $permissions);
        $marketPlanEmpl = self::getMarketPlanEmployee($request, $permissions);
        $marketPlanCustomer = self::getMarketPlanCustomer($request, $permissions);

        $datas = new Collection();
        $company = new Collection();
        $department = collect();
        $employee = collect();
        $customer = collect();
        self::getMarketEmplementCompany($company, $request, $permissions);
        self::getMarketEmplementDepartment($department, $request, $permissions);
        self::getMarketEmplementEmployee($employee, $request, $permissions);
        self::getMarketEmplementCustomer($customer, $request, $permissions);
        foreach ($marketPlan as $mp) {
            $company_after = $company->where('company_id', $mp['company_id']);
            $result = $mp->toArray();
            $result = self::mapEmplement($result, $company_after);
            $datas->push(collect($result));
        }
        $datas = $datas->map(function ($company) use ($marketPlanDepartment, $marketPlanEmpl, $marketPlanCustomer, $department, $employee, $customer) {
            $department_ary = $marketPlanDepartment->toArray();
            $co_department = collect($department_ary)
                ->where('company_id', $company['company_id'])
                ->values();
            $el_department = $department
                ->where('company_id', $company['company_id'])
                ->values();
            $department_after_ary = static::getProcessMarket($co_department, $el_department, 'department_id');
            $company['department'] = $department_after_ary;
            $company['department']->map(function ($de) use ($marketPlanCustomer, $marketPlanEmpl, $employee, $customer) {
                $employee_ary = $marketPlanEmpl->toArray();
                $co_employee = collect($employee_ary)
                    ->where('company_id', $de['company_id'])
                    ->where('department_id', $de['department_id'])
                    ->values();
                $el_empl = $employee
                    ->where('company_id', $de['company_id'])
                    ->where('department_id', $de['department_id'])
                    ->values();
                $employee_after_ary = static::getProcessMarket($co_employee, $el_empl, 'created_by');
                $de['employee'] = $employee_after_ary;
                $de['employee']->map(function ($cu) use ($marketPlanCustomer, $customer) {
                    $customer_ary = $marketPlanCustomer->toArray();
                    $co_customer = collect($customer_ary)
                        ->where('company_id', $cu['company_id'])
                        ->where('department_id', $cu['department_id'])
                        ->where('created_by', $cu['created_by'])
                        ->values();
                    $el_empl = $customer
                        ->where('company_id', $cu['company_id'])
                        ->where('department_id', $cu['department_id'])
                        ->where('created_by', $cu['created_by'])
                        ->values();
                    $customer_after_ary = static::getProcessMarket($co_customer, $el_empl, 'customer_id');
                    $cu['customer'] = $customer_after_ary;
                    return $cu;
                });
                return $de;
            });
            return $company;
        });

        return $datas;
    }

    public static function getPlanDepartmentPermissionReportSearchData($request, $permissions = [])
    {
        $results = self::getPlanDepartmentReportSearchData($request, $permissions);
        $datas = collect();
        foreach ($results as $r) {
            $datas = $r['department'];
        }
        return $datas;
    }

    public static function getPlanEmployeePermissionReportSearchData($request, $permissions = [])
    {
        $results = self::getPlanDepartmentPermissionReportSearchData($request, $permissions);
        $datas = collect();
        foreach ($results as $r) {
            $datas = $r['employee'];
        }
        return $datas;
    }

    public static function mapEmplement($result, $emplementEmployee) {

        if ($emplementEmployee->count() > 0) {
            $co = $emplementEmployee->first();
            $result['e_product_order_quantity_value'] = $co['e_product_order_quantity_value'] ?? 0;
            $result['e_product_order_quantity'] = $co['e_product_order_quantity'] ?? 0;
            $result['e_service_order_quantity_value'] = $co['e_service_order_quantity_value'] ?? 0;
            $result['e_service_order_quantity'] = $co['e_service_order_quantity'] ?? 0;
            $result['e_total_order_quantity'] = ($co['e_product_order_quantity'] ?? 0) + ($co['e_service_order_quantity'] ?? 0);
            $result['e_total_order_quantity_value'] = ($co['e_service_order_quantity_value'] ?? 0) + ($co['e_product_order_quantity_value'] ?? 0);
            $result['quotations_id'] = $co['quotations_id'];
            $result['wr_id'] = $co['wr_id'];
            $per_product_order_quantity_value = ((int) $result['product_order_quantity_value']) ? ($result['e_product_order_quantity_value'] / $result['product_order_quantity_value']) * 100 : 0;
            $result['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
            $per_product_order_quantity = ((int) $result['product_order_quantity']) ? ($result['e_product_order_quantity'] / $result['product_order_quantity']) * 100 : 0;
            $result['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
            $per_service_order_quantity = ((int) $result['service_order_quantity']) ? ($result['e_service_order_quantity'] / $result['service_order_quantity']) * 100 : 0;
            $result['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
            $per_service_order_quantity_value = ((int) $result['service_order_quantity_value']) ? ($result['e_service_order_quantity_value'] / $result['service_order_quantity_value']) * 100 : 0;
            $result['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
            $per_total_order_quantity = ((int) $result['total_order_quantity']) ? ($result['e_total_order_quantity'] / $result['total_order_quantity']) * 100 : 0;
            $result['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
            $per_total_order_quantity_value = ((int) $result['total_order_quantity_value']) ? ($result['e_total_order_quantity_value'] / $result['total_order_quantity_value']) * 100 : 0;
            $result['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
        } else {
            $result['e_product_order_quantity_value'] = 0;
            $result['e_product_order_quantity'] = 0;
            $result['e_service_order_quantity_value'] = 0;
            $result['e_service_order_quantity'] = 0;
            $result['e_total_order_quantity'] = 0;
            $result['e_total_order_quantity_value'] = 0;
            $result['quotations_id'] = [];
            $result['wr_id'] = [];
            $per_product_order_quantity_value = ((int) $result['product_order_quantity_value']) ? ($result['e_product_order_quantity_value'] / $result['product_order_quantity_value']) * 100 : 0;
            $result['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
            $per_product_order_quantity = ((int) $result['product_order_quantity']) ? ($result['e_product_order_quantity'] / $result['product_order_quantity']) * 100 : 0;
            $result['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
            $per_service_order_quantity = ((int) $result['service_order_quantity']) ? ($result['e_service_order_quantity'] / $result['service_order_quantity']) * 100 : 0;
            $result['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
            $per_service_order_quantity_value = ((int) $result['service_order_quantity_value']) ? ($result['e_service_order_quantity_value'] / $result['service_order_quantity_value']) * 100 : 0;
            $result['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
            $per_total_order_quantity = ((int) $result['total_order_quantity']) ? ($result['e_total_order_quantity'] / $result['total_order_quantity']) * 100 : 0;
            $result['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
            $per_total_order_quantity_value = ((int) $result['total_order_quantity_value']) ? ($result['e_total_order_quantity_value'] / $result['total_order_quantity_value']) * 100 : 0;
            $result['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
        }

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
                $mergedItem = $mergedItem->toArray();
                $mergedItem['e_product_order_quantity_value'] = $mergedItem['e_product_order_quantity_value'] ?? 0;
                $mergedItem['e_product_order_quantity'] = $mergedItem['e_product_order_quantity'] ?? 0;
                $mergedItem['e_service_order_quantity_value'] = $mergedItem['e_service_order_quantity_value'] ?? 0;
                $mergedItem['e_service_order_quantity'] = $mergedItem['e_service_order_quantity'] ?? 0;
                $mergedItem['e_total_order_quantity'] = ($mergedItem['e_product_order_quantity'] ?? 0) + ($mergedItem['e_service_order_quantity'] ?? 0);
                $mergedItem['e_total_order_quantity_value'] = ($mergedItem['e_service_order_quantity_value'] ?? 0) + ($mergedItem['e_product_order_quantity_value'] ?? 0);
               $mergedItem['quotations_id'] = $mergedItem['quotations_id'];
               $mergedItem['wr_id'] = $mergedItem['wr_id'];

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
                $item['e_number_province_ary'] = [];
                $item['quotations_id'] = [];
                $item['wr_id'] = [];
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

         // Danh sách không có trong kế hoạch
         foreach ($filteredCollection as $item) {
            if ($item) {
                $item['product_order_quantity'] = 0;
                $item['product_order_quantity_value'] = 0;
                $item['service_order_quantity'] = 0;
                $item['service_order_quantity_value'] = 0;
                $item['total_order_quantity'] = 0;
                $item['total_order_quantity_value'] = 0;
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

    public static function getMarketEmplementCompany(&$company, $request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function($query) use ($request, $permissions) {
            $query->from('firm_quotations as f')
                ->select(
                    'f.company_id',
                    DB::raw('JSON_ARRAYAGG(f.id) as quotations_id'),
                    DB::raw('SUM(f.total_after_vat) as e_product_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_product_order_quantity'),
                )
                ->leftJoin('customers as c', 'f.customer_id', '=', 'c.id')
                ->leftJoin('employees as e', 'e.id', '=', 'f.created_by')
                ->where(function($q)     {
                    $q->where('f.status', FirmQuotation::DA_DUYET)
                        ->orWhere('f.status', FirmQuotation::DA_LAP_HD)
                        ->orWhere('f.status', FirmQuotation::KHONG_HIEU_LUC);
                });
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy('f.company_id');
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();

        foreach ($firm_quotations as $item) {
            $quotations_id = json_decode($item['quotations_id'], true);
            $item['e_service_order_quantity'] = 0;
            $item['e_service_order_quantity_value'] = 0;
            $item['quotations_id'] = $quotations_id;
            $item['wr_id'] = [];
            $company->push(collect($item));
        }

        $wr_quotations = WrServiceQuotation::fromSub(function($query) use ($request, $permissions) {
            $query->from('wr_service_quotations as f')
                ->select(
                    'f.company_id',
                    'f.customer_id',
                    DB::raw('SUM(f.total_after_vat) as e_service_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_service_order_quantity'),
                    DB::raw('JSON_ARRAYAGG(f.id) as wr_id')
                )
                ->leftJoin('customers as c', 'f.customer_id', '=', 'c.id')
                ->leftJoin('employees as e', 'e.id', '=', 'f.created_by')
                ->where(function($q) {
                    $q->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_INVALID);
                });
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy('f.company_id');
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();
        foreach ($wr_quotations as $item) {
            $wr_id = json_decode($item['wr_id'], true);
            $item['wr_id'] = $wr_id ?? [];
            // check type
            self::pushDatasCompany($company, $item);
        }
        return;
    }

    public static function getMarketEmplementDepartment(&$department, $request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function($query) use ($request, $permissions) {
            $query->from('firm_quotations as f')
                ->select(
                    'f.company_id',
                    'f.department_id',
                    'f.customer_id',
                    'departments.name',
                    DB::raw('JSON_ARRAYAGG(f.id) as quotations_id'),
                    DB::raw('SUM(f.total_after_vat) as e_product_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_product_order_quantity')
                )
                ->join('departments', 'departments.id', '=', 'f.department_id')
                ->leftJoin('customers as c', 'f.customer_id', '=', 'c.id')
                ->leftJoin('employees as e', 'e.id', '=', 'f.created_by')
                ->where(function($q)     {
                    $q->where('f.status', FirmQuotation::DA_DUYET)
                        ->orWhere('f.status', FirmQuotation::DA_LAP_HD)
                        ->orWhere('f.status', FirmQuotation::KHONG_HIEU_LUC);
                });
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'f.department_id',
                'f.company_id'
            ]);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();

        foreach ($firm_quotations as $item) {
            $quotations_id = json_decode($item['quotations_id'], true);
            $item['e_service_order_quantity'] = 0;
            $item['e_service_order_quantity_value'] = 0;
            $item['quotations_id'] = $quotations_id;
            $item['wr_id'] = [];
            $department->push(collect($item));
        }

        $wr_quotations = WrServiceQuotation::fromSub(function($query) use ($request, $permissions) {
            $query->from('wr_service_quotations as f')
                ->select(
                    'f.company_id',
                    'f.department_id',
                    'departments.name',
                    DB::raw('JSON_ARRAYAGG(f.id) as wr_id'),
                    DB::raw('SUM(f.total_after_vat) as e_service_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_service_order_quantity'),
                )
                ->join('departments', 'departments.id', '=', 'f.department_id')
                ->leftJoin('customers as c', 'f.customer_id', '=', 'c.id')
                ->where(function($q) {
                    $q->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_INVALID);
                });
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'f.department_id',
                'f.company_id'
            ]);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();
        foreach ($wr_quotations as $item) {
            $wr_id = json_decode($item['wr_id'], true);
            $item['wr_id'] = $wr_id ?? [];
            // check type
            self::pushDatasDepartment($department, $item);
        }
        return;
    }

    public static function getMarketEmplementEmployee(&$employee, $request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function($query) use ($request, $permissions) {
            $query->from('firm_quotations as f')
                ->select(
                    'f.company_id',
                    'f.department_id',
                    'f.created_by',
                    'ef.fullname',
                    DB::raw('JSON_ARRAYAGG(f.id) as quotations_id'),
                    DB::raw('SUM(f.total_after_vat) as e_product_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_product_order_quantity'),
                )
                ->leftJoin('customers as c', 'f.customer_id', '=', 'c.id')
                ->leftJoin('employees as e', 'e.id', '=', 'f.created_by')
                ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                ->where(function($q)     {
                    $q->where('f.status', FirmQuotation::DA_DUYET)
                        ->orWhere('f.status', FirmQuotation::DA_LAP_HD)
                        ->orWhere('f.status', FirmQuotation::KHONG_HIEU_LUC);
                });
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'f.created_by',
                'f.department_id',
                'f.company_id'
            ]);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();

        foreach ($firm_quotations as $item) {
            $quotations_id = json_decode($item['quotations_id'], true);
            $item['e_service_order_quantity'] = 0;
            $item['e_service_order_quantity_value'] = 0;
            $item['quotations_id'] = $quotations_id;
            $item['wr_id'] = [];
            $employee->push(collect($item));
        }

        $wr_quotations = WrServiceQuotation::fromSub(function($query) use ($request, $permissions) {
            $query->from('wr_service_quotations as f')
                ->select(
                    'f.company_id',
                    'f.department_id',
                    'f.created_by',
                    'f.customer_id',
                    DB::raw('SUM(f.total_after_vat) as e_service_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_service_order_quantity'),
                    DB::raw('JSON_ARRAYAGG(f.id) as wr_id'),
                )
                ->leftJoin('customers as c', 'f.customer_id', '=', 'c.id')
                ->leftJoin('employees as e', 'e.id', '=', 'f.created_by')
                ->where(function($q) {
                    $q->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_INVALID);
                });
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'f.created_by',
                'f.department_id',
                'f.company_id'
            ]);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();
        foreach ($wr_quotations as $item) {
            $wr_id = json_decode($item['wr_id'], true);
            $item['wr_id'] = $wr_id ?? [];
            // check type
            self::pushDatasEmployee($employee, $item);
        }
        return;
    }

    public static function getMarketPlanCompany($request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        return MarketCompanyPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'c.company_id',
                'companies.name',
                'c.created_at',
                'c.approved_time',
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
                ->join('companies', 'companies.id', '=', 'c.company_id')
                ->where('c.status', MarketCompanyPlan::DA_DUYET);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy('c.company_id');
        }, 'sub')
            ->select(['*'])
            ->orderBy($sortColumn, $order)
            ->get();
    }

    public static function getMarketPlanDepartment($request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        return MarketDepartmentPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'c.company_id',
                'd.department_id',
                'departments.name',
                'c.created_at',
                'c.approved_time',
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
                ->join('departments', 'departments.id', '=', 'd.department_id')
                ->where('c.status', MarketCompanyPlan::DA_DUYET);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy([
                'd.department_id',
                'c.company_id'
            ]);
        }, 'sub')
            ->select(['*'])
            ->orderBy($sortColumn, $order)
            ->get();
    }

    public static function getMarketPlanEmployee($request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        return MarketDepartmentPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'c.company_id',
                'e.created_by',
                'e.id as market_employee_plan_id',
                'd.department_id',
                'ef.fullname',
                'c.created_at',
                'c.approved_time',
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
                ->leftJoin('employees as ep', 'ep.id', '=', 'e.created_by')
                ->leftJoin('employee_infos as ef', 'ep.employee_info_id', '=', 'ef.id')
                ->where('c.status', MarketCompanyPlan::DA_DUYET);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy([
                'e.created_by',
                'd.department_id',
                'c.company_id'
            ]);
        }, 'sub')
            ->select(['*'])
            ->orderBy($sortColumn, $order)
            ->get();
    }

    public static function getMarketPlanCustomer($request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        return MarketDepartmentPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'cu.customer_name',
                'cu.customer_code',
                'c.company_id',
                'e.created_by',
                'd.department_id',
                'ef.fullname',
                'c.created_at',
                'c.approved_time',
                'cu.customer_id',
                DB::raw('COUNT(cu.customer_name) as customer_qty'),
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
                ->leftJoin('employees as ep', 'ep.id', '=', 'e.created_by')
                ->leftJoin('employee_infos as ef', 'ep.employee_info_id', '=', 'ef.id')
                ->where('c.status', MarketCompanyPlan::DA_DUYET)

            ;
            $query = self::filterSearch($request, $permissions, $query);

            $query->groupBy([
                'cu.customer_id',
                'e.created_by',
                'd.department_id',
                'c.company_id'
            ]);
        }, 'sub')
            ->select(['*'])
            ->orderBy($sortColumn, $order)
            ->get();
    }

    public static function getMarketEmplementCustomer(&$customer, $request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function($query) use ($request, $permissions) {
            $query->from('firm_quotations as f')
                ->select(
                    'f.company_id',
                    'f.department_id',
                    'f.created_by',
                    'f.customer_id',
                    'c.fullname as customer_name',
                    'c.code as customer_code',
                    DB::raw('SUM(f.total_after_vat) as e_product_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_product_order_quantity'),
                    DB::raw('JSON_ARRAYAGG(f.id) as quotations_id'),
                )
                ->join('customers as c', 'f.customer_id', '=', 'c.id')
                ->leftJoin('employees as e', 'e.id', '=', 'f.created_by')
                ->where(function($q) {
                    $q->where('f.status', FirmQuotation::DA_DUYET)
                        ->orWhere('f.status', FirmQuotation::DA_LAP_HD)
                        ->orWhere('f.status', FirmQuotation::KHONG_HIEU_LUC);
                });
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'f.customer_id',
                'f.created_by',
                'f.department_id',
                'f.company_id'
            ]);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();

        foreach ($firm_quotations as $item) {
            $quotations_id = json_decode($item['quotations_id'], true);
            $item['quotations_id'] = $quotations_id;
            $item['wr_id'] = [];
            $customer->push(collect($item));
        }

        $wr_quotations = WrServiceQuotation::fromSub(function($query) use ($request, $permissions) {
            $query->from('wr_service_quotations as f')
                ->select(
                    'f.company_id',
                    'f.department_id',
                    'f.created_by',
                    'f.customer_id',
                    'c.fullname as customer_name',
                    'c.code as customer_code',
                    DB::raw('SUM(f.total_after_vat) as e_service_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_service_order_quantity'),
                    DB::raw('JSON_ARRAYAGG(f.id) as wr_id'),
                )
                ->leftJoin('customers as c', 'f.customer_id', '=', 'c.id')
                ->leftJoin('employees as e', 'e.id', '=', 'f.created_by')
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
                'f.company_id'
            ]);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();
        foreach ($wr_quotations as $item) {
            $wr_id = json_decode($item['wr_id'], true);
            $item['wr_id'] = $wr_id ?? [];
            // check type
            self::pushDatasCustomer($customer, $item);

        }
        return;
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

        if (!empty($request->company_id)) {
            $query->where('c.company_id', $request->company_id);
        }

        if (!empty($request->department_id)) {
            $query->where('d.department_id', $request->department_id);
        }

        if (!empty($request->part_id)) {
            $query->where('e.part_id', $request->part_id);
        }

        if (!empty($request->employee_id)) {
            $query->where('e.employee_id', $request->employee_id);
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

        if (!empty($request->company_id)) {
            $query->where('f.company_id', $request->company_id);
        }

        if (!empty($request->department_id)) {
            $query->where('f.department_id', $request->department_id);
        }

        if (!empty($request->part_id)) {
            $query->where('f.part_id', $request->part_id);
        }

        if (!empty($request->employee_id)) {
            $query->where('f.created_by', $request->employee_id);
        }
        return $query;
    }
    public static function elementFilterSearchDetail($request, $query)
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

        if (!empty($request->company_id)) {
            $query->where('f.company_id', $request->company_id);
        }

        if (!empty($request->department_id)) {
            $query->where('f.department_id', $request->department_id);
        }

        if (!empty($request->part_id)) {
            $query->where('f.part_id', $request->part_id);
        }

        if (!empty($request->employee_id)) {
            $query->where('f.created_by', $request->employee_id);
        }

        if(!empty($request->code)) {
            $query->where('f.code', 'LIKE', '%'.$request->code.'%');
        }

        if(!empty($request->customer_id)) {
            $query->where('customer_id', $request->customer_id);
        }

        return $query;
    }

    public static function pushDatasCompany(&$company, $item) {
        $co = $company->where('company_id', $item['company_id'])->first();
        if ($co) {
            $co['e_service_order_quantity'] = $item['e_service_order_quantity'];
            $co['e_service_order_quantity_value'] = $item['e_service_order_quantity_value'];
            $co['wr_id'] = $item['wr_id'];
        } else {
            $item['quotations_id'] = [];
            $item['e_product_order_quantity_value'] = 0;
            $item['e_product_order_quantity'] = 0;
            $company->push(collect($item));
        }
    }

    public static function pushDatasDepartment(&$department, $item) {
        $co = $department->where('company_id', $item['company_id'])
            ->where('department_id', $item['department_id'])
            ->first();
        if ($co) {
            $co['e_service_order_quantity'] = $item['e_service_order_quantity'];
            $co['e_service_order_quantity_value'] = $item['e_service_order_quantity_value'];
            $co['wr_id'] = $item['wr_id'] ?? [];
        } else {
            $item['quotations_id'] = [];
            $item['e_product_order_quantity_value'] = 0;
            $item['e_product_order_quantity'] = 0;
            $department->push(collect($item));
        }
    }

    public static function pushDatasEmployee(&$employee, $item) {
        $co = $employee->where('company_id', $item['company_id'])
            ->where('department_id', $item['department_id'])
            ->where('created_by', $item['created_by'])
            ->first();
        if ($co) {
            $co['wr_id'] = $item['wr_id'];
            $co['e_service_order_quantity'] = $item['e_service_order_quantity'];
            $co['e_service_order_quantity_value'] = $item['e_service_order_quantity_value'];
        } else {
            $item['quotations_id'] = [];
            $item['e_product_order_quantity_value'] = 0;
            $item['e_product_order_quantity'] = 0;
            $employee->push(collect($item));
        }
    }

    public static function pushDatasCustomer(&$customer, $item) {
        $co = $customer->where('company_id', $item['company_id'])
            ->where('department_id', $item['department_id'])
            ->where('created_by', $item['created_by'])
            ->where('customer_id', $item['customer_id'])
            ->first();
        if ($co) {
            $co['wr_id'] = $item['wr_id'];
            $co['e_service_order_quantity'] = $item['e_service_order_quantity'];
            $co['e_service_order_quantity_value'] = $item['e_service_order_quantity_value'];
        } else {
            $item['quotations_id'] = [];
            $item['e_product_order_quantity_value'] = 0;
            $item['e_product_order_quantity'] = 0;
            $customer->push(collect($item));
        }
    }

    public static function printMarketPlanDepartment($data, $request, $permissions)
    {
        $rows = '';
        if ($permissions['is_all_company'] || $permissions['is_company']) {
            foreach ($data['data'] as $index => $customer) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $customer['name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($customer['product_order_quantity']) && $customer['product_order_quantity'] != 0 ? formatCurrency($customer['product_order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($customer['product_order_quantity_value']) && $customer['product_order_quantity_value'] != 0 ? formatCurrency($customer['product_order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($customer['service_order_quantity']) && $customer['service_order_quantity'] != 0 ? formatCurrency($customer['service_order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($customer['service_order_quantity_value']) && $customer['service_order_quantity_value'] != 0 ? formatCurrency($customer['service_order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($customer['total_order_quantity']) && $customer['total_order_quantity'] != 0 ? formatCurrency($customer['total_order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($customer['total_order_quantity_value']) && $customer['total_order_quantity_value'] != 0 ? formatCurrency($customer['total_order_quantity_value']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($customer['e_product_order_quantity']) && $customer['e_product_order_quantity'] != 0 ? formatCurrency($customer['e_product_order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($customer['e_product_order_quantity_value']) && $customer['e_product_order_quantity_value'] != 0 ? formatCurrency($customer['e_product_order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($customer['e_service_order_quantity']) && $customer['e_service_order_quantity'] != 0 ? formatCurrency($customer['e_service_order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($customer['e_service_order_quantity_value']) && $customer['e_service_order_quantity_value'] != 0 ? formatCurrency($customer['e_service_order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($customer['e_total_order_quantity']) && $customer['e_total_order_quantity'] != 0 ? formatCurrency($customer['e_total_order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($customer['e_total_order_quantity_value']) && $customer['e_total_order_quantity_value'] != 0 ? formatCurrency($customer['e_total_order_quantity_value']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($customer['per_product_order_quantity']) && $customer['per_product_order_quantity'] != 0 ? formatCurrency($customer['per_product_order_quantity'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($customer['per_product_order_quantity_value']) && $customer['per_product_order_quantity_value'] != 0 ? formatCurrency($customer['per_product_order_quantity_value'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($customer['per_service_order_quantity']) && $customer['per_service_order_quantity'] != 0 ? formatCurrency($customer['per_service_order_quantity'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($customer['per_service_order_quantity_value']) && $customer['per_service_order_quantity_value'] != 0 ? formatCurrency($customer['per_service_order_quantity_value'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($customer['per_total_order_quantity']) && $customer['per_total_order_quantity'] != 0 ? formatCurrency($customer['per_total_order_quantity'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($customer['per_total_order_quantity_value']) && $customer['per_total_order_quantity_value'] != 0 ? formatCurrency($customer['per_total_order_quantity_value'], 2) : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($customer['department'] as $departmentIndex => $department) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;" rowspan="3"><b>'. ($index + 1).'.'. ($departmentIndex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;"><b>Kế hoạch</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['product_order_quantity']) && $department['product_order_quantity'] != 0 ? formatCurrency($department['product_order_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['product_order_quantity_value']) && $department['product_order_quantity_value'] != 0 ? formatCurrency($department['product_order_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['service_order_quantity']) && $department['service_order_quantity'] != 0 ? formatCurrency($department['service_order_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['service_order_quantity_value']) && $department['service_order_quantity_value'] != 0 ? formatCurrency($department['service_order_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['total_order_quantity']) && $department['total_order_quantity'] != 0 ? formatCurrency($department['total_order_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['total_order_quantity_value']) && $department['total_order_quantity_value'] != 0 ? formatCurrency($department['total_order_quantity_value']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;"><b>Thực hiện</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['e_product_order_quantity']) && $department['e_product_order_quantity'] != 0 ? formatCurrency($department['e_product_order_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['e_product_order_quantity_value']) && $department['e_product_order_quantity_value'] != 0 ? formatCurrency($department['e_product_order_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['e_service_order_quantity']) && $department['e_service_order_quantity'] != 0 ? formatCurrency($department['e_service_order_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['e_service_order_quantity_value']) && $department['e_service_order_quantity_value'] != 0 ? formatCurrency($department['e_service_order_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['e_total_order_quantity']) && $department['e_total_order_quantity'] != 0 ? formatCurrency($department['e_total_order_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['e_total_order_quantity_value']) && $department['e_total_order_quantity_value'] != 0 ? formatCurrency($department['e_total_order_quantity_value']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['per_product_order_quantity']) && $department['per_product_order_quantity'] != 0 ? formatCurrency($department['per_product_order_quantity'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['per_product_order_quantity_value']) && $department['per_product_order_quantity_value'] != 0 ? formatCurrency($department['per_product_order_quantity_value'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['per_service_order_quantity']) && $department['per_service_order_quantity'] != 0 ? formatCurrency($department['per_service_order_quantity'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['per_service_order_quantity_value']) && $department['per_service_order_quantity_value'] != 0 ? formatCurrency($department['per_service_order_quantity_value'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['per_total_order_quantity']) && $department['per_total_order_quantity'] != 0 ? formatCurrency($department['per_total_order_quantity'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['per_total_order_quantity_value']) && $department['per_total_order_quantity_value'] != 0 ? formatCurrency($department['per_total_order_quantity_value'], 2) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    if (isset($request->expand) && $request->expand) {
                        foreach ($department['employee'] as $employeeIndex => $employee) {
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($index + 1) .'.'. ($departmentIndex + 1).'.'. ($employeeIndex + 1) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. (isset($employee['fullname']) ? str_replace('&', ' &amp; ', $employee['fullname'] ) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">Kế hoạch</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['product_order_quantity']) && $employee['product_order_quantity'] != 0 ? formatCurrency($employee['product_order_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['product_order_quantity_value']) && $employee['product_order_quantity_value'] != 0 ? formatCurrency($employee['product_order_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_order_quantity']) && $employee['service_order_quantity'] != 0 ? formatCurrency($employee['service_order_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_order_quantity_value']) && $employee['service_order_quantity_value'] != 0 ? formatCurrency($employee['service_order_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_order_quantity']) && $employee['total_order_quantity'] != 0 ? formatCurrency($employee['total_order_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_order_quantity_value']) && $employee['total_order_quantity_value'] != 0 ? formatCurrency($employee['total_order_quantity_value']) : '-') .'</td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">Thực hiện</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_product_order_quantity']) && $employee['e_product_order_quantity'] != 0 ? formatCurrency($employee['e_product_order_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_product_order_quantity_value']) && $employee['e_product_order_quantity_value'] != 0 ? formatCurrency($employee['e_product_order_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_service_order_quantity']) && $employee['e_service_order_quantity'] != 0 ? formatCurrency($employee['e_service_order_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_service_order_quantity_value']) && $employee['e_service_order_quantity_value'] != 0 ? formatCurrency($employee['e_service_order_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_order_quantity']) && $employee['e_total_order_quantity'] != 0 ? formatCurrency($employee['e_total_order_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_order_quantity_value']) && $employee['e_total_order_quantity_value'] != 0 ? formatCurrency($employee['e_total_order_quantity_value']) : '-') .'</td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ hoàn thành</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_product_order_quantity']) && $employee['per_product_order_quantity'] != 0 ? formatCurrency($employee['per_product_order_quantity'], 2) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_product_order_quantity_value']) && $employee['per_product_order_quantity_value'] != 0 ? formatCurrency($employee['per_product_order_quantity_value'], 2) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_order_quantity']) && $employee['per_service_order_quantity'] != 0 ? formatCurrency($employee['per_service_order_quantity'], 2) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_order_quantity_value']) && $employee['per_service_order_quantity_value'] != 0 ? formatCurrency($employee['per_service_order_quantity_value'], 2) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_order_quantity']) && $employee['per_total_order_quantity'] != 0 ? formatCurrency($employee['per_total_order_quantity'], 2) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_order_quantity_value']) && $employee['per_total_order_quantity_value'] != 0 ? formatCurrency($employee['per_total_order_quantity_value'], 2) : '-') .'</td>';
                            $rows .= '</tr>';
                            foreach ($employee['customer'] as $customerIndex => $cus) {
                                $rows .= '<tr>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($index + 1) .'.'. ($departmentIndex + 1).'.'. ($employeeIndex + 1) .'.'. ($customerIndex + 1) .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $cus['customer_name'] ).'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;">Kế hoạch</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['product_order_quantity']) && $cus['product_order_quantity'] != 0 ? formatCurrency($cus['product_order_quantity']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['product_order_quantity_value']) && $cus['product_order_quantity_value'] != 0 ? formatCurrency($cus['product_order_quantity_value']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['service_order_quantity']) && $cus['service_order_quantity'] != 0 ? formatCurrency($cus['service_order_quantity']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['service_order_quantity_value']) && $cus['service_order_quantity_value'] != 0 ? formatCurrency($cus['service_order_quantity_value']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['total_order_quantity']) && $cus['total_order_quantity'] != 0 ? formatCurrency($cus['total_order_quantity']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['total_order_quantity_value']) && $cus['total_order_quantity_value'] != 0 ? formatCurrency($cus['total_order_quantity_value']) : '-') .'</td>';
                                $rows .= '</tr>';
                                $rows .= '<tr>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;">Thực hiện</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['e_product_order_quantity']) && $cus['e_product_order_quantity'] != 0 ? formatCurrency($cus['e_product_order_quantity']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['e_product_order_quantity_value']) && $cus['e_product_order_quantity_value'] != 0 ? formatCurrency($cus['e_product_order_quantity_value']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['e_service_order_quantity']) && $cus['e_service_order_quantity'] != 0 ? formatCurrency($cus['e_service_order_quantity']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['e_service_order_quantity_value']) && $cus['e_service_order_quantity_value'] != 0 ? formatCurrency($cus['e_service_order_quantity_value']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['e_total_order_quantity']) && $cus['e_total_order_quantity'] != 0 ? formatCurrency($cus['e_total_order_quantity']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['e_total_order_quantity_value']) && $cus['e_total_order_quantity_value'] != 0 ? formatCurrency($cus['e_total_order_quantity_value']) : '-') .'</td>';
                                $rows .= '</tr>';
                                $rows .= '<tr>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ hoàn thành</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['per_product_order_quantity']) && $cus['per_product_order_quantity'] != 0 ? formatCurrency($cus['per_product_order_quantity'], 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['per_product_order_quantity_value']) && $cus['per_product_order_quantity_value'] != 0 ? formatCurrency($cus['per_product_order_quantity_value'], 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['per_service_order_quantity']) && $cus['per_service_order_quantity'] != 0 ? formatCurrency($cus['per_service_order_quantity'], 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['per_service_order_quantity_value']) && $cus['per_service_order_quantity_value'] != 0 ? formatCurrency($cus['per_service_order_quantity_value'], 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['per_total_order_quantity']) && $cus['per_total_order_quantity'] != 0 ? formatCurrency($cus['per_total_order_quantity'], 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['per_total_order_quantity_value']) && $cus['per_total_order_quantity_value'] != 0 ? formatCurrency($cus['per_total_order_quantity_value'], 2) : '-') .'</td>';
                                $rows .= '</tr>';
                            }
                        }
                    }
                }
            }
        } elseif($permissions['is_department'] || $permissions['is_part']) {
            foreach ($data['data'] as $departmentIndex => $department) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;" rowspan="3"><b>'. ($departmentIndex + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;"><b>Kế hoạch</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['product_order_quantity']) && $department['product_order_quantity'] != 0 ? formatCurrency($department['product_order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['product_order_quantity_value']) && $department['product_order_quantity_value'] != 0 ? formatCurrency($department['product_order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['service_order_quantity']) && $department['service_order_quantity'] != 0 ? formatCurrency($department['service_order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['service_order_quantity_value']) && $department['service_order_quantity_value'] != 0 ? formatCurrency($department['service_order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['total_order_quantity']) && $department['total_order_quantity'] != 0 ? formatCurrency($department['total_order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['total_order_quantity_value']) && $department['total_order_quantity_value'] != 0 ? formatCurrency($department['total_order_quantity_value']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;"><b>Thực hiện</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['e_product_order_quantity']) && $department['e_product_order_quantity'] != 0 ? formatCurrency($department['e_product_order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['e_product_order_quantity_value']) && $department['e_product_order_quantity_value'] != 0 ? formatCurrency($department['e_product_order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['e_service_order_quantity']) && $department['e_service_order_quantity'] != 0 ? formatCurrency($department['e_service_order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['e_service_order_quantity_value']) && $department['e_service_order_quantity_value'] != 0 ? formatCurrency($department['e_service_order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['e_total_order_quantity']) && $department['e_total_order_quantity'] != 0 ? formatCurrency($department['e_total_order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['e_total_order_quantity_value']) && $department['e_total_order_quantity_value'] != 0 ? formatCurrency($department['e_total_order_quantity_value']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['per_product_order_quantity']) && $department['per_product_order_quantity'] != 0 ? formatCurrency($department['per_product_order_quantity'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['per_product_order_quantity_value']) && $department['per_product_order_quantity_value'] != 0 ? formatCurrency($department['per_product_order_quantity_value'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['per_service_order_quantity']) && $department['per_service_order_quantity'] != 0 ? formatCurrency($department['per_service_order_quantity'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['per_service_order_quantity_value']) && $department['per_service_order_quantity_value'] != 0 ? formatCurrency($department['per_service_order_quantity_value'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['per_total_order_quantity']) && $department['per_total_order_quantity'] != 0 ? formatCurrency($department['per_total_order_quantity'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. (isset($department['per_total_order_quantity_value']) && $department['per_total_order_quantity_value'] != 0 ? formatCurrency($department['per_total_order_quantity_value'], 2) : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($department['employee'] as $employeeIndex => $employee) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($departmentIndex + 1).'.'. ($employeeIndex + 1) .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. (isset($employee['fullname']) ? str_replace('&', ' &amp; ', $employee['fullname'] ) : '').'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">Kế hoạch</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['product_order_quantity']) && $employee['product_order_quantity'] != 0 ? formatCurrency($employee['product_order_quantity']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['product_order_quantity_value']) && $employee['product_order_quantity_value'] != 0 ? formatCurrency($employee['product_order_quantity_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_order_quantity']) && $employee['service_order_quantity'] != 0 ? formatCurrency($employee['service_order_quantity']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_order_quantity_value']) && $employee['service_order_quantity_value'] != 0 ? formatCurrency($employee['service_order_quantity_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_order_quantity']) && $employee['total_order_quantity'] != 0 ? formatCurrency($employee['total_order_quantity']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_order_quantity_value']) && $employee['total_order_quantity_value'] != 0 ? formatCurrency($employee['total_order_quantity_value']) : '-') .'</td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">Thực hiện</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_product_order_quantity']) && $employee['e_product_order_quantity'] != 0 ? formatCurrency($employee['e_product_order_quantity']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_product_order_quantity_value']) && $employee['e_product_order_quantity_value'] != 0 ? formatCurrency($employee['e_product_order_quantity_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_service_order_quantity']) && $employee['e_service_order_quantity'] != 0 ? formatCurrency($employee['e_service_order_quantity']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_service_order_quantity_value']) && $employee['e_service_order_quantity_value'] != 0 ? formatCurrency($employee['e_service_order_quantity_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_order_quantity']) && $employee['e_total_order_quantity'] != 0 ? formatCurrency($employee['e_total_order_quantity']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_order_quantity_value']) && $employee['e_total_order_quantity_value'] != 0 ? formatCurrency($employee['e_total_order_quantity_value']) : '-') .'</td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ hoàn thành</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_product_order_quantity']) && $employee['per_product_order_quantity'] != 0 ? formatCurrency($employee['per_product_order_quantity'], 2) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_product_order_quantity_value']) && $employee['per_product_order_quantity_value'] != 0 ? formatCurrency($employee['per_product_order_quantity_value'], 2) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_order_quantity']) && $employee['per_service_order_quantity'] != 0 ? formatCurrency($employee['per_service_order_quantity'], 2) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_order_quantity_value']) && $employee['per_service_order_quantity_value'] != 0 ? formatCurrency($employee['per_service_order_quantity_value'], 2) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_order_quantity']) && $employee['per_total_order_quantity'] != 0 ? formatCurrency($employee['per_total_order_quantity'], 2) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_order_quantity_value']) && $employee['per_total_order_quantity_value'] != 0 ? formatCurrency($employee['per_total_order_quantity_value'], 2) : '-') .'</td>';
                    $rows .= '</tr>';
                    if (isset($request->expand) && $request->expand) {
                        foreach ($employee['customer'] as $customerIndex => $cus) {
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($departmentIndex + 1).'.'. ($employeeIndex + 1) .'.'. ($customerIndex + 1) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $cus['customer_name'] ).'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">Kế hoạch</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['product_order_quantity']) && $cus['product_order_quantity'] != 0 ? formatCurrency($cus['product_order_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['product_order_quantity_value']) && $cus['product_order_quantity_value'] != 0 ? formatCurrency($cus['product_order_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['service_order_quantity']) && $cus['service_order_quantity'] != 0 ? formatCurrency($cus['service_order_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['service_order_quantity_value']) && $cus['service_order_quantity_value'] != 0 ? formatCurrency($cus['service_order_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['total_order_quantity']) && $cus['total_order_quantity'] != 0 ? formatCurrency($cus['total_order_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['total_order_quantity_value']) && $cus['total_order_quantity_value'] != 0 ? formatCurrency($cus['total_order_quantity_value']) : '-') .'</td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">Thực hiện</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['e_product_order_quantity']) && $cus['e_product_order_quantity'] != 0 ? formatCurrency($cus['e_product_order_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['e_product_order_quantity_value']) && $cus['e_product_order_quantity_value'] != 0 ? formatCurrency($cus['e_product_order_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['e_service_order_quantity']) && $cus['e_service_order_quantity'] != 0 ? formatCurrency($cus['e_service_order_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['e_service_order_quantity_value']) && $cus['e_service_order_quantity_value'] != 0 ? formatCurrency($cus['e_service_order_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['e_total_order_quantity']) && $cus['e_total_order_quantity'] != 0 ? formatCurrency($cus['e_total_order_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['e_total_order_quantity_value']) && $cus['e_total_order_quantity_value'] != 0 ? formatCurrency($cus['e_total_order_quantity_value']) : '-') .'</td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ hoàn thành</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['per_product_order_quantity']) && $cus['per_product_order_quantity'] != 0 ? formatCurrency($cus['per_product_order_quantity'], 2) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['per_product_order_quantity_value']) && $cus['per_product_order_quantity_value'] != 0 ? formatCurrency($cus['per_product_order_quantity_value'], 2) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['per_service_order_quantity']) && $cus['per_service_order_quantity'] != 0 ? formatCurrency($cus['per_service_order_quantity'], 2) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['per_service_order_quantity_value']) && $cus['per_service_order_quantity_value'] != 0 ? formatCurrency($cus['per_service_order_quantity_value'], 2) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['per_total_order_quantity']) && $cus['per_total_order_quantity'] != 0 ? formatCurrency($cus['per_total_order_quantity'], 2) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($cus['per_total_order_quantity_value']) && $cus['per_total_order_quantity_value'] != 0 ? formatCurrency($cus['per_total_order_quantity_value'], 2) : '-') .'</td>';
                            $rows .= '</tr>';
                        }
                    }
                }
            }
        } else {

        }


        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 300px" rowspan="2"><b>Phòng ban/Bộ phận</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Chỉ tiêu</b></td>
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
                    <td style="border: 1px solid black; text-align: center" colspan="2" rowspan="3"><b>TỔNG CỘNG</b></td>
                    <td style="border: 1px solid black; text-align: left"><b>Kế hoạch</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['product_order_quantity']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['product_order_quantity_value']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['service_order_quantity']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['service_order_quantity_value']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['total_order_quantity']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['total_order_quantity_value']) .'</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: left"><b>Thực hiện</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['e_product_order_quantity']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['e_product_order_quantity_value']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['e_service_order_quantity']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['e_service_order_quantity_value']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['e_total_order_quantity']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['e_total_order_quantity_value']) .'</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: left"><b>Tỷ lệ hoàn thành</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['per_product_order_quantity'], 2) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['per_product_order_quantity_value'], 2) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['per_service_order_quantity'], 2) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['per_service_order_quantity_value'], 2) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['per_total_order_quantity'], 2) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['per_total_order_quantity_value'], 2) .'</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

}
