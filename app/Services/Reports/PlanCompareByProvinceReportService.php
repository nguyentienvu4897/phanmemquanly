<?php
namespace App\Services\Reports;

use App\Model\Customers\WrServiceQuotation;
use App\Model\Plan\Market\MarketCompanyPlan;
use App\Model\Plan\Market\MarketDepartmentPlan;
use App\Model\Plan\Market\MarketEmployeePlan;
use App\Model\Plan\Market\MarketEmployeePlanCustomer;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PlanCompareByProvinceReportService {

    public static function getPlanDepartmentReportSearchData($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];

        // Get Market Plan
        // theo tỉnh tp cố định
        $marketPlan_1 = self::getMarketPlanProvinceTimeFixed_1($request, $permissions);

        // theo tỉnh tp so sánh
        $marketPlan_2 = self::getMarketPlanProvinceTimeFixed_2($request, $permissions);

        // các month mà tp so sánh có mà bên cố định không có
        $mont_diffs = array_diff($marketPlan_2->pluck('month')->toArray(), $marketPlan_1->pluck('month')->toArray());
        $marketPlan_2_diffs = $marketPlan_2->filter(function ($q) use ($mont_diffs) {
            return in_array($q->month, $mont_diffs);
        });

        foreach ($marketPlan_1 as $q1) {
            $q1->number_customer_ = 0;
            $q1->number_quotation_ = 0;
            $q1->total_after_vat_ = 0;
            foreach ($marketPlan_2 as $q2) {
                if($q1->month == $q2->month) {
                    $q1->number_customer_ = $q2->number_customer;
                    $q1->number_quotation_ = $q2->number_quotation;
                    $q1->total_after_vat_ = $q2->total_after_vat;
                }
            }
        }

        foreach ($marketPlan_2_diffs as $marketPlan_2_diff) {
            $item = new \stdClass();
            $item->month = $marketPlan_2_diff->month;
            $item->number_customer = 0;
            $item->number_quotation = 0;
            $item->total_after_vat = 0;
            $item->number_customer_ = $marketPlan_2_diff->number_customer;
            $item->number_quotation_ = $marketPlan_2_diff->number_quotation;
            $item->total_after_vat_ = $marketPlan_2_diff->total_after_vat;

            $marketPlan_1->push(($item));
        }

        return $marketPlan_1->map(function ($q) use ($request) {
            $q->diff_total_number_customer = ($q->number_customer_ - $q->number_customer);
            $q->diff_total_order_quantity = ($q->number_quotation_ - $q->number_quotation);
            $q->diff_total_order_quantity_value = ($q->total_after_vat_ - $q->total_after_vat);

            $q->diff_total_number_customer_percent = $q->number_customer ? number_format($q->number_customer_ / $q->number_customer * 100) : 0 ;
            $q->diff_total_order_quantity_percent = $q->number_quotation ? number_format($q->number_quotation_ / $q->number_quotation * 100) :0 ;
            $q->diff_total_order_quantity_value_percent = $q->total_after_vat ? number_format($q->total_after_vat_ / $q->total_after_vat * 100) : 0 ;
            return $q;
        })->sortBy('month')->values();
    }

    public static function getMarketPlanCompany($request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'month';
        $order = $request->sortOrder ?? 'DESC';
        // tỉnh/tp cố định
        $query_1 = MarketCompanyPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'm.month',
                'm.created_at',

                DB::raw('SUM(cu.product_order_quantity) as product_order_quantity'),
                DB::raw('SUM(cu.product_order_quantity_value) as product_order_quantity_value'),
                DB::raw('SUM(cu.service_order_quantity) as service_order_quantity'),
                DB::raw('SUM(cu.service_order_quantity_value) as service_order_quantity_value'),
//                DB::raw('SUM(m.total_order_quantity) as total_order_quantity'),
//                DB::raw('SUM(m.total_order_quantity_value) as total_order_quantity_value'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NULL THEN cu.customer_id END) AS number_customer_common'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NOT NULL THEN cu.customer_id END) AS number_customer_following'),
            ])
                ->from('market_company_plans as c')
                ->join('market_department_plans as d', 'd.market_company_plan_id', '=', 'c.id')
                ->join('market_employee_plans as e', 'e.market_department_plan_id', '=', 'd.id')
                ->join('market_employee_plan_months as m', 'm.market_employee_plan_id', '=', 'e.id')
                ->join('market_employee_plan_provinces as p', 'p.market_employee_plan_month_id', '=', 'm.id')
                ->join('market_employee_plan_customers as cu', 'cu.market_employee_plan_province_id', '=', 'p.id')
                ->join('companies', 'companies.id', '=', 'c.company_id')
                ->where('c.status', MarketCompanyPlan::DA_DUYET)
                ->whereIn('p.province_id', $request->province_id_1);

            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy('m.month');
        }, 'sub')
            ->select(['*', DB::raw('number_customer_common + number_customer_new + number_customer_following AS total_number_customer')])
            ->orderBy('month', 'asc')
            ->get();

       $months = range($request->from_month, $request->to_month);

       // các month không có dữ liệu
       $month_diff_1 = array_diff($months, $query_1->pluck('month')->toArray());

        foreach ($month_diff_1 as $month) {
            $item = [];
            $item['month'] = $month;
            $item['product_order_quantity'] = 0;
            $item['product_order_quantity_value'] = 0;
            $item['service_order_quantity'] = 0;
            $item['service_order_quantity_value'] = 0;
            $item['total_order_quantity'] = 0;
            $item['total_order_quantity_value'] = 0;
            $item['number_customer_common'] = 0;
            $item['number_customer_new'] = 0;
            $item['number_customer_following'] = 0;
            $item['total_number_customer'] = 0;

            $query_1->push((object)($item));
        }

        // tỉnh/tp so sánh
        $query_2 = MarketCompanyPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'm.month',
                'm.created_at',
                DB::raw('SUM(cu.product_order_quantity) as product_order_quantity'),
                DB::raw('SUM(cu.product_order_quantity_value) as product_order_quantity_value'),
                DB::raw('SUM(cu.service_order_quantity) as service_order_quantity'),
                DB::raw('SUM(cu.service_order_quantity_value) as service_order_quantity_value'),
