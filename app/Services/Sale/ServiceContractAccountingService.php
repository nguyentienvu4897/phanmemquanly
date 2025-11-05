<?php

namespace App\Services\Sale;


class ServiceContractAccountingService
{
    /**
     * @param $contract
     * @return array
     */
    public static function getPrice($contract)
    {
        $products = $contract->products;
        $total_product_price = $products->sum(function ($p) {
            return $p->qty * $p->price;
        });
        $total_service_pack = $contract->items->sum(function ($i) {
            return $i->qty * $i->price;
        });
        $total_repair_service = 0;
        $total_other_cost = 0;
        foreach ($contract->costs as $cost) {
            if ($cost->cost->revenue_calculation) {
                $total_repair_service += $cost->price;
            } else {
                $total_other_cost += $cost->price;
            }
        }

        return [
            'total' => $total_product_price + $total_service_pack + $total_repair_service + $total_other_cost + $contract->delivery_cost,
            'product' => $total_product_price,
            'service_pack' => $total_service_pack,
            'repair_service' => $total_repair_service,
            'other_cost' => $total_other_cost,
            'delivery_cost' => floatval($contract->delivery_cost),
        ];
    }

    /**
     * @param $contract
     * @return array
     */
    public static function getDiscount($contract)
    {
        $total_product_discount = $contract->products->sum(function ($p) {
            return $p->qty * $p->value_discount;
        });
        $total_service_pack_discount = $contract->items->sum(function ($i) {
            return $i->qty * $i->value_discount;
        });
        $total_repair_service_discount = 0;
        $total_other_cost_discount = 0;
        foreach ($contract->costs as $cost) {
            if ($cost->cost->revenue_calculation) {
                $total_repair_service_discount += $cost->value_discount;
            } else {
                $total_other_cost_discount += $cost->value_discount;
            }
        }

        return [
            'total' => $total_product_discount + $total_service_pack_discount + $total_repair_service_discount + $total_other_cost_discount + $contract->delivery_cost_discount,
            'product' => $total_product_discount,
            'service_pack' => $total_service_pack_discount,
            'repair_service' => $total_repair_service_discount,
            'other_cost' => $total_other_cost_discount,
            'delivery_cost' => floatval($contract->delivery_cost_discount),
        ];
    }

    public static function getExtra($contract)
    {
        $total_product_extra = $contract->products->sum(function ($p) {
            return $p->qty * $p->value_extra;
        });
        $total_service_pack_extra = 0;
        $total_repair_service_extra = 0;
        $total_other_cost_extra = 0;
        foreach ($contract->costs as $cost) {
            if ($cost->cost->revenue_calculation) {
                $total_repair_service_extra += $cost->value_extra;
            } else {
                $total_other_cost_extra += $cost->value_extra;
            }
        }

        return [
            'total' => $total_product_extra + $total_service_pack_extra + $total_repair_service_extra + $total_other_cost_extra,
            'product' => $total_product_extra,
            'service_pack' => $total_service_pack_extra,
            'repair_service' => $total_repair_service_extra,
            'other_cost' => $total_other_cost_extra,
            'delivery_cost' => 0,
        ];
    }

    public static function getDiscountRate($contract)
    {
        $total_product_discount_rate = $contract->products->sum(function ($p) {
            return $p->qty * $p->price * $p->sale_max_percent / 100;
        });
        $total_service_pack_discount_rate = $contract->items->sum(function ($i) {
            return $i->qty * $i->price * $i->sale_max_percent / 100;
        });

        $total_repair_service_discount_rate = 0;
        $total_other_cost_discount_rate = 0;
        foreach ($contract->costs as $cost) {
            if ($cost->cost->revenue_calculation) {
                $total_repair_service_discount_rate += $cost->price * $cost->sale_max_percent / 100;
            } else {
                $total_other_cost_discount_rate += $cost->price * $cost->sale_max_percent / 100;
            }
        }
        $total_delivery_cost_discount_rate = $contract->delivery_cost - $contract->delivery_cost_discount;
        return [
            'total' => $total_product_discount_rate + $total_service_pack_discount_rate + $total_repair_service_discount_rate + $total_other_cost_discount_rate + $total_delivery_cost_discount_rate,
            'product' => $total_product_discount_rate,
            'service_pack' => $total_service_pack_discount_rate,
            'repair_service' => $total_repair_service_discount_rate,
            'other_cost' => $total_other_cost_discount_rate,
            'delivery_cost' => $total_delivery_cost_discount_rate,
        ];
    }

    public static function getNetPrice($contract)
    {
        $total_product_price_net = $contract->products->sum(function ($p) {
            return $p->qty * $p->price * (100 - $p->sale_max_percent) / 100;
        });
        $total_service_pack_price_net = $contract->items->sum(function ($i) {
            return $i->qty * $i->price * (100 - $i->sale_max_percent) / 100;
        });

        $total_repair_service_price_net = 0;
        $total_other_cost_price_net = 0;
        foreach ($contract->costs as $cost) {
            if ($cost->cost->revenue_calculation) {
                $total_repair_service_price_net += $cost->price * (100 - $cost->sale_max_percent) / 100;
            } else {
                $total_other_cost_price_net += $cost->price * (100 - $cost->sale_max_percent) / 100;
            }
        }
        $total_delivery_cost_price_net = 0;
        return [
            'total' => $total_product_price_net + $total_service_pack_price_net + $total_repair_service_price_net + $total_other_cost_price_net + $total_delivery_cost_price_net,
            'product' => $total_product_price_net,
            'service_pack' => $total_service_pack_price_net,
            'repair_service' => $total_repair_service_price_net,
            'other_cost' => $total_other_cost_price_net,
            'delivery_cost' => $total_delivery_cost_price_net,
        ];
    }

    public static function getCapitalCost($contract)
    {
        $total_product_capital_cost= $contract->products->sum(function ($p) {
            return $p->lastest_export_price * $p->qty;
        });

        $total_service_pack_capital_cost= $contract->items->sum(function ($i) {
            return $i->qty * $i->cost_price;
        });

        $total_costs_capital_cost= $contract->costs->sum(function ($c) {
            return $c->price * $c->coefficient_cost_price / 100;
        });

        return $total_product_capital_cost + $total_service_pack_capital_cost + $total_costs_capital_cost;
    }
}
