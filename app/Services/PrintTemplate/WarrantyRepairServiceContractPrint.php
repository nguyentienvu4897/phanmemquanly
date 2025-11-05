<?php

namespace App\Services\PrintTemplate;

use App\Contract;
use App\Employee;
use App\Model\Accounting\Cost;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Common\Role;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Sale\Customer;
use App\Model\Sale\CustomerDemand;
use App\Model\Sale\CustomerDeputy;
use App\Quotation;
use Carbon\Carbon;
use App\Model\Sale\Firm\Quotation\FirmQuotationComboGroupOptionProduct;
use Illuminate\Support\Facades\Auth;

class WarrantyRepairServiceContractPrint {

    public function getDataPrint($object, $type = null) {
        $companyAccount = CompanyAccount::query()->where('account_number', $object->company_account_number)->first();

        $result['SO_HOP_DONG'] = $object->code;
        $result['SO_BAO_GIA'] = $object->wr_service_quotation->code;
        $result['KHACH_HANG'] = $object->customer_name;
        $result['NGUOI_DAI_DIEN'] = $object->customer_deputy_name;
        $result['STK_CONG_TY'] = $companyAccount ? ($companyAccount->account_number . ' - ' . ucfirst(mb_strtolower($companyAccount->bank_name, 'UTF-8')) . ' - ' . ucfirst(mb_strtolower($companyAccount->bank_branch, 'UTF-8'))) : '';
        // $result['DON_VI'] = $object->customer->customer_type == 1 ? $object->getGaraName() : $object->customer_name;
        $result['DIEN_THOAI_KHACH_HANG'] = $object->customer_contact_phones;
        $result['DIA_CHI_KHACH_HANG'] = $object->customer_address;
        $result['DIA_CHI_SUA_CHUA'] = $object->delivery_place;
        $result['STK_KHACH_HANG'] = $object->customer_account_number;
        $result['TEN_TAI_KHOAN_KHACH_HANG'] = $object->customer_account_name;
        $result['NGAN_HANG_KHACH_HANG'] = $object->customer_bank_name;
        $result['DIA_CHI_NGAN_HANG'] = $object->customer_bank_province;
        $result['CHI_NHANH_NGAN_HANG_KHACH_HANG'] = $object->customer_bank_branch;
        $result['CHI_TIET_HOP_DONG'] = $this->getTable($object);
        $result['CMND_KHACH_HANG'] = $object->customer_identity_card_number;
        $result['MST_KHACH_HANG'] = $object->customer_tax_code;
        $result['CHU_TK'] = $companyAccount->account_name ?? '';
        $result['NGAN_HANG_CONG_TY'] = $companyAccount ? ucfirst(mb_strtolower($companyAccount->bank_name, 'UTF-8')) : '';
        $result['TK_CONG_TY'] = $companyAccount ? ucfirst(mb_strtolower($companyAccount->account_number, 'UTF-8')) : '';
        $result['NGUOI_LAP'] = $object->employee_create->info->fullname;
        $result['NGUOI_DAI_DIEN_CONG_TY'] = $object->signer_id ? Employee::query()->find($object->signer_id)->info->fullname : '';
        $result['CHUC_VU_NGUOI_DAI_DIEN_CONG_TY'] = $object->signer_role_id ? Role::query()->find($object->signer_role_id)->name : '';
        $result['SDT_NGUOI_LAP'] = $object->employee_create->info->telephone;
        $result['EMAIL_NGUOI_LAP'] = $object->employee_create->info->email;
        $result['TEN_CONG_TY'] = Auth::user()->info->company->name;
        $result['DIA_CHI_CONG_TY'] = Auth::user()->info->company->address;
        $result['SDT_CONG_TY'] = Auth::user()->info->company->phone;
        $result['MST_CONG_TY'] = Auth::user()->info->company->tax_code;
//
        $result['HEADER'] = $object->employee_create->info->company->header;
//        $result['HIEU_LUC_BAO_GIA'] = date('d-m-Y', strtotime($object->created_at) + $object->date_of_entering*24*60*60);
        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');
        $result['THANH_TOAN'] = $this->getPaymentPrintAttribute($object);

        return $result;
    }

