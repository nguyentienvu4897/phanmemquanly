<?php
namespace App\Services\Sale;

use App\Model\Accounting\CompanyCost;
use App\Model\Accounting\Cost;
use App\Model\Product\ProductUnit;
use App\Model\Sale\Service;
use App\Product;

class AddColumnWarrantyRepairService
{
    public function addColumn($contract) {
        $this->getInformationProduct($contract);
        $this->getInformationServiceRepair($contract);
        $this->getInformationOtherCost($contract);
        $this->getInformationDeliveryCost($contract);
        $this->getInformationServicePackage($contract);
        $this->getServicePackages($contract);
        $this->getInformationRepair($contract);

        $this->getInformationTotalCost($contract);

    }

    // lấy tất cả vật tư mục sửa chữa bảo dưỡng $product_repair_items
    private function getProductRepairItems($contract) {
        $product_repairs = $contract->product_repairs;
        $product_repair_items = collect([]);
        foreach ($product_repairs as $product_repair) {
            foreach ($product_repair->choose_product_items as $item) {
                $product_repair_items->push($item);
            }
        }

        return $product_repair_items;
    }

    // lấy tất cả vật tư mục "danh mục thiết bị cần bảo dưỡng (1 vật tư có nhiều dịch vụ, 1 dịch vụ có nhiều items)"
    private function getProductExtendsItems($contract) {
        $extend_products = $contract->extend_products;
        $product_extend_items = collect([]);
        foreach ($extend_products as $extend_product) {
            foreach ($extend_product->services as $service) {
                foreach ($service->products as $item) {
                    $product_extend_items->push($item);
                }
            }
        }

        return $product_extend_items;
    }

    // lấy tất cả vật tư mục hàng hóa bổ sung
    private function getProductMerchandisesItems($contract) {
        $merchandises = $contract->merchandises;
        $product_merchandises = collect([]);
        foreach ($merchandises as $item) {
          $product_merchandises->push($item);
        }

        return $product_merchandises;
    }

    /** lấy các thông tin về hàng hóa: tổng thành tiền hàng hóa, tổng điều chỉnh giá, tổng giảm giá, ... */
    private function getInformationProduct($contract) {
        /** list vật tư mục hàng hóa bổ sung */
        $product_merchandises = $this->getProductMerchandisesItems($contract);

        $total_quota_discount_product_merchandises = 0;

        foreach ($product_merchandises as $product_merchandise) {
            $productUnit = ProductUnit::query()->where(['product_id'=>$product_merchandise->product_id, 'unit_id'=>$product_merchandise->unit_id])->first();
            $total_quota_discount_product_merchandises += $productUnit->liquidation_sale_max_percent * (($product_merchandise->qty * $product_merchandise->price));
        }

        /** tổng thành tiền */
        // tổng thành tiền vật tư mục hàng hóa bổ sung
        $total_cost_product_merchandises = $product_merchandises->sum(function ($p){
            return $p->qty * $p->price;
        });

        /** tổng Doanh số vượt trội */
        // tổng Doanh số vượt trội vật tư mục bảo hành (bảo hành ko có Doanh số vượt trội)
        $total_price_extra_product_merchandises = $product_merchandises->sum(function ($p) {
            return $p->price_extra;
        });


        /** tổng giảm giá */
        // tổng giảm giá vật tư mục hàng hóa bổ sung = 0
        $total_price_discount_product_merchandises = 0;

        // tổng giá hàng hóa
        $contract->total_product_cost = $total_cost_product_merchandises;

        // tổng Doanh số vượt trội hàng hóa
        $contract->total_product_extra = $total_price_extra_product_merchandises;

        //
        // tổng giảm giá hàng hóa
        $contract->total_product_discount = $total_price_discount_product_merchandises;
        $contract->total_product_discount_2 = $total_price_discount_product_merchandises;


        $contract->total_quota_discount_product_merchandises = $total_quota_discount_product_merchandises;

        // tổng giá trước thuế
        $contract->total_product_before_vat = $contract->total_product_cost + $contract->total_product_extra - $contract->total_product_discount;
    }



    // lấy tất cả dịch vụ đi kèm mục sửa chữa
    private function getRepairServiceRepair($contract) {
        $services_repair = $contract->product_repairs;
        $service_repair_items = collect([]);
        foreach ($services_repair as $service_repair) {
            foreach ($service_repair->choose_services as $item) {
                $service_repair_items->push($item);
            }
        }
        return $service_repair_items;
    }