//                DB::raw('SUM(m.total_order_quantity) as total_order_quantity'),
//                DB::raw('SUM(m.total_order_quantity_value) as total_order_quantity_value'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NULL THEN cu.customer_id END) AS number_customer_common'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NOT NULL THEN cu.customer_id END) AS number_customer_following'),
            ])
                ->from('market_company_plans as c')
                ->join('market_department_plans as d', 'd.market_company_plan_id', '=', 'c.id')
                ->join('market_employee_plans as e', 'e.market_department_plan_id', '=', 'd.id')
                ->join('market_employee_plan_months as m', 'm.market_employee_plan_id', '=', 'e.id')
                ->join('market_employee_plan_provinces as p', 'p.market_employee_plan_month_id', '=', 'm.id')
                ->join('market_employee_plan_customers as cu', 'cu.market_employee_plan_province_id', '=', 'p.id')
                ->join('companies', 'companies.id', '=', 'c.company_id')
                ->where('c.status', MarketCompanyPlan::DA_DUYET)
                ->whereIn('p.province_id', $request->province_id_2);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy('m.month');
        }, 'sub')
            ->select(['*', DB::raw('number_customer_common + number_customer_new + number_customer_following AS total_number_customer')])
            ->orderBy('month', 'asc')
            ->get();

        $month_diff_2 = array_diff($months, $query_2->pluck('month')->toArray());

        foreach ($month_diff_2 as $month) {
            $item = [];
            $item['month'] = $month;
            $item['product_order_quantity'] = 0;
            $item['product_order_quantity_value'] = 0;
            $item['service_order_quantity'] = 0;
            $item['service_order_quantity_value'] = 0;
            $item['total_order_quantity'] = 0;
            $item['total_order_quantity_value'] = 0;
            $item['number_customer_common'] = 0;
            $item['number_customer_new'] = 0;
            $item['number_customer_following'] = 0;
            $item['total_number_customer'] = 0;

            $query_2->push((object)($item));
        }

        foreach ($query_1 as $q1) {
            $q1->product_order_quantity_ = 0;
            $q1->product_order_quantity_value_ = 0;
            $q1->service_order_quantity_ = 0;
            $q1->service_order_quantity_value_ = 0;
            $q1->total_order_quantity_ = 0;
            $q1->total_order_quantity_value_ = 0;
            $q1->total_number_customer_ = 0;
            foreach ($query_2 as $q2) {
                if($q1->month == $q2->month) {
                    $q1->product_order_quantity_ = $q2->product_order_quantity;
                    $q1->product_order_quantity_value_ = $q2->product_order_quantity_value;
                    $q1->service_order_quantity_ = $q2->service_order_quantity;
                    $q1->service_order_quantity_value_ = $q2->service_order_quantity_value;
                    $q1->total_order_quantity_ = $q2->total_order_quantity;
                    $q1->total_order_quantity_value_ = $q2->total_order_quantity_value;
                    $q1->total_number_customer_ = $q2->total_number_customer;
                }
            }
        }

        $query_1 = $query_1->sortBy('month')->values();

        return $query_1->map(function ($q) use ($request) {
            $q->total_order_quantity = $q->service_order_quantity + $q->product_order_quantity;
            $q->total_order_quantity_ = $q->service_order_quantity_ + $q->product_order_quantity_;

            $q->total_order_quantity_value = $q->service_order_quantity_value + $q->product_order_quantity_value;
            $q->total_order_quantity_value_ = $q->service_order_quantity_value_ + $q->product_order_quantity_value_;

            // hàng hóa
            if($request->target == 2) {
                $q->total_order_quantity = $q->product_order_quantity;
                $q->total_order_quantity_ = $q->product_order_quantity_;

                $q->total_order_quantity_value = $q->product_order_quantity_value;
                $q->total_order_quantity_value_ = $q->product_order_quantity_value_;
            } else if($request->target == 3) {
                $q->total_order_quantity = $q->service_order_quantity;
                $q->total_order_quantity_ = $q->service_order_quantity_;

                $q->total_order_quantity_value = $q->service_order_quantity_value;
                $q->total_order_quantity_value_ = $q->service_order_quantity_value_;
            } else {
                $q->total_order_quantity = $q->service_order_quantity + $q->product_order_quantity;
                $q->total_order_quantity_ = $q->service_order_quantity_ + $q->product_order_quantity_;

                $q->total_order_quantity_value = $q->service_order_quantity_value + $q->product_order_quantity_value;
                $q->total_order_quantity_value_ = $q->service_order_quantity_value_ + $q->product_order_quantity_value_;
            }

            $q->diff_total_number_customer = abs($q->total_number_customer - $q->total_number_customer_);
            $q->diff_total_order_quantity = abs($q->total_order_quantity - $q->total_order_quantity_);
            $q->diff_total_order_quantity_value = abs($q->total_order_quantity_value - $q->total_order_quantity_value_);

            $q->diff_total_number_customer_percent = $q->total_number_customer ? number_format($q->total_number_customer_ / $q->total_number_customer * 100) : 0 ;
            $q->diff_total_order_quantity_percent = $q->total_order_quantity ? number_format($q->total_order_quantity_ / $q->total_order_quantity * 100) :0 ;
            $q->diff_total_order_quantity_value_percent = $q->total_order_quantity_value ? number_format($q->total_order_quantity_value_ / $q->total_order_quantity_value * 100) : 0 ;
            return $q;
        });
    }

    public static function getMarketPlanProvinceTimeFixed_1($request, $permissions)
    {
        $firm = collect();
        $wrfirm = collect();
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function ($query) use ($request, $permissions) {
            $select = [
                'f.id',
                'f.customer_id',
                'f.created_at',
                'f.total_after_vat'
            ];
            $query->from('firm_quotations as f')
                ->join('customers as c', 'f.customer_id', '=', 'c.id')
                ->where(function($q)     {
                    $q->where('f.status', FirmQuotation::DA_DUYET)
                        ->orWhere('f.status', FirmQuotation::DA_LAP_HD)
                        ->orWhere('f.status', FirmQuotation::KHONG_HIEU_LUC);
                })
                ->whereIn('c.province_id', $request->province_id_1);

            $query = self::filterSearch($request, $permissions, $query);
            $query = $query->select($select);
        }, 'sub')
            ->groupBy([
                DB::raw('MONTH(created_at)'),
            ])
            ->select([
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(id) AS number_quotation'),
                DB::raw('SUM(total_after_vat) as total_after_vat'),
                DB::raw('JSON_ARRAYAGG(sub.customer_id) as e_number_customer_ary'),
            ])
            ->get();
        
        foreach ($firm_quotations as $item) {
            $e_number_customer_ary = json_decode($item['e_number_customer_ary'], true);
            $item['e_number_customer_ary'] = array_values(array_filter(array_unique($e_number_customer_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['number_customer'] = count($item['e_number_customer_ary']);
            $item['number_quotation'] = $item['number_quotation'];
            $item['total_after_vat'] = $item['total_after_vat'];
            $firm->push((object) [
                'month' => $item['month'],
                'number_customer' => $item['number_customer'],
                'number_quotation' => $item['number_quotation'],
                'total_after_vat' => $item['total_after_vat'],
                'e_number_customer_ary' => $item['e_number_customer_ary'],
            ]);
        }

        $wr_quotations = WrServiceQuotation::fromSub(function ($query) use ($request, $permissions) {
            $select = [
                'f.id',
                'f.customer_id',
                'f.created_at',
                'f.total_after_vat'
            ];
            $query->from('wr_service_quotations as f')
                ->join('customers as c', 'f.customer_id', '=', 'c.id')
                ->where(function($q) {
                    $q->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT)
                        ->orWhere('f.status', FirmQuotation::KHONG_HIEU_LUC);
                })
                ->whereIn('c.province_id', $request->province_id_1);

            $query = self::filterSearch($request, $permissions, $query);
            $query = $query->select($select);
        }, 'sub')
            ->groupBy([
                DB::raw('MONTH(created_at)'),
                DB::raw('YEAR(created_at)')
            ])
            ->select([
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(id) AS number_quotation'),
                DB::raw('SUM(total_after_vat) as total_after_vat'),
                DB::raw('JSON_ARRAYAGG(sub.customer_id) as e_number_customer_ary'),
            ])
            ->get();
        
        foreach ($wr_quotations as $item) {
            $e_number_customer_ary = json_decode($item['e_number_customer_ary'], true);
            $item['e_number_customer_ary'] = array_values(array_filter(array_unique($e_number_customer_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['number_customer'] = count($item['e_number_customer_ary']);
            $item['number_quotation'] = $item['number_quotation'];
            $item['total_after_vat'] = $item['total_after_vat'];
            $wrfirm->push((object) [
                'month' => $item['month'],
                'number_customer' => $item['number_customer'],
                'number_quotation' => $item['number_quotation'],
                'total_after_vat' => $item['total_after_vat'],
                'e_number_customer_ary' => $item['e_number_customer_ary'],
            ]);
        }

        // tất cả
        if($request->target == 1) {
            $merged = $firm->merge($wrfirm)->groupBy('month')->map(function ($items) {
                $merged_customers = $items->pluck('e_number_customer_ary')->flatten()->unique()->values()->all();
                return (object) [
                    'month' => $items->first()->month,
                    'number_customer' => count($merged_customers),
                    'number_quotation' =>   $items->sum(fn($item) => (int) $item->number_quotation),
                    'total_after_vat' => $items->sum(fn($item) => (float) $item->total_after_vat),
                    'e_number_customer_ary' => $merged_customers,
                ];
            });
            $quotations = $merged->sortBy('month')->values();
        } elseif ($request->target == 2) {
            $quotations = $firm->sortBy('month')->values();
        } elseif ($request->target == 3) {
            $quotations = $wrfirm->sortBy('month')->values();
        }

        return $quotations;
    }

    public static function getMarketPlanProvinceTimeFixed_2($request, $permissions)
    {
        $firm = collect();
        $wrfirm = collect();
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function ($query) use ($request, $permissions) {
            $select = [
                'f.id',
                'f.customer_id',
                'f.created_at',
                'f.total_after_vat'
            ];
            $query->from('firm_quotations as f')
                ->join('customers as c', 'f.customer_id', '=', 'c.id')
                ->where(function($q)     {
                    $q->where('f.status', FirmQuotation::DA_DUYET)
                        ->orWhere('f.status', FirmQuotation::DA_LAP_HD)
                        ->orWhere('f.status', FirmQuotation::KHONG_HIEU_LUC);
                })
                ->whereIn('c.province_id', $request->province_id_2);

            $query = self::filterSearch($request, $permissions, $query);
            $query = $query->select($select);
        }, 'sub')
            ->groupBy([
                DB::raw('MONTH(created_at)'),
            ])
            ->select([
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(id) AS number_quotation'),
                DB::raw('SUM(total_after_vat) as total_after_vat'),
                DB::raw('JSON_ARRAYAGG(sub.customer_id) as e_number_customer_ary'),
            ])
            ->get();
        
        foreach ($firm_quotations as $item) {
            $e_number_customer_ary = json_decode($item['e_number_customer_ary'], true);
            $item['e_number_customer_ary'] = array_values(array_filter(array_unique($e_number_customer_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['number_customer'] = count($item['e_number_customer_ary']);
            $item['number_quotation'] = $item['number_quotation'];
            $item['total_after_vat'] = $item['total_after_vat'];
            $firm->push((object) [
                'month' => $item['month'],
                'number_customer' => $item['number_customer'],
                'number_quotation' => $item['number_quotation'],
                'total_after_vat' => $item['total_after_vat'],
                'e_number_customer_ary' => $item['e_number_customer_ary'],
            ]);
        }

        $wr_quotations = WrServiceQuotation::fromSub(function ($query) use ($request, $permissions) {
            $select = [
                'f.id',
                'f.customer_id',
                'f.created_at',
                'f.total_after_vat'
            ];
            $query->from('wr_service_quotations as f')
                ->join('customers as c', 'f.customer_id', '=', 'c.id')
                ->where(function($q) {
                    $q->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT)
                        ->orWhere('f.status', FirmQuotation::KHONG_HIEU_LUC);
                })
                ->whereIn('c.province_id', $request->province_id_2);

            $query = self::filterSearch($request, $permissions, $query);
            $query = $query->select($select);
        }, 'sub')
            ->groupBy([
                DB::raw('MONTH(created_at)'),
                DB::raw('YEAR(created_at)')
            ])
            ->select([
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(id) AS number_quotation'),
                DB::raw('SUM(total_after_vat) as total_after_vat'),
                DB::raw('JSON_ARRAYAGG(sub.customer_id) as e_number_customer_ary'),
            ])
            ->get();
        
        foreach ($wr_quotations as $item) {
            $e_number_customer_ary = json_decode($item['e_number_customer_ary'], true);
            $item['e_number_customer_ary'] = array_values(array_filter(array_unique($e_number_customer_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['number_customer'] = count($item['e_number_customer_ary']);
            $item['number_quotation'] = $item['number_quotation'];
            $item['total_after_vat'] = $item['total_after_vat'];
            $wrfirm->push((object) [
                'month' => $item['month'],
                'number_customer' => $item['number_customer'],
                'number_quotation' => $item['number_quotation'],
                'total_after_vat' => $item['total_after_vat'],
                'e_number_customer_ary' => $item['e_number_customer_ary'],
            ]);
        }

        // tất cả
        if($request->target == 1) {
            $merged = $firm->merge($wrfirm)->groupBy('month')->map(function ($items) {
                $merged_customers = $items->pluck('e_number_customer_ary')->flatten()->unique()->values()->all();
                return (object) [
                    'month' => $items->first()->month,
                    'number_customer' => count($merged_customers),
                    'number_quotation' =>   $items->sum(fn($item) => (int) $item->number_quotation),
                    'total_after_vat' => $items->sum(fn($item) => (float) $item->total_after_vat),
                    'e_number_customer_ary' => $merged_customers,
                ];
            });
            $quotations = $merged->sortBy('month')->values();
        } elseif ($request->target == 2) {
            $quotations = $firm->sortBy('month')->values();
        } elseif ($request->target == 3) {
            $quotations = $wrfirm->sortBy('month')->values();
        }

        return $quotations;
    }

    public static function filterSearch($request, $permissions, $query)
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
        } else if ($permissions['is_company']) {
            $query->where('f.company_id', '=', auth()->user()->info->company_id);
        } else if ($permissions['is_department']) {
            $query->where('f.department_id', '=', auth()->user()->info->department_id);
        } else if ($permissions['is_part']) {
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

        return $query;
    }

    public static function printMarketPlanProvince($data, $type = 'print')
    {
        $rows = '';
        foreach ($data['data'] as $index => $item) {
            $item = collect($item);
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;"> Tháng '. $item['month'] . '</td>';
            if ($type == 'print') {
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['number_customer'] != 0 ? formatCurrency($item['number_customer']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['number_quotation'] != 0 ? formatCurrency($item['number_quotation']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['total_after_vat'] != 0 ? formatCurrency($item['total_after_vat'], 2) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['number_customer_'] != 0 ? formatCurrency($item['number_customer_']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['number_quotation_'] != 0 ? formatCurrency($item['number_quotation_']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['total_after_vat_'] != 0 ? formatCurrency($item['total_after_vat_'], 2) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['diff_total_number_customer'] != 0 ? formatCurrency($item['diff_total_number_customer']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['diff_total_order_quantity'] != 0 ? formatCurrency($item['diff_total_order_quantity']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['diff_total_order_quantity_value'] != 0 ? formatCurrency($item['diff_total_order_quantity_value'], 2) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['diff_total_number_customer_percent'] != 0 ? formatCurrency($item['diff_total_number_customer_percent'], 2) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['diff_total_order_quantity_percent'] != 0 ? formatCurrency($item['diff_total_order_quantity_percent'], 2) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['diff_total_order_quantity_value_percent'] != 0 ? formatCurrency($item['diff_total_order_quantity_value_percent'], 2) : '-') .'%</td>';
            } else {
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['number_customer'] != 0 ? ($item['number_customer']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['number_quotation'] != 0 ? ($item['number_quotation']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['total_after_vat'] != 0 ? ($item['total_after_vat']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['number_customer_'] != 0 ? ($item['number_customer_']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['number_quotation_'] != 0 ? ($item['number_quotation_']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['total_after_vat_'] != 0 ? ($item['total_after_vat_']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['diff_total_number_customer'] != 0 ? ($item['diff_total_number_customer']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['diff_total_order_quantity'] != 0 ? ($item['diff_total_order_quantity']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['diff_total_order_quantity_value'] != 0 ? ($item['diff_total_order_quantity_value']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['diff_total_number_customer_percent'] != 0 ? ($item['diff_total_number_customer_percent']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['diff_total_order_quantity_percent'] != 0 ? ($item['diff_total_order_quantity_percent']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['diff_total_order_quantity_value_percent'] != 0 ? ($item['diff_total_order_quantity_value_percent']) : '-') .'</td>';
            }
            $rows .= '</tr>';
        }

        $total = '';
        if ($type == 'print') {
            $total .= '<td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_number_customer'] != 0 ? formatCurrency($data['total']['total_number_customer'], 2) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_order_quantity'] != 0 ? formatCurrency($data['total']['total_order_quantity'], 2) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_order_quantity_value'] != 0 ? formatCurrency($data['total']['total_order_quantity_value'], 2) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_number_customer_'] != 0 ? formatCurrency($data['total']['total_number_customer_'], 2) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_order_quantity_'] != 0 ? formatCurrency($data['total']['total_order_quantity_'], 2) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_order_quantity_value_'] != 0 ? formatCurrency($data['total']['total_order_quantity_value_'], 2) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['diff_total_number_customer'] != 0 ? formatCurrency($data['total']['diff_total_number_customer'], 2) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['diff_total_order_quantity'] != 0 ? formatCurrency($data['total']['diff_total_order_quantity'], 2) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['diff_total_order_quantity_value'] != 0 ? formatCurrency($data['total']['diff_total_order_quantity_value'], 2) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['diff_total_number_customer_percent'] != 0 ? formatCurrency($data['total']['diff_total_number_customer_percent'], 2) : '-') .'%</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['diff_total_order_quantity_percent'] != 0 ? formatCurrency($data['total']['diff_total_order_quantity_percent'], 2): '-') .'%</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['diff_total_order_quantity_value_percent'] != 0 ? formatCurrency($data['total']['diff_total_order_quantity_value_percent'], 2) : '-') .'%</b></td>';
        } else {
            $total .= '<td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_number_customer'] != 0 ? ($data['total']['total_number_customer']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_order_quantity'] != 0 ? ($data['total']['total_order_quantity']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_order_quantity_value'] != 0 ? ($data['total']['total_order_quantity_value']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_number_customer_'] != 0 ? ($data['total']['total_number_customer_']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_order_quantity_'] != 0 ? ($data['total']['total_order_quantity_']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_order_quantity_value_'] != 0 ? ($data['total']['total_order_quantity_value_']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['diff_total_number_customer'] != 0 ? ($data['total']['diff_total_number_customer']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['diff_total_order_quantity'] != 0 ? ($data['total']['diff_total_order_quantity']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['diff_total_order_quantity_value'] != 0 ? ($data['total']['diff_total_order_quantity_value']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['diff_total_number_customer_percent'] != 0 ? ($data['total']['diff_total_number_customer_percent']) : '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['diff_total_order_quantity_percent'] != 0 ? ($data['total']['diff_total_order_quantity_percent']): '-') .'</b></td>
            <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['diff_total_order_quantity_value_percent'] != 0 ? ($data['total']['diff_total_order_quantity_value_percent']) : '-') .'</b></td>';
        }

        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Tháng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 300px" colspan="3"><b>'.str_replace('&', ' &amp; ', $data['table_title']['province_1'] ).'</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 300px" colspan="3"><b>'.str_replace('&', ' &amp; ', $data['table_title']['province_2'] ).'</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 300px" colspan="3"><b>Chênh lệch giá trị</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 210px" colspan="3"><b>Tỷ lệ chênh lệch</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL báo giá</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 160px"><b>Giá trị báo giá</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL báo giá</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 160px"><b>Giá trị báo giá</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL báo giá</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 160px"><b>Giá trị báo giá</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL báo giá</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>Giá trị báo giá</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center" colspan="2"><b>TỔNG CỘNG</b></td>
                    '.$total.'
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

}
