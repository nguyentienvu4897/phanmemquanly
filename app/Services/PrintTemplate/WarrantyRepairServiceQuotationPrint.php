<?php

namespace App\Services\PrintTemplate;

use App\Contract;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Sale\Customer;
use App\Model\Sale\CustomerDemand;
use App\Quotation;
use Carbon\Carbon;
use App\Model\Sale\Firm\Quotation\FirmQuotationComboGroupOptionProduct;
use App\Model\Sale\NoteMaintenance;
use App\Model\Sale\Service;
use App\Model\Sale\ServiceMaintainLevel;

class WarrantyRepairServiceQuotationPrint {

    public function getDataPrint($object, $type = null) {
        $warranty_repair_request = $object->warranty_repair_request;
        $result['SO_PHIEU'] = $object->code;
        $result['PHIEU_XU_LY'] = $object->warranty_repair_handle_request->code ?? '';
        $result['NGUOI_YEU_CAU'] = $warranty_repair_request ? $warranty_repair_request->employee_create->info->fullname : "";
        $result['PHONG_YEU_CAU'] = $warranty_repair_request ? $warranty_repair_request->employee_create->info->department->name : "";
        $result['SO_BAO_GIA'] = $object->wr_service_quotation_code;
        $result['KHACH_HANG'] = $object->customer_contact_name;
        $result['DON_VI'] = $object->customer->customer_type == 1 ? $object->getGaraName() : $object->customer_name;
        $result['SDT'] = $object->customer_contact_phones;
        $result['DIA_CHI'] = $object->customer_address;
        $result['DIA_CHI_SUA_CHUA'] = $object->delivery_place;
        $result['CHI_TIET'] = $this->getTable($object, $type);
        $result['TONG_HOP_BAO_GIA'] = $this->totalQuotation($object, $type);
        $result['DIEU_KHOAN'] = preg_replace('/<\/?br\s*\/?>/', '<br>', $object->footer);
        $result['VAT_NOTE'] = formatCurrency($object->vat_percent) ? 'Giá trên đã bao gồm thuế VAT' : 'Giá trên chưa bao gồm thuế VAT';

        $result['NGUOI_LAP'] = $object->employee_create->info->fullname;
        $result['SDT_NGUOI_LAP'] = $object->employee_create->info->telephone;
        $result['EMAIL_NGUOI_LAP'] = $object->employee_create->info->email;

        $result['HEADER'] = $object->employee_create->info->company->header;
        $result['HIEU_LUC_BAO_GIA'] = date('d-m-Y', strtotime($object->created_at) + $object->date_of_entering*24*60*60);
        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');
        $result['GHI_CHU'] = $object->note;

        return $result;
    }

