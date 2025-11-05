<?php

use App\Model\Customers\WrServiceContract;
use Illuminate\Database\Seeder;

class CalculateSumaryWrServiceContract extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $wr_service_contracts = WrServiceContract::query()->whereIn('type', [WrServiceContract::HOP_DONG, WrServiceContract::PL_BO_SUNG])->get();
        foreach ($wr_service_contracts as $wr_service_contract) {
            $wr_service_contract->summary_cost = $this->summary_cost($wr_service_contract);
            $wr_service_contract->warranty = $this->warranty($wr_service_contract);
            $wr_service_contract->repair_maintain = $this->repair_maintain($wr_service_contract);
            $wr_service_contract->sum_merchandise = $this->sum_merchandise($wr_service_contract);
            $wr_service_contract->total = $this->total($wr_service_contract);
            $wr_service_contract->save();
        }

    }

    public function summary_cost ($wr_service_contract) {
        $oc_value = 0;
        $oc_warranty_price = 0;
        $oc_warranty_discount = 0;
        $oc_repair_price = 0;
        $oc_repair_price_after_extra = 0;
        $oc_repair_discount = 0;
        foreach ($wr_service_contract->other_costs as $oc) {
            $oc_value += $oc->price;
            $oc_warranty_price += $oc->warranty_price;
            $oc_warranty_discount += $oc->free_price;
            $oc_repair_price += $oc->repair_price;
            $oc_repair_price_after_extra += $oc->repair_price + $oc->repair_price_extra;
            $oc_repair_discount += $oc->discount_value_repair;
        }

        $dc_value = 0;
        $dc_warranty_price = 0;
        $dc_warranty_discount = 0;
        $dc_repair_price = 0;
        $dc_repair_price_after_extra = 0;
        $dc_repair_discount = 0;
        foreach ($wr_service_contract->delivery_costs as $dc) {
            $dc_value += $dc->price;
            $dc_warranty_price += $dc->warranty_price;
            $dc_warranty_discount += $dc->free_price;
            $dc_repair_price += $dc->repair_price;
            $dc_repair_price_after_extra += $dc->repair_price + $dc->repair_price_extra;
            $dc_repair_discount += $dc->discount_value_repair;
        }

        return [
            'other_cost'=> [
                'value'=> $oc_value,
                'warranty_price'=> $oc_warranty_price,
                'warranty_discount'=> $oc_warranty_discount,
                'warranty_payed'=> $oc_warranty_price - $oc_warranty_discount,
                'repair_price'=> $oc_repair_price,
                'repair_price_after_extra'=> $oc_repair_price_after_extra,
                'repair_discount'=> $oc_repair_discount,
                'repair_after_discount'=> $oc_repair_price_after_extra - $oc_repair_discount,
                'payed'=> $oc_value + ($oc_repair_price_after_extra - $oc_repair_price) - $oc_warranty_discount - $oc_repair_discount
            ],
            'delivery_cost'=> [
                'value'=> $dc_value,
                'warranty_price'=> $dc_warranty_price,
                'warranty_discount'=> $dc_warranty_discount,
                'warranty_payed'=> $dc_warranty_price - $dc_warranty_discount,
                'repair_price'=> $dc_repair_price,
                'repair_price_after_extra'=> $dc_repair_price_after_extra,
                'repair_discount'=> $dc_repair_discount,
                'repair_after_discount'=> $dc_repair_price_after_extra - $dc_repair_discount,
                'payed'=> $dc_value + ($dc_repair_price_after_extra - $dc_repair_price) - $dc_warranty_discount - $dc_repair_discount
            ]
        ];
    }

    public function repair_maintain ($wr_service_contract) {
        $repair_work_amount = 0;
        $repair_work_amount_after_extra = 0;
        $repair_work_discount = 0;
        $repair_service_amount = 0;
        $repair_service_amount_after_extra = 0;
        $repair_service_discount = 0;
        $repair_item_amount = 0;
        $repair_item_amount_after_extra = 0;
        $repair_item_discount = 0;
        foreach ($wr_service_contract->product_repairs as $product_repair) {
            $repair_work_amount += $product_repair->total_sell_engineering_work ?? 0;
            $repair_work_amount_after_extra += $product_repair->amount_after_extra ?? 0;
            $repair_work_discount += $product_repair->amount_discount ?? 0;
            foreach ($product_repair->choose_services as $service) {
                $repair_service_amount += $service->total_sell_price ?? 0;
                $repair_service_amount_after_extra += $service->amount_after_extra ?? 0;
                $repair_service_discount += $service->amount_discount ?? 0;
            }

            foreach ($product_repair->choose_product_items as $item) {
                $repair_item_amount += $item->total_sell_price;
                $repair_item_amount_after_extra += $item->amount_after_extra;
                $repair_item_discount += $item->amount_discount;
            }
        }
        $maintain_work_amount = 0;
        $maintain_work_amount_after_extra = 0;
        $maintain_work_discount = 0;
        $maintain_item_amount = 0;
        $maintain_item_amount_after_extra = 0;
        $maintain_item_discount = 0;
        foreach ($wr_service_contract->extend_products as $extend) {
            foreach ($extend->services as $service) {
                $maintain_work_amount += $service->total_sell_price;
                $maintain_work_amount_after_extra += $service->amount_after_extra;
                $maintain_work_discount += $service->amount_discount;
                foreach ($service->products as $product) {
                    $maintain_item_amount += $product->price * $product->qty;
                    $maintain_item_amount_after_extra += $product->amount_after_extra;
                    $maintain_item_discount += $product->amount_discount;
                }
            }
        }

        $repair = [
            'amount' => $repair_work_amount + $repair_service_amount + $repair_item_amount,
            'amount_after_extra'=> $repair_work_amount_after_extra + $repair_service_amount_after_extra + $repair_item_amount_after_extra,
            'discount'=> $repair_work_discount + $repair_service_discount + $repair_item_discount,
            'sale_discount'=> $wr_service_contract->work_repair_discount + $wr_service_contract->service_repair_discount + $wr_service_contract->item_repair_discount,
            'amount_after_discount'=> $repair_work_amount_after_extra + $repair_service_amount_after_extra + $repair_item_amount_after_extra
            - ($repair_work_discount + $repair_service_discount + $repair_item_discount)
            - ($wr_service_contract->work_repair_discount + $wr_service_contract->service_repair_discount + $wr_service_contract->item_repair_discount),
            'work' => [
                'amount'=> $repair_work_amount,
                'amount_after_extra'=> $repair_work_amount_after_extra,
                'discount'=> $repair_work_discount,
                'amount_after_discount'=> $repair_work_amount_after_extra - $repair_work_discount - $wr_service_contract->work_repair_discount,
            ],
            'service'=> [
                'amount'=> $repair_service_amount,
                'amount_after_extra'=> $repair_service_amount_after_extra,
                'discount'=> $repair_service_discount,
                'amount_after_discount'=> $repair_service_amount_after_extra - $repair_service_discount - $wr_service_contract->service_repair_discount,
            ],
            'item'=> [
                'amount'=> $repair_item_amount,
                'amount_after_extra'=> $repair_item_amount_after_extra,
                'discount'=> $repair_item_discount,
                'amount_after_discount'=> $repair_item_amount_after_extra - $repair_item_discount - $wr_service_contract->item_repair_discount
            ]
        ];

        $maintain = [
            'amount'=> $maintain_work_amount + $maintain_item_amount,
            'amount_after_extra'=> $maintain_work_amount_after_extra + $maintain_item_amount_after_extra,
            'discount'=> $maintain_work_discount + $maintain_item_discount,
            'sale_discount'=> ($wr_service_contract->work_maintain_discount) + ($wr_service_contract->item_maintain_discount),
            'amount_after_discount'=> ($maintain_work_amount_after_extra + $maintain_item_amount_after_extra)
            - ($maintain_work_discount + $maintain_item_discount)
            - (($wr_service_contract->work_maintain_discount) + ($wr_service_contract->item_maintain_discount)),
            'work'=> [
                'amount'=> $maintain_work_amount,
                'amount_after_extra'=> $maintain_work_amount_after_extra,
                'discount'=> $maintain_work_discount,
                'amount_after_discount'=> $maintain_work_amount_after_extra - $maintain_work_discount - ($wr_service_contract->work_maintain_discount),
            ],
            'item'=> [
                'amount'=> $maintain_item_amount,
                'amount_after_extra'=> $maintain_item_amount_after_extra,
                'discount'=> $maintain_item_discount,
                'amount_after_discount'=> $maintain_item_amount_after_extra - $maintain_item_discount - ($wr_service_contract->item_maintain_discount),
            ]
        ];
        $other_cost = [
            'amount'=> $wr_service_contract->summary_cost['other_cost']['repair_price'],
            'amount_after_extra'=> $wr_service_contract->summary_cost['other_cost']['repair_price_after_extra'],
            'discount'=> $wr_service_contract->summary_cost['other_cost']['warranty_discount'] + $wr_service_contract->summary_cost['other_cost']['repair_discount'],
            'amount_after_discount'=> $wr_service_contract->summary_cost['other_cost']['repair_after_discount'],
        ];
        $delivery_cost = [
            'amount'=> $wr_service_contract->summary_cost['delivery_cost']['repair_price'],
            'amount_after_extra'=> $wr_service_contract->summary_cost['delivery_cost']['repair_price_after_extra'],
            'discount'=> $wr_service_contract->summary_cost['delivery_cost']['warranty_discount'] + $wr_service_contract->summary_cost['delivery_cost']['repair_discount'],
            'amount_after_discount'=> $wr_service_contract->summary_cost['delivery_cost']['repair_after_discount'],
        ];
        return [
            'total'=> [
                'amount'=> $repair['amount'] + $maintain['amount'] + $other_cost['amount'] + $delivery_cost['amount'],
                'amount_after_extra'=> $repair['amount_after_extra'] + $maintain['amount_after_extra'] + $other_cost['amount_after_extra'] + $delivery_cost['amount_after_extra'],
                'discount'=> $repair['discount'] + $maintain['discount'],
                'sale_discount'=> $repair['sale_discount'] + $maintain['sale_discount'] + $other_cost['discount'] + $delivery_cost['discount'],
                'amount_after_discount'=> $repair['amount_after_discount'] + $maintain['amount_after_discount'] + $other_cost['amount_after_discount'] + $delivery_cost['amount_after_discount'],
            ],
            'repair'=> $repair,
            'maintain'=> $maintain,
            'other_cost'=> $other_cost,
            'delivery_cost'=> $delivery_cost
        ];
    }

    public function warranty ($wr_service_contract) {
        $work_amount = 0;
        $work_discount = 0;
        $service_amount = 0;
        $service_discount = 0;
        $item_amount = 0;
        $item_discount = 0;
        foreach ($wr_service_contract->product_warrantys as $product_warranty) {
            $work_amount += $product_warranty->total_sell_engineering_work;
            $work_discount += $product_warranty->discount_cost;
            foreach ($product_warranty->services as $service) {
                $service_amount += $service->total_sell_price;
                $service_discount += $service->discount_cost;
            }
            foreach ($product_warranty->items as $item) {
                $item_amount += $item->total_sell_price;
                $item_discount += $item->discount_cost;
            }
        }

        return [
            'total'=> [
                'amount'=> $work_amount + $service_amount + $item_amount
                + $wr_service_contract->summary_cost['other_cost']['warranty_price'] + $wr_service_contract->summary_cost['delivery_cost']['warranty_price'],
                'discount'=> $work_discount + $service_discount + $item_discount
                + $wr_service_contract->summary_cost['other_cost']['warranty_discount'] + $wr_service_contract->summary_cost['delivery_cost']['warranty_discount'],
                'amount_after_discount'=> ($work_amount + $service_amount + $item_amount)
                - ($work_discount + $service_discount + $item_discount)
                + $wr_service_contract->summary_cost['other_cost']['warranty_payed'] + $wr_service_contract->summary_cost['delivery_cost']['warranty_payed']
            ],
            'total_cost'=> [
                'amount'=> $work_amount + $service_amount + $item_amount,
                'discount'=> $work_discount + $service_discount + $item_discount,
                'amount_after_discount'=> ($work_amount + $service_amount + $item_amount) - ($work_discount + $service_discount + $item_discount),
            ],
            'work'=> [
                'amount'=> $work_amount,
                'discount'=> $work_discount,
                'amount_after_discount'=> $work_amount - $work_discount
            ],
            'service'=> [
                'amount'=> $service_amount,
                'discount'=> $service_discount,
                'amount_after_discount'=> $service_amount - $service_discount
            ],
            'item'=> [
                'amount'=> $item_amount,
                'discount'=> $item_discount,
                'amount_after_discount'=> $item_amount - $item_discount
            ],
            'other_cost'=> [
                'amount'=> $wr_service_contract->summary_cost['other_cost']['warranty_price'],
                'discount'=> $wr_service_contract->summary_cost['other_cost']['warranty_discount'],
                'amount_after_discount'=> $wr_service_contract->summary_cost['other_cost']['warranty_payed']
            ],
            'delivery_cost'=> [
                'amount'=> $wr_service_contract->summary_cost['delivery_cost']['warranty_price'],
                'discount'=> $wr_service_contract->summary_cost['delivery_cost']['warranty_discount'],
                'amount_after_discount'=> $wr_service_contract->summary_cost['delivery_cost']['warranty_payed']
            ]
        ];
    }

    public function sum_merchandise ($wr_service_contract) {
        $amount = 0;
        $amount_after_extra = 0;
        foreach ($wr_service_contract->merchandises as $merchandise) {
            $amount += $merchandise->amount;
            $amount_after_extra += $merchandise->amount_after_extra;
        }
        return [
            'amount'=> $amount,
            'amount_after_extra'=> $amount_after_extra,
            'discount'=> $wr_service_contract->merchandise_discount,
            'amount_after_discount'=> $amount_after_extra - ($wr_service_contract->merchandise_discount)
        ];
    }

    public function total ($wr_service_contract) {
        $amount = $wr_service_contract->warranty['total']['amount'] + $wr_service_contract->repair_maintain['total']['amount'] + $wr_service_contract->sum_merchandise['amount'];
        $amount_after_extra = $wr_service_contract->warranty['total']['amount'] + $wr_service_contract->repair_maintain['total']['amount_after_extra'] + $wr_service_contract->sum_merchandise['amount_after_extra'];
        $discount = $wr_service_contract->warranty['total']['discount'] + $wr_service_contract->repair_maintain['total']['discount'];
        $sale_discount = $wr_service_contract->repair_maintain['total']['sale_discount'] + $wr_service_contract->sum_merchandise['discount'];

        $before_vat = $wr_service_contract->warranty['total']['amount_after_discount'] + $wr_service_contract->repair_maintain['total']['amount_after_discount'] +
            $wr_service_contract->sum_merchandise['amount_after_discount'];

        $vat_cost = $wr_service_contract->vat_percent * $before_vat / 100;
        $after_vat = $before_vat + $vat_cost;

        return [
            'amount'=> $amount,
            'amount_after_extra'=> $amount_after_extra,
            'discount'=> $discount,
            'sale_discount'=> $sale_discount,
            'before_vat'=> $before_vat,
            'vat_cost'=> $vat_cost,
            'after_vat'=> $after_vat
        ];
    }
}