    // lấy tất cả gói dich vu
    private function getServicePackages($contract) {
        $service_packages = $contract->extend_products;
        $service_packages_items = collect([]);
        foreach ($service_packages as $extend_product) {
            foreach ($extend_product->services as $service) {
                $service_packages_items->push($service);
            }
        }
        return $service_packages_items;
    }

    /** lấy các thông tin về dịch vụ đi kèm: tổng thành tiền dịch vụ, tổng điều chỉnh giá, tổng giảm giá, ... */
    private function getInformationServiceRepair($contract) {
        /** list dịch vụ mục sửa chữa */
        $service_repair_items = $this->getRepairServiceRepair($contract);

        /** tổng thành tiền */
        // tổng thành tiền vật tư mục sửa chữa
        $total_cost_service_repair_items = $service_repair_items->sum('total_sell_price');


        /** tổng gửi giá */

        // tổng Doanh số vượt trội vật tư mục sửa chữa
        $total_price_extra_service_repair_items = $service_repair_items->sum(function ($s) {
            return $s->price_extra;
        });

        /** tổng giảm giá */



        // tổng giảm giá vật tư mục sửa chữa
        $total_price_discount_service_repair_items = $service_repair_items->sum(function ($s) {
            return $s->total_sell_price * $s->sale_percent / 100 ;
        });

        // tổng thành tiền dịch vu đi kèm
        $contract->total_revenue_cost = $total_cost_service_repair_items;


        // tổng gửi giá dịch vu đi kèm
        $contract->total_revenue_extra = $total_price_extra_service_repair_items;

        // tổng giảm giá dich vu đi kèm
        $contract->total_revenue_discount = $total_price_discount_service_repair_items;

        // tổng giá trước thuế
        $contract->total_revenue_before_vat =  $contract->total_revenue_cost + $contract->total_revenue_extra - $contract->total_revenue_discount ;

    }

    /** lấy các thông tin về chi phí khác */
    private function getInformationOtherCost($contract) {
        // lấy các chi phí khác trừ chi phí vận chuyển (có cost_id = 5)
        $otherCosts = $contract->costs->filter(function ($c) {
           return $c->cost_id != 5 ;
        });

        // tổng thành tiền chi phí khac
        $contract->total_other_cost = $otherCosts->sum('repair_price');

        // không có Doanh số vượt trội, giảm giá của chi phí khác
        $contract->total_other_extra = $otherCosts->sum('repair_price_extra');
        $contract->total_other_discount = $otherCosts->sum('discount_value_repair');
        $contract->total_other_discount_2 = 0;

        // tổng giá trước thuế
        $contract->total_other_before_vat = $otherCosts->sum('repair_price_before_vat');
    }

    /** lấy các thông tin về chi phí vận chuyển */
    private function getInformationDeliveryCost($contract) {
        // lấy các chi phí khác trừ chi phí vận chuyển (có cost_id = 5)
        $deliveryCost = $contract->costs->filter(function ($c) {
            return $c->cost_id == 5 ;
        })->first();

        // tổng thành tiền chi phí khac
        $contract->delivery_cost = $deliveryCost->repair_price;
        // không có Doanh số vượt trội, giảm giá của chi phí vchuyen
        $contract->delivery_extra = $deliveryCost->repair_price_extra;
        $contract->delivery_discount = $deliveryCost->discount_value_repair;
        $contract->delivery_discount_2 = 0;

        // tổng giá trước thuế
        $contract->delivery_before_vat = $deliveryCost->repair_price_before_vat;
    }


    /** lấy tổng thành tiền, tổng gửi gia, tổng giảm giá của hợp đồng */
    private function getInformationTotalCost($contract) {
        $contract->total_cost = $contract->total_product_cost
            + $contract->total_cost_warranty + $contract->total_cost_repair + $contract->total_other_cost + $contract->delivery_cost;
        $contract->total_extra = $contract->total_product_extra +
             + $contract->total_price_extra_warranty + $contract->total_price_extra_repair + $contract->total_other_extra +
            $contract->delivery_extra;
        $contract->total_discount = $contract->total_price_discount_warranty +
            $contract->total_price_discount_repair + $contract->total_product_discount +
            $contract->total_other_discount + $contract->delivery_discount;
//        giá chiết khấu sau giá công bố
        $contract->total_after_discount_2_repair = ($contract->total_cost_engineering_work_repair - $contract->total_price_discount_2_engineering_work_repair) +
            + ($contract->total_cost_service_repair - $contract->total_price_discount_2_service_repair) +
            ($contract->total_cost_product_repair - $contract->total_price_discount_2_product_repair);

        $contract->total_before_vat = $contract->total_product_before_vat +
            $contract->total_service_package_before_vat + $contract->total_revenue_before_vat +
            $contract->total_other_before_vat + $contract->delivery_before_vat;

            $contract->total_discount_2 = $contract->total_price_discount_2_repair + $contract->total_product_discount_2 + $contract->total_other_discount_2
            + $contract->delivery_discount_2;
    }