    public function totalQuotation($object, $type)
    {
        // E - TỔNG HỢP BÁO GIÁ
        $company_user =  auth()->user()->info->company;
        $total_cost_warranty_table_data = '';
        $total_cost_repairs_table_data = '';
        $otherCosts = $object->costs->filter(function ($cost) {
            return $cost->cost_id != 5;
        });

        $deliveryCosts = $object->costs->filter(function ($cost) {
            return $cost->cost_id == 5;
        })->values();


        $amount_engineering_work_warranty = $object->product_warrantys->sum('total_sell_engineering_work');
        $amount_engineering_work_discount_warranty = $object->product_warrantys->sum('discount_cost');
        $amount_engineering_work_after_discount_warranty = $amount_engineering_work_warranty - $amount_engineering_work_discount_warranty;

        $amount_cost_service_warranty = $object->product_warrantys->sum(function ($val) {
            return $val->choose_services->sum('total_sell_price');
        });
        $amount_cost_service_discount_warranty = $object->product_warrantys->sum(function ($val) {
            return $val->choose_services->sum('discount_cost');
        });
        $amount_cost_service_after_discount_warranty = $amount_cost_service_warranty - $amount_cost_service_discount_warranty;

        $amount_cost_product_warranty = $object->product_warrantys->sum(function ($val) {
            return $val->choose_product_items->sum('total_sell_price');
        });
        $amount_cost_product_discount_warranty = $object->product_warrantys->sum(function ($val) {
            return $val->choose_product_items->sum('discount_cost');
        });
        $amount_cost_product_after_discount_warranty = $amount_cost_product_warranty - $amount_cost_product_discount_warranty;

        $amount_oc_cost_warranty = $otherCosts->sum('warranty_price');
        $amount_oc_discount_warranty = $otherCosts->sum('free_price');
        $amount_oc_after_discount_warranty = $amount_oc_cost_warranty - $amount_oc_discount_warranty;

        $amount_dc_cost_warranty = $deliveryCosts->sum('warranty_price');
        $amount_dc_discount_warranty = $deliveryCosts->sum('free_price');
        $amount_dc_after_discount_warranty = $amount_dc_cost_warranty - $amount_dc_discount_warranty;

        $tong_thanh_tien_bao_hanh = $amount_engineering_work_warranty + $amount_cost_service_warranty + $amount_cost_product_warranty;
        $tong_chi_phi_bao_hanh = $amount_engineering_work_discount_warranty + $amount_cost_service_discount_warranty + $amount_cost_product_discount_warranty;
        $tong_phai_thanh_toan_bao_hanh = $amount_engineering_work_after_discount_warranty + $amount_cost_service_after_discount_warranty + $amount_cost_product_after_discount_warranty;



        $total_cost_warranty_table_data .= '<tr>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">1</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: left; border: 1px solid black; font-weight: bold">Tổng chi phí bảo hành</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.number_format($amount_engineering_work_warranty + $amount_cost_service_warranty + $amount_cost_product_warranty ).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.number_format($amount_engineering_work_discount_warranty + $amount_cost_service_discount_warranty + $amount_cost_product_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.number_format($amount_engineering_work_after_discount_warranty + $amount_cost_service_after_discount_warranty + $amount_cost_product_after_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '</tr>';

        $total_cost_warranty_table_data .= '<tr>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">1.1</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">Công kiểm tra sửa chữa</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($amount_engineering_work_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($amount_engineering_work_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($amount_engineering_work_after_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '</tr>';

        $total_cost_warranty_table_data .= '<tr>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">1.2</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">Chi phí dịch vụ</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($amount_cost_service_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($amount_cost_service_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($amount_cost_service_after_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '</tr>';

        $total_cost_warranty_table_data .= '<tr>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">1.3</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">Chi phí vật tư</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($amount_cost_product_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($amount_cost_product_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($amount_cost_product_after_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '</tr>';

        $total_cost_warranty_table_data .= '<tr>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">2</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">Chi phí khác phải trả</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.number_format($amount_oc_cost_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.number_format($amount_oc_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.number_format($amount_oc_after_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '</tr>';

        $total_cost_warranty_table_data .= '<tr>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">3</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">Chi phí vận chuyển</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.number_format($amount_dc_cost_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.number_format($amount_dc_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.number_format($amount_dc_after_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '</tr>';

        $amount_cost_service_repair = 0;
        $amount_cost_service_discount_repair = 0;

        $total_product_cost_after_extra = 0;
        $total_product_cost_after_discount = 0;
        $totalPrice = 0;
        $totalTpCostDiscount = 0;
        $totalCostAfterDiscount = 0;
        foreach ($object->product_repairs as $product_repair) {
            $total_service_cost = $product_repair->choose_services->sum('total_sell_price');
            $total_service_discount = $product_repair->choose_services->sum(function ($item) {
                return $item->sale_percent * $item->total_sell_price / 100;
            });
            $total_service_after_discount = $product_repair->choose_services->sum(function ($item) use ($company_user) {
                $sale_percent = $item->sale_percent;
                return $item->total_sell_price - ($sale_percent * $item->total_sell_price / 100);
            });

            $total_product_cost = $product_repair->choose_product_items->sum('total_sell_price');
            $total_product_discount = $product_repair->choose_product_items->sum(function ($item) {
                return $item->sale_percent * $item->total_sell_price / 100;
            });

            $total_product_after_discount = $product_repair->choose_product_items->sum(function ($item) {
                return $item->total_sell_price - ($item->sale_percent * $item->total_sell_price / 100);
            });

            $amount_cost_service_repair += $total_service_cost;
            $amount_cost_service_discount_repair += $total_service_discount;

            $total_product_cost_after_extra += $total_product_cost;
            $total_product_cost_after_discount += $total_product_discount;

            $totalPrice += ($product_repair->total_sell_engineering_work + $total_service_cost + $total_product_cost);

            $engineering_work_qty = $product_repair->engineering_work_qty == 0 ? 1 : $product_repair->engineering_work_qty;
            $price_after_extra = $product_repair->sell_engineering_work + ($product_repair->price_extra / ($engineering_work_qty));
            $amount_after_extra = $price_after_extra * ($engineering_work_qty);
            $sale_percent = $product_repair->sale_percent;
            $tp_discount_parent = $sale_percent * $amount_after_extra / 100;
            $total_cost_after_discount_parent = $amount_after_extra - $tp_discount_parent;
            $totalTpCostDiscount += ($total_service_discount + $total_product_discount + $tp_discount_parent);
            $totalCostAfterDiscount += ($total_cost_after_discount_parent + $total_service_after_discount + $total_product_after_discount);
        }

        $amount_work_maintain = 0;
        $sttTotal = 1;

        if ($tong_thanh_tien_bao_hanh != 0 || $tong_chi_phi_bao_hanh != 0 || $tong_phai_thanh_toan_bao_hanh != 0) {
            $total_cost_repairs_table_data .= '<tr>';
            $total_cost_repairs_table_data .= '<td style="text-align: center; border: 1px solid black">'.$sttTotal.'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: left; word-break: break-word; font-weight: bold">Bảo hành</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($tong_thanh_tien_bao_hanh).'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($tong_chi_phi_bao_hanh).'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($tong_phai_thanh_toan_bao_hanh).'</td>';
            $total_cost_repairs_table_data .= '</tr>';

            $sttTotal += 1;
        }

        if ($totalPrice != 0 || $totalTpCostDiscount != 0 || $totalCostAfterDiscount != 0) {
            $total_cost_repairs_table_data .= '<tr>';
            $total_cost_repairs_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.$sttTotal.'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: left; word-break: break-word; font-weight: bold">Tổng chi phí sửa chữa</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($totalPrice).'</td>';


            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($totalTpCostDiscount).'</td>';


            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($totalCostAfterDiscount).'</td>';
            $total_cost_repairs_table_data .= '</tr>';

            $sttTotal += 1;
        }

        $amount_work_maintain = 0;
        $amount_work_discount_maintain = 0;
        $amount_product_maintain = 0;
        $amount_product_discount_maintain = 0;
        $totalPriceBaoHanh = 0;
        $totalTpDiscountBaoHanh = 0;
        $totalAfterDiscountBaoHanh = 0;
        foreach ($object->extend_products as $extend_product) {
            $totalPriceBh = 0;
            $totalTpDiscount = 0;
            $totalAfterDiscount = 0;
            foreach ($extend_product->services as $extend_product_service) {
                $sale_percent = $extend_product_service->sale_percent;
                $amount_work_maintain += $extend_product_service->price * $extend_product_service->quantity;
                $tp_discount = $extend_product_service->price * $extend_product_service->quantity *  $sale_percent / 100;
                foreach ($extend_product_service->products as $product) {
                    $sale_percent = $product->sale_percent;
                    $amount_product_maintain += $product->price * $product->qty;

                    $amount_product_discount_maintain +=
                        (($product->price * $product->qty) -
                            ($product->price - ($product->price * $sale_percent / 100)) * $product->qty )  ;

                    $total_price = ($product->qty * $product->price) - ($product->sale_percent * ($product->qty * $product->price) / 100) ;
                    $totalPriceBh += ($product->qty * $product->price);
                    $totalTpDiscount += ($product->sale_percent /100 * ($product->qty * $product->price));
                    $totalAfterDiscount += $total_price;
                }

                $sale_percent = $extend_product_service->sale_percent;

                $amount_work_discount_maintain +=
                    (($extend_product_service->price * $extend_product_service->quantity) -
                        ($extend_product_service->price - ($extend_product_service->price * $sale_percent / 100)) * $extend_product_service->quantity )  ;

                $totalPriceBh += $extend_product_service->total_sell_price;
                $totalTpDiscount += $tp_discount;
                $totalAfterDiscount += $extend_product_service->total_sell_price - $tp_discount;
            }
            $totalPriceBaoHanh += $totalPriceBh;
            $totalTpDiscountBaoHanh += $totalTpDiscount;
            $totalAfterDiscountBaoHanh += $totalAfterDiscount;
        }

        $tong_thanh_tien_sua_chua = $totalPrice;
        $tong_thanh_tien_bao_duong = $totalPriceBaoHanh;

        if ($totalPriceBaoHanh != 0 || $totalTpDiscountBaoHanh != 0 || $totalAfterDiscountBaoHanh != 0) {
            $total_cost_repairs_table_data .= '<tr>';
            $total_cost_repairs_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.$sttTotal.'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: left; word-break: break-word; font-weight: bold">Tổng chi phí bảo dưỡng</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($totalPriceBaoHanh).'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($totalTpDiscountBaoHanh).'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($totalAfterDiscountBaoHanh).'</td>';
            $total_cost_repairs_table_data .= '</tr>';

            $sttTotal += 1;
        }

        $total_cost_merchandises = 0;
        foreach ($object->merchandises as $indexMerchandise => $merchandise) {
            $total_cost_merchandises += $merchandise->amount;
        }

        if ($total_cost_merchandises != 0) {
            $total_cost_repairs_table_data .= '<tr>';
            $total_cost_repairs_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold;">'.$sttTotal.'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: left; word-break: break-word; font-weight: bold;">Hàng hóa bán</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold;">'.number_format($total_cost_merchandises).'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold;">0</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold;">'.number_format($total_cost_merchandises).'</td>';
            $total_cost_repairs_table_data .= '</tr>';

            $sttTotal += 1;

        }

        $other_costs = $object->costs->filter(function ($c) {
            return $c->cost_id != 5 ;
        });

        $total_other_costs = $other_costs->sum('repair_price');
        $amount_dc_cost_repair_maintain =  $deliveryCosts->sum('repair_price');
        if ($total_other_costs != 0 ) {
            $total_cost_repairs_table_data .= '<tr>';
            $total_cost_repairs_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.$sttTotal.'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: left; word-break: break-word; font-weight: bold">Các khoản chi phí liên quan</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($total_other_costs).'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">0</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($total_other_costs).'</td>';
            $total_cost_repairs_table_data .= '</tr>';

            $sttTotal += 1;

        }

        if ($amount_dc_cost_repair_maintain != 0) {
            $total_cost_repairs_table_data .= '<tr>';
            $total_cost_repairs_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.$sttTotal.'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: left; word-break: break-word; font-weight: bold">Chi phí vận chuyển</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($amount_dc_cost_repair_maintain).'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">0</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($amount_dc_cost_repair_maintain).'</td>';
            $total_cost_repairs_table_data .= '</tr>';

            $sttTotal += 1;

        }

        $summary_cost_quotation_table_data = '';

        $thanh_tien = $tong_thanh_tien_sua_chua + $tong_thanh_tien_bao_duong + $total_other_costs + $amount_dc_cost_repair_maintain + $tong_thanh_tien_bao_hanh + $total_cost_merchandises;
        $tong_giam_gia = $totalTpCostDiscount + $totalTpDiscountBaoHanh + $tong_chi_phi_bao_hanh;
        $tong_phai_thanh_toan = $totalCostAfterDiscount + $totalAfterDiscountBaoHanh + $total_other_costs + $amount_dc_cost_repair_maintain + $tong_phai_thanh_toan_bao_hanh + $total_cost_merchandises;
        $summary_cost_quotation_table_data .= '<tr>';
        $summary_cost_quotation_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
        $summary_cost_quotation_table_data .= '<td style="text-align: left; border: 1px solid black; font-weight: bold">Thành tiền</td>';
        $summary_cost_quotation_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($thanh_tien).'</td>';
        $summary_cost_quotation_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($tong_giam_gia).'</td>';
        $summary_cost_quotation_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($tong_phai_thanh_toan).'</td>';
        $summary_cost_quotation_table_data .= '</tr>';

        $price_has_vat = $tong_phai_thanh_toan * $object->vat_percent / 100;

        $price_after_vat = $tong_phai_thanh_toan + $price_has_vat;

        if ($object->vat_percent != 0 || $object->vat_cost != 0) {
            $summary_cost_quotation_table_data .= '<tr>';
            $summary_cost_quotation_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
            $summary_cost_quotation_table_data .= '<td style="text-align: left; border: 1px solid black; font-weight: bold">VAT ( '.number_format($object->vat_percent).'% )</td>';
            $summary_cost_quotation_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold"></td>';
            $summary_cost_quotation_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold"></td>';
            $summary_cost_quotation_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($price_has_vat).'</td>';
            $summary_cost_quotation_table_data .= '</tr>';
        }

        $summary_cost_quotation_table_data .= '<tr>';
        $summary_cost_quotation_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
        $summary_cost_quotation_table_data .= '<td style="text-align: left; border: 1px solid black; font-weight: bold">Tổng thanh toán</td>';
        $summary_cost_quotation_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold"></td>';
        $summary_cost_quotation_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold"></td>';
        $summary_cost_quotation_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($price_after_vat).'</td>';
        $summary_cost_quotation_table_data .= '</tr>';

        $summary_cost_quotation_table_data .= '<tr>';
        $summary_cost_quotation_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
        $summary_cost_quotation_table_data .= '<td style="text-align: left; border: 1px solid black; font-weight: bold" colspan="4">Bằng chữ : '.ucfirst(convertNumberToWords(round($price_after_vat), false)).' đồng</td>';
        $summary_cost_quotation_table_data .= '</tr>';

        $total_cost_table = '<table style="width: 100%">
                                <thead>
                                    <tr>
                                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                                        <td style="text-align: center; border: 1px solid black; width: 40%" ><b>Hạng mục công việc</b></td>
                                        <td style="text-align: center; border: 1px solid black; width: 180px" ><b>Thành tiền</b></td>
                                        <td style="text-align: center; border: 1px solid black; width: 180px" ><b>Chiết khấu</b></td>
                                        <td style="text-align: center; border: 1px solid black; width: 180px" ><b>Phải thanh toán</b></td>

                                    </tr>
                                </thead>
                                <tbody>'
                                    .$total_cost_repairs_table_data
                                    .$summary_cost_quotation_table_data.
                                '</tbody>
                            </table>';
        return $total_cost_table;
    }

