<?php

namespace App\Services\Sale;

use App\Contract;
use App\Employee;
use App\Model\Common\Config;
use App\Model\Common\Department;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\Part;
use App\Model\Common\Regulation;
use App\Model\Sale\LiquidationContract;
use App\Model\Sale\LiquidationOrder;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ProjectQuotation;
use App\Model\Sale\RuleContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\SupportAccounting;
use App\Model\Sale\SupportAccountingDepartment;
use App\Model\Sale\SupportAccountingDepartmentDetail;
use App\Model\Sale\SupportAccountingEmployee;
use App\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SupportAccountingService
{
    /**
     * @param $object
     * @param $contractable_type
     * @param array $products
     * @return array
     */
    public static function getPrice($object, $contractable_type, $products = [])
    {
        $products = $products ?: $object->products;
        if ($contractable_type === RuleContract::class) {
            $total_product_price = $products->sum(function ($p) {
                return $p->qty * ($p->adjusted_price ?: $p->allocated_price);
            });
        } else {
            $total_product_price = $products->sum(function ($p) {
                return $p->qty * $p->price;
            });
        }
        $total_service_pack = $object->items ? $object->items->sum(function ($i) {
            return $i->qty * $i->price;
        }) : 0;
        $total_repair_service = 0;
        $total_other_cost = 0;
        if ($object->costs) {
            foreach ($object->costs as $cost) {
                if ($cost->cost->revenue_calculation) {
                    $total_repair_service += $cost->price;
                } else {
                    $total_other_cost += $cost->price;
                }
            }
        }

        return [
            'total' => round($total_product_price + $total_service_pack + $total_repair_service + $total_other_cost + $object->delivery_cost),
            'product' => round($total_product_price),
            'service_pack' => round($total_service_pack),
            'repair_service' => round($total_repair_service),
            'other_cost' => round($total_other_cost),
            'delivery_cost' => round(floatval($object->delivery_cost)),
        ];
    }

    /**
     * @param $object
     * @param $contractable_type
     * @param array $products
     * @return array
     */
    public static function getDiscount($object, $contractable_type, $products = [])
    {
        $products = $products ?: $object->products;
        if ($contractable_type === ServiceContract::class) {
            $total_product_discount = $object->products ? $object->products->sum(function ($i) {
                return $i->qty * $i->value_discount;
            }) : 0;
        } else {
            if ($contractable_type === RuleContract::class) {
                $total_product_price = $products->sum(function ($p) {
                    return $p->qty * ($p->adjusted_price ?: $p->allocated_price);
                });
                $total_product_extra = $products->sum(function ($p) {
                    return $p->qty * $p->value_extra;
                });
                $total_product_discount = ($object->sale_invoice / $object->cost_after_commission) * ($total_product_price + $total_product_extra);
            } else {
                $total_product_discount = floatval($object->sale_invoice);
            }
        }
        $total_service_pack_discount = $object->items ? $object->items->sum(function ($i) {
            return $i->qty * $i->value_discount;
        }) : 0;
        $total_repair_service_discount = 0;
        $total_other_cost_discount = 0;
        if ($object->costs) {
            foreach ($object->costs as $cost) {
                if ($cost->cost->revenue_calculation) {
                    $total_repair_service_discount += $cost->value_discount;
                } else {
                    $total_other_cost_discount += $cost->value_discount;
                }
            }
        }

        return [
            'total' => $total_product_discount + $total_service_pack_discount + $total_repair_service_discount + $total_other_cost_discount + $object->delivery_cost_discount,
            'product' => $total_product_discount,
            'service_pack' => $total_service_pack_discount,
            'repair_service' => $total_repair_service_discount,
            'other_cost' => $total_other_cost_discount,
            'delivery_cost' => floatval($object->delivery_cost_discount),
        ];
    }

    /**
     * @param $object
     * @param array $products
     * @return array
     */
    public static function getExtra($object, $products = [])
    {
        $products = $products ?: $object->products;
        $total_product_extra = $products->sum(function ($p) {
            if (!floatval($p->extra_cost)) {
                return $p->qty * $p->value_extra;
            } else {
                return $p->extra_cost;
            }
        });
        $total_service_pack_extra = 0;
        $total_repair_service_extra = 0;
        $total_other_cost_extra = 0;
        if ($object->costs) {
            foreach ($object->costs as $cost) {
                if ($cost->cost->revenue_calculation) {
                    $total_repair_service_extra += $cost->value_extra;
                } else {
                    $total_other_cost_extra += $cost->value_extra;
                }
            }
        }

        return [
            'total' => $total_product_extra + $total_service_pack_extra + $total_repair_service_extra + $total_other_cost_extra + $object->delivery_cost_extra,
            'product' => $total_product_extra,
            'service_pack' => $total_service_pack_extra,
            'repair_service' => $total_repair_service_extra,
            'other_cost' => $total_other_cost_extra,
            'delivery_cost' => floatval($object->delivery_cost_extra),
        ];
    }

    /**
     * Với hợp đồng nguyên tắc, cần truy ngược xem sản phẩm thuộc phụ lục nào để lấy giá bán theo phụ lục mới nhất, từ đấy mới truy ngược lại để lấy Định mức đàm phán giá
     * @param $object
     * @param $contractable_type
     * @param array $products
     * @return array
     */
    public static function getDiscountRate($object, $contractable_type, $products = [])
    {
        $products = $products ?: $object->products;
        if ($contractable_type === RuleContract::class) {
            $total_product_discount_rate = $products->sum(function ($p) use ($object) {
                if (intval($p->qty)) {
                    $price_type = $object->price_type;
                    $sale_max_percent = Product::getPriceByUnitAndType($p['product_id'], $p['unit_id'],
                        $price_type)->sale_max_percent;
                    return $p->qty * ($p->adjusted_price ?: $p->allocated_price) * $sale_max_percent / 100;
                } else {
                    return 0;
                }
            });
        } else {
            $total_product_discount_rate = $products->sum(function ($p) use ($object, $contractable_type) {
                if (($contractable_type == Contract::class && ($object->type == Contract::HOP_DONG_THANH_LY || $object->type == Contract::DON_HANG_THANH_LY))
                    || $contractable_type == LiquidationContract::class || $contractable_type == LiquidationOrder::class) {
                    return $p->qty * $p->price * $p->liquidation_sale_max_percent / 100;
                } else {
                    return $p->qty * $p->price * $p->sale_max_percent / 100;
                }
            });
        }

        $total_service_pack_discount_rate = $object->items ? $object->items->sum(function ($i) {
            return $i->qty * $i->price * $i->sale_max_percent / 100;
        }) : 0;

        $total_repair_service_discount_rate = 0;
        $total_other_cost_discount_rate = 0;
        if ($object->costs) {
            foreach ($object->costs as $cost) {
                if ($cost->cost->revenue_calculation) {
                    $total_repair_service_discount_rate += $cost->price * $cost->sale_max_percent / 100;
                } else {
                    $total_other_cost_discount_rate += $cost->price * $cost->sale_max_percent / 100;
                }
            }
        }
        $total_delivery_cost_discount_rate = $object->delivery_cost;
        return [
            'total' => round($total_product_discount_rate + $total_service_pack_discount_rate + $total_repair_service_discount_rate + $total_other_cost_discount_rate + $total_delivery_cost_discount_rate),
            'product' => round($total_product_discount_rate),
            'service_pack' => round($total_service_pack_discount_rate),
            'repair_service' => round($total_repair_service_discount_rate),
            'other_cost' => round($total_other_cost_discount_rate),
            'delivery_cost' => round($total_delivery_cost_discount_rate),
        ];
    }

    /**
     * @param $price
     * @param $discount_rate
     * @return array
     */
    public static function getNetPrice($price, $discount_rate)
    {
        $product = $price['product'] - $discount_rate['product'];
        $service_pack = $price['service_pack'] - $discount_rate['service_pack'];
        $repair_service = $price['repair_service'] - $discount_rate['repair_service'];
        $other_cost = $price['other_cost'] - $discount_rate['other_cost'];
        $delivery_cost = max($price['delivery_cost'] - $discount_rate['delivery_cost'], 0);
        return [
            'total' => $product + $service_pack + $repair_service + $other_cost + $delivery_cost,
            'product' => $product,
            'service_pack' => $service_pack,
            'repair_service' => $repair_service,
            'other_cost' => $other_cost,
            'delivery_cost' => $delivery_cost
        ];
    }

    /**
     * @param $object
     * @param array $products
     * @return int|mixed
     */
    public static function getCapitalCost($object, $products = [])
    {
        $products = $products ?: $object->products;
        $total_product_capital_cost = $products->sum(function ($p) {
            return $p->lastest_export_price * $p->qty;
        });

        $total_service_pack_capital_cost = $object->items ? $object->items->sum(function ($i) {
            return $i->qty * $i->cost_price;
        }) : 0;

        $total_costs_capital_cost = $object->costs ? $object->costs->sum(function ($c) {
            return $c->revenue_calculation ? $c->price * $c->coefficient_cost_price / 100 : 0;
        }) : 0;

        return $total_product_capital_cost + $total_service_pack_capital_cost + $total_costs_capital_cost;
    }

    /**
     * @param $objectable_id
     * @param $objectable_type
     * @param $price_type
     * @param $product_types
     * @param int $condition_type
     * @return array
     */
    public static function getRegulations(
        $objectable_id,
        $objectable_type,
        $price_type,
        $product_types,
        $condition_types = [1]
    ) {
        $query = Regulation::query()
            ->where([
                'objectable_id' => $objectable_id,
                'objectable_type' => $objectable_type,
                'condition_sale_type' => $price_type // 1 giá niêm yết, 2 đại lý cấp 1, 3 đại lý cấp 2,...
            ]);
        if (in_array(1, $condition_types) && in_array(2, $condition_types)) {
            $query->where(function ($q) use ($product_types) {
                $q->orWhere('condition_type', 2)
                    ->orWhere(function ($q) use ($product_types) {
                        $q->where('condition_type', 1)
                            ->whereHas('productTypes', function ($q) use ($product_types) {
                                $q->whereIn('product_type', $product_types);
                            });
                    });
            });
        } elseif (in_array(1, $condition_types)) {
            $query->where('condition_type', 1)
                ->whereHas('productTypes', function ($q) use ($product_types) {
                    $q->whereIn('product_type', $product_types);
                });
        } elseif (in_array(2, $condition_types)) {
            $query->where('condition_type', 2);
        }

        return $query
            ->orderBy('condition_type')
            ->orderBy('condition_sale_type')
            ->orderBy('condition_compare_operator')
            ->get()
            ->toArray();
    }

    /**
     * Lấy thông tin để hiển thị ở form hỗ trợ hạch toán
     * @param $contract
     * @param $contractable_type
     * @param array $products
     * @param bool $get_match_regulation
     * @return array|null
     */
    public static function getAccountingInfo(
        $contract,
        $contractable_type,
        $products = [],
        $get_match_regulation = false
    ) {
        if (!in_array($contractable_type, [ServiceContract::class, ProjectContract::class, ProjectQuotation::class])) {
            $contractable_type_ = Contract::class;
        } else {
            $contractable_type_ = $contractable_type;
        }
        $support_accounting_departments = [];
        $support_accounting = SupportAccounting::query()
            ->with(['department_request', 'department_approved'])
            ->where([
                'contractable_id' => $contract->id,
                'contractable_type' => $contractable_type_
            ])
            ->first();
        if ($support_accounting && $support_accounting->department_main) {
            $departments = $support_accounting->departments;
            foreach ($departments as $d) {
                $support_accounting_departments[$d->objectable_id] = $d->toArray();
            }
            $department_main = $support_accounting->department_main;
            // trả về các thông tin đã nhập
            $contract_execution_costs = json_decode($support_accounting->contract_execution_costs, true);
            $tndn_tax = $support_accounting->tndn_tax;
            $prepareData = array_merge($contract_execution_costs, [
                'market_costs' => $support_accounting->market_costs ? json_decode($support_accounting->market_costs,
                    true) : null,
                'source_of_capital' => $support_accounting->source_of_capital,
                'expected_effect_percent' => $support_accounting->expected_effect_percent,
                'expected_effect' => $support_accounting->expected_effect,
                'extra_profit' => $support_accounting->extra_profit,
                'tndn_tax' => $tndn_tax,
                'department_request' => $support_accounting->department_request,
                'department_approved' => $support_accounting->department_approved,
                'market_development_percent' => $support_accounting->market_development_percent,
                'status' => $support_accounting->status,
                'month_percent_regulation' => $department_main->month_percent_regulation,
                'month_percent_request' => $department_main->month_percent_request,
                'month_percent_approved' => $support_accounting->status == 1 ? $department_main->month_percent_request : $department_main->month_percent_approved,
                'after_commission_percent_regulation' => $department_main->after_commission_percent_regulation,
                'after_commission_percent_request' => $department_main->after_commission_percent_request,
                'after_commission_percent_approved' => $support_accounting->status == 1 ? $department_main->after_commission_percent_request : $department_main->after_commission_percent_approved,
                'profit_after_regulation_department_percent_regulation' => $support_accounting->profit_after_regulation_department_percent_regulation,
                'profit_after_regulation_department_percent_requested' => $support_accounting->profit_after_regulation_department_percent_requested,
                'profit_after_regulation_department_percent_approved' => $support_accounting->profit_after_regulation_department_percent_approved,
                'profit_after_regulation_department_amount' => $support_accounting->profit_after_regulation_department_amount,
            ]);
        } else {
            $prepareData = [
                'status' => 0
            ];
            $config = Config::getConfig();
            $tndn_tax = intval($contract->vat_percent) ? $config->tndn : 0;
            if ($contractable_type == ProjectQuotation::class || $contractable_type == ProjectContract::class) {
                if ($contract->has_invoice) {
                    $tndn_tax = $config->tndn;
                    $contract->vat_extra_cost_percent = $config->vat_extra_cost;
                } else {
                    $tndn_tax = $contract->vat_extra_cost_percent = $contract->vat_extra_cost = 0;
                }
            }
        }

        $price = self::getPrice($contract, $contractable_type, $products);
        $discount = self::getDiscount($contract, $contractable_type);
        $extra = self::getExtra($contract, $products);
        $discount_rate = self::getDiscountRate($contract, $contractable_type, $products);
        $net_price = self::getNetPrice($price, $discount_rate);

        $current_user = Auth::user();
        $capital_cost = self::getCapitalCost($contract, $products);

        $contract->vat_extra_cost = round($contract->vat_extra_cost_percent * $extra['total'] / 100);

        $total_before_vat = $price['total'] + $extra['total'] - $discount['total'];
        $total_before_vat_percent = $price['total'] ? $total_before_vat / $price['total'] * 100 : 0;
        $before_vat = [
            'total' => $total_before_vat,
            'percent' => $total_before_vat_percent,
            'product' => $price['product'] + $extra['product'] - $discount['product'],
            'service_pack' => $price['service_pack'] + $extra['service_pack'] - $discount['service_pack'],
            'repair_service' => $price['repair_service'] + $extra['repair_service'] - $discount['repair_service'],
            'other_cost' => $price['other_cost'] + $extra['other_cost'] - $discount['other_cost'],
            'delivery_cost' => $price['delivery_cost'] + $extra['delivery_cost'] - $discount['delivery_cost'],
        ];

        $commission_cost_percent = $contract->commission_cost_percent;
        $commission_cost_reduce = $extra['total'] * $commission_cost_percent / 100;
        $take_from_extra = $contract->vat_extra_cost + $commission_cost_reduce;

        $customer_extra_cost = $extra['total'] - $take_from_extra;
        $customer_cost = $customer_extra_cost + $contract->commission_cost;

        $cost_for_market_development = $before_vat['total'] - $before_vat['other_cost'] - $before_vat['delivery_cost'];

        $employee_get_before_market_development = $before_vat['total'] - $net_price['total'] - $contract->commission_cost - $extra['total'] + $commission_cost_reduce;
        $cost_for_tndn = $before_vat['total'] - $extra['total'] - $net_price['total'];

        $employee_create = $contract->employee_create->info;
        $department = $employee_create->department;

        // lấy về các loại sản phẩm của hàng hóa và xem hàng nào đang bán dưới giá net nhất (tính theo %)
        $product_types = [];
        $products = $products ?: $contract->products;
        $minimum_under_net_price = null;
        $product_minimum_under_net_price = null;
        foreach ($products as $p) {
            // nếu là hdnt thì phải lấy % Định mức đàm phán giá tại thời điểm htht
            if ($contractable_type === RuleContract::class) {
                $p_price = $p->adjusted_price ?: $p->allocated_price;
                $sale_max_percent = Product::getPriceByUnitAndType($p['product_id'], $p['unit_id'],
                    $contract->price_type)->sale_max_percent;
            } else {
                $p_price = $p->price;
                if (($contractable_type == Contract::class && ($contract->type == Contract::HOP_DONG_THANH_LY || $contract->type == Contract::DON_HANG_THANH_LY))
                    || $contractable_type == LiquidationContract::class || $contractable_type == LiquidationOrder::class) {
                    $sale_max_percent = $p->liquidation_sale_max_percent;
                } else {
                    $sale_max_percent = $p->sale_max_percent;
                }
            }
            $n_price = $p->price * (100 - $sale_max_percent) / 100;
            $under_net_price_percent = $n_price ? ($p_price - $n_price) / $n_price * 100 : 0;
            if (!$minimum_under_net_price || $under_net_price_percent < $minimum_under_net_price) {
                $minimum_under_net_price = $under_net_price_percent;
                $product_minimum_under_net_price = [
                    'id' => $p->product_id,
                    'name' => $p->product_name,
                    'net_price' => $n_price,
                    'price' => $p_price,
                    'percent' => $under_net_price_percent
                ];
            }
            $product_types[] = $p->product->product_type;
        }
        $product_types = array_unique($product_types);

        // tỉ lệ % doanh số tính Thưởng năng suất được ghi nhận theo quy chế công ty
        $company = $current_user->info->company;
        $contract->getImplements($contract->id, $contractable_type, 'show');
        $departments_support = $contract->departments_support;
        $department_support_commissions_percent = count($departments_support) ? $company->departments_support_commissions_percent / count($departments_support) : 0;
        if ($contractable_type == ServiceContract::class) {
            $condition_types = [2];
        } else {
            $condition_types = [1];
            if ($contract->costs->count()) {
                $condition_types[] = 2;
            }
        }
        foreach ($departments_support as $k => $value) {
            $departments_support[$k]['commissions_percent'] = $department_support_commissions_percent;
            $departments_support[$k]['regulations'] = self::getRegulations($value['department_id'], Department::class,
                $contract->price_type, $product_types, $condition_types);
            $departments_support[$k]['objectable_id'] = $value['department_id'];
            $departments_support[$k]['department_id'] = $value['department_id'];
            $departments_support[$k]['objectable_type'] = Department::class;
            $departments_support[$k]['objectable_name'] = $value['department_name'];
            $departments_support[$k]['pre_deposit_fund_before_export_percent'] = $support_accounting_departments[$value['department_id']]['pre_deposit_fund_before_export_percent'] ?? 0;
            $departments_support[$k]['pre_deposit_fund_before_export_amount'] = $support_accounting_departments[$value['department_id']]['pre_deposit_fund_before_export_amount'] ?? 0;
            if ($get_match_regulation) {
                $departments_support[$k]['match_regulation'] = self::getMatchRegulation($departments_support[$k]['regulations'],
                    $product_minimum_under_net_price, $employee_get_before_market_development, $net_price['total'],
                    $contractable_type === RuleContract::class);
                if ($departments_support[$k]['match_regulation'] == null) {
                    return null;
                }
            }

            if ($support_accounting && (($contractable_type === ProjectQuotation::class && $contract->quotation_type == ProjectQuotation::TYPE_PROJECT)
                || ($contractable_type === ProjectContract::class && $contract->contract_type == ProjectContract::TYPE_PROJECT))) {
                $department_support_detail = SupportAccountingDepartment::query()
                    ->where([
                        'support_accounting_id' => $support_accounting->id,
                        'objectable_type' => $departments_support[$k]['objectable_type'],
                        'objectable_id' => $departments_support[$k]['objectable_id'],
                    ])
                    ->first();
                foreach ($department_support_detail->details as $detail) {
                    if ($detail->type == 1) {
                        $departments_support[$k]['month_percent'] = $detail['month_percent'];
                        $departments_support[$k]['after_commission_percent'] = $detail['after_commission_percent'];
                    } elseif ($detail->type == 2) {
                        $departments_support[$k]['month_percent_request'] = $detail['month_percent'];
                        $departments_support[$k]['after_commission_percent_request'] = $detail['after_commission_percent'];
                        if ($support_accounting->status == 1) {
                            $departments_support[$k]['month_percent_approved'] = $detail['month_percent'];
                            $departments_support[$k]['after_commission_percent_approved'] = $detail['after_commission_percent'];
                        }
                    } else {
                        $departments_support[$k]['month_percent_approved'] = $detail['month_percent'];
                        $departments_support[$k]['after_commission_percent_approved'] = $detail['after_commission_percent'];
                    }
                }
            }
        }
        $department_main = $contract->department_main;
        $department_main['objectable_id'] = $department_main['department_id'];
        $department_main['objectable_type'] = Department::class;
        $department_main['objectable_name'] = $department_main['department_name'];
        $department_main['tndn_tax'] = $tndn_tax;
        $department_main['profit_after_regulation_percent'] = $department_main['project_department_percent'] = $department_main['commissions_percent'] = count($departments_support) ? $company->department_main_commissions_percent : 100;
        $department_main['pre_deposit_fund_before_export_percent'] = $support_accounting_departments[$department_main['objectable_id']]['pre_deposit_fund_before_export_percent'] ?? 0;
        $department_main['pre_deposit_fund_before_export_amount'] = $support_accounting_departments[$department_main['objectable_id']]['pre_deposit_fund_before_export_amount'] ?? 0;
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
            $department_main['regulations'] = self::getRegulations($part_id, Part::class, $contract->price_type,
                $product_types, $condition_types);
            if (!$department_main['regulations']) {
                $department_main['regulations'] = self::getRegulations($department_main['department_id'],
                    Department::class,
                    $contract->price_type, $product_types, $condition_types);
            }
        } else {
            $department_main['regulations'] = self::getRegulations($department_main['department_id'], Department::class,
                $contract->price_type, $product_types, $condition_types);
        }
        if ($get_match_regulation) {
            $department_main['match_regulation'] = self::getMatchRegulation($department_main['regulations'],
                $product_minimum_under_net_price, $employee_get_before_market_development, $net_price['total'],
                $contractable_type === RuleContract::class);
            if ($department_main['match_regulation'] == null) {
                return null;
            }
        }
        return array_merge([
            'id' => $contract->id,
            'code' => $contract->code,
            'valid_date' => $contract->valid_date,
            'valid_approve_document' => $contract->valid_approve_document,
            'valid_comment' => $contract->valid_comment,
            'change_valid_approver_note' => $contract->change_valid_approver_note,
            'vat_percent' => $contract->vat_percent,
            'price' => $price,
            'extra' => $extra,
            'discount' => $discount,
            'before_vat' => $before_vat,
            'discount_rate' => $discount_rate,
            'net_price' => $net_price,
            'commission_cost' => $contract->commission_cost,
            'commission_cost_percent' => $commission_cost_percent,
            'take_from_extra' => $take_from_extra,
            'vat_extra_cost_percent' => $contract->vat_extra_cost_percent,
            'vat_extra_cost' => $contract->vat_extra_cost,
            'commission_cost_reduce' => $commission_cost_reduce,
            'customer_extra_cost' => $customer_extra_cost,
            'customer_cost' => $customer_cost,
            'tndn_tax' => $tndn_tax,
            'cptt_tax' => 0,
            'cost_for_market_development' => $cost_for_market_development,
            'employee_get_before_market_development' => $employee_get_before_market_development,
            'cost_for_tndn' => $cost_for_tndn,
            'department_main' => $department_main,
            'departments_support' => $departments_support,
            'risk_fund' => $department ? $department->risk_fund : 0,
            'capital_cost' => $capital_cost,
            'product_minimum_under_net_price' => $product_minimum_under_net_price,
            'is_rule_contract' => $contractable_type === RuleContract::class
        ], $prepareData);
    }

    /**
     * Tính toán lại thông tin hạch toán và lưu vào bảng
     * @param $contract
     * @param $contractable_type
     * @param $request
     * @param bool $is_accept
     * @param array $products
     * @param null $product_export_id
     * @param null $borrow_sell_id
     * @param bool $save
     * @return Model
     */
    public static function calculate(
        $contract,
        $contractable_type,
        $request,
        $is_accept = false,
        $products = [],
        $product_export_id = null,
        $save = true,
        $borrow_sell_id = null
    ) {
        $data = self::getAccountingInfo($contract, $contractable_type, $products);

        $unset_variables = ['id', 'code', 'valid_approve_document', 'valid_date'];
        foreach ($unset_variables as $variable) {
            unset($data[$variable]);
        }

        if (($contractable_type === ProjectQuotation::class && $contract->quotation_type == ProjectQuotation::TYPE_PROJECT)
            || ($contractable_type === ProjectContract::class && $contract->contract_type == ProjectContract::TYPE_PROJECT)) {
            $data['commission_cost'] = $request->commission_cost;
            $data['commission_cost_percent'] = $request->commission_cost_percent;
            $data['customer_cost'] = $data['customer_extra_cost'] + $data['commission_cost'];
            $data['project_department_percent'] = $request->project_department_percent ?: 0;
            $data['project_department_commission'] = $request->project_department_commission ?: 0;
            $data['project_company_percent'] = $request->project_company_percent ?: 0;
            $data['project_company_commission'] = $request->project_company_commission ?: 0;
        }
        $data['source_of_capital'] = $request->source_of_capital;
        $data['expected_effect_percent'] = $request->expected_effect_percent;
        $data['expected_effect'] = $request->expected_effect;
        $data['market_development_percent'] = $request->market_development_percent;
        $data['market_development_cost'] = $request->market_development_cost;
        $data['commission_get_percent'] = $request->commission_get_percent;
        $data['commission_get'] = $request->commission_get;
        $data['cptt_tax'] = $request->cptt_tax ?: 0;
        $data['tndn_tax'] = $request->tndn_tax ?: 0;
        $data['market_development_tax'] = $data['market_development_cost'] * $data['cptt_tax'] / 100;
        $data['employee_get_before_tndn'] = $data['employee_get_before_market_development'] - $data['market_development_cost'];
        $data['profit_after_regulation_department_percent_regulation'] = $request->profit_after_regulation_department_percent_regulation ?: 0;
        $data['profit_after_regulation_department_percent_requested'] = $request->profit_after_regulation_department_percent_requested ?: 0;
        $data['profit_after_regulation_department_amount'] = $request->profit_after_regulation_department_amount ?: 0;
        if ($request->status == 2 && $request->status != $data['status'] && !$request->profit_after_regulation_department_percent_approved) {
            $data['profit_after_regulation_department_percent_approved'] = $data['profit_after_regulation_department_percent_requested'];
        } else {
            $data['profit_after_regulation_department_percent_approved'] = $request->profit_after_regulation_department_percent_approved ?: 0;
        }

        if (intval($contract->vat_percent) && $data['cost_for_tndn'] > 0 && $data['cost_for_tndn'] >= $data['employee_get_before_tndn']) {
            $data['tndn'] = $data['cost_for_tndn'] * $data['tndn_tax'] / 100;
        } else {
            $data['tndn'] = 0;
        }
        if ($data['employee_get_before_tndn'] <= 0) {
            $data['employee_get'] = $data['employee_get_before_tndn'];
        } else {
            $data['employee_get'] = $data['employee_get_before_tndn'] - $data['tndn'];
        }
        $employee_get = max($data['employee_get'], 0);
        $data['gain_from_contract'] = $data['before_vat']['total'] - $data['customer_cost'] - $data['market_development_cost'] - $employee_get;
        $data['sale_commission'] = $data['net_price']['product'] + $data['net_price']['service_pack'] + $data['net_price']['repair_service'];
        if ($data['employee_get'] < 0) {
            $data['sale_commission'] += $data['employee_get'];
        }

        $data['total_contract_execution_costs'] = $request->total_contract_execution_costs;
        $total_commission_get = $request->total_commission_get;
        $data['gross_profit'] = $data['gain_from_contract'] - $data['capital_cost'] - $data['total_contract_execution_costs'] - $total_commission_get - $data['vat_extra_cost'] - $data['tndn'];
        $data['gross_profit_tax'] = $data['before_vat']['total'] - $data['extra']['total'] - $data['capital_cost'] - $data['total_contract_execution_costs'];
        $data['contract_tndn'] = ($data['gross_profit_tax'] * $data['tndn_tax'] / 100) - $data['vat_extra_cost'];
        $data['interest_after_tax'] = $data['gross_profit'] - $data['contract_tndn'] - $total_commission_get;
        $data['extra_profit'] = $request->extra_profit ?: 0;
        $data['effective_performance_of_contract'] = $data['net_price']['total'] ? (($data['interest_after_tax'] - $data['extra_profit']) / $data['net_price']['total'] * 100) : 0;
        $data['contract_execution_costs'] = json_encode($request->contract_execution_costs);
        $data['market_costs'] = json_encode($request->market_costs);
        $serialize = ['price', 'discount', 'extra', 'before_vat', 'discount_rate', 'net_price'];
        foreach ($serialize as $str) {
            foreach ($data[$str] as $key => $value) {
                $key = $str . '_' . $key;
                $data[$key] = $value;
            }
            unset($data[$str]);
        }
        $data['contractable_id'] = $contract->id;
        $data['status'] = 1;

        if (!in_array($contractable_type, [ServiceContract::class, ProjectQuotation::class, ProjectContract::class])) {
            $contractable_type_ = Contract::class;
        } else {
            $contractable_type_ = $contractable_type;
        }
        $data['contractable_type'] = $contractable_type_;

        $support_accounting = SupportAccounting::query()
            ->where([
                'contractable_id' => $contract->id,
                'contractable_type' => $contractable_type_
            ]);

        if ($product_export_id) {
            $data['product_export_id'] = $product_export_id;
            $support_accounting->where(['product_export_id' => $product_export_id]);
        } else {
            if ($borrow_sell_id) {
                $data['borrow_sell_id'] = $borrow_sell_id;
                $support_accounting->where(['borrow_sell_id' => $borrow_sell_id]);
            }
        }
        $support_accounting = $support_accounting->first();
        $is_create = false;
        if (!$support_accounting) {
            $is_create = true;
            $support_accounting = new SupportAccounting();
        } else {
            // xóa dữ liệu ở bảng departments và employee
            $support_accounting->department_details()->delete();
            $support_accounting->departments()->delete();
            $support_accounting->employees()->delete();
        }
        if ($is_accept) {
            $data['status'] = 2;
        }

        $support_accounting->fill($data);
        if ($save) {
            $support_accounting->save();
        }

        // lưu thông tin phòng thực hiện
        $department_main = $request->department_main;
        $rsl = self::saveDepartment($support_accounting, $department_main, true, $employee_get, $save);
        // lưu theo quy chế
        $department_regulation = $request->department_regulation;
        self::saveDepartmentDetail($support_accounting, $rsl->id, $department_regulation, $department_main, $is_accept,
            $save);
        if ($save) {
            $support_accounting->department_details()->update(['support_accounting_department_id' => $rsl->id]);
        }

        // lưu thông tin phòng ban hỗ trợ
        $departments = collect();
        if ($request->departments_support) {
            foreach ($request->departments_support as $department_support) {

                $department = self::saveDepartment($support_accounting, $department_support, false, 0, $save);
                $departments->push($department);
                if (($contractable_type === ProjectQuotation::class && $contract->quotation_type == ProjectQuotation::TYPE_PROJECT)
                    || ($contractable_type === ProjectContract::class && $contract->contract_type == ProjectContract::TYPE_PROJECT)) {
                    $department_support_regulation = [
                        'month_percent' => $department_support['month_percent'] ?? 0,
                        'after_commission_percent' => $department_support['after_commission_percent'] ?? 0,
                        'project_department_percent' => $department_support['project_department_percent'] ?? 0,
                        'profit_after_regulation_amount' => $department_support['profit_after_regulation_amount'] ?? 0
                    ];
                    if ($data['status'] == 1 && $is_create) {
                        $department_support['month_percent'] = $department_support['month_percent_request'] ?? 0;
                        $department_support['after_commission_percent'] = $department_support['after_commission_percent_request'] ?? 0;
                    } else {
                        $department_support['month_percent'] = $department_support['month_percent_approved'] ?? 0;
                        $department_support['after_commission_percent'] = $department_support['after_commission_percent_approved'] ?? 0;
                    }
                    self::saveDepartmentDetail($support_accounting, $department->id, $department_support_regulation,
                        $department_support, $is_accept, $save);
                }
            }
        }

        $support_accounting->department_main = $rsl;
        $support_accounting->departments = $departments;

        return $support_accounting;
    }

    /**
     * @param $support_accounting
     * @param $department_request
     * @param bool $is_main
     * @param int $diff
     * @param bool $save
     * @return SupportAccountingDepartment
     */
    public static function saveDepartment(
        $support_accounting,
        $department_request,
        $is_main = false,
        $diff = 0,
        $save = true
    ) {
        $support_accounting_employees = [];

        $month_amount = floatval($department_request['month_amount'] ?? 0);
        $after_settlement_amount = floatval($department_request['after_settlement_amount'] ?? 0);
        $support_accounting_department = new SupportAccountingDepartment();

        $diff_employee_percent = floatval($department_request['diff_employee_percent'] ?? 0);
        $diff_part_lead_percent = floatval($department_request['diff_part_lead_percent'] ?? 0);
        $diff_department_lead_percent = floatval($department_request['diff_department_lead_percent'] ?? 0);
        $diff_employee_amount = round($diff_employee_percent * $diff / 100);
        $diff_part_lead_amount = round($diff_part_lead_percent * $diff / 100);
        $diff = round($diff);
        $diff_department_lead_amount = $diff - $diff_employee_amount - $diff_part_lead_amount;

        $support_accounting_department->fill(array_filter([
            "support_accounting_id" => $support_accounting->id,
            "contractable_id" => $support_accounting->contractable_id,
            "contractable_type" => $support_accounting->contractable_type,

            "objectable_id" => $department_request['objectable_id'] ?? null,
            "objectable_type" => $department_request['objectable_type'] ?? null,
            "objectable_name" => $department_request['objectable_name'] ?? '',
            "department_id" => $department_request['department_id'] ?? '',
            "is_main" => $is_main,
            "commission_sale_percent" => $department_request['commission_sale_percent'] ?? 0,
            "commission_sale" => $department_request['commission_sale'] ?? 0,
            "commission_get_percent" => $department_request['commission_get_percent'] ?? 0,
            "commission_get" => $department_request['commission_get'] ?? 0,

            "month_percent" => $department_request['month_percent'] ?? 0,
            "after_commission_percent" => $department_request['after_commission_percent'] ?? 0,

            "month_employee_percent" => $diff_employee_percent,
            "month_part_lead_percent" => $diff_part_lead_percent,
            "month_department_lead_percent" => $diff_department_lead_percent,
            "month_employee_amount" => $diff_employee_percent * $month_amount / 100,
            "month_part_lead_amount" => $diff_part_lead_percent * $month_amount / 100,
            "month_department_lead_amount" => $diff_department_lead_percent * $month_amount / 100,

            "after_settlement_employee_percent" => $diff_employee_percent,
            "after_settlement_part_lead_percent" => $diff_part_lead_percent,
            "after_settlement_department_lead_percent" => $diff_department_lead_percent,
            "after_settlement_employee_amount" => $diff_employee_percent * $after_settlement_amount / 100,
            "after_settlement_part_lead_amount" => $diff_part_lead_percent * $after_settlement_amount / 100,
            "after_settlement_department_lead_amount" => $diff_department_lead_percent * $after_settlement_amount / 100,

            "diff" => $diff,
            "diff_employee_percent" => $diff_employee_percent,
            "diff_part_lead_percent" => $diff_part_lead_percent,
            "diff_department_lead_percent" => $diff_department_lead_percent,
            "diff_employee_amount" => $diff_employee_amount,
            "diff_part_lead_amount" => $diff_part_lead_amount,
            "diff_department_lead_amount" => $diff_department_lead_amount,
            "regulation_id" => $department_request["regulation_id"] ?? null,
            "month_type" => $department_request["month_type"] ?? null,
            "risk_fund_amount" => $department_request["risk_fund_amount"] ?? null,
            "risk_fund_percent" => $department_request["risk_fund_percent"] ?? null,
            "pre_deposit_fund_before_export_percent" => $department_request["pre_deposit_fund_before_export_percent"] ?? 0,
            "pre_deposit_fund_before_export_amount" => $department_request["pre_deposit_fund_before_export_amount"] ?? 0,
        ]));
        if ($save) {
            $support_accounting_department->save();
        }

        $employees = $department_request["employees"] ?? [];

        foreach ($employees as $employee) {
            $support_accounting_employee = new SupportAccountingEmployee();
            $info = EmployeeInfo::query()
                ->select('employee_infos.*')
                ->join('employees', 'employees.employee_info_id', '=', 'employee_infos.id')
                ->where('employees.id', $employee["employee_id"])
                ->first();
            $support_accounting_employee->fill([
                "support_accounting_department_id" => $support_accounting_department->id,
                "support_accounting_id" => $support_accounting->id,
                "contractable_id" => $support_accounting->contractable_id,
                "contractable_type" => $support_accounting->contractable_type,

                "employee_id" => $employee["employee_id"],
                "employee_name" => $employee["employee_name"],
                "employee_code" => $employee["employee_code"],
                "is_main" => $is_main,
                "commission_sale_percent" => $employee["contribution_rate"],
                "commission_sale" => $employee["contribution_rate"] * $support_accounting_department->commission_sale / 100,
                "part_id" => $info && $info->part_id ? $info->part_id : null
            ]);
            if (($support_accounting->contractable_type == ProjectQuotation::class && $support_accounting->contractable->quotation_type == ProjectQuotation::TYPE_PROJECT)
                || ($support_accounting->contractable_type === ProjectContract::class && $support_accounting->contractable->contract_type == ProjectContract::TYPE_PROJECT)) {
                $support_accounting_employee->month_percent = $employee['contribution_rate'];
                $support_accounting_employee->month_amount = (($employee['contribution_rate'] ?? 0) * ($department_request['month_amount'] ?? 0)) / 100;
                $support_accounting_employee->after_commission_percent = $employee['contribution_rate'];
                $support_accounting_employee->after_commission_amount = ($employee['contribution_rate'] ?? 0) * (intval($department_request['after_settlement_amount']) ?? 0) / 100;
            }
            if ($save) {
                $support_accounting_employee->save();
            }

            $support_accounting_employees[] = $support_accounting_employee;
        }
        $support_accounting_department->employees = $support_accounting_employees;
        return $support_accounting_department;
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
    public static function saveDepartmentDetail(
        $support_accounting,
        $support_accounting_department_id,
        $department_regulation,
        $department_main,
        $is_accept,
        $save
    ) {
        // lưu theo quy chế
        $detail = [
            'support_accounting_id' => $support_accounting->id,
            "contractable_id" => $support_accounting->contractable_id,
            "contractable_type" => $support_accounting->contractable_type,
            "support_accounting_department_id" => $support_accounting_department_id,
            "type" => 1,
            'commission_sale_percent' => $department_regulation['commission_sale_percent'] ?? 0,
            'month_percent' => $department_regulation['month_percent'] ?? 0,
            'after_commission_percent' => $department_regulation['after_commission_percent'] ?? 0,
            'diff_employee_percent' => $department_regulation['employee_percent'] ?? 0,
            'diff_part_lead_percent' => $department_regulation['part_percent'] ?? 0,
            'diff_department_lead_percent' => $department_regulation['department_percent'] ?? 0,
            'profit_after_regulation_percent' => $department_main['project_department_percent'] ?? 0,
            'profit_after_regulation_amount' => $department_main['project_department_commission'] ?? 0,
        ];
        $row_request = new SupportAccountingDepartmentDetail();
        $row_request->fill($detail);
        if ($save) {
            $row_request->save();
        }

        // lưu theo đề xuất hoặc phê duyệt
        $detail = [
            'support_accounting_id' => $support_accounting->id,
            "contractable_id" => $support_accounting->contractable_id,
            "contractable_type" => $support_accounting->contractable_type,
            "support_accounting_department_id" => $support_accounting_department_id,
            "type" => $is_accept ? 3 : 2,
            'commission_sale_percent' => $department_main['commission_sale_percent'] ?? 0,
            'month_percent' => $department_main['month_percent'] ?? 0,
            'after_commission_percent' => $department_main['after_commission_percent'] ?? 0,
            'diff_employee_percent' => $department_main['diff_employee_percent'] ?? 0,
            'diff_part_lead_percent' => $department_main['diff_part_lead_percent'] ?? 0,
            'diff_department_lead_percent' => $department_main['diff_department_lead_percent'] ?? 0,
            'profit_after_regulation_percent' => $department_main['profit_after_regulation_percent'] ?? 0,
            'profit_after_regulation_amount' => $department_main['profit_after_regulation_amount'] ?? 0,
        ];
        $row_request = new SupportAccountingDepartmentDetail();
        $row_request->fill($detail);
        if ($save) {
            $row_request->save();
        }
    }

    /**
     * @param $regulations
     * @param $product_minimum_under_net_price
     * @param $employee_get
     * @param $total_net_price
     * @param $is_rule_contract
     * @return mixed|null
     */
    public static function getMatchRegulation(
        $regulations,
        $product_minimum_under_net_price,
        $employee_get,
        $total_net_price,
        $is_rule_contract
    ) {
        if ($is_rule_contract && isset($product_minimum_under_net_price['percent']) && $product_minimum_under_net_price['percent'] < 0) {
            $rate = $product_minimum_under_net_price['percent'];
        } else {
            $rate = $employee_get / $total_net_price * 100;
        }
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
        return $regulations_match[0];
    }

    /**
     * Hàm chạy lại hỗ trợ hạch toán, mặc định là sẽ lấy theo quy chế, các giá trị nhập sẽ để là 0 hoặc theo mặc định cấu hình
     * @param $contract
     * @param $contractable_type
     * @param $products
     * @param $product_export_id
     * @param $borrow_sell_id
     * @return void
     */
    public static function reCalculate(
        $contract,
        $contractable_type,
        $products = [],
        $product_export_id = null,
        $borrow_sell_id = null
    ) {
        Log::channel('reRun')->info("Chạy lại HTHT: ID - $contract->id, Số HĐ - " . $contract->code, [
            "product_export_id" => $product_export_id,
            "borrow_sell_id" => $borrow_sell_id,
        ]);
        $data = self::getAccountingInfo($contract, $contractable_type, $products, true);
        if ($data == null) {
            Log::channel('reRun')->error("ERROR: Không có quy chế phù hợp");
            return;
        }
        $unset_variables = ['id', 'code', 'valid_approve_document', 'valid_date'];
        foreach ($unset_variables as $variable) {
            unset($data[$variable]);
        }
        $market_development_cost = 0;

        $data['market_development_percent'] = 0;
        $data['market_development_cost'] = $market_development_cost;
        $data['commission_get_percent'] = 0;
        $data['commission_get'] = 0;
        $data['market_development_tax'] = $data['market_development_cost'] * $data['cptt_tax'] / 100;
        $data['employee_get_before_tndn'] = $data['employee_get_before_market_development'] - $data['market_development_cost'];
        if (!intval($contract->vat_percent)) {
            $data['tndn_tax'] = 0;
        }

        if (intval($contract->vat_percent) && $data['cost_for_tndn'] > 0 && $data['cost_for_tndn'] >= $data['employee_get_before_tndn']) {
            $data['tndn'] = $data['cost_for_tndn'] * $data['tndn_tax'] / 100;
        } else {
            $data['tndn'] = 0;
        }

        if ($data['employee_get_before_tndn'] <= 0) {
            $data['employee_get'] = $data['employee_get_before_tndn'];
        } else {
            $data['employee_get'] = $data['employee_get_before_tndn'] - $data['tndn'];
        }
        $employee_get = max($data['employee_get'], 0);
        $data['gain_from_contract'] = $data['before_vat']['total'] - $data['customer_cost'] - $data['market_development_cost'] - $employee_get;
        $data['sale_commission'] = $data['net_price']['product'] + $data['net_price']['service_pack'] + $data['net_price']['repair_service'];
        if ($data['employee_get'] < 0) {
            $data['sale_commission'] += $data['employee_get'];
        }

        $data['total_contract_execution_costs'] = 0;
        $data['contract_execution_costs'] = '{"stock_interest_cost":null,"other_cost":null}';
        $serialize = ['price', 'discount', 'extra', 'before_vat', 'discount_rate', 'net_price'];
        foreach ($serialize as $str) {
            foreach ($data[$str] as $key => $value) {
                $key = $str . '_' . $key;
                $data[$key] = $value;
            }
            unset($data[$str]);
        }
        $data['contractable_id'] = $contract->id;
        $data['status'] = 1;
        if (!in_array($contractable_type, [ServiceContract::class, ProjectContract::class, ProjectQuotation::class])) {
            $contractable_type_ = Contract::class;
        } else {
            $contractable_type_ = $contractable_type;
        }
        $data['contractable_type'] = $contractable_type_;

        $support_accounting = SupportAccounting::query()
            ->where([
                'contractable_id' => $contract->id,
                'contractable_type' => $contractable_type_
            ]);

        if ($product_export_id) {
            $data['product_export_id'] = $product_export_id;
            $support_accounting->where(['product_export_id' => $product_export_id]);
        } else {
            if ($borrow_sell_id) {
                $data['borrow_sell_id'] = $borrow_sell_id;
                $support_accounting->where(['borrow_sell_id' => $borrow_sell_id]);
            }
        }
        $support_accounting = $support_accounting->first();
        if (!$support_accounting) {
            $support_accounting = new SupportAccounting();
        } else {
            // xóa dữ liệu ở bảng departments và employee
            $support_accounting->department_details()->delete();
            $support_accounting->departments()->delete();
            $support_accounting->employees()->delete();
        }

        $support_accounting->fill($data);
        $support_accounting->save();

        Log::channel('reRun')->info("SUCCESS - " . route('supportAccounting.show', $support_accounting->id));

        $diff = max($data['employee_get'], 0);

        $total_commission_get = 0;
        $total_commission_get = self::reCalculateDepartment($support_accounting, $data["department_main"],
            $data['sale_commission'], $diff, $total_commission_get);
        foreach ($data["departments_support"] as $d) {
            $total_commission_get = self::reCalculateDepartment($support_accounting, $d, $data['sale_commission'],
                $diff, $total_commission_get, false);
        }
        $data['gross_profit'] = $data['gain_from_contract'] - $data['capital_cost'] - $data['total_contract_execution_costs'] - $total_commission_get - $data['vat_extra_cost'] - $data['tndn'];
        $data['gross_profit_tax'] = $data['before_vat_total'] - $data['extra_total'] - $data['capital_cost'] - $data['total_contract_execution_costs'];
        $data['contract_tndn'] = ($data['gross_profit_tax'] * $data['tndn_tax'] / 100) - $data['vat_extra_cost'];
        $data['interest_after_tax'] = $data['gross_profit'] - $data['contract_tndn'] - $total_commission_get;
        $data['effective_performance_of_contract'] = $data['net_price_total'] ? ($data['interest_after_tax'] / $data['net_price_total'] * 100) : 0;
        $support_accounting->fill($data);
        $support_accounting->save();
    }

    /**
     * @param $support_accounting
     * @param $department
     * @param $sale_commission
     * @param $diff
     * @param $total_commission_get
     * @param bool $is_main
     * @return integer
     */
    public static function reCalculateDepartment(
        $support_accounting,
        $department,
        $sale_commission,
        $diff,
        $total_commission_get,
        $is_main = true
    ) {
        $regulation = $department['match_regulation'];
        if (!$regulation) {
            return;
        }
        $commission_sale = $sale_commission * $department["commissions_percent"] / 100;

        $month_amount = $regulation['month_percent'] * $commission_sale / 100;
        $after_commission_amount = $regulation['after_commission_percent'] * $commission_sale / 100;

        $employee_percent = $regulation['employee_percent'];
        $part_percent = $regulation['part_percent'];
        $department_percent = $regulation['department_percent'];
        $data = [
            "support_accounting_id" => $support_accounting->id,
            "contractable_id" => $support_accounting->contractable_id,
            "contractable_type" => $support_accounting->contractable_type,

            'objectable_id' => $department["objectable_id"],
            'objectable_type' => $department["objectable_type"],
            'objectable_name' => $department["objectable_name"],
            "department_id" => $department["department_id"],
            'is_main' => $is_main,
            'commission_sale_percent' => $department["commissions_percent"],
            'commission_sale' => $commission_sale,
            'commission_get_percent' => $regulation['month_percent'] + $regulation['after_commission_percent'],
            'commission_get' => $month_amount + $after_commission_amount,

            'month_percent' => $regulation['month_percent'],
            'month_amount' => $month_amount,
            'after_commission_percent' => $regulation['after_commission_percent'],
            'after_commission_amount' => $after_commission_amount,

            'month_employee_percent' => $employee_percent,
            'month_employee_amount' => $employee_percent * $month_amount / 100,
            'month_part_lead_percent' => $part_percent,
            'month_part_lead_amount' => $part_percent * $month_amount / 100,
            'month_department_lead_percent' => $department_percent,
            'month_department_lead_amount' => $department_percent * $month_amount / 100,

            'after_settlement_employee_percent' => $employee_percent,
            'after_settlement_employee_amount' => $employee_percent * $after_commission_amount / 100,
            'after_settlement_part_lead_percent' => $part_percent,
            'after_settlement_part_lead_amount' => $part_percent * $after_commission_amount / 100,
            'after_settlement_department_lead_percent' => $department_percent,
            'after_settlement_department_lead_amount' => $department_percent * $after_commission_amount / 100,

            "diff" => $diff,
            "diff_employee_percent" => $employee_percent,
            "diff_part_lead_percent" => $part_percent,
            "diff_department_lead_percent" => $department_percent,
            "diff_employee_amount" => round($employee_percent * $diff / 100),
            "diff_part_lead_amount" => round($part_percent * $diff / 100),
            "diff_department_lead_amount" => round($department_percent * $diff / 100),

            'risk_fund_percent' => $department["risk_fund"],
            'risk_fund_amount' => $department["risk_fund"] * $commission_sale / 100,
            'regulation_id' => $regulation['id'],
            "month_type" => $regulation["month_type"]
        ];

        $support_accounting_department = new SupportAccountingDepartment();
        $support_accounting_department->fill($data);
        $support_accounting_department->save();
        $total_commission_get += $support_accounting_department->commission_get;
        if ($is_main) {
            $detail = [
                'support_accounting_id' => $support_accounting->id,
                "contractable_id" => $support_accounting->contractable_id,
                "contractable_type" => $support_accounting->contractable_type,
                "support_accounting_department_id" => $support_accounting_department->id,
                "type" => 3,
                'commission_sale_percent' => $support_accounting_department['commission_sale_percent'],
                'month_percent' => $support_accounting_department['month_percent'],
                'after_commission_percent' => $support_accounting_department['after_commission_percent'],
                'diff_employee_percent' => $support_accounting_department['diff_employee_percent'],
                'diff_part_lead_percent' => $support_accounting_department['diff_part_lead_percent'],
                'diff_department_lead_percent' => $support_accounting_department['diff_department_lead_percent']
            ];
            $row_request = new SupportAccountingDepartmentDetail();
            $row_request->fill($detail);
            $row_request->save();
        }

        $employees = $department["employees"] ?? [];

        foreach ($employees as $employee) {
            $support_accounting_employee = new SupportAccountingEmployee();
            $info = EmployeeInfo::query()
                ->select('employee_infos.*')
                ->join('employees', 'employees.employee_info_id', '=', 'employee_infos.id')
                ->where('employees.id', $employee["employee_id"])
                ->first();
            $support_accounting_employee->fill([
                "support_accounting_department_id" => $support_accounting_department->id,
                "support_accounting_id" => $support_accounting->id,
                "contractable_id" => $support_accounting->contractable_id,
                "contractable_type" => $support_accounting->contractable_type,

                "employee_id" => $employee["employee_id"],
                "employee_name" => $employee["employee_name"],
                "employee_code" => $employee["employee_code"],
                "is_main" => $is_main,
                "commission_sale_percent" => $employee["contribution_rate"],
                "commission_sale" => $employee["contribution_rate"] * $support_accounting_department->commission_sale / 100,
                "part_id" => $info && $info->part_id ? $info->part_id : null
            ]);
            $support_accounting_employee->save();
        }
        return $total_commission_get;
    }
}
