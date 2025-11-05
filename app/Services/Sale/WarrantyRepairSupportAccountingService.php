<?php


namespace App\Services\Sale;

use App\Employee;
use App\Model\Common\Config;
use App\Model\Common\Department;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\Part;
use App\Model\Common\Regulation;
use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Wr\Contract\WrContract;
use App\Model\Customers\WrSupportAccounting\WrSupportAccounting;
use App\Model\Customers\WrSupportAccounting\WrSupportAccountingDepartment;
use App\Model\Customers\WrSupportAccounting\WrSupportAccountingDepartmentDetail;
use App\Model\Customers\WrSupportAccounting\WrSupportAccountingEmployee;
use Illuminate\Support\Facades\Log;

class WarrantyRepairSupportAccountingService
{
    /**
     * Lấy thông tin để hiển thị ở form hỗ trợ hạch toán
     * @param $contract
     * @return array|null
     */
    public function getAccountingInfo($contract, $user = null): ?array
    {
        if(!$user) $user = auth()->user();

        $support_accounting = WrSupportAccounting::query()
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
                'contractable_type' => WrServiceContract::class
            ])
            ->first();
        $department_main = $departments_support = [];
        $config = Config::getConfig();

        if ($support_accounting && $support_accounting->department_main) {
            $department_main = $support_accounting->department_main->toArray();
            $department_main['regulation']['commission_sale_percent'] = $department_main['details'][0]['commission_sale_percent'];
            // trả về các thông tin đã nhập
            $contract_execution_costs = json_decode($support_accounting->contract_execution_costs, true);

            $prepareData = array_merge($contract_execution_costs, [
                'source_of_capital' => $support_accounting->source_of_capital,
                'status' => $support_accounting->status,
                'total_contract_execution_costs' => $support_accounting->total_contract_execution_costs,
                'department_main' => $department_main,
                'contract_performance_bonus_before_vat' => $support_accounting->contract_performance_bonus_before_vat,
                'contingency_expense_percent' => $support_accounting->contingency_expense_percent,
                'tndn_percent_config' => $support_accounting->tndn_percent_config
            ]);
        } else {
            $prepareData = [
                'status' => 0,
                'tndn_percent_config' => $config->tndn,
            ];
            if (($contract->type == WrServiceContract::PL_BO_SUNG) && $contract->parent) {
                $parent_sp = $contract->parent->support_accounting;
                $prepareData['tndn_percent_config'] = $parent_sp->tndn_percent_config;
            }
        }

        $addColumnService = new AddColumnWarrantyRepairService();
        $addColumnService->addColumn($contract);

        // mục 1
        $price = $this->getPrice($contract);
        // mục 2
        $extra = $this->getExtra($contract);
        // mục 3
        $after_extra = $this->getAfterExtra($contract);
        // mục 4
        $discount = $this->getDiscount($contract);
        // mục 5
        $after_discount = $this->getAfterDiscount($contract, $after_extra, $discount);
        // mục 6
        $discount_on_contract = $this->getDiscountOnContract($contract);
        // mục 7
        $before_vat = $this->getBeforeVat($after_discount ,$discount_on_contract);
        // mục 10.1 chiết khấu hàng tân phát theo giá công bố
        $discount_by_price = $this->getDiscountByPrice($contract);
        // mục 10.2
        $after_discount_price = $this->getAfterDiscountPrice($price, $discount_by_price);
        // mục 10.3
        $quotaDiscount = $this->getQuotaDiscount($contract, $after_discount_price, $before_vat);
        // mục 11
        $net_price = $this->getNetPrice($after_discount_price, $quotaDiscount);

        // giá trị dùng để tính phần trăm Thưởng NVKD
        $cost_for_market_cost = $before_vat['repair'] + $before_vat['product'];
        $contract->cost_for_market_cost = $cost_for_market_cost;
        $contract->market_cost_percent = $contract->cost_for_market_cost ? ($contract->market_cost / $contract->cost_for_market_cost * 100) : 0;

        // tính định mức còn lại (mục 13)
        $contract->remaining_quota = $quotaDiscount['total'] - $discount_on_contract['total'] -  ($contract->market_cost ?? 0);
        $discount_rate_before_vat_percent = $net_price['total'] != 0 ? round($contract->remaining_quota / $net_price['total'] * 100) : 0;
        $contract->price_type = 1;

        // tính doanh số tiêu chuẩn hàng hóa + vật tư + dịch vụ (Công sửa chữa, dịch vụ)
        $base_commission_sale = $this->getBaseCommissionSale($contract->product_repairs, $contract->extend_products, $contract->merchandises);
        if (!$support_accounting) {
            $current_user = auth()->user();
            $department_main = $this->getDepartmentImplement($current_user, $contract, $discount_rate_before_vat_percent);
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
            'discount_by_price' => $discount_by_price,
            'after_discount' => $after_discount,
            'after_discount_price' => $after_discount_price,
            'quota_discount' => $quotaDiscount,
            'discount_on_contract' => $discount_on_contract,
            'before_vat' => $before_vat,
            'total_vat' => $contract->vat_cost,
            'total_after_vat' => $contract->total_after_vat,
            'net_price' => $net_price,
            'market_cost' => $contract->market_cost,
            'market_cost_percent' => $contract->market_cost_percent,
            'cost_for_market_cost' => $cost_for_market_cost,
            'discount_rate_before_vat' => $contract->remaining_quota,
            'discount_rate_before_vat_percent' => $discount_rate_before_vat_percent,

            'cost_price' => $contract->getCostPrice($user) ?? 0,
            'cost_price_vat' => ( $contract->getCostPrice($user) ?? 0) * $contract->vat_percent / 100,
            'cost_price_after_vat' => ( $contract->getCostPrice($user) ?? 0) + ($contract->getCostPrice($user) * $contract->vat_percent / 100),
            'department_main' => $department_main,
            'departments_support' => $departments_support,
            'remaining_quota' => $contract->remaining_quota,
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
            'repair' => [
                'total' => $contract->total_cost_repair,
                'work' => $contract->total_cost_engineering_work_repair,
                'service' => $contract->total_cost_service_repair,
                'product' => $contract->total_cost_product_repair,
            ],
            'product' => $contract->total_product_cost,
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
            'repair' => [
                'total' => $contract->total_price_extra_repair,
                'work' => $contract->total_price_extra_engineering_work_repair,
                'service' => $contract->total_price_extra_service_repair,
                'product' => $contract->total_price_extra_product_repair,
            ],
            'product' => $contract->total_product_extra,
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
            'repair' => [
                'total' => $contract->total_cost_repair + $contract->total_price_extra_repair,
                'work' => $contract->total_cost_engineering_work_repair + $contract->total_price_extra_engineering_work_repair,
                'service' => $contract->total_cost_service_repair + $contract->total_price_extra_service_repair,
                'product' => $contract->total_cost_product_repair + $contract->total_price_extra_product_repair,
            ],
            'product' => $contract->total_product_cost + $contract->total_product_extra,
            'other_cost' => $contract->total_other_cost + $contract->total_other_extra,
            'delivery_cost' => $contract->delivery_cost + $contract->delivery_extra,
        ];
    }

    /**
     * @param $contract
     * @return array
     * giá chiết khấu sau Doanh số vượt trội
     */
    private function getDiscount($contract): array
    {
        $total_after_extra = $contract->total_cost + $contract->total_extra;
        // tính thêm phần bảo dưỡng (extend_products)
        $maintenance = $contract->extend_products;
        // tổng chiết khấu công mục bảo dưỡng
        $total_price_discount_engineering_work_maintenance = $maintenance->sum(function ($main) {
            return $main->services->sum('amount_discount');
        });
        // tổng chiết khấu vật tư mục bảo dưỡng
        $total_price_discount_product_maintenance = 0;
        foreach ($maintenance as $main) {
            foreach ($main->services as $service) {
                $total_price_discount_product_maintenance += $service->products->sum('amount_discount');
            }
        }

        // tổng chiết khấu công mục sửa chữa thhhhh
        $total_price_discount_engineering_work_repairs = $contract->product_repairs->sum('discount_cost');

        $total_price_discount_engineering_product_repairs = $contract->product_repairs->sum(function ($p) {
            return $p->choose_product_items->sum('discount_cost');
        });

        $total_discount = ($total_price_discount_engineering_work_repairs + $total_price_discount_engineering_product_repairs + $contract->total_price_discount_service_repair) +
            ($total_price_discount_engineering_work_maintenance + $total_price_discount_product_maintenance);

        return [
            'total' => $total_discount,
            'percent' => intval($total_after_extra) ? $contract->total_discount / $total_after_extra * 100 : 0,
            'repair' => [
                'total' => $total_price_discount_engineering_work_repairs + $total_price_discount_engineering_product_repairs + $contract->total_price_discount_service_repair + $total_price_discount_engineering_work_maintenance + $total_price_discount_product_maintenance,
                'work' => $total_price_discount_engineering_work_repairs + $total_price_discount_engineering_work_maintenance,
                'service' => $contract->total_price_discount_service_repair,
                'product' => $total_price_discount_engineering_product_repairs + $total_price_discount_product_maintenance,
            ],
            'product' => 0,
            'other_cost' => 0,
            'delivery_cost' => 0,
        ];
    }

    /**
     * @param $contract
     * @return array
     * giá bán sau chiết khấu hàng TP
     */
    private function getAfterDiscount($contract, $extra_price, $discount): array
    {
        return [
            'total' => $extra_price['repair']['total'] - $discount['repair']['total'] + $extra_price['product'] - $discount['product'] + $extra_price['other_cost'] - $discount['other_cost'] + $extra_price['delivery_cost'] - $discount['delivery_cost'],
            'percent' => 0,
            'repair' => [
                'total' => $extra_price['repair']['total'] - $discount['repair']['total'],
                'work' => $extra_price['repair']['work'] - $discount['repair']['work'],
                'service' => $extra_price['repair']['service'] - $discount['repair']['service'],
                'product' => $extra_price['repair']['product'] - $discount['repair']['product'],
            ],
            'product' => $extra_price['product'] - $discount['product'],
            'other_cost' => $extra_price['other_cost'],
            'delivery_cost' => $extra_price['delivery_cost'],
        ];
    }

    /**
     * @param $contract
     * @return array
     * Chiết khấu hàng TP theo giá công bố
     */
    private function getDiscountByPrice($contract): array
    {
        $work = 0;
        $repair_service = 0;
        $repair_item = 0;

        foreach ($contract->product_repairs as $product) {
            $work += $product->total_sell_engineering_work * $product->sale_percent / 100;
            foreach ($product->services as $service) {
                $repair_service += $service->total_sell_price * $service->sale_percent / 100;
            }
            foreach ($product->items as $item) {
                $repair_item += $item->total_sell_price * $item->sale_percent / 100;
            }
        }


        foreach ($contract->extend_products as $product) {
            foreach ($product->services as $service) {
                $work += $service->total_sell_price * $service->sale_percent / 100;
                foreach ($service->products as $productService) {
                    $repair_item += $productService->price * $productService->sale_percent / 100;
                }
            }

        }

        $merchandise = 0;
        foreach ($contract->merchandises as $mer) {
            $merchandise += $mer->price * $mer->qty * $mer->sale_percent / 100;
        }

        return [
            'total' => $work + $repair_service + $repair_item + $merchandise,
            'repair' => [
                'total' => $work + $repair_service + $repair_item,
                'work' => $work,
                'service' => $repair_service,
                'product' => $repair_item,
            ]
        ];
    }



    /**
     * @param $contract
     * @return array
     * giá công bố sau chiết khấu hàng TP
     */
    private function getAfterDiscountPrice($price, $discount_by_price): array
    {
        $work = $price['repair']['work'] - $discount_by_price['repair']['work'];
        $repair_service = $price['repair']['service'] - $discount_by_price['repair']['service'];
        $repair_item = $price['repair']['product'] - $discount_by_price['repair']['product'];
        return [
            'total' => $work + $repair_service + $repair_item + $price['product'] + $price['delivery_cost'] + $price['other_cost'],
            'repair' => [
                'total' => $work + $repair_service + $repair_item,
                'work' => $work,
                'service' => $repair_service,
                'product' => $repair_item,
            ],
            'product' => $price['product'],
            'other_cost' => $price['other_cost'],
            'delivery_cost' => $price['delivery_cost'],
        ];
    }

    /**
     * @param $contract
     * @return array
     * Định mức đàm phán giá sau chiết khấu hàng TP
     */
    private function getQuotaDiscount($contract, $after_discount_price, $before_vat): array
    {
        // công
        $work = 0;
        // công sửa chữa

        foreach ($contract->product_repairs as $product_repair) {
            foreach ($product_repair->product_device_errors as $product) {
                $total_cost = $product_repair->total_sell_engineering_work - ($product_repair->sale_percent / 100 * $product_repair->total_sell_engineering_work);
                $work += $product->discount_rate * $total_cost / 100;
            }
        }

        // vật tư sửa chữa
        $repair_item = 0;

        // công bảo dưỡng
        foreach ($contract->extend_products as $extend_product) {
            foreach ($extend_product->services as $item) {
                $dinh_muc_dam_phan_gia = $item->sale_max_percent;
                $work += (($item->quantity * $item->price) - ( $item->quantity * $item->price * $item->sale_percent / 100)) *  $item->sale_max_percent / 100;
                foreach ($item->products as $itemProduct) {
                    $dinh_muc_dam_phan_gia = $itemProduct->sale_max_percent;
                    $repair_item +=( ($itemProduct->price * $itemProduct->qty) - ($itemProduct->price * $itemProduct->qty * ($itemProduct->sale_percent / 100)) )
                        * $dinh_muc_dam_phan_gia / 100;
                }
            }
        }

        foreach ($contract->product_repairs as $product) {
            foreach ($product->items as $product_item) {
                $repair_item += ($product_item->total_sell_price - ($product_item->total_sell_price * $product_item->sale_percent / 100)) * $product_item->sale_max_percent / 100;
            }
        }


        // dịch vụ sửa chữa
        $repair_service = 0;
        foreach ($contract->product_repairs as $product) {
            foreach ($product->services as $product_service) {
                $repair_service += ($product_service->total_sell_price - ($product_service->total_sell_price * $product_service->sale_percent / 100)) * $product_service->sale_max_percent / 100;
            }
        }


        $product = 0;
        foreach ($contract->merchandises as $merchandise) {
            $product += $merchandise->price * $merchandise->qty * $merchandise->sale_max_percent / 100;
        }

        $service_sale_percent = 0;
        $item_sale_percent = 0;

        return [
            'total' => $work + $repair_service + $repair_item + $product,
            'service_sale_percent' =>  $service_sale_percent,
            'item_sale_percent' => $item_sale_percent,
            'repair' => [
                'total' => $work + $repair_service + $repair_item,
                'work' => $work,
                'service' => $repair_service,
                'product' => $repair_item,
            ],
            'product' => $product,
            'other_cost' => 0,
            'delivery_cost' => $before_vat['delivery_cost'],
        ];
    }

    /**
     * @param $contract
     * @return array
     * giảm giá trên hợp đồng
     */
    private function getDiscountOnContract($contract): array
    {
        $repair_maintain = $contract->work_repair_discount + $contract->service_repair_discount + $contract->item_repair_discount
            + $contract->work_maintain_discount + $contract->item_maintain_discount;
        return [
            'total' => $repair_maintain + $contract->merchandise_discount + $contract->total_other_discount + $contract->delivery_discount,
            'repair' => $repair_maintain,
            'product' => $contract->merchandise_discount,
            'other_cost' => $contract->total_other_discount,
            'delivery_cost' => $contract->delivery_discount,
        ];
    }

    /**
     * @param $contract
     * @return array
     */
    private function getBeforeVat($after_discount, $discount_on_contract): array
    {
        $total = ($after_discount['total'] - $discount_on_contract['total']);
        return [
            'total' => $total,
            'percent' => 0,
            'repair' => $after_discount['repair']['total'] - $discount_on_contract['repair'],
            'product' => $after_discount['product'] - $discount_on_contract['product'] ,
            'other_cost' => $after_discount['other_cost'] - $discount_on_contract['other_cost'],
            'delivery_cost' => $after_discount['delivery_cost'] - $discount_on_contract['delivery_cost'],
        ];
    }



    /**
     * @param $price
     * @param $discount_rate
     * @return array
     */
    private function getNetPrice($after_discount_price, $quotaDiscount): array
    {
        $total = ($after_discount_price['repair']['work'] - $quotaDiscount['repair']['work']) +
            ($after_discount_price['repair']['service'] - $quotaDiscount['repair']['service']) +
            ($after_discount_price['repair']['product'] - $quotaDiscount['repair']['product']) +
            ($after_discount_price['product'] - $quotaDiscount['product']) + $after_discount_price['other_cost'] - $quotaDiscount['other_cost'];


        $total_repair = ($after_discount_price['repair']['work'] - $quotaDiscount['repair']['work']) +
            ($after_discount_price['repair']['service'] - $quotaDiscount['repair']['service']) +
            ($after_discount_price['repair']['product'] - $quotaDiscount['repair']['product']);
        return [
            'total' => $total,
            'percent' => 0,
            'repair' => [
                'total' => $total_repair,
                'work' => $after_discount_price['repair']['work'] - $quotaDiscount['repair']['work'],
                'service' => $after_discount_price['repair']['service'] - $quotaDiscount['repair']['service'],
                'product' => $after_discount_price['repair']['product'] - $quotaDiscount['repair']['product'],
            ],
            'product' => $after_discount_price['product'] - $quotaDiscount['product'],
            'other_cost' => $after_discount_price['other_cost'] - $quotaDiscount['other_cost'],
            'delivery_cost' => 0,
        ];
    }

    public function getBaseCommissionSale ($product_repairs, $extend_products, $merchandises) {
        $standard_amount = 0;
        foreach ($product_repairs as $product_repair) {
            $standard_amount += $product_repair->engineering_work_qty * $product_repair->standard_price;
            foreach ($product_repair->items as $product) {
                $standard_amount += $product->quantity * $product->standard_price;
            }
            foreach ($product_repair->services as $service) {
                $standard_amount += $service->quantity * $service->standard_price;
            }
        }
        foreach ($extend_products as $extend_product) {
            foreach ($extend_product->services as $service) {
                $standard_amount += $service->quantity * $service->standard_price;
                foreach ($service->products as $product) {
                    $standard_amount += $product->qty * $product->standard_price;
                }
            }
        }
        foreach ($merchandises as $merchandise) {
            $standard_amount += $merchandise->qty * $merchandise->standard_price;
        }
        return $standard_amount;
    }


    /**
     * @param $regulation
     * @param $approved
     * @return mixed
     */
    private function applyRegulationApproved($department, $approved)
    {
        $regulation = [];
        $regulation['id'] = $department['regulation_id'];
        $regulation['month_type'] = $department['month_type'];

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
     * @return array
     */
    private function getDepartmentImplement($current_user, $contract, $discount_rate_before_vat_percent): array
    {
        // nếu là PLBS thì áp dụng quy chế đã duyệt ở hợp đồng gốc
        if (($contract->type == WrServiceContract::PL_BO_SUNG) && $contract->parent) {
            $department_main = $contract->parent->support_accounting->department_main()->with('regulation', 'approved', 'employees')->first()->toArray();
            $department_main['regulation'] = $this->applyRegulationApproved($department_main, $department_main['approved']);

            return $department_main;
        }

        // tỉ lệ % doanh số tính Thưởng năng suất được ghi nhận theo quy chế công ty
        $company = $current_user->info->company;

        $contract->getImplements($contract->id, WrServiceContract::class, 'show');
        $departments_support = $contract->departments_support;
        $department_support_commissions_percent = count($departments_support) ? $company->departments_support_commissions_percent / count($departments_support) : 0;
        $condition_types = [2];
        if ($contract->costs->count()) {
            $condition_types[] = 2;
        }
        $department_main = $contract->department_main;

        $department_main['objectable_id'] = $department_main['department_id'];
        $department_main['objectable_type'] = Department::class;
        $department_main['objectable_name'] = $department_main['department_name'];
        foreach ($department_main['employees'] as $k => $employee) {
            $department_main['employees'][$k]['commission_sale_percent'] = $employee['contribution_rate'];
        }

        // lấy % Thưởng năng suất và tỉ lệ phân chia Thưởng năng suất theo quy chế phòng
        // nếu tất cả nhân viên của phòng tham gia cùng thuộc 1 bộ phận thì lấy theo quy chế của bộ phận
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
            $department_main['objectable_name'] = $employee->info->part ? $employee->info->part->name : '';
        }

        $department_main['regulation'] = $this->getRegulations($department_main['department_id'],
            Department::class,
            $contract->price_type ?? 1, $discount_rate_before_vat_percent, $condition_types);
        $department_main['regulation']['commission_sale_percent'] = 100 - $department_support_commissions_percent * count($departments_support);

        return $department_main;
    }

    /**
     * @param $objectable_id
     * @param $objectable_type
     * @param $discount_rate_before_vat_percent
     * @param $price_type
     * @param $product_types
     * @param array $condition_types
     * @return array|null
     */
    private function getRegulations(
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
    public function calculate($contract, $accounting, $is_accept)
    {
        $accounting['status'] = $is_accept ? 2 : 1;
        $serialize = ['price', 'extra', 'after_extra', 'discount', 'after_discount', 'discount_on_contract', 'before_vat', 'discount_by_price', 'after_discount_price', 'quota_discount', 'net_price'];

        foreach ($serialize as $str) {
            foreach ($accounting[$str] as $key => $value) {
                if (!is_array($value)) {
                    $_key = $str . '_' . $key;
                    $accounting[$_key] = $value;
                } else {
                    foreach ($value as $key_2 => $item) {
                        $_key = $str . '_' . $key . '_' . $key_2;
                        $accounting[$_key] = $item;
                    }
                }

            }
            unset($accounting[$str]);
        }
        $accounting['contract_execution_costs'] = json_encode($accounting['contract_execution_costs']);
        $accounting['personal_income_tax'] = $accounting['contract_performance_bonus']['personal_income_tax'];
        $accounting['contract_performance_bonus_after_vat'] = $accounting['contract_performance_bonus']['after_vat'];
        $accounting['discount_rate_after_vat'] = $accounting['discount_rate_before_vat'] - (int) $accounting['contract_tndn'];

        unset($accounting['contract_performance_bonus']);
        $support_accounting = WrSupportAccounting::query()
            ->where([
                'contractable_id' => $contract->id,
                'contractable_type' => WrServiceContract::class
            ])->first();

        if (!$support_accounting) {
            $support_accounting = new WrSupportAccounting();
        } else {
            // xóa dữ liệu ở bảng departments và employee
            $support_accounting->department_details()->delete();
            $support_accounting->departments()->delete();
            $support_accounting->employees()->delete();
        }
        $support_accounting->fill($accounting);
        $support_accounting->contractable_id = $contract->id;
        $support_accounting->contractable_type = WrServiceContract::class;
        $support_accounting->save();
        // lưu thông tin phòng thực hiện

        $this->saveDepartment(
            $support_accounting,
            $accounting['department_main'],
            $support_accounting->commission_sale,
            max($support_accounting->contract_performance_bonus_after_vat, 0),
            $is_accept, true
        );


    }

    /**
     * @param $support_accounting
     * @param $department
     * @param $data_request
     * @param $commission_sale
     * @param $diff
     * @param bool $is_accept
     * @param bool $is_main
     * @return void
     */
    private function saveDepartment(
        $support_accounting,
        $data_request,
        $commission_sale,
        $diff,
        bool $is_accept,
        bool $is_main = false
    )
    {
        $support_accounting_department = new WrSupportAccountingDepartment();
        $support_accounting_department->fill(array_merge($data_request));
        $support_accounting_department->wr_support_accounting_id = $support_accounting->id;

        $employee_percent = $data_request['month_employee_percent'];
        $part_percent = $data_request['month_part_lead_percent'];
        $department_deputy_percent = $data_request['department_deputy_percent'] ?? 0;
        $department_percent = $data_request['month_department_lead_percent'];

        $commission_sale_percent = $data_request['commission_sale_percent'];
        $support_accounting_department->commission_sale_percent = $commission_sale_percent;
        $support_accounting_department->commission_sale = round($commission_sale * $commission_sale_percent / 100);

        $month_percent = $data_request['month_percent'];
        $month_amount = round($support_accounting_department->commission_sale * $month_percent / 100);
        $support_accounting_department->month_amount = $month_amount;
        $support_accounting_department->month_employee_percent = $employee_percent;
        $support_accounting_department->month_employee_amount = round($employee_percent * $month_amount / 100);
        $support_accounting_department->month_part_lead_percent = $part_percent;
        $support_accounting_department->month_part_lead_amount = round($part_percent * $month_amount / 100);
        $support_accounting_department->month_department_deputy_percent = $department_deputy_percent;
        $support_accounting_department->month_department_deputy_amount = round($department_deputy_percent * $month_amount / 100);
        $support_accounting_department->month_department_lead_percent = $department_percent;
        $support_accounting_department->month_department_lead_amount = round($department_percent * $month_amount / 100);

        $after_commission_percent = $data_request['after_commission_percent'];
        $after_settlement_amount = round($support_accounting_department->commission_sale * $after_commission_percent / 100);
        $support_accounting_department->after_settlement_amount = $after_settlement_amount;
        $support_accounting_department->after_settlement_employee_percent = $employee_percent;
        $support_accounting_department->after_settlement_employee_amount = round($employee_percent * $after_settlement_amount / 100);

        $support_accounting_department->after_settlement_part_lead_percent = $part_percent;
        $support_accounting_department->after_settlement_part_lead_amount = round($part_percent * $after_settlement_amount / 100);
        $support_accounting_department->after_settlement_department_deputy_percent = $department_deputy_percent;
        $support_accounting_department->after_settlement_department_deputy_amount = round($department_deputy_percent * $after_settlement_amount / 100);
        $support_accounting_department->after_settlement_department_lead_percent = $department_percent;
        $support_accounting_department->after_settlement_department_lead_amount = round($department_percent * $after_settlement_amount / 100);

        $employee_percent = $data_request['diff_employee_percent'];
        $part_percent = $data_request['diff_part_lead_percent'];
        $department_deputy_percent = $data_request['diff_department_deputy_percent'] ?? 0;
        $department_percent = $data_request['diff_department_lead_percent'];

        $support_accounting_department->diff = $diff;
        $support_accounting_department->diff_employee_percent = $employee_percent;
        $support_accounting_department->diff_employee_amount = round($employee_percent * $support_accounting_department->diff / 100);
        $support_accounting_department->diff_part_lead_percent = $part_percent;
        $support_accounting_department->diff_part_lead_amount = round($part_percent * $support_accounting_department->diff / 100);
        $support_accounting_department->diff_department_deputy_percent = $department_deputy_percent;
        $support_accounting_department->diff_department_deputy_amount = round($department_deputy_percent * $support_accounting_department->diff / 100);
        $support_accounting_department->diff_department_lead_percent = $department_percent;
        $support_accounting_department->diff_department_lead_amount = round($department_percent * $support_accounting_department->diff / 100);

        $support_accounting_department->regulation_id = $data_request['regulation']['id'] ?? $data_request['regulation_id'] ?? NULL;
        $support_accounting_department->month_type = @$data_request['regulation']['month_type'] ? $data_request['regulation']['month_type'] : $data_request['month_type'];
        $support_accounting_department->risk_fund_percent = $data_request['risk_fund'] ?? $data_request['risk_fund_percent'] ?? 0;
        $support_accounting_department->risk_fund_amount = round($support_accounting_department->risk_fund_percent * $support_accounting_department->commission_sale / 100);
        $support_accounting_department->save();

        $employees = $data_request["employees"] ?? [];
        foreach ($employees as $employee) {
            $support_accounting_employee = new WrSupportAccountingEmployee();
            $info = EmployeeInfo::query()
                ->select('employee_infos.*')
                ->join('employees', 'employees.employee_info_id', '=', 'employee_infos.id')
                ->where('employees.id', $employee["employee_id"])
                ->first();
            $support_accounting_employee->fill([
                "wr_support_accounting_department_id" => $support_accounting_department->id,
                "wr_support_accounting_id" => $support_accounting->id,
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
            $data_request['regulation'],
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
            'wr_support_accounting_id' => $support_accounting->id,
            "contractable_id" => $support_accounting->contractable_id,
            "contractable_type" => $support_accounting->contractable_type,
            "wr_support_accounting_department_id" => $support_accounting_department_id,
            "type" => 1,

            'commission_sale_percent' => $department_regulation['commission_sale_percent'] ?? 0,
            'month_percent' => $department_regulation['month_percent'] ?? 0,
            'after_commission_percent' => $department_regulation['after_commission_percent'] ?? 0,

            'diff_employee_percent' => $department_regulation['employee_bonus_contract_percent'] ?? 0,
            'diff_part_lead_percent' => $department_regulation['part_bonus_contract_percent'] ?? 0,
            'diff_department_deputy_percent' => $department_regulation['department_deputy_bonus_contract_percent'] ?? 0,
            'diff_department_lead_percent' => $department_regulation['department_bonus_contract_percent'] ?? 0,
        ];
        $row_regulation = new WrSupportAccountingDepartmentDetail();
        $row_regulation->fill($detail);
        $row_regulation->save();

        // lưu theo đề xuất hoặc phê duyệt
        $detail = [
            'wr_support_accounting_id' => $support_accounting->id,
            "contractable_id" => $support_accounting->contractable_id,
            "contractable_type" => $support_accounting->contractable_type,
            "wr_support_accounting_department_id" => $support_accounting_department_id,
            "type" => $is_accept ? 3 : 2,
            'commission_sale_percent' => $department_main['commission_sale_percent'] ?? 0,
            'month_percent' => $department_main['month_percent'] ?? 0,
            'after_commission_percent' => $department_main['after_commission_percent'] ?? 0,

            'diff_employee_percent' => $department_main['diff_employee_percent'] ?? 0,
            'diff_part_lead_percent' => $department_main['diff_part_lead_percent'] ?? 0,
            'diff_department_deputy_percent' => $department_regulation['diff_department_deputy_percent'] ?? 0,
            'diff_department_lead_percent' => $department_main['diff_department_lead_percent'] ?? 0,

            'month_employee_percent' => $department_main['month_employee_percent'] ?? 0,
            'month_part_lead_percent' => $department_main['month_part_lead_percent'] ?? 0,
            'month_department_deputy_percent' => $department_regulation['month_department_deputy_percent'] ?? 0,
            'month_department_lead_percent' => $department_main['month_department_lead_percent'] ?? 0
        ];

        $row_request = new WrSupportAccountingDepartmentDetail();
        $row_request->fill($detail);
        $row_request->save();
    }

    public static function reCalculate($contract, $user) {
        $company = $user->info->company;
        $supportAccountingService = new WarrantyRepairSupportAccountingService();
        $data = $supportAccountingService->getAccountingInfo($contract, $user);

        $data['status'] = ($contract->status == WrServiceContract::CO_HIEU_LUC) ? 2 : 1;

        $contract_performance_bonus_percent = $company->contract_performance_bonus_percent || 0;
        //Doanh số vượt trội - Doanh số vượt trội phần vận chuyển + Thưởng NVKD + Còn lại sau đàm phán theo ĐM
        $condition_value = $data['extra']['total'] - $data['extra']['delivery_cost'] + $data['market_cost'];
        if ($data['remaining_quota']) {
            $condition_value += $data['remaining_quota'];
        }

        $data['contingency_expense_percent'] = @$data['contingency_expense_percent'] ?? 0;
        $contingency_expense = $data['contingency_expense_percent'] / 100 * ($data['before_vat']['repair'] + $data['before_vat']['product']);
        $data['contingency_expense'] = $contingency_expense;

        $before_vat = $condition_value;
        // nếu thưởng trước thuế lớn hơn tối đa thì gán lại bằng tối đa
        $percent = $condition_value / ( $data['price']['repair']['total'] + $data['price']['product'] ) * 100;
        $a = $data['extra']['total'] - $data['extra']['delivery_cost'] + $data['market_cost'];
        if ($percent > $contract_performance_bonus_percent && $a != 0) {
            $before_vat = $contract_performance_bonus_percent * ($data['price']['repair']['total'] + $data['price']['product']) / 100;
        }

        $personal_income_tax = $data['tndn_percent_config'] / 100 * $before_vat;

        $data['contract_performance_bonus'] = [
            'personal_income_tax' => $personal_income_tax,
            'before_vat' => $before_vat,
            'after_vat' => $before_vat - $personal_income_tax,
        ];
        $data['contract_performance_bonus_before_vat'] = $before_vat;
        if ($contract->created_at->format('Y-m-d') <= '2023-07-01') {
            $condition_value = $data['remaining_quota'] - $data['contingency_expense'];
            if($data['remaining_quota'] >= 0 && $condition_value >= 0) {
                $commission_sale = $data['net_price']['repair']['total'] + $data['net_price']['product'];
            } else {
                $commission_sale = $data['net_price']['repair']['total'] + $data['net_price']['product'] + $data['remaining_quota'] - $data['contingency_expense'];
            }
        } else {
            $commission_sale = $data['base_commission_sale'] - $data['contingency_expense'] + ($data['remaining_quota'] < 0 ? $data['remaining_quota'] : 0);
        }


        $data['commission_sale'] = $commission_sale;

        $commission_sale_percent = $data['department_main']['regulation']['commission_sale_percent'];

        $data['department_main']['commission_sale_percent'] = $commission_sale_percent;
        $data['department_main']['commission_sale'] = $commission_sale_percent * $data['commission_sale'] / 100;
        $data['department_main']['month_percent'] = !isset($data['department_main']['month_percent']) ? $data['department_main']['regulation']['month_percent'] : $data['department_main']['month_percent'];
        $data['department_main']['after_commission_percent'] = !isset($data['department_main']['after_commission_percent']) ? $data['department_main']['regulation']['after_commission_percent'] : $data['department_main']['after_commission_percent'];
        $data['department_main']['commission_get_percent'] = $data['department_main']['month_percent'] +  $data['department_main']['after_commission_percent'];
        $data['department_main']['month_amount'] = $data['department_main']['month_percent'] * $data['department_main']['commission_sale'] / 100;
        $data['department_main']['after_settlement_amount'] = $data['department_main']['after_commission_percent'] *  $data['department_main']['commission_sale'] / 100;
        $data['department_main']['commission_get'] = $data['department_main']['month_amount'] + $data['department_main']['after_settlement_amount'];
        $data['department_main']['employee_percent'] = !isset($data['department_main']['month_employee_percent']) ? $data['department_main']['regulation']['employee_percent'] : $data['department_main']['month_employee_percent'];
        $data['department_main']['contract_discount_rate_after_vat'] = @$data['discount_rate_after_vat'] ? $data['discount_rate_after_vat'] : 0;
        $data['department_main']['part_percent'] = !isset($data['department_main']['month_part_lead_percent']) ? $data['department_main']['regulation']['part_percent'] : $data['department_main']['month_part_lead_percent'];
        $data['department_main']['department_percent'] = !isset($data['department_main']['month_department_lead_percent']) ? $data['department_main']['regulation']['department_percent'] : $data['department_main']['month_department_lead_percent'];


        $data['department_main']['diff_employee_percent'] = !isset($data['department_main']['diff_employee_percent']) ?
            ($data['department_main']['regulation']['diff_employee_percent'] || $data['department_main']['regulation']['employee_percent']) : $data['department_main']['diff_employee_percent'];

        $data['department_main']['diff_part_lead_percent'] = !isset($data['department_main']['diff_part_lead_percent']) ?
            ($data['department_main']['regulation']['diff_part_lead_percent'] || $data['department_main']['regulation']['part_percent']) : $data['department_main']['diff_part_lead_percent'];

        $data['department_main']['diff_department_lead_percent'] = !isset($data['department_main']['diff_department_lead_percent']) ?
            ($data['department_main']['regulation']['diff_department_lead_percent'] || $data['department_main']['regulation']['department_percent']) : $data['department_main']['diff_department_lead_percent'];

        $data['department_main']['diff_employee_amount'] = $data['department_main']['diff_employee_percent'] * $data['contract_performance_bonus']['after_vat'] / 100;


        $data['department_main']['diff_part_amount'] = $data['department_main']['diff_part_lead_percent'] * $data['contract_performance_bonus']['after_vat'] / 100;
        $data['department_main']['diff_department_amount'] = $data['department_main']['diff_department_lead_percent'] * $data['contract_performance_bonus']['after_vat'] / 100;


        $data['department_main']['diff'] = $data['department_main']['diff_employee_amount'] + $data['department_main']['diff_part_amount'] +  $data['department_main']['diff_department_amount'];


        $data['department_main']['month_part_lead_percent'] = !isset($data['department_main']['month_part_lead_percent']) ?
            ($data['department_main']['regulation']['diff_part_lead_percent'] || $data['department_main']['regulation']['part_percent']) : $data['department_main']['month_part_lead_percent'];

        $data['department_main']['month_employee_percent'] = !isset($data['department_main']['month_employee_percent']) ?
            ($data['department_main']['regulation']['diff_employee_percent'] || $data['department_main']['regulation']['employee_percent']) : $data['department_main']['month_employee_percent'];

        $data['department_main']['month_department_lead_percent'] = !isset($data['department_main']['month_employee_percent']) ?
            ($data['department_main']['regulation']['diff_department_lead_percent'] || $data['department_main']['regulation']['department_percent']) : $data['department_main']['month_department_lead_percent'];

        $data['department_main']['month_part_amount'] = $data['department_main']['month_part_lead_percent'] * $data['department_main']['month_amount'] / 100;
        $data['department_main']['month_department_amount'] = $data['department_main']['month_department_lead_percent'] * $data['department_main']['month_amount'] / 100;
        $data['department_main']['month_employee_amount'] = $data['department_main']['month_employee_percent'] * $data['department_main']['month_amount'] / 100;
        $data['department_main']['month_part_percent'] = $data['department_main']['month_part_lead_percent'];
        $data['department_main']['month_department_percent'] = $data['department_main']['month_department_lead_percent'];
        $data['department_main']['diff_part_percent'] = $data['department_main']['diff_part_lead_percent'];
        $data['department_main']['diff_department_percent'] = $data['department_main']['diff_department_lead_percent'];



        $employee_commission = $data['department_main']['commission_get'] + array_sum(array_column($data['departments_support'],'commission_get'));
        $data['contract_execution_costs'] = [
            'employee_commission' => $employee_commission,
            'delivery_cost' => $data['delivery_cost'],
            'loading_cost' => $data['loading_cost'],
            'install_cost' => $data['install_cost'],
            'transfer_cost' => $data['transfer_cost'],
            'money_transfer_cost' => $data['money_transfer_cost'],
            'stock_interest_cost' => $data['stock_interest_cost'],
            'receiving_guests' => $data['receiving_guests'],
            'other_cost' => $data['other_cost'],

        ];
        $data['total_contract_execution_costs'] = $employee_commission;


        if($data['remaining_quota'] > 0){
            $data['business_expense'] = $data['extra']['total'] - $data['extra']['delivery_cost'] + $data['market_cost']
                + $data['remaining_quota'] - $data['contract_performance_bonus_before_vat'];
        } else {
            $data['business_expense'] = $data['extra']['total'] - $data['extra']['delivery_cost'] + $data['market_cost']
                - $data['contract_performance_bonus_before_vat'];
        }


        $gross_profit = $data['before_vat']['product'] + $data['before_vat']['repair'] + $data['before_vat']['other_cost']
            - $data['cost_price'] - $data['total_contract_execution_costs'] - $data['contract_performance_bonus_before_vat'] -
            $data['business_expense'] - $contingency_expense;

        $data['contract_tndn'] = $gross_profit * $data['tndn_percent_config'] / 100;

        $data['gross_profit'] = $gross_profit;
        $data['gross_profit_final'] = $gross_profit - $data['contract_tndn'];
        $data['effective_performance_of_contract'] = $data['gross_profit_final'] / $data['net_price']['total'] * 100;



        $total_contract_received = $data['before_vat']['product'] + $data['before_vat']['repair']
            + $data['before_vat']['other_cost'] - $data['extra']['total'] - $data['market_cost'] - $data['contingency_expense'];

        $total_contract_received_ = $data['before_vat']['product'] + $data['before_vat']['repair'] +
            + $data['before_vat']['other_cost'] - $data['contract_performance_bonus_before_vat'] - $data['business_expense'] - $data['contingency_expense'];

        $data['total_contract_received'] = $data['remaining_quota'] <= 0 ? $total_contract_received : $total_contract_received_;

        $serialize = ['price', 'extra', 'after_extra', 'discount', 'after_discount', 'discount_on_contract', 'before_vat', 'discount_by_price', 'after_discount_price', 'quota_discount', 'net_price'];

        foreach ($serialize as $str) {
            foreach ($data[$str] as $key => $value) {
                if (!is_array($value)) {
                    $_key = $str . '_' . $key;
                    $data[$_key] = $value;
                } else {
                    foreach ($value as $key_2 => $item) {
                        $_key = $str . '_' . $key . '_' . $key_2;
                        $data[$_key] = $item;
                    }
                }

            }
            unset($data[$str]);
        }


        $data['contract_execution_costs'] = json_encode($data['contract_execution_costs']);
        $data['personal_income_tax'] = $data['contract_performance_bonus']['personal_income_tax'];
        $data['contract_performance_bonus_after_vat'] = $data['contract_performance_bonus']['after_vat'];



        unset($data['contract_performance_bonus']);

        $unset_variables = ['id', 'code'];

        foreach ($unset_variables as $variable) {
            unset($data[$variable]);
        }

        $support_accounting = WrSupportAccounting::query()->where([
            'contractable_id' => $contract->id,
            'contractable_type' => get_class($contract),
        ])->first();

        if (!$support_accounting) {
            $support_accounting = new WrSupportAccounting();
        } else {
            // xóa dữ liệu ở bảng departments và employee
            $support_accounting->department_details()->delete();
            $support_accounting->departments()->delete();
            $support_accounting->employees()->delete();
        }

        $support_accounting->fill($data);
        $support_accounting->save();

        $supportAccountingService->saveDepartment(
            $support_accounting,
            $data['department_main'],
            $support_accounting->commission_sale,
            max($support_accounting->contract_performance_bonus_after_vat, 0),
            !in_array($contract->status, [1,2,0]), true
        );



    }
}