    public function getTable($object, $type) {
        $company_user =  auth()->user()->info->company;
        $product_warrantys = $object->product_warrantys;

        if ($object->product_repairs->count()) {
            $strTitleRepair = 'I';
            $strTitleExtend = 'II';
        } else {
            $strTitleExtend = 'I';
        }

        // chi phí khác
        $otherCosts = $object->costs->filter(function ($cost) {
            return $cost->cost_id != 5;
        });

        $deliveryCosts = $object->costs->filter(function ($cost) {
            return $cost->cost_id == 5;
        })->values();

        $otherCosts = $otherCosts->filter(function ($otherCost) {
            return $otherCost->price > 0 && $otherCost->repair_price > 0 && $otherCost->total_price > 0;
        });

        $deliveryCosts = $deliveryCosts->filter(function ($deliveryCost) {
            return $deliveryCost->price > 0 && $deliveryCost->repair_price > 0 && $deliveryCost->total_price > 0;
        });

        $strTitle = [
            1  => 'A',
            2  => 'B',
            3  => 'C',
            4  => 'D',
            5  => 'E'
        ];
        $str = 1;

        $product_warrantys_table = '';
        if($product_warrantys->count()) {
            $product_warrantys_table = '<tr>
                <td style="text-align: center; border: 1px solid black"><b>'.$strTitle[$str].' . </b></td>
                <td style="text-align: left; border: 1px solid black" colspan="7"><b>BẢO HÀNH</b></td>
            </tr>';
            $str += 1;
        }


        $product_warrantys_table_data = '';
        $product_repairs_table_data = '';

        $product_repairs_table = '';

        $types = ['tp' => 'Tân Phát', 'tpc' => 'Tân Phát CC', 'ncck' => 'Nhà cung cấp khác', 'new'=>'Nhà cung cấp khác'];

        // A-BẢO HÀNH

        foreach ($product_warrantys as $index1 => $product_warranty) {

            $product_warrantys_table_data .= '<tr>';
            $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black">'.($index1 + 1).'</td>';
            $product_warrantys_table_data .= '<td style="text-align: left; border: 1px solid black; font-weight: bold" colspan="7">
            '.($product_warranty->product_name). ' - Model: '. $product_warranty->model_name .' - Serial: '.$product_warranty->serial.'
            <br> Thiết bị: '.($types[$product_warranty->type] ?? '' ).'
            <br> Lỗi thiết bị: '.($product_warranty->device_error_name).'
            </td>';

            $product_warrantys_table_data .= '</tr>';

            $product_warrantys_table_data .= '<tr>';
            $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black">'.(($index1 + 1)).'.1</td>';
            $product_warrantys_table_data .= '<td style="text-align: left; border: 1px solid black">Chi phí nhân công</td>';
            $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
            $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($product_warranty->engineering_work_qty ?? 1).'</td>';
            $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($product_warranty->sell_engineering_work).'</td>';
            $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($product_warranty->total_sell_engineering_work).'</td>';
            $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($product_warranty->discount_cost).'</td>';
            $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($product_warranty->total_cost).'</td>';

            $total_service_cost = $product_warranty->choose_services->sum('total_sell_price');
            $total_service_discount = $product_warranty->choose_services->sum('discount_cost');
            $total_service_after_discount = $product_warranty->choose_services->sum('total_cost');
            if ($total_service_cost != 0 || $total_service_discount != 0 || $total_service_after_discount != 0) {
                $product_warrantys_table_data .= '<tr>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black">'.(($index1 + 1)).'.2</td>';
                $product_warrantys_table_data .= '<td style="text-align: left; border: 1px solid black">Danh sách dịch vụ</td>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
                $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($total_service_cost).'</td>';
                $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($total_service_discount).'</td>';
                $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($total_service_after_discount).'</td>';
                $product_warrantys_table_data .= '</tr>';
            }

            foreach ($product_warranty->choose_services as $index1Service => $serviceWarranty) {
                $product_warrantys_table_data .= '<tr>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black">'.(($index1 + 1)).'.2. '.($index1Service + 1).'.</td>';
                $product_warrantys_table_data .= '<td style="text-align: left; border: 1px solid black">'.$serviceWarranty->cost_name.'</td>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($serviceWarranty->quantity).'</td>';
                $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($serviceWarranty->sell_price).'</td>';
                $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($serviceWarranty->total_sell_price).'</td>';
                $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($serviceWarranty->discount_cost).'</td>';
                $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($serviceWarranty->total_cost).'</td>';
                $product_warrantys_table_data .= '</tr>';
            }

            $total_product_cost = $product_warranty->choose_product_items->sum('total_sell_price');
            $total_product_discount = $product_warranty->choose_product_items->sum('discount_cost');
            $total_product_after_discount = $product_warranty->choose_product_items->sum('total_cost');
            if ($total_product_cost != 0 || $total_product_discount != 0 || $total_product_after_discount != 0) {
                $product_warrantys_table_data .= '<tr>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black">'.(($index1 + 1)).'.3</td>';
                $product_warrantys_table_data .= '<td style="text-align: left; border: 1px solid black">Danh sách vật tư</td>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
                $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($total_product_cost).'</td>';
                $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($total_product_discount).'</td>';
                $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($total_product_after_discount).'</td>';
                $product_warrantys_table_data .= '</tr>';
            }


            foreach ($product_warranty->choose_product_items as $index1Product => $productWarranty) {
                $product_warrantys_table_data .= '<tr>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black">'.(($index1 + 1)).'.3. '.($index1Product + 1).'.</td>';
                $product_warrantys_table_data .= '<td style="text-align: left; border: 1px solid black">'.$productWarranty->product_name.'</td>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black">'.$productWarranty->unit_name.'</td>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($productWarranty->quantity).'</td>';
                $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($productWarranty->sell_price).'</td>';
                $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($productWarranty->total_sell_price).'</td>';
                $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($productWarranty->discount_cost).'</td>';
                $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($productWarranty->total_cost).'</td>';
                $product_warrantys_table_data .= '</tr>';
            }

        }

        if($product_warrantys->count()) {
            $product_warrantys_table .= '<table style="width: 100%">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 40%"><b>Nội dung công việc</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>ĐVT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>SL</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 180px"><b>Đơn giá bán</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 180px"><b>Thành tiền</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 180px"><b>Chi phí được bảo hành</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 180px"><b>Khách hàng phải trả</b></td>
                    </tr>
                </thead>
                <tbody>'
                .$product_warrantys_table_data.
                '</tbody>
            </table>';
        }

        // B - DỊCH VỤ SỬA CHỮA BẢO DƯỠNG
        $product_repairs = $object->product_repairs;
        $totalPrice = 0;
        $totalTpCostDiscount = 0;
        $totalCostAfterDiscount = 0;
        function increase_hierarchy_counter(&$counters, $level) {
            if (!isset($counters[$level])) {
                $counters[$level] = 1;
            } else {
                $counters[$level]++;
            }

            $hierarchy_number = '';
            for ($i = 0; $i <= $level; $i++) {
                $hierarchy_number .= $counters[$i] . '.';
            }

            return rtrim($hierarchy_number, '.');
        }
        function increase_counter() {
            static $counter = 0;
            $counter++;
            return $counter;
        }

        $total_service_cost = $total_product_cost = $total_service_discount = $total_product_discount =
        $tp_discount_parent = $total_cost_after_discount_parent = $total_service_after_discount = $total_product_after_discount= 0;

        foreach ($product_repairs as $index => $product_repair) {

            $parent_counters = [];
            $cincrease_counter = increase_counter();
            $product_repairs_table_data .= '<tr>';
            $product_repairs_table_data .= '<td style="text-align: center; border: 1px solid black">'.$cincrease_counter.'</td>';

            $product_repairs_table_data .= '<td style="text-align: left; border: 1px solid black; font-weight: bold" colspan="7">
                '.($product_repair->product_name). ' - Model: '. $product_repair->model_name .' - Serial: '.$product_repair->serial.'
                <br> Thiết bị: '.($types[$product_repair->type] ?? '' ).'
                <br> Lỗi thiết bị: '.($product_repair->device_error_name).'
                </td>';

            $product_repairs_table_data .= '</tr>';

            $product_repairs_table_data .= '<tr>';
            $product_repairs_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.$cincrease_counter.'.'.(increase_hierarchy_counter($parent_counters, 0)).'</td>';
            $product_repairs_table_data .= '<td style="text-align: left; border: 1px solid black; font-weight: bold">Chi phí nhân công</td>';
            $product_repairs_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold"></td>';
            $product_repairs_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.number_format($product_repair->engineering_work_qty).'</td>';
            $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($product_repair->sell_engineering_work).'</td>';
            $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($product_repair->total_sell_engineering_work).'</td>';


            $engineering_work_qty = $product_repair->engineering_work_qty == 0 ? 1 : $product_repair->engineering_work_qty;

            $price_after_extra = $product_repair->sell_engineering_work + ($product_repair->price_extra / ($engineering_work_qty));
            $amount_after_extra = $price_after_extra * ($engineering_work_qty);
            $sale_percent = $product_repair->sale_percent;
            $tp_discount_parent = $sale_percent * $amount_after_extra / 100;
            $total_cost_after_discount_parent = $amount_after_extra - $tp_discount_parent;
            $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($tp_discount_parent).'</td>';
            $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($total_cost_after_discount_parent).'</td>';

            $total_service_cost = $product_repair->choose_services->sum('total_sell_price');
            $total_service_discount = $product_repair->choose_services->sum(function ($item) {
                return ($item->sale_percent * $item->total_sell_price / 100);
            });

            $total_service_after_discount = $product_repair->choose_services->sum(function ($item) use ($company_user) {
                $sale_percent = $item->sale_percent;
                return $item->total_sell_price - ($sale_percent * $item->total_sell_price / 100);
            });

                if ($total_service_cost != 0 || $total_service_discount != 0 || $total_service_after_discount != 0) {
                    $product_repairs_table_data .= '<tr>';
                    $product_repairs_table_data .= '<td style="text-align: center; border: 1px solid black;font-weight: bold">'.$cincrease_counter.'.'.(increase_hierarchy_counter($parent_counters, 0)).'</td>';
                    $product_repairs_table_data .= '<td style="text-align: left; border: 1px solid black; font-weight: bold">Danh sách dịch vụ</td>';
                    $product_repairs_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold"></td>';
                    $product_repairs_table_data .= '<td style="text-align: center; border: 1px solid black;
                    font-weight: bold"></td>';
                    $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold"></td>';
                    $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black;font-weight: bold">'.number_format($total_service_cost).'</td>';
                    $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($total_service_discount).'</td>';
                    $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($total_service_after_discount).'</td>';
                    $product_repairs_table_data .= '</tr>';
                    $child4 = 1;
                    foreach ($product_repair->choose_services as $index2Service => $serviceRepair) {
                        $child_counters = $cincrease_counter.'.'.(increase_hierarchy_counter($parent_counters, 1));
                        $sale_percent = $serviceRepair->sale_percent;
                        $product_repairs_table_data .= '<tr>';
                        $product_repairs_table_data .= '<td style="text-align: center; border: 1px solid black">'.substr($child_counters,0, 4).$child4.'</td>';
                        $product_repairs_table_data .= '<td style="text-align: left; border: 1px solid black">'.$serviceRepair->cost_name.'</td>';
                        $product_repairs_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
                        $product_repairs_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($serviceRepair->quantity).'</td>';
                        $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($serviceRepair->sell_price).'</td>';
                        $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($serviceRepair->total_sell_price).'</td>';


                        $tp_discount = $serviceRepair->sell_price * $serviceRepair->quantity * $sale_percent / 100;
                        $total_cost_after_discount = $serviceRepair->total_sell_price - $tp_discount;

                        $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($tp_discount).'</td>';
                        $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($total_cost_after_discount).'</td>';

                        $product_repairs_table_data .= '</tr>';
                        $child4++;
                    }
                }

                $total_product_cost = $product_repair->choose_product_items->sum('total_sell_price');
                $total_product_discount = $product_repair->choose_product_items->sum(function ($item) use ($company_user) {
                    $sale_percent = $item->sale_percent;
                    return $sale_percent * $item->total_sell_price / 100;
                });

                $total_product_after_discount = $product_repair->choose_product_items->sum(function ($item) {
                    return $item->total_sell_price - ($item->sale_percent * $item->total_sell_price / 100);
                });
                if ($total_product_cost != 0 || $total_product_discount != 0 || $total_product_after_discount != 0) {
                    $product_repairs_table_data .= '<tr>';
                    $product_repairs_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.$cincrease_counter.'.'.(increase_hierarchy_counter($parent_counters, 0)).'</td>';
                    $product_repairs_table_data .= '<td style="text-align: left; border: 1px solid black; font-weight: bold">Danh sách vật tư</td>';
                    $product_repairs_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold"></td>';
                    $product_repairs_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold"></td>';
                    $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold"></td>';
                    $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($total_product_cost).'</td>';
                    $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($total_product_discount).'</td>';
                    $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($total_product_after_discount).'</td>';
                    $product_repairs_table_data .= '</tr>';
                    $child3 = 1;
                    foreach ($product_repair->choose_product_items as $index2Product => $productRepair) {
                        $child_counters_1 = $cincrease_counter.'.'.(increase_hierarchy_counter($parent_counters, 1));
                        $product_repairs_table_data .= '<tr>';
                        $product_repairs_table_data .= '<td style="text-align: center; border: 1px solid black">'.substr($child_counters_1,0, 4).$child3.'</td>';
                        $product_repairs_table_data .= '<td style="text-align: left; border: 1px solid black">'.$productRepair->product_name.'<br>'.'<b>Model: </b>'.$productRepair->product->model->name.'</td>';
                        $product_repairs_table_data .= '<td style="text-align: center; border: 1px solid black">'.$productRepair->unit_name.'</td>';
                        $product_repairs_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($productRepair->quantity).'</td>';
                        $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($productRepair->sell_price).'</td>';
                        $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($productRepair->total_sell_price).'</td>';

                        $tp_discount = $productRepair->sale_percent * $productRepair->total_sell_price / 100;
                        $total_cost_after_discount = $productRepair->total_sell_price - $tp_discount;

                        $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($tp_discount).'</td>';
                        $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($total_cost_after_discount).'</td>';

                        $product_repairs_table_data .= '</tr>';
                        $child3++;
                    }
                }



            $totalPrice += ($product_repair->total_sell_engineering_work + $total_service_cost + $total_product_cost);
            $totalTpCostDiscount += ($total_service_discount + $total_product_discount + $tp_discount_parent);
            $totalCostAfterDiscount += ($total_cost_after_discount_parent + $total_service_after_discount + $total_product_after_discount);
        }

        $product_repairs_table_data .= '<tr>';
        $product_repairs_table_data .= '<td colspan="5" style="text-align: center; border: 1px solid black; font-weight: bold">Tổng cộng</td>';
        $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($totalPrice).'</td>';
        $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($totalTpCostDiscount).'</td>';
        $product_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($totalCostAfterDiscount).'</td>';

        $product_repairs_table_data .= '</tr>';

        //z
        $extend_products = $object->extend_products;

        foreach ($extend_products as $key => $extend) {
            $services = collect($extend['services'])->filter(function ($service) {
                return $service['quantity'] != 0;
            })->values();
            $extend_products[$key]['services'] = $services;
        }

        $extend_products = collect($extend_products)->filter(function ($extend) {
            return count($extend['services']) > 0;
        })->values();

        $extend_products_table_data = '';
        $totalPriceBaoHanh = 0;
        $totalTpDiscountBaoHanh = 0;
        $totalAfterDiscountBaoHanh = 0;
        foreach ($extend_products as $index3 => $extend_product) {
            if ($extend_product->services->count() > 0) {
                $extend_products_table_data .= '<tr>';
                $extend_products_table_data .= '<td style="text-align: center; border: 1px solid black">'.($index3 + 1).'</td>';

                $extend_products_table_data .= '<td style="text-align: left; border: 1px solid black; font-weight: bold" colspan="7">
                '.($extend_product->product_name). ' - Model: '.  $extend_product->product->model->name .' - Serial: '.$extend_product->serial.'
                <br> Thiết bị: '.($types[$extend_product->type] ?? '' ).'
                </td>';

                $extend_products_table_data .= '</tr>';
                $totalPriceBh = 0;
                $totalTpDiscount = 0;
                $totalAfterDiscount = 0;
                $ex_service_counter = 1;
                foreach ($extend_product->services as $keyExService => $ex_service) {
                    $sale_percent = $ex_service->sale_percent;
                    $tp_discount = 0;
                    if ($ex_service->quantity != 0) {
                        $extend_products_table_data .= '<tr>';
                        $extend_products_table_data .= '<td style="text-align: center; border: 1px solid black">'.($index3 + 1).'.'.$ex_service_counter.'</td>';
                        $extend_products_table_data .= '<td style="text-align: left; border: 1px solid black">'.$ex_service->service_name.' ( '.$ex_service->level_name.' )</td>';
                        $extend_products_table_data .= '<td style="text-align: center; border: 1px solid black">Gói</td>';
                        $extend_products_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($ex_service->quantity).'</td>';
                        $extend_products_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($ex_service->price).'</td>';
                        $extend_products_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($ex_service->total_sell_price).'</td>';
                        $tp_discount = $ex_service->price * $ex_service->quantity *  $sale_percent / 100;


                        $extend_products_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($tp_discount).'</td>';
                        $extend_products_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($ex_service->total_sell_price - $tp_discount).'</td>';
                        $extend_products_table_data .= '</tr>';
                        $ex_service_counter_child = 1;
                        foreach ($ex_service->products as $keyExServiceProduct => $ex_service_product) {
                            $extend_products_table_data .= '<tr>';
                            $extend_products_table_data .= '<td style="text-align: center; border: 1px solid black">'.(($index3 + 1)).'.'.$ex_service_counter. '.' .$ex_service_counter_child.'</td>';
                            $extend_products_table_data .= '<td style="text-align: left; border: 1px solid black">
                            <b>'.$ex_service_product->product_name.' </b><br>
                            Model:  '.$ex_service_product->model_name.' <br>
                            Mã hàng:  '.$ex_service_product->product_code.' <br>
                            </td>';

                            $unit = $ex_service_product->units->first(function ($val) use ($ex_service_product){
                                return $val->unit_id == $ex_service_product->unit_id;
                            });

                            $total_price = ($ex_service_product->qty * $ex_service_product->price) - ($ex_service_product->sale_percent * ($ex_service_product->qty * $ex_service_product->price) / 100) ;
                            $extend_products_table_data .= '<td style="text-align: left; border: 1px solid black">'.$unit->name.'</td>';
                            $extend_products_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($ex_service_product->qty).'</td>';
                            $extend_products_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($ex_service_product->price).'</td>';
                            $extend_products_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($ex_service_product->qty * $ex_service_product->price).'</td>';
                            $extend_products_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($ex_service_product->sale_percent /100 * ($ex_service_product->qty * $ex_service_product->price)).'</td>';
                            $extend_products_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($total_price).'</td>';

                            $extend_products_table_data .= '</tr>';
                            $ex_service_counter_child++;

                            $totalPriceBh += ($ex_service_product->qty * $ex_service_product->price);
                            $totalTpDiscount += ($ex_service_product->sale_percent /100 * ($ex_service_product->qty * $ex_service_product->price));
                            $totalAfterDiscount += $total_price;
                        }
                        $ex_service_counter++;
                    }

                    $totalPriceBh += $ex_service->total_sell_price;
                    $totalTpDiscount += $tp_discount;
                    $totalAfterDiscount += $ex_service->total_sell_price - $tp_discount;
                }
                $totalPriceBaoHanh += $totalPriceBh;
                $totalTpDiscountBaoHanh += $totalTpDiscount;
                $totalAfterDiscountBaoHanh += $totalAfterDiscount;
            }
        }
        $extend_products_table_data .= '<tr>';
        $extend_products_table_data .= '<td colspan="5" style="text-align: center; border: 1px solid black; font-weight: bold">Tổng cộng</td>';
        $extend_products_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($totalPriceBaoHanh).'</td>';
        $extend_products_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($totalTpDiscountBaoHanh).'</td>';
        $extend_products_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($totalAfterDiscountBaoHanh).'</td>';

        if ($product_repairs->count() || $extend_products->count()) {
            $product_repairs_table = '<tr>
                    <td style="text-align: center; border: 1px solid black; margin-top: 10px"><b>'.$strTitle[$str].' . </b></td>
                    <td style="text-align: left; border: 1px solid black" colspan="7"><b>DỊCH VỤ KIỂM TRA - SỬA CHỮA - BẢO DƯỠNG</b></td>
                </tr>';
            $str += 1;
        }

        if ($product_repairs->count()) {
            $product_repairs_table .= '<table style="width: 100%">';
            $product_repairs_table .= '<thead>
                    <tr>
                        <td style="text-align: left; border: 1px solid black;" colspan="8"><b>'.$strTitleRepair.' - DỊCH VỤ KIỂM TRA - SỬA CHỮA</b></td>
                    </tr>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 40%"><b>Nội dung công việc</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>ĐVT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>SL</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 180px"><b>Đơn giá bán</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 180px"><b>Thành tiền</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 180px"><b>Chiết khấu</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 180px"><b>Thành tiền sau chiết khấu</b></td>
                    </tr>
                </thead>
                <tbody>'
                .$product_repairs_table_data.
                '</tbody>';
            $product_repairs_table .= '</table><br>';
        }
        if ($extend_products->count()) {
            $product_repairs_table .= '<table style="width: 100%;">';
            $product_repairs_table .= '<thead>
                    <tr>
                        <td style="text-align: left; border: 1px solid black;" colspan="8"><b>'.$strTitleExtend.' - DANH MỤC THIẾT BỊ CẦN BẢO DƯỠNG</b></td>
                    </tr>
                    <tr>

                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 40%"><b>Nội dung công việc</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>ĐVT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>SL</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 180px"><b>Đơn giá bán</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 180px"><b>Thành tiền</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 180px"><b>Chiết khấu</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 180px"><b>Thành tiền sau chiết khấu</b></td>
                    </tr>
                </thead>
                <tbody>'
                .$extend_products_table_data.
                '</tbody>';
            $product_repairs_table .= '</table>';
        }


        // C - HÀNG HÓA
        $merchandises_table = '';
        $merchandises_table_data = '';
        $merchandises = $object->merchandises;

        if($merchandises->count()) {
            $merchandises_table = '<tr>
                <td style="text-align: center; border: 1px solid black; margin-top: 10px"><b>'.$strTitle[$str].'. </b></td>
                <td style="text-align: left; border: 1px solid black" colspan="7"><b>HÀNG HÓA</b></td>
            </tr>';
            $str += 1;
        }

        $total_cost_merchandises = 0;
        foreach ($merchandises as $indexMerchandise => $merchandise) {
            $merchandises_table_data .= '<tr>';
            $merchandises_table_data .= '<td style="text-align: center; border: 1px solid black">'.($indexMerchandise + 1).'</td>';
            $merchandises_table_data .= '<td style="word-break: break-word; text-align: left; border: 1px solid black">
                <b>'.($merchandise->product_name).' </b><br>
                Model: '.($merchandise->model_name).' <br>
                Thương hiệu: '.($merchandise->brand_name).' <br>
                Xuất xứ: '.($merchandise->origin_name).' <br>
                </td>';

            $merchandises_table_data .= '<td style="text-align: center; border: 1px solid black">'.($merchandise->unit_name).'</td>';
            $merchandises_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($merchandise->qty).'</td>';
            $merchandises_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($merchandise->price).'</td>';
            $merchandises_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($merchandise->amount).'</td>';
            $merchandises_table_data .= '<td style="text-align: center; border: 1px solid black">'.($merchandise->fancy_gallery).'</td>';
            $merchandises_table_data .= '</tr>';

            $total_cost_merchandises += $merchandise->amount;

        }
        $merchandises_table_data .= '<tr>';
        $merchandises_table_data .= '<td colspan="5" style="text-align: center; border: 1px solid black; font-weight: bold">Tổng cộng</td>';
        $merchandises_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($total_cost_merchandises).'</td>';
        $merchandises_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold"></td>';
        $merchandises_table_data .= '</tr>';

        if($merchandises->count()) {
            $merchandises_table .= '<table style="width: 100%">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 50px"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 50%"><b>Tên dụng cụ vật tư</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>ĐVT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>SL</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 180px"><b>Đơn giá</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 180px"><b>Thành tiền</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 180px"><b>Ảnh</b></td>
                    </tr>
                </thead>
                <tbody>'
                    .$merchandises_table_data.
                    '</tbody>
            </table>';
        }


        // D - CHI PHÍ KHÁC
        $const_costs = [
            1 => "Chi phí đi lại (phương tiện đi lại + ăn uống, ...)",
            2 => "Chi phí lưu trú",
            3 => "Chi phí làm thêm ngoài giờ, ngày nghỉ, lễ",
            4 => "Chi phí khác",
            5 => "Chi phí vận chuyển"
        ];


        $other_cost_table_data = '';
        $delivery_cost_table_data = '';
        $checkOtherCost = false;

        if(count($otherCosts)) {
            $checkOtherCost = true;
            foreach ($otherCosts as $keyOtherCost => $otherCost) {
                if($otherCost->warranty_price <= 0 && $otherCost->free_price <= 0  && $otherCost->not_free_price <= 0) {
                    $checkOtherCost = false;
                    break;
                }
            }
        }



        $checkOtherCost2 = false;
        if($deliveryCosts->count()) {
            $checkOtherCost2 = true;

            foreach ($deliveryCosts as $keyOtherCost => $deliveryCost) {
                if($deliveryCost->warranty_price <= 0 && $deliveryCost->free_price <= 0 && $deliveryCost->not_free_price <= 0) {
                    $checkOtherCost2 = false;
                    break;
                }
            }
        }


        if($otherCosts->count()) {
            $otherCostPrice = 0;
            $otherCostWarrantyPrice = 0;
            $otherCostFreePrice = 0;
            $otherCostNotFreePrice = 0;
            $otherCostRepairPrice = 0;
            $otherCostTotalPrice = 0;

            if($checkOtherCost) {
                $sttOtherCost = 1;

                foreach ($otherCosts as $keyOtherCost => $otherCost) {
                    $other_cost_table_data .= '<tr>';
                    $other_cost_table_data .= '<td style="text-align: center; border: 1px solid black">'.$sttOtherCost.'</td>';
                    $other_cost_table_data .= '<td style="text-align: left; border: 1px solid black">'.$const_costs[$otherCost->cost_id].'</td>';
                    $other_cost_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($otherCost->price).'</td>';

                    $other_cost_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($otherCost->warranty_price).'</td>';
                    $other_cost_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($otherCost->free_price).'</td>';
                    $other_cost_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($otherCost->not_free_price).'</td>';


                    $other_cost_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($otherCost->repair_price).'</td>';
                    $other_cost_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($otherCost->total_price).'</td>';
                    $other_cost_table_data .= '<td style="text-align: center; border: 1px solid black">'.($otherCost->note).'</td>';
                    $other_cost_table_data .= '</tr>';
                    $otherCostPrice += $otherCost->price;
                    $otherCostWarrantyPrice += $otherCost->warranty_price;
                    $otherCostFreePrice += $otherCost->free_price;
                    $otherCostNotFreePrice += $otherCost->not_free_price;
                    $otherCostRepairPrice += $otherCost->repair_price;
                    $otherCostTotalPrice += $otherCost->total_price;
                    $sttOtherCost += 1;
                }

                $other_cost_table_data .= '<tr>';
                $other_cost_table_data .= '<td colspan="2" style="text-align: center; border: 1px solid black; font-weight: bold">Tổng cộng</td>';
                $other_cost_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($otherCostPrice).'</td>';
                $other_cost_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($otherCostWarrantyPrice).'</td>';
                $other_cost_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($otherCostFreePrice).'</td>';
                $other_cost_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($otherCostNotFreePrice).'</td>';
                $other_cost_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($otherCostRepairPrice).'</td>';
                $other_cost_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($otherCostTotalPrice).'</td>';
                $other_cost_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold"></td>';
                $other_cost_table_data .= '</tr>';
            } else {
                $sttOtherCost = 1;

                foreach ($otherCosts as $keyOtherCost => $otherCost) {
                    $other_cost_table_data .= '<tr>';
                    $other_cost_table_data .= '<td style="text-align: center; border: 1px solid black">'.$sttOtherCost.'</td>';
                    $other_cost_table_data .= '<td style="text-align: left; border: 1px solid black">'.$const_costs[$otherCost->cost_id].'</td>';
                    $other_cost_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($otherCost->price).'</td>';
                    $other_cost_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($otherCost->repair_price).'</td>';
                    $other_cost_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($otherCost->total_price).'</td>';
                    $other_cost_table_data .= '<td style="text-align: center; border: 1px solid black">'.($otherCost->note).'</td>';
                    $other_cost_table_data .= '</tr>';

                    $otherCostPrice += $otherCost->price;
                    $otherCostWarrantyPrice += $otherCost->warranty_price;
                    $otherCostFreePrice += $otherCost->free_price;
                    $otherCostNotFreePrice += $otherCost->not_free_price;
                    $otherCostRepairPrice += $otherCost->repair_price;
                    $otherCostTotalPrice += $otherCost->total_price;
                    $sttOtherCost += 1;
                }

                $other_cost_table_data .= '<tr>';
                $other_cost_table_data .= '<td colspan="2" style="text-align: center; border: 1px solid black; font-weight: bold">Tổng cộng</td>';
                $other_cost_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($otherCostPrice).'</td>';
                $other_cost_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($otherCostRepairPrice).'</td>';
                $other_cost_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($otherCostTotalPrice).'</td>';
                $other_cost_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold"></td>';
                $other_cost_table_data .= '</tr>';
            }
        }

        if($deliveryCosts->count()) {
            if($checkOtherCost2) {
                foreach ($deliveryCosts as $keyDeliveryCost => $deliveryCost) {
                    $delivery_cost_table_data .= '<tr>';
                    $delivery_cost_table_data .= '<td style="text-align: center; border: 1px solid black">'.($keyDeliveryCost + 1).'</td>';
                    $delivery_cost_table_data .= '<td style="text-align: left; border: 1px solid black">'.$const_costs[$deliveryCost->cost_id].'</td>';
                    $delivery_cost_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($deliveryCost->price).'</td>';

                    $delivery_cost_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($deliveryCost->warranty_price).'</td>';
                    $delivery_cost_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($deliveryCost->free_price).'</td>';
                    $delivery_cost_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($deliveryCost->not_free_price).'</td>';

                    $delivery_cost_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($deliveryCost->repair_price).'</td>';
                    $delivery_cost_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($deliveryCost->total_price).'</td>';
                    $delivery_cost_table_data .= '<td style="text-align: center; border: 1px solid black">'.($deliveryCost->note).'</td>';
                    $delivery_cost_table_data .= '</tr>';
                }
            } else {
                foreach ($deliveryCosts as $keyDeliveryCost => $deliveryCost) {
                    $delivery_cost_table_data .= '<tr>';
                    $delivery_cost_table_data .= '<td style="text-align: center; border: 1px solid black">'.($keyDeliveryCost + 1).'</td>';
                    $delivery_cost_table_data .= '<td style="text-align: left; border: 1px solid black">'.$const_costs[$deliveryCost->cost_id].'</td>';
                    $delivery_cost_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($deliveryCost->price).'</td>';

                    $delivery_cost_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($deliveryCost->repair_price).'</td>';
                    $delivery_cost_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($deliveryCost->total_price).'</td>';
                    $delivery_cost_table_data .= '<td style="text-align: center; border: 1px solid black">'.($deliveryCost->note).'</td>';
                    $delivery_cost_table_data .= '</tr>';
                }
            }
        }

        $other_costs_table = '';
        if($otherCosts->count()) {
            if($checkOtherCost) {
                $other_costs_table .= '<tr>
                    <td style="text-align: center; border: 1px solid black; margin-top: 10px"><b>'.$strTitle[$str].'. </b></td>
                    <td style="text-align: left; border: 1px solid black" colspan="7"><b>CHI PHÍ KHÁC</b></td>
                </tr>';
                $other_costs_table .= '<table style="width: 100%">
                    <thead>
                    <tr>
                    <td style="text-align: left; border: 1px solid black;" colspan="9"><b>I - CÁC KHOẢN CHI PHÍ LIÊN QUAN</b></td>
                    </tr>
                        <tr>
                            <td style="text-align: center; border: 1px solid black; width: 50px" rowspan="2"><b>STT</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 45%" rowspan="2"><b>Tên chi phí</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Giá trị</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 90px" colspan="3"><b>Chi phí cho bảo hành</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 180px" rowspan="2"><b>Chi phí cho SC - BD</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 180px" rowspan="2"><b>Khách hàng phải trả</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 180px" rowspan="2"><b>Ghi chú</b></td>
                        </tr>
                        <tr>
                            <td style="text-align: center; border: 1px solid black">Cho bảo hành</td>
                            <td style="text-align: center; border: 1px solid black">Miễn phí</td>
                            <td style="text-align: center; border: 1px solid black">Trả phí</td>
                        </tr>
                    </thead>
                    <tbody>'
                    .$other_cost_table_data.
                    '</tbody> ';
                $other_costs_table .= '</table>';
            } else {
                $other_costs_table .= '<tr>
                    <td style="text-align: center; border: 1px solid black; margin-top: 10px"><b>'.$strTitle[$str].'. </b></td>
                    <td style="text-align: left; border: 1px solid black" colspan="7"><b>CHI PHÍ KHÁC</b></td>
                </tr>';
                $other_costs_table .= '<table style="width: 100%">
                    <thead>
                    <tr>
                    <td style="text-align: left; border: 1px solid black;" colspan="6"><b>I - CÁC KHOẢN CHI PHÍ LIÊN QUAN</b></td>
                    </tr>
                        <tr>
                            <td style="text-align: center; border: 1px solid black; width: 50px" rowspan="2"><b>STT</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 45%" rowspan="2"><b>Tên chi phí</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Giá trị</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 180px" rowspan="2"><b>Chi phí cho SC - BD</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 180px" rowspan="2"><b>Khách hàng phải trả</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 180px" rowspan="2"><b>Ghi chú</b></td>
                        </tr>

                    </thead>
                    <tbody>'
                    .$other_cost_table_data.
                    '</tbody> ';
                $other_costs_table .= '</table>';
            }

            $str += 1;
        } else {
            $other_costs_table .= '';
        }

        if($deliveryCosts->count()) {
            if($checkOtherCost2) {
                $other_costs_table2 = '<table style="width: 100%">';
                $other_costs_table2 .= ' <thead>
                    <tr>
                    <td style="text-align: left; border: 1px solid black;" colspan="9"><b>II - CHI PHÍ VẬN CHUYỂN THIẾT BỊ VẬT TƯ/b></td>
                    </tr>
                        <tr>
                            <td style="text-align: center; border: 1px solid black; width: 50px" rowspan="2"><b>STT</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 45%" rowspan="2"><b>Tên chi phí</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Giá trị</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 90px" colspan="3"><b>Chi phí cho bảo hành</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 180px" rowspan="2"><b>Chi phí cho SC - BD</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 180px" rowspan="2"><b>Khách hàng phải trả</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 180px" rowspan="2"><b>Ghi chú</b></td>
                        </tr>
                        <tr>
                            <td style="text-align: center; border: 1px solid black">Cho bảo hành</td>
                            <td style="text-align: center; border: 1px solid black">Miễn phí</td>
                            <td style="text-align: center; border: 1px solid black">Trả phí</td>
                        </tr>
                    </thead>
                    <tbody>'
                    .$delivery_cost_table_data.
                    '</tbody>
                </table>';

            } else {
                $other_costs_table2 = '<table style="width: 100%">';
                $other_costs_table2 .= ' <thead>
                    <tr>
                    <td style="text-align: left; border: 1px solid black;" colspan="6"><b>II - CHI PHÍ VẬN CHUYỂN THIẾT BỊ VẬT TƯ</td>
                    </tr>
                        <tr>
                            <td style="text-align: center; border: 1px solid black; width: 50px" rowspan="2"><b>STT</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 45%" rowspan="2"><b>Tên chi phí</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Giá trị</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 180px" rowspan="2"><b>Chi phí cho SC - BD</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 180px" rowspan="2"><b>Khách hàng phải trả</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 180px" rowspan="2"><b>Ghi chú</b></td>
                        </tr>
                    </thead>
                    <tbody>'
                    .$delivery_cost_table_data.
                    '</tbody>
                </table>';
            }
        }else {
            $other_costs_table2 = '';
        }

        if ($type == 'contract_2' || $type == 2) {
            // E - TỔNG HỢP BÁO GIÁ

        $total_cost_warranty_table_data = '';
        $total_cost_repairs_table_data = '';


        $amount_engineering_work_warranty = $object->product_warrantys->sum('total_sell_engineering_work');
        $amount_engineering_work_discount_warranty = $object->product_warrantys->sum('discount_cost');
        $amount_engineering_work_after_discount_warranty = $amount_engineering_work_warranty - $amount_engineering_work_discount_warranty;

        $amount_cost_service_warranty = $object->product_warrantys->sum(function ($val) {
            return $val->choose_services->sum('total_sell_price');
        });
        $amount_cost_service_discount_warranty = $object->product_warrantys->sum(function ($val) {
            return $val->choose_services->sum('discount_cost');
        });
        $amount_cost_service_after_discount_warranty = $amount_cost_service_warranty - $amount_cost_service_discount_warranty;

        $amount_cost_product_warranty = $object->product_warrantys->sum(function ($val) {
            return $val->choose_product_items->sum('total_sell_price');
        });
        $amount_cost_product_discount_warranty = $object->product_warrantys->sum(function ($val) {
            return $val->choose_product_items->sum('discount_cost');
        });
        $amount_cost_product_after_discount_warranty = $amount_cost_product_warranty - $amount_cost_product_discount_warranty;

        $amount_oc_cost_warranty = $otherCosts->sum('warranty_price');
        $amount_oc_discount_warranty = $otherCosts->sum('free_price');
        $amount_oc_after_discount_warranty = $amount_oc_cost_warranty - $amount_oc_discount_warranty;

        $amount_dc_cost_warranty = $deliveryCosts->sum('warranty_price');
        $amount_dc_discount_warranty = $deliveryCosts->sum('free_price');
        $amount_dc_after_discount_warranty = $amount_dc_cost_warranty - $amount_dc_discount_warranty;

        $tong_thanh_tien_bao_hanh = $amount_engineering_work_warranty + $amount_cost_service_warranty + $amount_cost_product_warranty;
        $tong_chi_phi_bao_hanh = $amount_engineering_work_discount_warranty + $amount_cost_service_discount_warranty + $amount_cost_product_discount_warranty;
        $tong_phai_thanh_toan_bao_hanh = $amount_engineering_work_after_discount_warranty + $amount_cost_service_after_discount_warranty + $amount_cost_product_after_discount_warranty;



        $total_cost_warranty_table_data .= '<tr>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">1</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: left; border: 1px solid black; font-weight: bold">Tổng chi phí bảo hành</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.number_format($amount_engineering_work_warranty + $amount_cost_service_warranty + $amount_cost_product_warranty ).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.number_format($amount_engineering_work_discount_warranty + $amount_cost_service_discount_warranty + $amount_cost_product_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.number_format($amount_engineering_work_after_discount_warranty + $amount_cost_service_after_discount_warranty + $amount_cost_product_after_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '</tr>';

        $total_cost_warranty_table_data .= '<tr>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">1.1</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">Công kiểm tra sửa chữa</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($amount_engineering_work_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($amount_engineering_work_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($amount_engineering_work_after_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '</tr>';

        $total_cost_warranty_table_data .= '<tr>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">1.2</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">Chi phí dịch vụ</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($amount_cost_service_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($amount_cost_service_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($amount_cost_service_after_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '</tr>';

        $total_cost_warranty_table_data .= '<tr>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">1.3</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">Chi phí vật tư</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($amount_cost_product_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($amount_cost_product_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($amount_cost_product_after_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '</tr>';

        $total_cost_warranty_table_data .= '<tr>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">2</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">Chi phí khác phải trả</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.number_format($amount_oc_cost_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.number_format($amount_oc_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.number_format($amount_oc_after_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '</tr>';

        $total_cost_warranty_table_data .= '<tr>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">3</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">Chi phí vận chuyển</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.number_format($amount_dc_cost_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.number_format($amount_dc_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.number_format($amount_dc_after_discount_warranty).'</td>';
        $total_cost_warranty_table_data .= '</tr>';

        $amount_cost_service_repair = 0;
        $amount_cost_service_discount_repair = 0;

        $total_product_cost_after_extra = 0;
        $total_product_cost_after_discount = 0;
        foreach ($object->product_repairs as $product_repair) {
            $total_service_cost = $product_repair->choose_services->sum('total_sell_price');
            $total_service_discount = $product_repair->choose_services->sum(function ($item) {
                return $item->sale_percent * $item->total_sell_price / 100;
            });
            $total_service_after_discount = $product_repair->choose_services->sum(function ($item) use ($company_user) {
                $sale_percent = $item->sale_percent;

                return $item->total_sell_price - ($sale_percent * $item->total_sell_price / 100);
            });

            $total_product_cost = $product_repair->choose_product_items->sum('total_sell_price');
            $total_product_discount = $product_repair->choose_product_items->sum(function ($item) {
                return $item->sale_percent * $item->total_sell_price / 100;
            });

            $total_product_after_discount = $product_repair->choose_product_items->sum(function ($item) {
                return $item->total_sell_price - ($item->sale_percent * $item->total_sell_price / 100);
            });

            $amount_cost_service_repair += $total_service_cost;
            $amount_cost_service_discount_repair += $total_service_discount;

            $total_product_cost_after_extra += $total_product_cost;
            $total_product_cost_after_discount += $total_product_discount;

        }

        $amount_work_maintain = 0;
        $sttTotal = 1;

        if ($tong_thanh_tien_bao_hanh != 0 || $tong_chi_phi_bao_hanh != 0 || $tong_phai_thanh_toan_bao_hanh != 0) {
            $total_cost_repairs_table_data .= '<tr>';
            $total_cost_repairs_table_data .= '<td style="text-align: center; border: 1px solid black">'.$sttTotal.'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: left; word-break: break-word; font-weight: bold">Bảo hành</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($tong_thanh_tien_bao_hanh).'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($tong_chi_phi_bao_hanh).'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($tong_phai_thanh_toan_bao_hanh).'</td>';
            $total_cost_repairs_table_data .= '</tr>';

            $sttTotal += 1;
        }

        if ($totalPrice != 0 || $totalTpCostDiscount != 0 || $totalCostAfterDiscount != 0) {
            $total_cost_repairs_table_data .= '<tr>';
            $total_cost_repairs_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.$sttTotal.'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: left; word-break: break-word; font-weight: bold">Tổng chi phí sửa chữa</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($totalPrice).'</td>';


            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($totalTpCostDiscount).'</td>';


            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($totalCostAfterDiscount).'</td>';
            $total_cost_repairs_table_data .= '</tr>';

            $sttTotal += 1;
        }

        $amount_work_maintain = 0;
        $amount_work_discount_maintain = 0;
        $amount_product_maintain = 0;
        $amount_product_discount_maintain = 0;

        foreach ($object->extend_products as $extend_product) {
            foreach ($extend_product->services as $extend_product_service) {
                $amount_work_maintain += $extend_product_service->price * $extend_product_service->quantity;

                foreach ($extend_product_service->products as $product) {
                    $sale_percent = $product->sale_percent;

                    $amount_product_maintain += $product->price * $product->qty;

                    $amount_product_discount_maintain +=
                        (($product->price * $product->qty) -
                            ($product->price - ($product->price * $sale_percent / 100)) * $product->qty )  ;
                }

                $sale_percent = $extend_product_service->sale_percent;

                $amount_work_discount_maintain +=
                    (($extend_product_service->price * $extend_product_service->quantity) -
                        ($extend_product_service->price - ($extend_product_service->price * $sale_percent / 100)) * $extend_product_service->quantity )  ;

            }
        }

        $tong_thanh_tien_sua_chua = $totalPrice;
        $tong_thanh_tien_bao_duong = $totalPriceBaoHanh;

        if ($totalPriceBaoHanh != 0 || $totalTpDiscountBaoHanh != 0 || $totalAfterDiscountBaoHanh != 0) {
            $total_cost_repairs_table_data .= '<tr>';
            $total_cost_repairs_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.$sttTotal.'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: left; word-break: break-word; font-weight: bold">Tổng chi phí bảo dưỡng</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($totalPriceBaoHanh).'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($totalTpDiscountBaoHanh).'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($totalAfterDiscountBaoHanh).'</td>';
            $total_cost_repairs_table_data .= '</tr>';

            $sttTotal += 1;

        }

        if ($total_cost_merchandises != 0) {
            $total_cost_repairs_table_data .= '<tr>';
            $total_cost_repairs_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold;">'.$sttTotal.'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: left; word-break: break-word; font-weight: bold;">Hàng hóa bán</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold;">'.number_format($total_cost_merchandises).'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold;">0</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold;">'.number_format($total_cost_merchandises).'</td>';
            $total_cost_repairs_table_data .= '</tr>';

            $sttTotal += 1;

        }

        $other_costs = $object->costs->filter(function ($c) {
            return $c->cost_id != 5 ;
        });

        $total_other_costs = $other_costs->sum('repair_price');
        $amount_dc_cost_repair_maintain =  $deliveryCosts->sum('repair_price');
        if ($total_other_costs != 0 ) {
            $total_cost_repairs_table_data .= '<tr>';
            $total_cost_repairs_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.$sttTotal.'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: left; word-break: break-word; font-weight: bold">Các khoản chi phí liên quan</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($total_other_costs).'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">0</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($total_other_costs).'</td>';
            $total_cost_repairs_table_data .= '</tr>';

            $sttTotal += 1;

        }

        if ($amount_dc_cost_repair_maintain != 0) {
            $total_cost_repairs_table_data .= '<tr>';
            $total_cost_repairs_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.$sttTotal.'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: left; word-break: break-word; font-weight: bold">Chi phí vận chuyển</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($amount_dc_cost_repair_maintain).'</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">0</td>';
            $total_cost_repairs_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($amount_dc_cost_repair_maintain).'</td>';
            $total_cost_repairs_table_data .= '</tr>';

            $sttTotal += 1;

        }

        $summary_cost_quotation_table_data = '';

        $thanh_tien = $tong_thanh_tien_sua_chua + $tong_thanh_tien_bao_duong + $total_other_costs + $amount_dc_cost_repair_maintain + $tong_thanh_tien_bao_hanh + $total_cost_merchandises;
        $tong_giam_gia = $totalTpCostDiscount + $totalTpDiscountBaoHanh + $tong_chi_phi_bao_hanh;
        $tong_phai_thanh_toan = $totalCostAfterDiscount + $totalAfterDiscountBaoHanh + $total_other_costs + $amount_dc_cost_repair_maintain + $tong_phai_thanh_toan_bao_hanh + $total_cost_merchandises;
        $summary_cost_quotation_table_data .= '<tr>';
        $summary_cost_quotation_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
        $summary_cost_quotation_table_data .= '<td style="text-align: left; border: 1px solid black; font-weight: bold">Thành tiền</td>';
        $summary_cost_quotation_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($thanh_tien).'</td>';
        $summary_cost_quotation_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($tong_giam_gia).'</td>';
        $summary_cost_quotation_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($tong_phai_thanh_toan).'</td>';
        $summary_cost_quotation_table_data .= '</tr>';

        $price_has_vat = $tong_phai_thanh_toan * $object->vat_percent / 100;

        $price_after_vat = $tong_phai_thanh_toan + $price_has_vat;

        if ($object->vat_percent != 0 || $object->vat_cost != 0) {
            $summary_cost_quotation_table_data .= '<tr>';
            $summary_cost_quotation_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
            $summary_cost_quotation_table_data .= '<td style="text-align: left; border: 1px solid black; font-weight: bold">VAT ( '.number_format($object->vat_percent).'% )</td>';
            $summary_cost_quotation_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold"></td>';
            $summary_cost_quotation_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold"></td>';
            $summary_cost_quotation_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($price_has_vat).'</td>';
            $summary_cost_quotation_table_data .= '</tr>';
        }

        $summary_cost_quotation_table_data .= '<tr>';
        $summary_cost_quotation_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
        $summary_cost_quotation_table_data .= '<td style="text-align: left; border: 1px solid black; font-weight: bold">Tổng thanh toán</td>';
        $summary_cost_quotation_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold"></td>';
        $summary_cost_quotation_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold"></td>';
        $summary_cost_quotation_table_data .= '<td style="text-align: right; border: 1px solid black; font-weight: bold">'.number_format($price_after_vat).'</td>';
        $summary_cost_quotation_table_data .= '</tr>';

        $summary_cost_quotation_table_data .= '<tr>';
        $summary_cost_quotation_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
        $summary_cost_quotation_table_data .= '<td style="text-align: left; border: 1px solid black; font-weight: bold" colspan="4">Bằng chữ : '.ucfirst(convertNumberToWords(round($price_after_vat), false)).' đồng</td>';
        $summary_cost_quotation_table_data .= '</tr>';

        $total_cost_table = '<tr>
                                <td style="text-align: center; border: 1px solid black; margin-top: 10px"><b>'.$strTitle[$str].' . </b></td>
                                <td style="text-align: left; border: 1px solid black" colspan="7"><b>TỔNG HỢP BÁO GIÁ</b></td>
                            </tr>';
        $total_cost_table .= '<table style="width: 100%">
                                <thead>
                                    <tr>
                                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                                        <td style="text-align: center; border: 1px solid black; width: 40%" ><b>Hạng mục chi phí</b></td>
                                        <td style="text-align: center; border: 1px solid black; width: 180px" ><b>Thành tiền</b></td>
                                        <td style="text-align: center; border: 1px solid black; width: 180px" ><b>Giảm giá</b></td>
                                        <td style="text-align: center; border: 1px solid black; width: 180px" ><b>Phải thanh toán</b></td>

                                    </tr>
                                </thead>
                                <tbody>'
                                    .$total_cost_repairs_table_data
                                    .$summary_cost_quotation_table_data.
                                '</tbody>
                            </table>';
        }

        if ($type == 'contract_1') {
            return $product_warrantys_table . '<br>'. ($product_repairs_table != '' ? $product_repairs_table .  '<br>' : '') . ($merchandises_table != '' ? $merchandises_table .  '<br>' : '') . ($other_costs_table != '' ? $other_costs_table . '<br>' : '') . $other_costs_table2;
        }
        if ($type == 'contract_2' || $type == 2) {
            return $product_warrantys_table . '<br>'. ($product_repairs_table != '' ? $product_repairs_table .  '<br>' : '') . ($merchandises_table != '' ? $merchandises_table .  '<br>' : '') . ($other_costs_table != '' ? $other_costs_table . '<br>' : '') . ($other_costs_table2 != '' ? $other_costs_table2 . '<br>' : '') . $total_cost_table;
        }
    }