    /** lấy các thông tin mục sửa chữa: công, dịch vụ thuê ngoài, vật tư, ... */
    private function getInformationRepair($contract) {
        /** list công + dịch vu ngoài + vật tư mục sửa chữa */
        $product_repair_items = $contract->product_repairs;
        // tổng thành tiền dịch vụ gói dịch vụ, tổng Doanh số vượt trội dịch vụ gói dich vu, tổng giảm giá dịch vụ gói dich vu
        list($total_cost_service_packages_items, $total_price_extra_service_packages_items,
            $total_price_discount_service_packages_items, $total_price_discount_2_service_packages_items, $total_quota_discount_service) =
            $this->getInformationServicePackage($contract);
        // tổng thành tiền vật tư gói dịch vụ, tổng Doanh số vượt trội vật tư gói dich vu, tổng giảm vật tư giá gói dich vu
        list($total_cost_product_extend_items, $total_price_extra_product_extend_items,
            $total_price_discount_product_extend_items, $total_price_discount_2_product_extend_items, $total_quota_discount_product) =
            $this->getInformationItemServicePackage($contract);

        /** tổng thành tiền */
        // tổng thành tiền công mục sửa chữa
        $total_cost_engineering_work_repair = $product_repair_items->sum(function ($re) {
            return $re->sell_engineering_work * $re->engineering_work_qty;
        });

        /** tổng Doanh số vượt trội */
        // tổng Doanh số vượt trội công mục sửa chữa (sửa chữa ko có Doanh số vượt trội)
        $total_price_extra_engineering_work_repair = 0;

        /** tổng giảm giá */
        // tổng giảm giá công mục sửa chữa () sau Doanh số vượt trội
        $total_price_discount_engineering_work_repair = $product_repair_items->sum(function ($re) {
            return $re->amount_after_extra * $re->sale_percent / 100;
        });

        // tổng giảm giá công mục sửa chữa theo giá công bố
        $total_price_discount_2_engineering_work_repair = $product_repair_items->sum(function ($re) {
            return $re->sell_engineering_work * $re->engineering_work_qty * $re->sale_percent / 100;
        });

        // tổng thành tiền công mục sửa chữa
        // tổng thành tiền công mục sửa chữa mục sửa chữa = công mục sửa chữa  + tổng giá dịch vụ phần gói dịch vụ
        $contract->total_cost_engineering_work_repair = $total_cost_engineering_work_repair
            + $total_cost_service_packages_items;
        // tổng Doanh số vượt trội công mục sửa chữa
        $contract->total_price_extra_engineering_work_repair = $total_price_extra_engineering_work_repair
            + $total_price_extra_service_packages_items;
        // tổng giảm giá công mục sửa chữa
        $contract->total_price_discount_engineering_work_repair = $total_price_discount_engineering_work_repair
            + $total_price_discount_service_packages_items;

        // tổng giảm giá công mục sửa chữa theo giá công bố
        $contract->total_price_discount_2_engineering_work_repair = $total_price_discount_2_engineering_work_repair
        + $total_price_discount_2_service_packages_items;

        /** list vật tư mục sửa chữa */
        $product_repairs = $this->getProductRepairItems($contract);

        // tổng thành tiền vật tư mục sửa chữa
        $total_cost_product_repair_items = $product_repairs->sum('total_sell_price');

        // tổng Doanh số vượt trội vật tư mục sửa chữa
        $total_price_extra_product_repair_items = $product_repairs->sum(function ($p) {
            return $p->price_extra;
        });


        // tổng giảm giá vật tư mục sửa chữa
        $total_price_discount_product_repair_items = $product_repairs->sum(function ($p) {
            return ($p->total_sell_price + $p->price_extra) * $p->sale_percent / 100 ;
        });

        // tổng giảm giá vật tư mục sửa chữa theo giá công bố
        $total_price_discount_2_product_repair_items = $product_repairs->sum(function ($p) {
            return $p->total_sell_price * $p->sale_percent / 100 ;
        });

        // tổng thành tiền vật tư mục sửa chữa + thêm giá vật tư mục gói dịch vụ
        $contract->total_cost_product_repair = $total_cost_product_repair_items + $total_cost_product_extend_items;
        // tổng Doanh số vượt trội vật tư mục sửa chữa
        $contract->total_price_extra_product_repair = $total_price_extra_product_repair_items +
            $total_price_extra_product_extend_items;

        // tổng giảm giá vật tư mục sửa chữa
        $contract->total_price_discount_product_repair = $total_price_discount_product_repair_items + $total_price_discount_product_extend_items;
        // tổng giảm giá vật tư mục sửa chữa theo giá công bố
        $contract->total_price_discount_2_product_repair = $total_price_discount_2_product_repair_items + $total_price_discount_2_product_extend_items;

        // định muc giảm giá vật tu muc sua chua
        $total_quota_discount_product_repair = 0;

        foreach ($product_repairs as $product_repair) {
            $productUnit = ProductUnit::query()->where(['product_id'=>$product_repair->product_id, 'unit_id'=>$product_repair->unit_id])->first();
            $total_quota_discount_product_repair += $productUnit->liquidation_sale_max_percent * (($product_repair->qty * $product_repair->price) - ((($product_repair->qty * $product_repair->price)) * $product_repair->sale_percent / 100));
        }

        /** list dịch vụ mục sửa chữa */
        $service_repair_items = $this->getRepairServiceRepair($contract);
        // tính Định mức đàm phán giá sau chiết khấu hàng TP
        $total_quota_discount_service_repair = 0;
        foreach ($service_repair_items as $service_repair_item) {
            $total_quota_discount_service_repair += $service_repair_item->sale_max_percent * ($service_repair_item->total_sell_price - ($service_repair_item->total_sell_price * $service_repair_item->sale_percent / 100));
        }
        $total_cost_service_repair_items = $service_repair_items->sum('total_sell_price')
          ;
        // tổng Doanh số vượt trội dịch vu mục sửa chữa
        $total_price_extra_service_repair_items = $service_repair_items->sum(function ($s) {
            return $s->price_extra;
        });
        // tổng giảm giá dịch vu mục sửa chữa
        $total_price_discount_service_repair_items = $service_repair_items->sum(function ($s) {
            return ($s->total_sell_price + $s->price_extra) * $s->sale_percent / 100 ;
        });

        // tổng giảm giá dịch vu mục sửa chữa theo giá công bố
        $total_price_discount_2_service_repair_items = $service_repair_items->sum(function ($s) {
            return $s->total_sell_price * $s->sale_percent / 100 ;
        });

        // tổng thành tiền dịch vụ mục sửa chữa
        $contract->total_cost_service_repair = $total_cost_service_repair_items;
        // tổng gưi gia dịch vụ mục sửa chữa
        $contract->total_price_extra_service_repair = $total_price_extra_service_repair_items;
        // tổng giam gia dịch vụ mục sửa chữa
        $contract->total_price_discount_service_repair = $total_price_discount_service_repair_items;
        // tổng giam gia dịch vụ mục sửa chữa theo giá công bố
        $contract->total_price_discount_2_service_repair = $total_price_discount_2_service_repair_items;

        // tổng tiền công + vật tư + dich vụ
        $contract->total_cost_repair = $contract->total_cost_engineering_work_repair + $contract->total_cost_product_repair + $contract->total_cost_service_repair;

        // tổng Doanh số vượt trội công + vật tư + dich vụ
        $contract->total_price_extra_repair = $contract->total_price_extra_engineering_work_repair +
            $contract->total_price_extra_product_repair + $contract->total_price_extra_service_repair;

        // tổng giảm giá công + vật tư + dich vụ
        $contract->total_price_discount_repair = $contract->total_price_discount_engineering_work_repair + $contract->total_price_discount_product_repair + $contract->total_price_discount_service_repair;

        // tổng giảm giá công + vật tư + dich vụ theo giá công bố
        $contract->total_price_discount_2_repair = $contract->total_price_discount_2_engineering_work_repair + $contract->total_price_discount_2_product_repair + $contract->total_price_discount_2_service_repair;


        // Định mức đàm phán giá
        $contract->total_quota_discount_work_repair = $total_quota_discount_service;
        $contract->total_quota_discount_serivce_repair = $total_quota_discount_service_repair;
        $contract->total_quota_discount_product_repair = $total_quota_discount_product + $total_quota_discount_product_repair;
        // tổng giá trước thuế

    }


