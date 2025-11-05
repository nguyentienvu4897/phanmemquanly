<?php


namespace App\Services\Sale\Firm\Contract;

use App\Employee;
use App\Model\Common\CompanyRuleCommission;
use App\Model\Common\Config;
use App\Model\Common\Department;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\Part;
use App\Model\Common\Regulation;
use App\Model\Division\Department\DivisionMarketDepartment;
use App\Model\Division\Department\DivisionMarketDepartmentProvince;
use App\Model\Product\ProductUnit;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccounting;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccountingDepartment;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccountingDepartmentDetail;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccountingEmployee;
use App\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class FirmSupportAccountingService
{
    /**
     * Lấy thông tin để hiển thị ở form hỗ trợ hạch toán
     * @param $contract
     * @return array|null
     */
    public function getAccountingInfo($contract, $re_cal_all = false): ?array
    {
        $support_accounting = FirmSupportAccounting::query()
            ->with([
                'department_main.details',
                'department_main.regulation',
                'department_main.employees',
                'departments_support.details',
                'departments_support.regulation',
                'departments_support.employees',
            ])
            ->where([
                'contractable_id' => $contract->id,
                'contractable_type' => FirmContract::class
            ])
            ->first();
        $department_main = $departments_support = [];
        if ($support_accounting && $support_accounting->department_main && !$re_cal_all) {
            $department_main = $support_accounting->department_main->toArray();
            if (in_array($contract->status, [1, 2, 4])) {
                $contract->getImplements($contract->id, FirmContract::class, 'show');
                $departmentData = $contract->department_main;
                $department_main['risk_fund'] = $departmentData['risk_fund'];
                $department_main['risk_fund_percent'] = $departmentData['risk_fund'];
            }

            $department_main['regulation']['commission_sale_percent'] = $department_main['details'][0]['commission_sale_percent'];
            $departments_support = $support_accounting->departments_support->toArray();
            // trả về các thông tin đã nhập
            $contract_execution_costs = json_decode($support_accounting->contract_execution_costs, true);
            $prepareData = array_merge($contract_execution_costs, [
                'minimum_effective_performance_of_contract' => $support_accounting->minimum_effective_performance_of_contract,
                'source_of_capital' => $support_accounting->source_of_capital,
                'discount_tndn_percent' => $support_accounting->discount_tndn_percent,
                'market_cost_extra' => $support_accounting->market_cost_extra,
                'status' => $support_accounting->status,
                'total_contract_execution_costs' => $support_accounting->total_contract_execution_costs,
                'department_main' => $department_main,
                'departments_support' => $departments_support,
                'bonus_contract_before_vat' => $support_accounting->bonus_contract_before_vat,
                'redundancy_cost' => $support_accounting->redundancy_cost
            ]);
            $tndn_percent = $support_accounting->tndn_percent;
            $discount_tndn_percent = $support_accounting->discount_tndn_percent;
            $tndn_percent_config = $support_accounting->discount_tndn_percent;

        } else {
            $company = $contract->employee_create->info->company;
            $config = Config::getConfig();
            $tndn_percent = $contract->has_invoice ? $config->tndn : 0;
            $discount_tndn_percent = $config->tndn;
            $tndn_percent_config = $config->tndn;
            $prepareData = [
                'status' => 0,
                'minimum_effective_performance_of_contract' => $company->minimum_stipulation_effect_contract
            ];
            if (in_array($contract->type, [FirmContract::PL_BO_SUNG , FirmContract::HDDA_PLBS, FirmContract::HDNT_PLBS, FirmContract::DON_HANG_NGUYEN_TAC]) && $contract->parent_contract) {
                $parent_support_accounting = $contract->parent_contract->support_accounting;
                $discount_tndn_percent = $parent_support_accounting->discount_tndn_percent;
                $tndn_percent_config = $parent_support_accounting->discount_tndn_percent;
                $tndn_percent = $parent_support_accounting->tndn_percent;
            }
        }

        $cost_for_market_cost = $contract->total_product_before_vat + $contract->total_revenue_before_vat;
        $cost_for_market_cost_extra = $contract->total_product_before_vat + $contract->total_revenue_before_vat + $contract->total_other_before_vat;
        $market_costs_percent = $cost_for_market_cost ? round($contract->total_market_costs / $cost_for_market_cost * 100, 2) : 0;

        $price = $this->getPrice($contract);
        $extra = $this->getExtra($contract);
        $after_extra = $this->getAfterExtra($contract);
        $discount = $this->getDiscount($contract);
        $before_vat = $this->getBeforeVat($contract);
        $discount_rate = $this->getDiscountRate($contract);
        $net_price = $this->getNetPrice($price, $discount_rate);
        $discount_rate_before_vat = $discount_rate['total'] - ($discount['total'] - $discount['delivery_cost']) - $contract->total_market_costs;
        // % này dùng để xác định quy chế
        $discount_rate_before_vat_percent = 0;
        if ($net_price['total'] != 0) {
            $discount_rate_before_vat_percent = round($discount_rate_before_vat / $net_price['total'] * 100, 2);
        }
        $delivery_tndn = round($before_vat['delivery_cost'] * $tndn_percent / 100);
        $delivery_after_vat = $before_vat['delivery_cost'] - $delivery_tndn;

        $products_under_net_price = $product_types = [];
        if ($contract->type == FirmContract::HOP_DONG_NGUYEN_TAC || $contract->type == FirmContract::HDNT_PLBS) {
            list($products_under_net_price, $product_types) = $this->getProductsUnderNetPrice($contract);
            if (count($products_under_net_price)) {
                usort($products_under_net_price, function($a, $b) {
                    return $a['percent'] - $b['percent'];
                });
                $discount_rate_before_vat_percent = $products_under_net_price[0]['percent'];
            }
        }

        // tính doanh số tiêu chuẩn hàng hóa + dịch vụ
        $base_commission_sale = $this->getBaseCommissionSale($contract->products, $contract->revenue_costs);

        if (!$support_accounting) {
            $current_user = auth()->user();
            list ($department_main, $departments_support) = $this->getDepartmentImplement($current_user, $contract,
                $discount_rate_before_vat_percent, $product_types);
            $department_main['regulation']['discount_tndn_percent'] = $tndn_percent;
        }
        if ($re_cal_all) {
            $current_user = $support_accounting->employee_create;
            list ($department_main, $departments_support) = $this->getDepartmentImplement($current_user, $contract,
                $discount_rate_before_vat_percent, $product_types);
            $department_main['regulation']['discount_tndn_percent'] = $tndn_percent;
            $department_main['regulation']['month_percent'] = 1;
            $department_main['regulation']['after_commission_percent'] = 1.5;
            $department_main['regulation']['commission_sale_percent'] = 85;
            foreach ($departments_support as $k => $value) {
                $departments_support[$k]['regulation']['commission_sale_percent'] = 15;
                $departments_support[$k]['regulation']['month_percent'] = 1;
                $departments_support[$k]['regulation']['after_commission_percent'] = 1.5;
            }
        }

        $regulation = $department_main['regulation'];
        if ($regulation && isset($regulation['conditions_commissions'])) {
            $conditions_commissions = json_decode($regulation['conditions_commissions'], true);
            $over_date = 0;
            foreach ($conditions_commissions as $item) {
                if (isset($item['receive_percent']) && $item['receive_percent'] == 100) {
                    $over_date = $item['to_day'] ?? 0;
                    break;
                }
            }
        }
        return array_merge([
            'id' => $contract->id,
            'code' => $contract->code,
            'price' => $price,
            'extra' => $extra,
            'after_extra' => $after_extra,
            'discount' => $discount,
            'before_vat' => $before_vat,
            'total_vat' => $contract->total_vat,
            'total_after_vat' => $contract->total_after_vat,
            'discount_rate' => $discount_rate,
            'net_price' => $net_price,
            'market_costs_percent' => $market_costs_percent,
            'total_market_costs' => $contract->total_market_costs,
            'market_costs' => $contract->market_costs ? json_decode($contract->market_costs) : [],
            'cost_for_market_cost' => $cost_for_market_cost,
            'discount_rate_before_vat' => $discount_rate_before_vat,
            'discount_rate_before_vat_percent' => $discount_rate_before_vat_percent,
            'cost_for_market_cost_extra' => $cost_for_market_cost_extra,
            'tndn_percent' => $tndn_percent,
            'discount_tndn_percent' => $discount_tndn_percent,
            'tndn_percent_config' => $tndn_percent_config,
            'delivery_tndn' => $delivery_tndn,
            'delivery_after_vat' => $delivery_after_vat,
            'cost_price' => $contract->cost_price,
            'cost_price_vat' => $contract->cost_price_vat,
            'cost_price_after_vat' => ($contract->cost_price + $contract->cost_price_vat),
            'department_main' => $department_main,
            'departments_support' => $departments_support,
            'products_under_net_price' => $products_under_net_price,
            'revenue_calculates_productivity_bonus' => auth()->user()->info->company->revenue_calculates_productivity_bonus ?? 0,
            'base_commission_sale' => $base_commission_sale,
            'created_at' => $contract->created_at->format('Y-m-d'),
            'over_date' => $over_date ?? 0
        ], $prepareData);
    }

    /**
     * @param $contract
     * @return array
     */
    private function getPrice($contract): array
    {
        return [
            'total' => $contract->total_cost,
            'product' => $contract->total_product_cost,
            'repair_service' => $contract->total_revenue_cost,
            'other_cost' => $contract->total_other_cost,
            'delivery_cost' => $contract->delivery_cost,
        ];
    }

    /**
     * @param $contract
     * @return array
     */
    private function getExtra($contract): array
    {
        return [
            'total' => $contract->total_extra,
            'percent' => intval($contract->total_cost) ? $contract->total_extra / $contract->total_cost * 100 : 0,
            'product' => $contract->total_product_extra,
            'repair_service' => $contract->total_revenue_extra,
            'other_cost' => $contract->total_other_extra,
            'delivery_cost' => $contract->delivery_extra,
        ];
    }

    /**
     * @param $contract
     * @return array
     */
    private function getAfterExtra($contract): array
    {
        return [
            'total' => $contract->total_cost + $contract->total_extra,
            'percent' => intval($contract->total_cost) ? ($contract->total_cost + $contract->total_extra) / $contract->total_cost * 100 : 0,
            'product' => $contract->total_product_cost + $contract->total_product_extra,
            'repair_service' => $contract->total_revenue_cost + $contract->total_revenue_extra,
            'other_cost' => $contract->total_other_cost + $contract->total_other_extra,
            'delivery_cost' => $contract->delivery_cost + $contract->delivery_extra,
        ];
    }

    /**
     * @param $contract
     * @return array
     */
    private function getDiscount($contract): array
    {
        $total_after_extra = $contract->total_cost + $contract->total_extra;
        return [
            'total' => $contract->total_discount,
            'percent' => intval($total_after_extra) ? $contract->total_discount / $total_after_extra * 100 : 0,
            'product' => $contract->total_product_discount,
            'repair_service' => $contract->total_revenue_discount,
            'other_cost' => $contract->total_other_discount,
            'delivery_cost' => $contract->delivery_discount,
        ];
    }

    /**
     * @param $contract
     * @return array
     */
    private function getBeforeVat($contract): array
    {
        return [
            'total' => $contract->total_before_vat,
            'percent' => intval($contract->total_cost ) ? $contract->total_before_vat / $contract->total_cost * 100 : 0,
            'product' => $contract->total_product_before_vat,
            'repair_service' => $contract->total_revenue_before_vat,
            'other_cost' => $contract->total_other_before_vat,
            'delivery_cost' => $contract->delivery_before_vat
        ];
    }

    /**
     * @param $contract
     * @return array
     */
    private function getDiscountRate($contract): array
    {
        if (in_array($contract->type, [FirmContract::HOP_DONG_NGUYEN_TAC, FirmContract::DON_HANG_NGUYEN_TAC])) {
            $total_product_discount_rate = $contract->products->sum(function ($p) {
                return $p->root_quantity * $p->allocated_price * $p->sale_max_percent / 100;
            });
            $total_repair_service_discount_rate = $contract->revenue_costs->sum(function ($c) {
                return $c->allocated_price * $c->sale_max_percent / 100;
            });
        } else {
            $total_product_discount_rate = $contract->products->sum(function ($p) {
                return $p->root_quantity * $p->price * $p->sale_max_percent / 100;
            });
            $total_repair_service_discount_rate = $contract->revenue_costs->sum(function ($c) {
                return $c->price * $c->sale_max_percent / 100;
            });
        }
        $total_other_cost_discount_rate = $contract->costs->sum(function ($c) {
            return $c->price * $c->sale_max_percent / 100;
        });
        return [
            'total' => round($total_product_discount_rate + $total_repair_service_discount_rate + $total_other_cost_discount_rate),
            'product' => round($total_product_discount_rate),
            'repair_service' => round($total_repair_service_discount_rate),
            'other_cost' => round($total_other_cost_discount_rate)
        ];
    }

    /**
     * @param $price
     * @param $discount_rate
     * @return array
     */
    private function getNetPrice($price, $discount_rate): array
    {
        $product = $price['product'] - $discount_rate['product'];
        $repair_service = $price['repair_service'] - $discount_rate['repair_service'];
        $other_cost = $price['other_cost'] - $discount_rate['other_cost'];
        $total = $product + $repair_service + $other_cost;
        return [
            'total' => $total,
            'percent' => intval($price['total'] ) ? $total / $price['total'] * 100 : 0,
            'product' => $product,
            'repair_service' => $repair_service,
            'other_cost' => $other_cost
        ];
    }

    public function getBaseCommissionSale($products, $revenue_costs) {
        $standard_amount = 0;
        foreach ($products as $product) {
            $standard_amount += $product->standard_price * $product->root_quantity;
        }
        foreach ($revenue_costs as $cost) {
            $standard_amount += $cost->standard_price;
        }
        return $standard_amount;
    }

    /**
     * @param $contract
     * @return array
     */
    public function getProductsUnderNetPrice($contract): array
    {
        $products = $contract->products;
        $products_under_net_price = [];
        $product_types = [];
        $rows = [];
        foreach ($products as $p) {
            $rows[] = [$p['product_id'], $p['unit_id'], $contract->price_type];
        }

        $sale_max_percent_list = ProductUnit::whereInMultiple(['product_id', 'unit_id', 'price_type_id'], $rows)
            ->select(['product_id', 'sale_max_percent'])
            ->join('product_unit_prices', 'product_units.id', '=', 'product_unit_prices.product_unit_id')
            ->pluck('sale_max_percent', 'product_id')
            ->toArray();
        foreach ($products as $p) {
            // nếu là hdnt thì phải lấy % định mức giảm giá tại thời điểm htht
            $p_price = $p->adjusted_price ?: $p->allocated_price;
//            $sale_max_percent = Product::getPriceByUnitAndType($p['product_id'], $p['unit_id'], $contract->price_type)->sale_max_percent;
            $sale_max_percent = $sale_max_percent_list[$p['product_id']];
            $n_price = $p->price * (100 - $sale_max_percent) / 100;
            $under_net_price_percent = $n_price ? ($p_price - $n_price) / $n_price * 100 : 0;
            if ($under_net_price_percent < 0) {
                $products_under_net_price[] = [
                    'id' => $p->product_id,
                    'name' => $p->product_name,
                    'code' => $p->code,
                    'price' => $p->price,
                    'net_price' => $n_price,
                    'allocated_price' => $p->allocated_price,
                    'percent' => $under_net_price_percent,
                    'diff_price' => $p->allocated_price - $p->price
                ];
                $product_types[] = $p->product->product_type;
            }
        }
        $product_types = array_unique($product_types);
        return [$products_under_net_price, $product_types];
    }

    /**
     * @param $regulation
     * @param $approved
     * @return mixed
     */
    private function applyRegulationApproved($department, $approved)
    {

        $regulation = $department['regulation'];
        if (!$regulation['id']) {
            $regulation['id'] = $department['regulation_id'];
        }
        if (!$regulation['month_type']) {
            $regulation['month_type'] = $department['month_type'];
        }

        $regulation['month_percent'] = $approved['month_percent'];
        $regulation['after_commission_percent'] = $approved['after_commission_percent'];

        $regulation['employee_percent'] = $approved['month_employee_percent'];
        $regulation['part_percent'] = $approved['month_part_lead_percent'];
        $regulation['department_percent'] = $approved['month_department_lead_percent'];

        $regulation['diff_employee_percent'] = $approved['diff_employee_percent'];
        $regulation['diff_part_lead_percent'] = $approved['diff_part_lead_percent'];
        $regulation['diff_department_lead_percent'] = $approved['diff_department_lead_percent'];

        $regulation['commission_sale_percent'] = $approved['commission_sale_percent'];
        return $regulation;
    }

    /**
     * @param $current_user
     * @param $contract
     * @param $discount_rate_before_vat_percent
     * @param $product_types
     * @return array
     */
    private function getDepartmentImplement($current_user, $contract, $discount_rate_before_vat_percent, $product_types = []): array
    {
        // // nếu là PLBS, hoặc đơn hàng nguyên tắc thì áp dụng quy chế đã duyệt ở hợp đồng gốc
        // if (in_array($contract->type, [FirmContract::PL_BO_SUNG , FirmContract::HDDA_PLBS, FirmContract::HDNT_PLBS, FirmContract::DON_HANG_NGUYEN_TAC]) && $contract->parent_contract) {
        //     $department_main = $contract->parent_contract->support_accounting->department_main()->with('regulation', 'approved', 'employees')->first()->toArray();
        //     $department_main['regulation'] = $this->applyRegulationApproved($department_main, $department_main['approved']);

        //     $departments_support = $contract->parent_contract->support_accounting->departments_support()->with('regulation', 'approved', 'employees')->get()->toArray();
        //     foreach ($departments_support as $key => $ds) {
        //         $departments_support[$key]['regulation'] = $this->applyRegulationApproved($ds, $ds['approved']);
        //     }
        //     return [$department_main, $departments_support];
        // }

        // lấy về các loại sản phẩm của hàng hóa
        if (!count($product_types)) {
            $contract->load('products.real_product');
            $products = $contract->products;
            foreach ($products as $p) {
                $product_types[] = $p->product->product_type;
            }
            $product_types = array_unique($product_types);
        }

        // tỉ lệ % doanh số tính Thưởng năng suất được ghi nhận theo quy chế công ty
        $company = $current_user->info->company;
        $contract->getImplements($contract->id, FirmContract::class, 'show');
        $departments_support = $contract->departments_support;
        $department_main = $contract->department_main;
        // lấy quy chế chia ds theo công ty
        $room_qty = count($departments_support) + 1;
        // kiểm tra địa chỉ giao hàng có thuộc phòng thực hiện không
        if ($contract->parent_contract) {
            $firm_quotation = $contract->parent_contract->firm_quotation;
        } else {
            $firm_quotation = $contract->firm_quotation;
        }
        $delivery_place = $firm_quotation->delivery_place_root;
        $deli_province_id = $delivery_place->province_id;
        $dm_market_province_ids = DivisionMarketDepartmentProvince::query()->leftJoin('division_market_departments', 'division_market_departments.id', '=', 'division_market_department_provinces.parent_id')
        ->where('division_market_departments.division_department_id', $department_main['department_id'])
        ->where('division_market_departments.status', 2)
        ->pluck('division_market_department_provinces.province_id')
        ->toArray();

        // kiểm tra địa chỉ khách hàng thuộc phòng thực hiện hay hỗ trợ
        $customer = $contract->customer;
        $cus_province_id = $customer->province_id;
        $ds_market_province_ids = [];
        foreach ($departments_support as $ds) {
            $province_ids = DivisionMarketDepartmentProvince::query()->leftJoin('division_market_departments', 'division_market_departments.id', '=', 'division_market_department_provinces.parent_id')
            ->where('division_market_departments.division_department_id', $ds['department_id'])
            ->where('division_market_departments.status', 2)
            ->pluck('division_market_department_provinces.province_id')
            ->toArray();
            $ds_market_province_ids = array_merge_recursive($ds_market_province_ids, $province_ids);
        }
        if (in_array($deli_province_id, $dm_market_province_ids) && in_array($deli_province_id, $ds_market_province_ids)) {
            $delivery_address = 3;
        } else if (in_array($deli_province_id, $dm_market_province_ids)) {
            $delivery_address = 1;
        } else {
            $delivery_address = 0;
        }
        if (in_array($cus_province_id, $dm_market_province_ids) && in_array($cus_province_id, $ds_market_province_ids)) {
            $customer_address = 3;
        } else if (in_array($cus_province_id, $dm_market_province_ids)) {
            $customer_address = 1;
        } else if (in_array($cus_province_id, $ds_market_province_ids)) {
            $customer_address = 2;
        } else {
            $customer_address = 0;
        }

        $rule = CompanyRuleCommission::query()->where('company_id', $company->id)->where('room_qty', $room_qty)
        ->where('delivery_address', $delivery_address)->where('customer_address', $customer_address)->first();
        $condition_types = [1];
        if ($contract->revenue_costs->count()) {
            $condition_types[] = 2;
        }


        if ($department_main instanceof Model) {
            $department_main = $department_main->toArray();
        }

        $department_main['objectable_id'] = $department_main['department_id'];
        $department_main['objectable_type'] = Department::class;
        $department_main['objectable_name'] = $department_main['department_name'];

        foreach ($department_main['employees'] as $k => $employee) {
            $department_main['employees'][$k]['commission_sale_percent'] = $employee['contribution_rate'];
        }


        // lấy % Thưởng năng suất và tỉ lệ phân chia Thưởng năng suất theo quy chế phòng
        // nếu tất cả nhân viên của phòng tham gia cùng thuộc 1 bộ phận thì lấy theo quy chế của bộ phận
        $part_id = null;
        if (!count($departments_support)) {
            $employee_ids = [];
            foreach ($department_main['employees'] as $employee) {
                $employee_ids[] = $employee['employee_id'];
            }

            $employees = Employee::query()
                ->with('info.part')
                ->whereIn('id', $employee_ids)
                ->get();
            $part_ids = [];
            foreach ($employees as $employee) {
                if ($employee->info->part_id) {
                    $part_ids[] = $employee->info->part_id;
                }
            }

            if (count($part_ids) === count($employees) && count(array_unique($part_ids)) === 1) {
                $part_id = $part_ids[0];
                $department_main['objectable_name'] = $employee->info->part ? $employee->info->part->name : '';
            }
        }

        if ($part_id) {
            $department_main['objectable_id'] = $part_id;
            $department_main['objectable_type'] = Part::class;
            $regulation = $department_main['regulation'] = $this->getRegulations($part_id, Part::class,
                $contract->price_type,
                $discount_rate_before_vat_percent, $condition_types);
            if (!$department_main['regulation']) {
                $regulation = $department_main['regulation'] = $this->getRegulations($department_main['department_id'],
                    Department::class,
                    $contract->price_type, $discount_rate_before_vat_percent, $condition_types);
            }

        } else {
            $regulation = $department_main['regulation'] = $this->getRegulations($department_main['department_id'],
                Department::class,
                $contract->price_type, $discount_rate_before_vat_percent, $condition_types);
        }

        $department_main['regulation']['commission_sale_percent'] = 100 - ($rule->department_support_percent_1 ?? 0) - ($rule->department_support_percent_2 ?? 0);
        // Phòng hỗ trợ
        foreach ($departments_support as $k => $value) {
            $regulation_ = $this->getRegulations($value['department_id'], Department::class,
                $contract->price_type, $discount_rate_before_vat_percent);
            if ($regulation_ && $regulation) {
                $departments_support[$k]['regulation'] = array_merge($regulation_ ?: [], [
                    'month_percent' => $regulation['month_percent'],
                    'after_commission_percent' => $regulation['after_commission_percent']
                ]);
            }
            $departments_support[$k]['regulation']['commission_sale_percent'] = $rule['department_support_percent_'.($k+1)] ?? 0;
            $departments_support[$k]['objectable_id'] = $value['department_id'];
            $departments_support[$k]['department_id'] = $value['department_id'];
            $departments_support[$k]['objectable_type'] = Department::class;
            $departments_support[$k]['objectable_name'] = $value['department_name'];
            foreach ($departments_support[$k]['employees'] as $i => $employee) {
                $departments_support[$k]['employees'][$i]['commission_sale_percent'] = $employee['contribution_rate'];
            }
        }
        // nếu là PLBS, hoặc đơn hàng nguyên tắc thì áp dụng quy chế đã duyệt ở hợp đồng gốc
        if (in_array($contract->type, [FirmContract::PL_BO_SUNG , FirmContract::HDDA_PLBS, FirmContract::HDNT_PLBS, FirmContract::DON_HANG_NGUYEN_TAC]) && $contract->parent_contract) {
            $department_main_parent = $contract->parent_contract->support_accounting->department_main()->with('regulation', 'approved', 'employees')->first()->toArray();
            $department_main['employees'] = $department_main_parent['employees'];
            $department_main['regulation'] = $this->applyRegulationApproved($department_main, $department_main_parent['approved']);

            $departments_support = $contract->parent_contract->support_accounting->departments_support()->with('regulation', 'approved', 'employees')->get()->toArray();
            foreach ($departments_support as $key => $ds) {
                $departments_support[$key]['regulation'] = $this->applyRegulationApproved($ds, $ds['approved']);
            }
            return [$department_main, $departments_support];
        }
        return [$department_main, $departments_support];
    }

    /**
     * @param $objectable_id
     * @param $objectable_type
     * @param $discount_rate_before_vat_percent
     * @param $price_type
     * @param array $condition_types
     * @return array|null
     */
    public function getRegulations(
        $objectable_id,
        $objectable_type,
        $price_type,
        $discount_rate_before_vat_percent,
        array $condition_types = [1]
    ): ?array
    {
        $query = Regulation::query()
            ->where([
                'objectable_id' => $objectable_id,
                'objectable_type' => $objectable_type,
                'condition_sale_type' => $price_type // 1 giá niêm yết, 2 đại lý cấp 1, 3 đại lý cấp 2,...
            ]);

        if (in_array(1, $condition_types) && in_array(2, $condition_types)) {
            $query->where(function ($q) {
                $q->orWhere('condition_type', 2)->orWhere('condition_type', 1);
            });

        } elseif (in_array(1, $condition_types)) {
            $query->where('condition_type', 1);

        } elseif (in_array(2, $condition_types)) {
            $query->where('condition_type', 2);
        }

        $regulations = $query
            ->orderBy('condition_type')
            ->orderBy('condition_sale_type')
            ->orderBy('condition_compare_operator')
            ->get()
            ->toArray();

        return $this->getMatchRegulation($regulations, $discount_rate_before_vat_percent);
    }

    /**
     * @param $regulations
     * @param $rate
     * @return mixed|null
     */
    private function getMatchRegulation(
        $regulations,
        $rate
    )
    {
        $rate = round($rate, 2);
        $type2Operator = ['>', '>=', '', '<=', '<'];
        $regulations_match = [];

        foreach ($regulations as $r) {
            $operator = $type2Operator[$r['condition_compare_operator'] - 1];
            $operatorEnd = $r['condition_compare_value_end_operator'];
            $value_start = $r['condition_compare_value_start'];
            $value_end = $r['condition_compare_value_end'];
            $isOK = false;

            if ($rate > 0) {
                if ($operator === '>' && $rate > $value_start) {
                    if ($operatorEnd == 1 && $rate <= $value_end) {
                        $isOK = true;
                    } else {
                        if ($operatorEnd == 2 && $rate < $value_end) {
                            $isOK = true;
                        }
                    }
                } else {
                    if ($operator === '>=' && $rate >= $value_start) {
                        if ($operatorEnd == 1 && $rate <= $value_end) {
                            $isOK = true;
                        } else {
                            if ($operatorEnd == 2 && $rate < $value_end) {
                                $isOK = true;
                            }
                        }
                    }
                }

            } else {
                if ($rate < 0) {
                    $rate_ = abs($rate);
                    if ($operator === '<' && $rate_ > $value_start) {
                        if ($operatorEnd == 1 && $rate_ <= $value_end) {
                            $isOK = true;
                        } else {
                            if ($operatorEnd == 2 && $rate_ < $value_end) {
                                $isOK = true;
                            }
                        }
                    } else {
                        if ($operator === '<=' && $rate_ >= $value_start) {
                            if ($operatorEnd == 1 && $rate_ <= $value_end) {
                                $isOK = true;
                            } else {
                                if ($operatorEnd == 2 && $rate_ < $value_end) {
                                    $isOK = true;
                                }
                            }
                        }
                    }
                } else {
                    if ($operator == '>=' && $rate == $value_start) {
                        $isOK = true;
                    } else {
                        if ($operator === '<=' && ($rate == $value_start || $rate == $value_end)) {
                            $isOK = true;
                        }
                    }
                }
            }

            if ($isOK) {
                $regulations_match[] = $r;
            }
        }

        if (!count($regulations_match)) {
            Log::channel('reRun')->info("Quy chế:");
            Log::channel('reRun')->info($regulations);
            return null;
        }

        usort($regulations_match, function ($a, $b) {
            return intval($a['month_percent'] + $a['after_commission_percent']) - intval($b['month_percent'] + $b['after_commission_percent']);
        });
        $regulation = $regulations_match[0];
        $regulation['diff_employee_percent'] = $regulation['employee_percent'];
        $regulation['diff_part_lead_percent'] = $regulation['part_percent'];
        $regulation['diff_department_lead_percent'] = $regulation['department_percent'];

        return $regulations_match[0];
    }

    /**
     * @param $contract
     * @param $data
     * @param $is_accept
     * @return void
     */
    public function calculate($contract, $data, $is_accept, $re_cal_all = false, $user = null)
    {
        $discount_tndn_percent = $data['discount_tndn_percent'];
        if (in_array($contract->type, [FirmContract::PL_BO_SUNG , FirmContract::HDDA_PLBS, FirmContract::HDNT_PLBS, FirmContract::DON_HANG_NGUYEN_TAC]) && $contract->parent_contract) {
            $parent_support_accounting = $contract->parent_contract->support_accounting;
            $discount_tndn_percent = $parent_support_accounting->discount_tndn_percent;
        }
        if ($contract->is_zt) {
            $zt_support_accounting_service = new ZTFirmSupportAccountingService();
            $accounting = $zt_support_accounting_service->getAccountingInfo($contract);
        } else {
            $accounting = $this->getAccountingInfo($contract, $re_cal_all);
        }
        $accounting['discount_tndn_percent'] = $discount_tndn_percent;
        $accounting['source_of_capital'] = $data['source_of_capital'] ?? '';
        $accounting['status'] = $is_accept ? 2 : 1;
        $accounting['redundancy_cost'] = $data['redundancy_cost'] ?? 0;
        // do giá trị này có thể đề xuất thay đổi nên sẽ lấy theo client gửi lên mà ko tính toán lại
        $accounting['bonus_contract_before_vat'] = $data['bonus_contract_before_vat'] ?? 0;

        // Doanh số tính hoa hồng được hưởng
        if ($contract->created_at->format('Y-m-d') <= '2023-07-01') {
            $accounting['commission_sale'] = $accounting['net_price']['product'] + $accounting['net_price']['repair_service'];
            if ($accounting['discount_rate_before_vat'] >= 0 && $accounting['discount_rate_before_vat'] >= $accounting['redundancy_cost']) {
            } else {
                $accounting['commission_sale'] += $accounting['discount_rate_before_vat'] - $accounting['redundancy_cost'];
            }
        } else {
            $accounting['commission_sale'] = $this->getBaseCommissionSale($contract->products, $contract->revenue_costs) - $accounting['redundancy_cost'];
            if ($accounting['discount_rate_before_vat'] < 0) {
                $accounting['commission_sale'] += $accounting['discount_rate_before_vat'];
            }
        }
        $cost_for_calculate = $accounting['extra']['total'] - $accounting['extra']['delivery_cost'] + $accounting['total_market_costs'] + max($accounting['discount_rate_before_vat'], 0);
        if ($re_cal_all) {
            $max_percent = $user->info->company->revenue_calculates_productivity_bonus;
            $accounting['max_percent'] = $max_percent;
            $percent = $cost_for_calculate / ( $accounting['price']['product']  + $accounting['price']['repair_service'] ) * 100;
            $a = $accounting['extra']['total'] - $accounting['extra']['delivery_cost'] + $accounting['total_market_costs'];
            if ($percent > $max_percent && $a != 0) {
                $accounting['bonus_contract_before_vat'] = $max_percent * ($accounting['price']['product']  + $accounting['price']['repair_service']) / 100;
            } else {
                $accounting['bonus_contract_before_vat'] = $cost_for_calculate;
            }
        }

        $accounting['tndn_vat'] = round($accounting['bonus_contract_before_vat'] * $discount_tndn_percent / 100);
        $accounting['bonus_contract'] = $accounting['bonus_contract_before_vat'];
        $accounting['additional_cost_contract'] = $cost_for_calculate - $accounting['bonus_contract_before_vat'];

        $accounting['total_contract_received'] =
            $accounting['before_vat']['product']
            + $accounting['before_vat']['repair_service']
            + $accounting['before_vat']['other_cost']
            - $accounting['redundancy_cost'];
        if ($accounting['discount_rate_before_vat'] <= 0) {
            $accounting['total_contract_received'] = $accounting['total_contract_received'] - $accounting['extra']['total']- $accounting['total_market_costs'];
        } else {
            $accounting['total_contract_received'] = $accounting['total_contract_received'] - $accounting['bonus_contract']- $accounting['additional_cost_contract'];
        }

        $total_contract_execution_costs = 0;
        foreach ($data['contract_execution_costs'] as $amount) {
            $total_contract_execution_costs += $amount;
        }
        $accounting['total_contract_execution_costs'] = $total_contract_execution_costs;
        $accounting['contract_execution_costs'] = json_encode($data['contract_execution_costs']);
        $accounting['market_costs'] = json_encode($accounting['market_costs']);
        $accounting['gross_profit'] = $accounting['before_vat']['product']
            + $accounting['before_vat']['repair_service']
            + $accounting['before_vat']['other_cost']
            - $accounting['cost_price']
            - $total_contract_execution_costs
            - $accounting['bonus_contract_before_vat']
            - $accounting['additional_cost_contract']
            - $accounting['redundancy_cost'];
        $accounting['contract_tndn'] = round($accounting['gross_profit'] * $accounting['tndn_percent'] / 100);
        $accounting['gross_profit_final'] = $accounting['gross_profit'] - $accounting['contract_tndn'];
        if (isset($accounting['net_price']['total']) && $accounting['net_price']['total'] > 0) {
            $accounting['actual_effective_performance_of_contract'] = $accounting['gross_profit_final'] / $accounting['net_price']['total'] * 100;
        } else {
            $accounting['actual_effective_performance_of_contract'] = 0;
        }

        $serialize = ['price', 'discount', 'extra', 'before_vat', 'discount_rate', 'net_price'];
        foreach ($serialize as $str) {
            foreach ($accounting[$str] as $key => $value) {
                $key = $str . '_' . $key;
                $accounting[$key] = $value;
            }
            unset($accounting[$str]);
        }

        $support_accounting = FirmSupportAccounting::query()
            ->where([
                'contractable_id' => $contract->id,
                'contractable_type' => FirmContract::class
            ])->first();

        if (!$support_accounting) {
            $support_accounting = new FirmSupportAccounting();
        } else {
            // xóa dữ liệu ở bảng departments và employee
            $support_accounting->department_details()->delete();
            $support_accounting->departments()->delete();
            $support_accounting->employees()->delete();
        }
        $support_accounting->fill($accounting);
        $support_accounting->contractable_id = $contract->id;
        $support_accounting->contractable_type = FirmContract::class;
        $support_accounting->save();

        $bonus_contract_after_vat = $support_accounting->bonus_contract_before_vat - $support_accounting->tndn_vat;
        // lưu thông tin phòng thực hiện
        if ($re_cal_all) {
            $data['department_main'] = $accounting['department_main'];
        }
        $this->saveDepartment(
            $support_accounting,
            $accounting['department_main'],
            $data['department_main'],
            $support_accounting->commission_sale,
            max($bonus_contract_after_vat, 0),
            $is_accept, true
        );
        $departments_support = $data['departments_support'] ?? [];
        if ($re_cal_all)  {
            $departments_support = $accounting['departments_support'] ?? [];
        }

        foreach ($departments_support as $key => $department_support) {
            // if (!isset($department_support['regulation']['id'])) {
            //     continue;
            // }


            $this->saveDepartment(
                $support_accounting,
                $accounting['departments_support'][$key],
                $department_support,
                $support_accounting->commission_sale,
                max($bonus_contract_after_vat, 0),
                $is_accept
            );
        }
    }

    /**
     * @param $support_accounting
     * @param $department
     * @param $data_request
     * @param $commission_sale
     * @param $bonus_contract_after_vat
     * @param bool $is_accept
     * @param bool $is_main
     * @return void
     */
    private function saveDepartment(
        $support_accounting,
        $department,
        $data_request,
        $commission_sale,
        $bonus_contract_after_vat,
        bool $is_accept,
        bool $is_main = false
    )
    {

        $support_accounting_department = new FirmSupportAccountingDepartment();
        $support_accounting_department->fill(array_merge($department, $data_request));
        $support_accounting_department->firm_support_accounting_id = $support_accounting->id;
        $support_accounting_department->contractable_id = $support_accounting->contractable_id;
        $support_accounting_department->contractable_type = $support_accounting->contractable_type;

        $employee_percent = $data_request['month_employee_percent'] ?? $data_request['regulation']['employee_percent'] ?? 0;
        $part_percent = $data_request['month_part_percent'] ?? $data_request['regulation']['part_percent'] ?? 0;
        $department_deputy_percent = $data_request['month_department_deputy_percent'] ?? 0;
        $department_percent = $data_request['month_department_percent'] ?? $data_request['regulation']['department_percent'] ?? 0;

        $commission_sale_percent = $data_request['commission_sale_percent'] ?? $data_request['regulation']['commission_sale_percent'] ?? 0;
        $support_accounting_department->commission_sale_percent = $commission_sale_percent;
        $support_accounting_department->commission_sale = round($commission_sale * $commission_sale_percent / 100);

        $month_percent = $data_request['month_percent'] ?? $data_request['regulation']['month_percent'] ?? 0;
        $month_amount = round($support_accounting_department->commission_sale * $month_percent / 100);
        $support_accounting_department->month_percent = $month_percent;
        $support_accounting_department->month_amount = $month_amount;
        $support_accounting_department->month_employee_percent = $employee_percent;
        $support_accounting_department->month_employee_amount = round($employee_percent * $month_amount / 100);
        $support_accounting_department->month_part_lead_percent = $part_percent;
        $support_accounting_department->month_part_lead_amount = round($part_percent * $month_amount / 100);
        $support_accounting_department->month_department_deputy_percent = $department_deputy_percent;
        $support_accounting_department->month_department_deputy_amount = round($department_deputy_percent * $month_amount / 100);
        $support_accounting_department->month_department_lead_percent = $department_percent;
        $support_accounting_department->month_department_lead_amount = round($department_percent * $month_amount / 100);

        $after_commission_percent = $data_request['after_commission_percent'] ?? $data_request['regulation']['after_commission_percent'] ?? 0;
        $after_settlement_amount = round($support_accounting_department->commission_sale * $after_commission_percent / 100);
        $support_accounting_department->after_commission_percent = $after_commission_percent;
        $support_accounting_department->after_settlement_amount = $after_settlement_amount;
        $support_accounting_department->after_settlement_employee_percent = $employee_percent;
        $support_accounting_department->after_settlement_employee_amount = round($employee_percent * $after_settlement_amount / 100);
        $support_accounting_department->after_settlement_part_lead_percent = $part_percent;
        $support_accounting_department->after_settlement_part_lead_amount = round($part_percent * $after_settlement_amount / 100);
        $support_accounting_department->after_settlement_department_deputy_percent = $department_deputy_percent;
        $support_accounting_department->after_settlement_department_deputy_amount = round($department_deputy_percent * $after_settlement_amount / 100);
        $support_accounting_department->after_settlement_department_lead_percent = $department_percent;
        $support_accounting_department->after_settlement_department_lead_amount = round($department_percent * $after_settlement_amount / 100);

        $employee_percent = $data_request['diff_employee_percent'] ?? $data_request['regulation']['employee_bonus_contract_percent'] ?? 0;
        $part_percent = $data_request['diff_part_percent'] ?? $data_request['regulation']['part_bonus_contract_percent'] ?? 0;
        $department_deputy_percent = $data_request['diff_department_deputy_percent'] ?? 0;
        $department_percent = $data_request['diff_department_percent'] ?? $data_request['regulation']['department_bonus_contract_percent'] ?? 0;
        $support_accounting_department->diff = $bonus_contract_after_vat;
        $support_accounting_department->diff_employee_percent = $employee_percent;
        $support_accounting_department->diff_employee_amount = round($employee_percent * $support_accounting_department->diff / 100);
        $support_accounting_department->diff_part_lead_percent = $part_percent;
        $support_accounting_department->diff_part_lead_amount = round($part_percent * $support_accounting_department->diff / 100);
        $support_accounting_department->diff_department_deputy_percent = $department_deputy_percent;
        $support_accounting_department->diff_department_deputy_amount = round($department_deputy_percent * $support_accounting_department->diff / 100);
        $support_accounting_department->diff_department_lead_percent = $department_percent;
        $support_accounting_department->diff_department_lead_amount = round($department_percent * $support_accounting_department->diff / 100);
        $support_accounting_department->regulation_id = $department['regulation']['id'] ?? $department['regulation_id'] ?? '';
        $support_accounting_department->month_type = $department['regulation']['month_type'] ?? $department['month_type'] ?? 1;
        $support_accounting_department->risk_fund_percent = $department['risk_fund'] ?? $department['risk_fund_percent'] ?? 0;
        $support_accounting_department->risk_fund_amount = round($support_accounting_department->risk_fund_percent * $support_accounting_department->commission_sale / 100);
        $support_accounting_department->save();


        $employees = $department["employees"] ?? [];

        foreach ($employees as $employee) {
            $support_accounting_employee = new FirmSupportAccountingEmployee();
            $info = EmployeeInfo::query()
                ->select('employee_infos.*')
                ->join('employees', 'employees.employee_info_id', '=', 'employee_infos.id')
                ->where('employees.id', $employee["employee_id"])
                ->first();
            $support_accounting_employee->fill([
                "firm_support_accounting_department_id" => $support_accounting_department->id,
                "firm_support_accounting_id" => $support_accounting->id,
                "contractable_id" => $support_accounting->contractable_id,
                "contractable_type" => $support_accounting->contractable_type,

                "employee_id" => $employee["employee_id"],
                "employee_name" => $employee["employee_name"],
                "employee_code" => $employee["employee_code"],
                "is_main" => $is_main,
                "commission_sale_percent" => $employee["commission_sale_percent"],
                "commission_sale" => $employee["commission_sale_percent"] * $support_accounting_department->commission_sale / 100,
                "part_id" => $info && $info->part_id ? $info->part_id : null
            ]);
            $support_accounting_employee->save();
        }
        // lưu theo quy chế
        $this->saveDepartmentDetail(
            $support_accounting,
            $support_accounting_department->id,
            $department['regulation'],
            $data_request,
            $is_accept
        );
    }

    /**
     * @param $support_accounting
     * @param $support_accounting_department_id
     * @param $department_regulation
     * @param $department_main
     * @param $is_accept
     * @param $save
     * @return void
     */
    private function saveDepartmentDetail(
        $support_accounting,
        $support_accounting_department_id,
        $department_regulation,
        $department_main,
        $is_accept
    )
    {
        // lưu theo quy chế
        $detail = [
            'firm_support_accounting_id' => $support_accounting->id,
            "contractable_id" => $support_accounting->contractable_id,
            "contractable_type" => $support_accounting->contractable_type,
            "firm_support_accounting_department_id" => $support_accounting_department_id,
            "type" => 1,
            'commission_sale_percent' => $department_regulation['commission_sale_percent'] ?? 0,
            'month_percent' => $department_regulation['month_percent'] ?? 0,
            'after_commission_percent' => $department_regulation['after_commission_percent'] ?? 0,

            'diff_employee_percent' => $department_regulation['employee_bonus_contract_percent'] ?? 0,
            'diff_part_lead_percent' => $department_regulation['part_bonus_contract_percent'] ?? 0,
            'diff_department_deputy_percent' => $department_regulation['department_deputy_bonus_contract_percent'] ?? 0,
            'diff_department_lead_percent' => $department_regulation['department_bonus_contract_percent'] ?? 0,

            'month_employee_percent' => $department_regulation['employee_percent'] ?? 0,
            'month_part_lead_percent' => $department_regulation['part_percent'] ?? 0,
            'month_department_deputy_percent' => $department_regulation['department_deputy_percent'] ?? 0,
            'month_department_lead_percent' => $department_regulation['department_percent'] ?? 0,
        ];
        $row_regulation = new FirmSupportAccountingDepartmentDetail();
        $row_regulation->fill($detail);
        $row_regulation->save();

        // lưu theo đề xuất hoặc phê duyệt
        $detail = [
            'firm_support_accounting_id' => $support_accounting->id,
            "contractable_id" => $support_accounting->contractable_id,
            "contractable_type" => $support_accounting->contractable_type,
            "firm_support_accounting_department_id" => $support_accounting_department_id,
            "type" => $is_accept ? 3 : 2,
            'commission_sale_percent' => $department_main['commission_sale_percent'] ?? $department_main['regulation']['commission_sale_percent'] ?? 0,
            'month_percent' => $department_main['month_percent'] ?? $department_main['regulation']['month_percent'] ?? 0,
            'after_commission_percent' => $department_main['after_commission_percent'] ?? $department_main['regulation']['after_commission_percent'] ?? 0,
            'diff_employee_percent' => $department_main['diff_employee_percent'] ?? $department_main['regulation']['employee_bonus_contract_percent'] ?? 0,
            'diff_part_lead_percent' => $department_main['diff_part_percent'] ?? $department_main['regulation']['part_bonus_contract_percent'] ?? 0,
            'diff_department_deputy_percent' => $department_regulation['diff_department_deputy_percent'] ?? 0,
            'diff_department_lead_percent' => $department_main['diff_department_percent'] ?? $department_main['regulation']['department_bonus_contract_percent'] ?? 0,
            'month_employee_percent' => $department_main['month_employee_percent'] ?? $department_main['regulation']['employee_percent'] ?? 0,
            'month_part_lead_percent' => $department_main['month_part_percent'] ?? $department_main['regulation']['part_percent'] ?? 0,
            'month_department_deputy_percent' => $department_regulation['month_department_deputy_percent'] ?? 0,
            'month_department_lead_percent' => $department_main['month_department_percent'] ?? $department_main['regulation']['department_percent'] ?? 0
        ];
        $row_request = new FirmSupportAccountingDepartmentDetail();
        $row_request->fill($detail);
        $row_request->save();
    }
}