    public function getTableListWrInfomationRequest($objects) {

        $table = '';

        foreach ($objects as $index => $object) {
            $warranty_repair_request = $object->warranty_repair_request;

            $status = array_find_el(WrServiceQuotation::STATUSES, function($el) use ($object) {
                return $el['id'] == $object->status;
            })['name'];

            $strCustomer = $object->customer->code. ' - ' .$object->customer_name . '<br>' . 'Địa chỉ sửa chữa: ' .$object->delivery_place;
            $table .= '<tr>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.($index + 1).'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.($object->code).'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.($object->warranty_repair_handle_request->code ?? '').'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.($strCustomer).'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.($warranty_repair_request ? $warranty_repair_request->employee_create->info->fullname : null ).'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.($warranty_repair_request ? Carbon::parse($warranty_repair_request->created_at)->format('d/m/Y') : null ).'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.($object->employee_create->info->fullname).'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.(Carbon::parse($object->created_at)->format('d/m/Y')).'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.$status.'</td>';
            $table .= '</tr>';
        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                <td style="text-align: center; border: 1px solid black; width: 180px"><b>Số phiếu</b></td>
                <td style="text-align: center; border: 1px solid black; width: 180px"><b>Phiếu xử lý</b></td>
                <td style="text-align: center; border: 1px solid black; width: 250px"><b>Khách hàng</b></td>
                <td style="text-align: center; border: 1px solid black; width: 180px"><b>Người yêu cầu</b></td>
                <td style="text-align: center; border: 1px solid black; width: 180px"><b>Ngày nhận yêu cầu</b></td>
                <td style="text-align: center; border: 1px solid black; width: 180px"><b>Người lập</b></td>
                <td style="text-align: center; border: 1px solid black; width: 180px"><b>Ngày lập</b></td>
                <td style="text-align: center; border: 1px solid black; width: 180px"><b>Trạng thái</b></td>
            </tr>
            ' . $table . '

            </tbody>
        </table>';

        return $result;
    }

    public function getPrintDataCheckListServiceQuotation($service)
    {
        $data = '';
        $ser = Service::findOrFail($service->service_id);
        $service_maintains = $ser->maintains;

        $rowLevels = '';
        $tdLevels = '';

        $tdLevels .= '<td style="text-align: center" colspan="1"><b>Cấp bảo dưỡng</b></td>';
        $rowLevels .= '<td style="text-align: center"">' . $service->level_name . '</td>';

        foreach ($service_maintains as $index => $val) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td style="vertical-align: top">' . $val->name . '</td>';
            $data = $data . '<td style="vertical-align: top; text-align: center">' . $val->quantity . '</td>';

            $service_maintains_levels = ServiceMaintainLevel::query()->whereIn('service_maintain_id',
                $service_maintains->pluck('id')->toArray())
                ->where('level_id', $service->level_id);

            foreach ($service_maintains_levels->where('service_maintain_id', $val->id)->get()
                        ->groupBy('level_id') as $maintainLevel) {
                $stringNote = NoteMaintenance::query()
                    ->whereIn('id', $maintainLevel->pluck('note_maintenance_id'))
                    ->get()->implode('key_name', ', ');

                $data = $data . '<td style="vertical-align: top; text-align: center">' . $stringNote . '</td>';
            }

            $data = $data . '<td style="vertical-align: top"> </td>';
            $data = $data . '<td style="vertical-align: top"> </td>';
            $data = $data . '<td style="vertical-align: top; width: 20%"> </td>';

            $data = $data . '</td>';
            $data = $data . '</tr>';
        }

        $data = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center" rowspan="2"><b>Nội dung kiểm tra bảo dưỡng</b></td>
                    <td style="text-align: center" rowspan="2"><b>SL</b></td>
                    ' . $tdLevels . '
                    <td style="text-align: center" colspan="2"><b>Kiểm tra</b></td>
                    <td style="text-align: center" rowspan="2"><b>Ghi chú</b></td>
                </tr>

                <tr>
                ' . $rowLevels . '
                <td style="text-align: center; width: 8%">Có</td>
                <td style="text-align: center; width: 8%"">Không</td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';

        $result['GHI_CHU'] = self::getNote();

        $noteService = $service->note;

        if ($noteService) {
            $data .= '<br><br> <span style="font-size: 19px">Ghi chú: ' . $noteService . '</span><br>' . $result['GHI_CHU'];
        } else {
            $data .= $result['GHI_CHU'];
        }

        return $data;
    }