    /** lấy các thông tin về dịch vụ gói dịch vụ : tổng thành tiền dịch vụ, tổng điều chỉnh giá, tổng giảm giá, ... */
    public function getInformationServicePackage($contract) {
        /** list gói dịch vụ */
        $service_packages_items = $this->getServicePackages($contract);
        /** tổng thành tiền */
        // tổng thành tiền gói dịch vụ
        $total_cost_service_packages_items = $service_packages_items->sum('total_sell_price');

        /** tổng Doanh số vượt trội */
        // tổng Doanh số vượt trội gói dich vu
        $total_price_extra_service_packages_items = $service_packages_items->sum(function ($sv) {
            return $sv->price_extra;
        });

        /** tổng giảm giá */
        // tổng giảm giá gói dich vu
        $total_price_discount_service_packages_items  = $service_packages_items->sum(function ($s) {
            return ($s->total_sell_price + $s->price_extra) * $s->sale_percent / 100 ;
        });

        // tổng giảm giá gói dich vu theo giá công bố
        $total_price_discount_2_service_packages_items  = $service_packages_items->sum(function ($s) {
            return ($s->total_sell_price) * $s->sale_percent / 100 ;
        });

        // tổng thành tiền dịch vu đi kèm
        $contract->total_service_package_cost = $total_cost_service_packages_items;

        // tổng Doanh số vượt trội dịch vu đi kèm
        $contract->total_service_package_extra = $total_price_extra_service_packages_items;

        // tổng giảm giá dich vu đi kèm
        $contract->total_service_package_discount = $total_price_discount_service_packages_items;

        // tổng giảm giá dich vu đi kèm theo giá công bố
        $contract->total_service_package_discount_2 = $total_price_discount_2_service_packages_items;

        // tổng giá trước thuế
        $contract->total_service_package_before_vat =  $contract->total_service_package_cost + $contract->total_service_package_extra - $contract->total_service_package_discount ;

        // tính Định mức đàm phán giá sau chiết khấu hàng TP
        $total_quota_discount_service = 0;
        foreach ($service_packages_items as $item) {
            $service = Service::query()->find($item->service_id);
            $total_quota_discount_service += $service->sale_max_percent * ($item->total_sell_price - (($item->total_sell_price) * $item->sale_percent / 100));
        }

        return [$total_cost_service_packages_items, $total_price_extra_service_packages_items,
            $total_price_discount_service_packages_items, $total_price_discount_2_service_packages_items, $total_quota_discount_service];
    }