    public function getTable($object) {
        $strTitle = [
            1  => 'A',
            2  => 'B',
            3  => 'C',
            4  => 'D',
            5  => 'E'
        ];
        $str = 1;

        // A- DICH VU SUA CHUA
        $product_repairs_table = '';
        if ($object->product_repairs->count() > 0 || $object->product_warrantys->count() > 0 || $object->extend_products->count() > 0) {
            $product_repairs_table .= '<tr>
                    <td style="text-align: center; border: 1px solid black"><b>'.$strTitle[$str].'- DỊCH VỤ SỬA CHỮA BẢO HÀNH</b></td>
                </tr>';
            $str += 1;
        }
        $product_warrantys_table_data = '';
        $product_extends_table_data = '';

        $typeText = [
            'tp' => 'Tân Phát',
            'tpc' => 'Tân Phát CC',
            'ncck' => 'Nhà cung cấp khác',
            'new' => '',
        ];

        // (A)I. DICH VU SUA CHUA BAO HANH
        foreach ($object->product_repairs as $indexProductRepair => $productRepair) {
            if($productRepair->product_no_sale_name) {
                $nameProductRepair = '<span style="font-weight: bold">'.$productRepair->product_no_sale_name .'</span><br>';
                $nameProductRepair .= '<b>Thiết bị tương đương: </b>'.$productRepair->product_name .'<br>';
                $nameProductRepair .= '<b>Thiết bị: </b>'.$typeText[$productRepair->type] .'<br>';
                $nameProductRepair .= '<b>Lỗi thiết bị: </b>'.$productRepair->device_error_name .'<br>';
            } else {
                $nameProductRepair = '<span style="font-weight: bold">'.$productRepair->product_name .'</span><br>';
                $nameProductRepair .= '<b>Thiết bị: </b>'.$typeText[$productRepair->type] .'<br>';
                $nameProductRepair .= '<b>Lỗi thiết bị: </b>'.$productRepair->device_error_name .'<br>';
            }

            $product_warrantys_table_data .= '<tr>';
            $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.($indexProductRepair + 1).'</td>';
            $product_warrantys_table_data .= '<td style="text-align: left; border: 1px solid black" colspan="8">'.$nameProductRepair.'</td>';
            $product_warrantys_table_data .= '</tr>';

            $product_warrantys_table_data .= '<tr>';
            $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.($indexProductRepair + 1).'.1</td>';
            $product_warrantys_table_data .= '<td style="text-align: left; border: 1px solid black; font-weight: bold">Công tháo lắp sửa chữa thiết bị</td>';
            $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
            $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($productRepair->engineering_work_qty).'</td>';
            $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($productRepair->price_after_extra).'</td>';
            $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($productRepair->amount_after_extra).'</td>';
            $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($productRepair->sale_percent).'</td>';
            $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($productRepair->amount_discount).'</td>';
            $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($productRepair->amount_after_discount).'</td>';


            // tổng thành tiền chi phí dịch vụ sau gửi
            $total_service_cost_after_extra = $productRepair->choose_services->sum('amount_after_extra');
            $total_service_cost_after_discount = $productRepair->choose_services->sum('amount_after_discount');
            $total_service_cost_discount = $total_service_cost_after_extra - $total_service_cost_after_discount;

            // danh sách dịch vụ
            if(!$total_service_cost_after_extra && !$total_service_cost_discount && !$total_service_cost_after_discount) {
                $indexChooseServices = '';
                $indexChooseProductItems = 2;
            } else {
                $indexChooseServices = 2;
                $indexChooseProductItems = 3;

                $product_warrantys_table_data .= '<tr>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.($indexProductRepair + 1).'.'.$indexChooseServices.'</td>';
                $product_warrantys_table_data .= '<td style="text-align: left; border: 1px solid black; font-weight: bold">Danh sách dịch vụ</td>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
                $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($total_service_cost_after_extra).'</td>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
                $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($total_service_cost_discount).'</td>';
                $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($total_service_cost_after_discount).'</td>';
                $product_warrantys_table_data .= '</tr>';

                foreach ($productRepair->choose_services as $indexChooseService => $choose_service) {
                    $product_warrantys_table_data .= '<tr>';
                    $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black;">'.($indexProductRepair + 1).'.'.$indexChooseServices.'.'.($indexChooseService + 1).'</td>';
                    $product_warrantys_table_data .= '<td style="text-align: left; border: 1px solid black;">'.$choose_service->cost_name.'</td>';
                    $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
                    $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($choose_service->quantity).'</td>';
                    $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($choose_service->price_after_extra).'</td>';
                    $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($choose_service->amount_after_extra).'</td>';
                    $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black">'.formatCurrency($choose_service->sale_percent).'</td>';
                    $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($choose_service->amount_discount).'</td>';
                    $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($choose_service->amount_after_discount).'</td>';
                    $product_warrantys_table_data .= '</tr>';
                }

            }

            // danh sách vật tư
            $total_product_cost_after_extra = $productRepair->choose_product_items->sum('amount_after_extra');
            $total_product_cost_after_discount = $productRepair->choose_product_items->sum('amount_after_discount');
            $total_product_cost_discount = $total_product_cost_after_extra - $total_product_cost_after_discount;

            if(!$total_product_cost_after_extra && !$total_product_cost_discount && !$total_product_cost_after_discount) {

            } else {
                $product_warrantys_table_data .= '<tr>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.($indexProductRepair + 1).'.'.$indexChooseProductItems.'</td>';
                $product_warrantys_table_data .= '<td style="text-align: left; border: 1px solid black; font-weight: bold">Danh sách vật tư</td>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black">'.formatCurrency($total_product_cost_after_extra).'</td>';
                $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black"></td>';
                $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($total_product_cost_discount).'</td>';
                $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($total_product_cost_after_discount).'</td>';
                $product_warrantys_table_data .= '</tr>';

                foreach ($productRepair->choose_product_items as $indexChooseProductItem => $choose_product_item) {
                    $product_warrantys_table_data .= '<tr>';
                    $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black;">'.($indexProductRepair + 1).'.'.$indexChooseProductItems.'.'.($indexChooseProductItem + 1).'</td>';
                    $product_warrantys_table_data .= '<td style="text-align: left; border: 1px solid black;">'.$choose_product_item->product_name.'</td>';
                    $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black;">'.$choose_product_item->unit_name.'</td>';
                    $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black">'.number_format($choose_product_item->quantity).'</td>';
                    $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($choose_product_item->price_after_extra).'</td>';
                    $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($choose_product_item->amount_after_extra).'</td>';
                    $product_warrantys_table_data .= '<td style="text-align: center; border: 1px solid black">'.formatCurrency($choose_product_item->sale_percent).'</td>';
                    $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($choose_product_item->amount_discount).'</td>';
                    $product_warrantys_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($choose_product_item->amount_after_discount).'</td>';
                    $product_warrantys_table_data .= '</tr>';
                }
            }
        }

        // (A)II. DANH MUC THIET BI CAN BAO DUONG
        foreach ($object->extend_products as $indexExtendProduct => $extend_product) {
            $nameProductExtend = '<span style="font-weight: bold">'.$extend_product->product_name .'</span><br>';
            $nameProductExtend .= 'Thiết bị: ' .$typeText[$extend_product->type];
            $product_extends_table_data .= '<tr>';
            $product_extends_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.($indexExtendProduct + 1).'</td>';
            $product_extends_table_data .= '<td style="text-align: left; border: 1px solid black" colspan="12">'.$nameProductExtend.'</td>';
            $product_extends_table_data .= '</tr>';


            foreach ($extend_product->services as $indexService => $service) {
                $product_extends_table_data .= '<tr>';
                $product_extends_table_data .= '<td style="text-align: center; border: 1px solid black; font-weight: bold">'.($indexExtendProduct + 1).'.'.($indexService + 1).'</td>';
                $product_extends_table_data .= '<td style="text-align: left; border: 1px solid black">'.$service->service_name. "(".$service->level_name.")".' </td>';
                $product_extends_table_data .= '<td style="text-align: center; border: 1px solid black">Gói</td>';
                $product_extends_table_data .= '<td style="text-align: center; border: 1px solid black">'.$service->quantity.'</td>';
                $product_extends_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($service->price_after_extra).'</td>';
                $product_extends_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($service->amount_after_extra).'</td>';
                $product_extends_table_data .= '<td style="text-align: right; border: 1px solid black">'.number_format($service->sale_percent).'</td>';
                $product_extends_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($service->amount_discount).'</td>';
                $product_extends_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($service->amount_after_discount).'</td>';
                $product_extends_table_data .= '</tr>';
            }
        }

        if ($object->product_repairs->count() > 0) {
            $product_repairs_table .= '<br><span>
                    <td style="text-align: center; border: 1px solid black"><b>I - Dịch vụ sữa chữa bảo hành</b></td>
                    </span><table style="width: 100%; font-size: 20px;">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 30px"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 380px"><b>Nội dung công việc</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>ĐVT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>SL</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Đơn giá</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Thành tiền</b></td>

                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>% Chiết khấu</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Tiền chiết khấu</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Thành tiền sau chiết khấu</b></td>
                    </tr>
                </thead>
                <tbody>'
                .$product_warrantys_table_data.
                '</tbody>
            </table>';
        }

        if ($object->extend_products->count()) {
            $product_repairs_table .= '<br><span>
                        <td style="text-align: center; border: 1px solid black"><b>II - Danh mục thiết bị cần bảo dưỡng</b></td>
                    </span><table style="width: 100%; font-size: 20px;">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 30px"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 380px"><b>Loại dịch vụ</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>ĐVT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>SL</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Đơn giá</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Thành tiền</b></td>

                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>% Chiết khấu</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Tiền chiết khấu</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Thành tiền sau chiết khấu</b></td>
                    </tr>
                </thead>
                <tbody>'
                .$product_extends_table_data.
                '</tbody>
            </table>';
        }

        // B- CHI PHI KHAC
        $costNames = [
            1 => "Chi phí đi lại (phương tiện đi lại + ăn uống, ...)",
            2 => "Chi phí lưu trú",
            3 => "Chi phí làm thêm ngoài giờ, ngày nghỉ, lễ",
            4 => "Chi phí khác",
            5 => "Chi phí vận chuyển"
        ];

        $otherCosts = $object->costs->filter(function ($cost) {
            return $cost->cost_id != 5 && $cost->repair_price > 0;
        });

        $deliveryCosts = $object->costs->filter(function ($cost) {
            return $cost->cost_id == 5 && $cost->repair_price > 0;
        });
        $other_costs_table = '';
        $other_costs_table_data = '';
        $delivery_costs_table_data = '';
        if ($otherCosts->count() > 0 || $deliveryCosts->count() > 0) {
            $other_costs_table .= '<tr>
                        <td style="text-align: center; border: 1px solid black"><b>'.$strTitle[$str].' - CHI PHÍ KHÁC</b></td>
                    </tr>';
            $str += 1;
        }

        foreach ($otherCosts as $indexOtherCost => $otherCost) {
            if($otherCost->repair_price || $otherCost->discount_value_repair || $otherCost->repair_price_before_vat) {
                $other_costs_table_data .= '<tr>';
                $other_costs_table_data .= '<td style="text-align: center; border: 1px solid black;">'.($indexOtherCost + 1).'</td>';
                $other_costs_table_data .= '<td style="text-align: left; border: 1px solid black">'.$costNames[$otherCost->cost_id].'</td>';
                $other_costs_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($otherCost->repair_price).'</td>';
                $other_costs_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($otherCost->discount_value_repair).'</td>';
                $other_costs_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($otherCost->repair_price_before_vat).'</td>';
                $other_costs_table_data .= '<td style="text-align: center; border: 1px solid black">'.$otherCost->note.'</td>';
                $other_costs_table_data .= '</tr>';
            }
        }

        foreach ($deliveryCosts as $indexDeliveryCost => $deliveryCost) {
            if($deliveryCost->repair_price_before_vat) {
                $delivery_costs_table_data .= '<tr>';
                $delivery_costs_table_data .= '<td style="text-align: center; border: 1px solid black;">'.($indexDeliveryCost + 1).'</td>';
                $delivery_costs_table_data .= '<td style="text-align: left; border: 1px solid black">'.$costNames[$deliveryCost->cost_id].'</td>';
                $delivery_costs_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($deliveryCost->repair_price).'</td>';
                $delivery_costs_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($deliveryCost->repair_price_after_extra).'</td>';
                $delivery_costs_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($deliveryCost->discount_value_repair).'</td>';
                $delivery_costs_table_data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($deliveryCost->repair_price_before_vat).'</td>';
                $delivery_costs_table_data .= '<td style="text-align: center; border: 1px solid black">'.$deliveryCost->note.'</td>';
                $delivery_costs_table_data .= '</tr>';
            }
        }

        if (count($otherCosts) > 0) {
            $other_costs_table .= '<br><span>
                        <td style="text-align: center; border: 1px solid black"><b>I - Các khoản chi phí liên quan</b></td>
                    </span><table style="width: 100%; font-size: 20px;">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 30px"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 380px"><b>Tên chi phí</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Giá trị</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>Giảm giá</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Giá trị sau giảm giá</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Ghi chú</b></td>
                    </tr>
                </thead>
                <tbody>'
                .$other_costs_table_data.
                '</tbody>
            </table>';
        }

        if (count($deliveryCosts) > 0) {
            $other_costs_table .= '<br><span>
                        <td style="text-align: center; border: 1px solid black"><b>II - Chi phí vận chuyển thiết bị, vật tư</b></td>
                    </span><table style="width: 100%; font-size: 20px;">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 30px"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 2800px"><b>Tên chi phí</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Giá trị</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Giá trị sau điều chỉnh</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>Giảm giá</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Giá trị sau giảm giá</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 180px"><b>Ghi chú</b></td>
                    </tr>
                </thead>
                <tbody>'
                .$delivery_costs_table_data.
                '</tbody>
            </table>';
        }

        // C-HANG HOA
        $merchandises_table = '';
        if ($object->merchandises->count()) {
            $merchandises_table .= '<tr>
                        <td style="text-align: center; border: 1px solid black"><b>'.$strTitle[$str].' - HÀNG HÓA</b></td>
                    </tr>';
            $str += 1;
            $merchandises_table_data = '';

            foreach ($object->merchandises as $indexMerchandises => $merchandise) {

                $productName = $merchandise->product_name.'<br>';
                $productName .= '<b>Thương hiệu: </b>'.$merchandise->brand_name.'<br>';
                $productName .= '<b>Xuất xứ: </b>'.$merchandise->origin_name.'<br>';
                $merchandises_table_data .= '<tr>';
                $merchandises_table_data .= '<td style="text-align: center; border: 1px solid black;">'.($indexMerchandises + 1).'</td>';
                $merchandises_table_data .= '<td style="text-align: left; border: 1px solid black;">'.($productName).'</td>';
                $merchandises_table_data .= '<td style="text-align: center; border: 1px solid black;">'.($merchandise->product_code).'</td>';
                $merchandises_table_data .= '<td style="text-align: center; border: 1px solid black;">'.($merchandise->model_name).'</td>';
                $merchandises_table_data .= '<td style="text-align: center; border: 1px solid black;">'.($merchandise->unit_name).'</td>';
                $merchandises_table_data .= '<td style="text-align: center; border: 1px solid black;">'.number_format($merchandise->qty).'</td>';
                $merchandises_table_data .= '<td style="text-align: right; border: 1px solid black;">'.formatCurrency($merchandise->price_after_extra).'</td>';
                $merchandises_table_data .= '<td style="text-align: right; border: 1px solid black;">'.formatCurrency($merchandise->amount_after_extra).'</td>';
            }

            $merchandises_table .= '<table style="width: 100%; font-size: 20px;">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 30px"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 280px"><b>Tên dụng cụ, vật tư</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Mã hàng hóa</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Model</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>ĐVT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>Số lượng</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Đơn giá</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Thành tiền</b></td>
                    </tr>
                </thead>
                <tbody>'
                .$merchandises_table_data.
                '</tbody>
            </table>';
        }

        // D - THONG TIN THANH TOAN
        $summary = $this->getRepairMaintain($object);

        $payment_table = '<tr>
                    <td style="text-align: center; border: 1px solid black"><b>'.$strTitle[$str].' - THÔNG TIN THANH TOÁN</b></td>
                </tr>';

        $summary_payment_warranty = '';
        $index_warranty_work = 0;
        if($summary['repair_maintain']['repair']['work']['amount_after_discount']) {
            $index_warranty_work = 1;
            $summary_payment_warranty .= '<tr>
                    <td style="text-align: left; border: 1px solid black;">1.'.$index_warranty_work.'</td>
                    <td style="text-align: left; border: 1px solid black;">Công kiểm tra sửa chữa</td>
                    <td style="text-align: right; border: 1px solid black;">'.formatCurrency($summary['repair_maintain']['repair']['work']['amount']).'</td>
                    <td style="text-align: right; border: 1px solid black;">'.formatCurrency($summary['repair_maintain']['repair']['work']['discount']).'</td>
                    <td style="text-align: right; border: 1px solid black;">'.formatCurrency($object->work_repair_discount).'</td>
                    <td style="text-align: right; border: 1px solid black;">'.formatCurrency($summary['repair_maintain']['repair']['work']['amount_after_discount']).'</td>
                </tr>';
        }

        $index_warranty_service = 1;
        if($summary['repair_maintain']['repair']['service']['amount_after_discount']) {
            if($index_warranty_work == 1) {
                $index_warranty_service = 2;
            }

            $summary_payment_warranty .= '<tr>
                    <td style="text-align: left; border: 1px solid black;">1.'.$index_warranty_service.'</td>
                    <td style="text-align: left; border: 1px solid black;">Chi phí dịch vụ</td>
                    <td style="text-align: right; border: 1px solid black;">'.formatCurrency($summary['repair_maintain']['repair']['service']['amount']).'</td>
                    <td style="text-align: right; border: 1px solid black;">'.formatCurrency($summary['repair_maintain']['repair']['service']['discount']).'</td>
                    <td style="text-align: right; border: 1px solid black;">'.formatCurrency($object->service_repair_discount).'</td>
                    <td style="text-align: right; border: 1px solid black;">'.formatCurrency($summary['repair_maintain']['repair']['service']['amount_after_discount']).'</td>
                </tr>';
        }

        if($summary['repair_maintain']['repair']['item']['amount_after_discount']) {
            if($index_warranty_work == 1 || $index_warranty_service == 1) {
                $index_warranty_item = 2;
            }

            if($index_warranty_service == 2){
                $index_warranty_item = 3;
            }

            $summary_payment_warranty .= '<tr>
                    <td style="text-align: left; border: 1px solid black;">1.'.$index_warranty_item.'</td>
                    <td style="text-align: left; border: 1px solid black;">Chi phí vật tư</td>
                    <td style="text-align: right; border: 1px solid black;">'.formatCurrency($summary['repair_maintain']['repair']['item']['amount']).'</td>
                    <td style="text-align: right; border: 1px solid black;">'.formatCurrency($summary['repair_maintain']['repair']['item']['discount']).'</td>
                    <td style="text-align: right; border: 1px solid black;">'.formatCurrency($object->item_repair_discount).'</td>
                    <td style="text-align: right; border: 1px solid black;">'.formatCurrency($summary['repair_maintain']['repair']['item']['amount_after_discount']).'</td>
                </tr>';
        }

        $summary_payment_maintain = '';

        if($summary['repair_maintain']['maintain']['work']['amount_after_discount']) {
            $index_maintain_work = 1;
            $summary_payment_maintain .= ' <tr>
                    <td style="text-align: left; border: 1px solid black;">2.'.$index_maintain_work.'</td>
                    <td style="text-align: left; border: 1px solid black;">Công bảo dưỡng</td>
                    <td style="text-align: right; border: 1px solid black;">'.formatCurrency($summary['repair_maintain']['maintain']['work']['amount']).'</td>
                    <td style="text-align: right; border: 1px solid black;">'.formatCurrency($summary['repair_maintain']['maintain']['work']['discount']).'</td>
                    <td style="text-align: right; border: 1px solid black;">'.formatCurrency($object->work_maintain_discount).'</td>
                    <td style="text-align: right; border: 1px solid black;">'.formatCurrency($summary['repair_maintain']['maintain']['work']['amount_after_discount']).'</td>
                </tr>';
        }

        if($summary['repair_maintain']['maintain']['item']['amount_after_discount']) {
            $index_maintain_item = 1;
            if($index_maintain_work == 1) {
                $index_maintain_item = 2;
            }

            $summary_payment_maintain .= '<tr>
                    <td style="text-align: left; border: 1px solid black;">2.'.$index_maintain_item.'</td>
                    <td style="text-align: left; border: 1px solid black;">Chi phí vật tư</td>
                    <td style="text-align: right; border: 1px solid black;">'.formatCurrency($summary['repair_maintain']['maintain']['item']['amount']).'</td>
                    <td style="text-align: right; border: 1px solid black;">'.formatCurrency($summary['repair_maintain']['maintain']['item']['discount']).'</td>
                    <td style="text-align: right; border: 1px solid black;">'.formatCurrency($object->item_maintain_discount).'</td>
                    <td style="text-align: right; border: 1px solid black;">'.formatCurrency($summary['repair_maintain']['maintain']['item']['amount_after_discount']).'</td>
                </tr>';
        }

        $summary_payment_other_cost = '';

        if($summary['repair_maintain']['other_cost']['repair_after_discount']) {
            $summary_payment_other_cost .= '<tr>
                    <td style="text-align: left; border: 1px solid black; font-weight: bold;"><b>3</b></td>
                    <td style="text-align: left; border: 1px solid black; font-weight: bold;"><b>Các khoản chi phí liên quan</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency($summary['repair_maintain']['other_cost']['repair_price']).'</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency($summary['repair_maintain']['other_cost']['discount']).'</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency($summary['repair_maintain']['other_cost']['repair_after_discount']).'</b></td>
                </tr>';
        }

        $summary_payment_delivery_cost = '';
        if($summary['repair_maintain']['delivery_cost']['repair_after_discount']) {
            $summary_payment_delivery_cost .= '<tr>
                    <td style="text-align: left; border: 1px solid black; font-weight: bold;"><b>4</b></td>
                    <td style="text-align: left; border: 1px solid black; font-weight: bold;"><b>Chi phí vận chuyển</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency($summary['repair_maintain']['delivery_cost']['repair_price']).'</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency($summary['repair_maintain']['delivery_cost']['discount']).'</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency($summary['repair_maintain']['delivery_cost']['repair_after_discount']).'</b></td>
                </tr>';
        }

        $summary_payment_merchandise = '';
        if($summary['sum_merchandise']['amount_after_discount']) {
            $summary_payment_merchandise .= '<tr style="color: #3498db">
                    <td style="text-align: left; border: 1px solid black; font-weight: bold;"><b>II</b></td>
                    <td style="text-align: left; border: 1px solid black; font-weight: bold;"><b>Hàng hóa</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency($summary['sum_merchandise']['amount_after_extra']).'</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;">'.number_format($summary['sum_merchandise']['merchandise_discount']).'</td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;">'.formatCurrency($summary['sum_merchandise']['amount_after_discount']).'</td>
                </tr>';
        }

        $payment_table .= '<table style="width: 100%; font-size: 20px;">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 30px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Hạng mục chi phí</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Thành tiền</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Tổng chiết khấu</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Giảm giá</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Thành tiền sau giảm giá</b></td>
                </tr>
            </thead>
            <tbody>
             <tr>
                    <td style="text-align: left; border: 1px solid black; font-weight: bold;"><b></b></td>
                    <td style="text-align: left; border: 1px solid black; font-weight: bold;"><b>TỔNG CỘNG</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency(($summary['total']['amount'])).'</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency(($summary['total']['discount'])).'</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency(($summary['total']['sale_discount'])).'</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency(($summary['total']['before_vat'])).'</b></td>
                </tr>

                <tr style="color: #3498db;">
                    <td style="text-align: left; border: 1px solid black; font-weight: bold;"><b>I</b></td>
                    <td style="text-align: left; border: 1px solid black; font-weight: bold;"><b>Sửa chữa - Bảo dưỡng</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency($summary['repair_maintain']['total']['amount']).'</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency($summary['repair_maintain']['total']['discount']).'</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency($summary['repair_maintain']['total']['sale_discount']).'</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency($summary['repair_maintain']['total']['amount_after_discount']).'</b></td>
                </tr>

                <tr>
                    <td style="text-align: left; border: 1px solid black; font-weight: bold;"><b>1</b></td>
                    <td style="text-align: left; border: 1px solid black; font-weight: bold;"><b>Tổng chí phí sửa chữa</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency($summary['repair_maintain']['repair']['amount']).'</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency($summary['repair_maintain']['repair']['discount']).'</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency($summary['repair_maintain']['repair']['sale_discount']).'</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency($summary['repair_maintain']['repair']['amount_after_discount']).'</b></td>
                </tr>

                    '.$summary_payment_warranty.'

                <tr>
                    <td style="text-align: left; border: 1px solid black; font-weight: bold;"><b>2</b></td>
                    <td style="text-align: left; border: 1px solid black; font-weight: bold;"><b>Tổng chi phí bảo dưỡng</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency($summary['repair_maintain']['maintain']['amount']).'</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency($summary['repair_maintain']['maintain']['discount']).'</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency($summary['repair_maintain']['maintain']['sale_discount']).'</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.formatCurrency($summary['repair_maintain']['maintain']['amount_after_discount']).'</b></td>
                </tr>

                '.$summary_payment_maintain.'
                '.$summary_payment_other_cost.'
                '.$summary_payment_delivery_cost.'
                '.$summary_payment_merchandise.'

                <tr>
                    <td style="text-align: left; border: 1px solid black; font-weight: bold;" colspan="4"><b>Tổng trước thuế</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b></b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;">'.formatCurrency($summary['total']['before_vat']).'</td>
                </tr>

                <tr>
                    <td style="text-align: left; border: 1px solid black; font-weight: bold;" colspan="4"><b>VAT (%)</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b>'.number_format($object->vat_percent).'</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;">'.formatCurrency($summary['total']['vat_cost']).'</td>
                </tr>

                <tr>
                    <td style="text-align: left; border: 1px solid black; font-weight: bold;" colspan="4"><b>Thành tiền sau VAT</b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;"><b></b></td>
                    <td style="text-align: right; border: 1px solid black; font-weight: bold;">'.formatCurrency($summary['total']['after_vat']).'</td>
                </tr>
            </tbody>
        </table>';

        return ($product_repairs_table != '' ? $product_repairs_table .  '<br>' : '') . ($other_costs_table != '' ? $other_costs_table .  '<br>' : '') . ($merchandises_table != '' ? $merchandises_table .  '<br>' : '') . $payment_table;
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

        $result = '<table style="width: 100%;">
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

    public function getRepairMaintain ($object) {
        // repair
        $repair_work_amount = $object->product_repairs->sum('total_sell_engineering_work');
        $repair_work_amount_after_extra = $object->product_repairs->sum('amount_after_extra');
        $repair_work_discount = $object->product_repairs->sum('amount_discount');

        $repair_service_amount = $object->product_repairs->sum(function ($p_r) {
            return $p_r->choose_services->sum('total_sell_price');
        });

        $repair_service_amount_after_extra = $object->product_repairs->sum(function ($p_r) {
            return $p_r->choose_services->sum('amount_after_extra');
        });

        $repair_service_discount = $object->product_repairs->sum(function ($p_r) {
            return $p_r->choose_services->sum('amount_discount');
        });

        $repair_item_amount = $object->product_repairs->sum(function ($p_r) {
            return $p_r->choose_product_items->sum('total_sell_price');
        });

        $repair_item_amount_after_extra = $object->product_repairs->sum(function ($p_r) {
            return $p_r->choose_product_items->sum('amount_after_extra');
        });

        $repair_item_discount = $object->product_repairs->sum(function ($p_r) {
            return $p_r->choose_product_items->sum('amount_discount');
        });

        // warranty
        // dd($object->product_warranty);
        // $work_amount = $object->product_warrantys->sum('total_sell_engineering_work');

        // maintain
        $maintain_work_amount = $object->extend_products->sum(function ($e_p) {
            return $e_p->services->sum('total_sell_price');
        });

        $maintain_work_amount_after_extra = $object->extend_products->sum(function ($e_p) {
            return $e_p->services->sum('amount_after_extra');
        });

        $maintain_work_discount = $object->extend_products->sum(function ($e_p) {
            return $e_p->services->sum('amount_discount');
        });

        $maintain_item_amount = $object->extend_products->reduce(function ($carry, $e_p) {
            $sum = $e_p->services->reduce(function ($carry, $s) {
                $productSum = $s->products->sum(function ($p) {
                    return $p->price * $p->qty;
                });
                return $carry + $productSum;
            }, 0);
            return $carry + $sum;
        });

        $maintain_item_amount_after_extra = $object->extend_products->sum(function ($e_p) {
            return $e_p->services->sum(function ($s) {
                return $s->products->sum('amount_after_extra');
            });
        });

        $maintain_item_discount = $object->extend_products->sum(function ($e_p) {
            return $e_p->services->sum(function ($s) {
                return $s->products->sum('amount_discount');
            });
        });

        $work_repair_discount = $object->work_repair_discount;
        $item_maintain_discount = $object->item_maintain_discount;
        $item_repair_discount = $object->item_repair_discount;
        $service_repair_discount = $object->service_repair_discount;
        $work_maintain_discount = $object->work_maintain_discount;

        $data = [];
        $data['repair'] = [
            'amount' => $repair_work_amount + $repair_service_amount + $repair_item_amount,
            'amount_after_extra' =>  $repair_work_amount_after_extra + $repair_service_amount_after_extra + $repair_item_amount_after_extra,
            'discount' =>  $repair_work_discount + $repair_service_discount + $repair_item_discount,
            'sale_discount' =>  $work_repair_discount + $service_repair_discount + $item_repair_discount,
            'amount_after_discount' =>  $repair_work_amount_after_extra + $repair_service_amount_after_extra + $repair_item_amount_after_extra
            - ($repair_work_discount + $repair_service_discount + $repair_item_discount) - ($object->work_repair_discount + $object->service_repair_discount + $object->item_repair_discount),
            'work' => [
                'amount' => $repair_work_amount,
                'amount_after_extra' => $repair_work_amount_after_extra,
                'discount' => $repair_work_discount,
                'amount_after_discount' => $repair_work_amount_after_extra - $repair_work_discount - $object->work_repair_discount,
            ],
            'service' => [
                'amount' => $repair_service_amount,
                'amount_after_extra' => $repair_service_amount_after_extra,
                'discount' => $repair_service_discount,
                'amount_after_discount' => $repair_service_amount_after_extra - $repair_service_discount - $object->service_repair_discount,
            ],
            'item' => [
                'amount' => $repair_item_amount,
                'amount_after_extra' => $repair_item_amount_after_extra,
                'discount' => $repair_item_discount,
                'amount_after_discount' => $repair_item_amount_after_extra - $repair_item_discount - $object->item_repair_discount,
            ],
        ];

        // $data['warranty'] = [
        //     'amount' => $repair_work_amount + $repair_service_amount + $repair_item_amount,
        //     'amount_after_extra' =>  $repair_work_amount_after_extra + $repair_service_amount_after_extra + $repair_item_amount_after_extra,
        //     'discount' =>  $repair_work_discount + $repair_service_discount + $repair_item_discount,
        //     'amount_after_discount' =>  $repair_work_amount_after_extra + $repair_service_amount_after_extra + $repair_item_amount_after_extra
        //     - ($repair_work_discount + $repair_service_discount + $repair_item_discount) - ($object->work_repair_discount + $object->service_repair_discount + $object->item_repair_discount),
        //     'work' => [
        //         'amount' => $repair_work_amount,
        //         'amount_after_extra' => $repair_work_amount_after_extra,
        //         'discount' => $repair_work_discount,
        //         'amount_after_discount' => $repair_work_amount_after_extra - $repair_work_discount - $object->work_repair_discount,
        //     ],
        //     'service' => [
        //         'amount' => $repair_service_amount,
        //         'amount_after_extra' => $repair_service_amount_after_extra,
        //         'discount' => $repair_service_discount,
        //         'amount_after_discount' => $repair_service_amount_after_extra - $repair_service_discount - $object->service_repair_discount,
        //     ],
        //     'item' => [
        //         'amount' => $repair_item_amount,
        //         'amount_after_extra' => $repair_item_amount_after_extra,
        //         'discount' => $repair_item_discount,
        //         'amount_after_discount' => $repair_item_amount_after_extra - $repair_item_discount - $object->item_repair_discount,
        //     ],
        // ];

        $data['maintain'] = [
            'amount' => $maintain_work_amount + $maintain_item_amount,
            'amount_after_extra' =>  $maintain_work_amount_after_extra + $maintain_item_amount_after_extra,
            'discount' =>  $maintain_work_discount + $maintain_item_discount,
            'sale_discount' =>  $work_maintain_discount + $item_maintain_discount,
            'amount_after_discount' =>  $maintain_work_amount_after_extra + $maintain_item_amount_after_extra
                - ($maintain_work_discount + $maintain_item_discount) - ($object->work_maintain_discount + $object->item_maintain_discount),
            'work' => [
                'amount' => $maintain_work_amount,
                'amount_after_extra' => $maintain_work_amount_after_extra,
                'discount' => $maintain_work_discount,
                'amount_after_discount' => $maintain_work_amount_after_extra - $maintain_work_discount - $object->work_maintain_discount,
            ],
            'item' => [
                'amount' => $maintain_item_amount,
                'amount_after_extra' => $maintain_item_amount_after_extra,
                'discount' => $maintain_item_discount,
                'amount_after_discount' => $maintain_item_amount_after_extra - $maintain_item_discount - $object->item_maintain_discount,
            ]
        ];


        // cost
        $otherCosts = $object->costs->filter(function ($c) {
            return $c->cost_id != 5;
        });
        $deliveryCosts = $object->costs->filter(function ($c) {
            return $c->cost_id == 5;
        });

        $oc_value = $otherCosts->sum('price');
        $oc_warranty_price = $otherCosts->sum('warranty_price');
        $oc_warranty_discount = $otherCosts->sum('free_price');
        $oc_repair_price = $otherCosts->sum('repair_price');
        $oc_repair_price_after_extra = $otherCosts->sum(function($cost) {
            return ($cost->repair_price_extra + $cost->repair_price);
        });
        $oc_repair_discount = $otherCosts->sum('discount_value_repair');

        $dc_value = $deliveryCosts->sum('price');
        $dc_warranty_price = $deliveryCosts->sum('warranty_price');
        $dc_warranty_discount = $deliveryCosts->sum('free_price');
        $dc_repair_price = $deliveryCosts->sum('repair_price');
        $dc_repair_price_after_extra = $deliveryCosts->sum(function($cost) {
            return $cost->repair_price_extra + $cost->repair_price;
        });
        $dc_repair_discount = $deliveryCosts->sum('discount_value_repair');

        $data['other_cost'] = [
            'value' => $oc_value,
            'warranty_price' => $oc_warranty_price,
            'warranty_discount' => $oc_warranty_discount,
            'warranty_payed' => $oc_warranty_price - $oc_warranty_discount,
            'repair_price'=> $oc_repair_price,
            'repair_price_after_extra'=> $oc_repair_price_after_extra,
            'repair_discount'=> $oc_repair_discount,
            'repair_after_discount'=> $oc_repair_price_after_extra - $oc_repair_discount,
            'payed'=> $oc_value + ($oc_repair_price_after_extra - $oc_repair_price) - $oc_warranty_discount - $oc_warranty_discount,
            'discount' => $oc_warranty_discount + $oc_repair_discount
        ];

        $data['delivery_cost'] = [
            'value' => $dc_value,
            'warranty_price' => $dc_warranty_price,
            'warranty_discount' => $dc_warranty_discount,
            'warranty_payed' => $dc_warranty_price - $dc_warranty_discount,
            'repair_price'=> $dc_repair_price,
            'repair_price_after_extra'=> $dc_repair_price_after_extra,
            'repair_discount'=> $dc_repair_discount,
            'repair_after_discount'=> $dc_repair_price_after_extra - $dc_repair_discount,
            'payed'=> $dc_value + ($dc_repair_price_after_extra - $dc_repair_price) - $dc_warranty_discount - $oc_warranty_discount,
            'discount' => $dc_warranty_discount + $dc_repair_discount
        ];

        $data['summary_cost'] = [
            'other_cost' => $data['other_cost'],
            'delivery_cost' => $data['delivery_cost'],
        ];

        $data['repair_maintain'] = [
            'total' => [
                'amount' => $data['repair']['amount'] + $data['maintain']['amount'] +  $data['summary_cost']['other_cost']['repair_price'] +
                    +  $data['summary_cost']['delivery_cost']['repair_price'],
                'amount_after_extra' => $data['repair']['amount_after_extra'] + $data['maintain']['amount_after_extra'] +
                    $data['summary_cost']['other_cost']['repair_price_after_extra'] + $data['summary_cost']['delivery_cost']['repair_price_after_extra'],
                'discount' => $data['repair']['discount'] + $data['maintain']['discount'],
                'amount_after_discount' => $data['repair']['amount_after_discount'] + $data['maintain']['amount_after_discount'] +
                    $data['summary_cost']['other_cost']['repair_after_discount'] + $data['summary_cost']['delivery_cost']['repair_after_discount'],
                'sale_discount' => $data['repair']['sale_discount'] + $data['maintain']['sale_discount'] + $data['summary_cost']['other_cost']['discount'] + $data['summary_cost']['delivery_cost']['discount'],
            ],
            'repair' => $data['repair'],
            'maintain' => $data['maintain'],
            'other_cost' => $data['other_cost'],
            'delivery_cost' => $data['delivery_cost'],
        ];

        $data['sum_merchandise'] = [
            'amount' => $object->merchandises->sum('amount'),
            'amount_after_extra' => $object->merchandises->sum('amount_after_extra'),
            'merchandise_discount' => $object->merchandise_discount,
            'amount_after_discount' => $object->merchandises->sum('amount_after_extra') - $object->merchandise_discount,
            'discount' => $object->merchandise_discount,
        ];

//dd
        $amount = $data['repair_maintain']['total']['amount'] + $data['sum_merchandise']['amount'];
        $discount = $data['repair_maintain']['total']['discount'] + $data['sum_merchandise']['merchandise_discount'];
        $before_vat = $data['repair_maintain']['total']['amount_after_discount'] + $data['sum_merchandise']['amount_after_discount'];

        $data['total'] = [
            'amount' => $amount,
            'amount_after_extra' => $data['repair_maintain']['total']['amount_after_extra'] + $data['sum_merchandise']['amount_after_extra'],
            'discount' => $data['repair_maintain']['total']['discount'],
            'before_vat' => $data['repair_maintain']['total']['amount_after_discount'] + $data['sum_merchandise']['amount_after_discount'],
            'vat_cost' => $object->vat_percent / 100 * ($before_vat),
            'after_vat' => ($before_vat) + ($object->vat_percent * ($before_vat) / 100),
            'sale_discount' => $data['repair_maintain']['total']['sale_discount'] + $data['sum_merchandise']['discount'],
        ];
        return $data;
    }

    public function getPaymentPrintAttribute($object)
    {
        $result = "";
        foreach ($object->payments as $index => $payment) {
            $title = (count($object->payments) > 1) ? '- Thanh toán lần ' . ($index + 1) : '- Thanh toán';
            $result = $result . '<b>' . $title . ':</b> ';
            $result = $result . ' Bên mua thanh toán cho Bên bán ' . formatCurrency($payment->percent) . '% tổng giá trị hợp đồng, tương đương số tiền là: ' . formatCurrency($payment->amount) . ' đồng (Bằng chữ: ' . ucfirst(convertNumberToWords($payment->amount, false)) . ' đồng) ' . $payment->addition_content . '<br>';
        }
        return $result;
    }
}