    public static function getNote()
    {
        $data = '';
        $notes = NoteMaintenance::query()->get();

        foreach ($notes as $index => $val) {
            $data .= '<span style="font-size:15px">' . ($index + 1) . '. ' . $val->key_name . ' - ' . $val->name . '</span> <br>';
        }

        $data .= '<br><span style="font-size:16px">- Nội dung đề xuất:
.................................................................................................................................................................................................
.................................................................................................................................................................................................
.................................................................................................................................................................................................
</span><br>';

        $data .= '<br><table cellpadding="1" cellspacing="1" class="block no-border" style="width:827px">
    <tbody>
        <tr style="width:100%">
            <td style="width:20%; text-align: center; "><span style="font-family:Times New Roman,serif; font-size:14px">KỸ THUẬT VIÊN</span></td>
            <td style="width:20%"></td>
            <td style="width:20%"></td>
            <td style="width:20%"></td>
            <td style="width:20%; text-align: center;"><span style="font-family:Times New Roman,serif; font-size:14px">KHÁCH HÀNG</span></td>
        </tr>

        <tr style="width:100%">
            <td style="width:20%; text-align: center"><span style="font-family:Times New Roman,serif; font-size:16px;">(ký ghi rõ họ tên)</span></td>
            <td style="width:20%"></td>
            <td style="width:20%"></td>
            <td style="width:20%"></td>
            <td style="width:20%;text-align: center"><span style="font-family:Times New Roman,serif; font-size:16px; ">(ký ghi rõ họ tên)</span></td>
        </tr>
    </tbody>
</table>';

        return '<br>' . $data;
    }
}