    /** lấy các thông tin về vật tư gói dịch vụ : tổng thành tiền dịch vụ, tổng điều chỉnh giá, tổng giảm giá, ... */
    public function getInformationItemServicePackage($contract) {
       /** list vật tư mục Danh mục thiết bị cần bảo dưỡng */
        $product_extend_items = $this->getProductExtendsItems($contract);

         // tổng thành tiền vật tư Danh mục thiết bị cần bảo dưỡng
        $total_cost_product_extend_items = $product_extend_items->sum(function ($p){
            return $p->qty * $p->price;
        });

        // tổng Doanh số vượt trội vật tư Danh mục thiết bị cần bảo dưỡng
        $total_price_extra_product_extend_items = $product_extend_items->sum(function ($p) {
            return $p->price_extra;
        });

        // tổng giảm giá vật tư Danh mục thiết bị cần bảo dưỡng
        $total_price_discount_product_extend_items = $product_extend_items->sum(function ($p) {
            return (($p->qty * $p->price) +  $p->price_extra) * $p->sale_percent / 100 ;
        });

        $total_price_discount_2_product_extend_items = $product_extend_items->sum(function ($p) {
            return (($p->qty * $p->price)) * $p->sale_percent / 100 ;
        });

        $total_quota_discount_product = 0;

        foreach ($product_extend_items as $product_extend_item) {
            $productUnit = ProductUnit::query()->where(['product_id'=>$product_extend_item->product_id, 'unit_id'=>$product_extend_item->unit_id])->first();
            $total_quota_discount_product += $productUnit->liquidation_sale_max_percent * (($product_extend_item->qty * $product_extend_item->price) - ((($product_extend_item->qty * $product_extend_item->price)) * $product_extend_item->sale_percent / 100));
        }

        return [$total_cost_product_extend_items, $total_price_extra_product_extend_items,
            $total_price_discount_product_extend_items, $total_price_discount_2_product_extend_items,
            $total_quota_discount_product];
    }
}
