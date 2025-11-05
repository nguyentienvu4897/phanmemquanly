<?php

namespace App\Services\PrintTemplate;


use App\Employee;
use App\Model\Common\PrintTemplate;
use App\Model\Common\ReportTemplate;
use App\Model\Common\Role;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractPromotion;
use App\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class FirmContractPrint
{
    public function handlePrint($contract, $data)
    {
        $result = [];
        $employee_create_info_company = $contract->employee_create->info->company;
        $result['HEADER'] = $employee_create_info_company->header;
        $result['SO_HOP_DONG'] = $contract->code;
        $result['KHACH_HANG'] = $contract->customer_name;
        $result['DIA_CHI_KHACH_HANG'] = $result['DIA_CHI_KH'] = $contract->customer_address;
        $result['DIEN_THOAI_KHACH_HANG'] = $result['DIEN_THOAI_KH'] = createHolder($contract->customer_mobile, 40, '');

        $result['FAX_KHACH_HANG'] = createHolder($contract->customer_fax, 40, " ");
        $result['EMAIL_KHACH_HANG'] = $contract->customer->email;
        $result['STK_KHACH_HANG'] = $contract->account_number . ($contract->bank_name ? ' tại ' . $contract->bank_name . ($contract->bank_branch ? ' - Chi nhánh ' . $contract->bank_branch : '') : '');
        $result['TK_KH'] = $result['SO_TK'] = $contract->account_number;
        $result['TEN_TK_KH'] = $contract->account_name;
        $result['NGAN_HANG_KH'] =  $result['TEN_NH'] = $contract->bank_name;
        $result['MST_KHACH_HANG'] =  $result['MST_KH'] = $contract->identity_card_number;
        $result['MST_KHACH_HANG_OPTION'] = $contract->customer_type == 1 ? '' : '<b>Mã số thuế:</b> ' .$contract->identity_card_number;
        $result['SO_CCCD_OPTION'] = $contract->customer_type == 1 ? (' <b>Số CCCD:</b> ' . $contract->identity_card_number . '   &nbsp;&nbsp;&nbsp;<b>Ngày cấp:</b> ' . ($contract->identity_card_date ? createHolder(Carbon::parse($contract->identity_card_date)->format('d/m/Y') ,40, '') : '') . '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Nơi cấp:</b> ' .  ($contract->identity_card_place ? $contract->identity_card_place : '')) : '';
        $result['CCCD_KHACH_HANG'] = $contract->identity_card_number;
        $result['NGAY_CAP_CCCD'] = $contract->identity_card_date ? createHolder(Carbon::parse($contract->identity_card_date)->format('d/m/Y'), 40, '') : '';
        $result['NOI_CAP_CCCD'] = $contract->identity_card_place ? $contract->identity_card_place : '';
        $result['NGUOI_DAI_DIEN_IN_HOA'] = $result['NGUOI_LH_IN_HOA'] = createHolder($contract->deputy_name, 40, '');
        $result['NGUOI_DAI_DIEN'] = $result['NGUOI_LH'] = capitalizeFirstLetters($contract->deputy_name);
        $result['CHUC_VU_NGUOI_DAI_DIEN'] = $contract->deputy_role;
        $result['NGUOI_THEO_DOI_BEN_A'] = capitalizeFirstLetters($contract->customer_contact_name);
        $result['CHUC_VU_NGUOI_THEO_DOI_BEN_A'] = $contract->firm_quotation ? ($contract->firm_quotation->contact ? $contract->firm_quotation->contact->role : '') : '';
        $result['NVKD'] = createHolder($contract->employee_create->fullname, 40, '');

        $company_info = $contract->employee_create->info->company;
        $result['TEN_CONG_TY_IN_HOA'] = $company_info->name;
        $result['TEN_CONG_TY'] = capitalizeFirstLetters($company_info->name);
        $result['DIA_CHI_CONG_TY'] = $company_info->address;
        $result['EMAIL_CONG_TY'] = $company_info->email;
        $result['SDT_CONG_TY'] = $company_info->phone;
        $result['MST_CONG_TY'] = $company_info->tax_code;
        $result['STK_CONG_TY'] = $result['STK_B']  = $contract->company_account_number . ' tại ngân hàng' . capitalizeFirstLetters(str_replace(['NGÂN HÀNG', 'NH'], '', $contract->company_bank_name)) . ' - Chi nhánh ' . ($contract->company_bank_branch);
        $result['CHU_TK'] = capitalizeFirstLetters($contract->company_account_name);
        $result['TK_CONG_TY'] = $contract->company_account_number;
        $result['NGAN_HANG_CONG_TY'] = capitalizeFirstLetters(str_replace(['NGÂN HÀNG', 'NH'], '', $contract->company_bank_name));

        $roleSigner= Role::query()->find($contract->signer_role_id);

        $result['CHUC_VU_NGUOI_DAI_DIEN_CONG_TY'] = $roleSigner->display_name ?? '';
        $result['NGUOI_DAI_DIEN_CONG_TY_IN_HOA'] = createHolder($contract->signer->info->fullname ?? '', 40, '');
        $result['NGUOI_DAI_DIEN_CONG_TY'] = capitalizeFirstLetters($contract->signer->info->fullname ?? '');

        $result['THANH_TIEN'] = $result['GIA_TRI_HOP_DONG_OPTION'] = formatCurrency($contract->total_after_vat);
        $result['THANH_TIEN_BANG_CHU'] = ucfirst(convertNumberToWords($contract->total_after_vat)). ' đồng';

        $print_group = app()->request->get('print_group');

        if($print_group) {
            $result['CHI_TIET_HOP_DONG'] =  $result['CHI_TIET_HOP_DONG_HANG_HOA_THIET_BI'] = $result['CHI_TIET_DON_HANG_MAU_1']
                = $result['CHI_TIET_DON_HANG_MAU_2']  = $this->getProductGroupTabByGroup($contract, $data);
        } else {
            if ($contract->type == FirmContract::PL_GIAM) {
                $result['THANH_TIEN_BANG_CHU'] = ucfirst(convertNumberToWords($contract->parent_contract->total_after_vat - $contract->total_after_vat)). ' đồng';
                $result['SO_HOP_DONG_GOC'] = $contract->parent_contract->code;
                $result['NGAY_DUYET_HOP_DONG_GOC'] = Carbon::parse($contract->parent_contract->approved_time)->format('d/m/Y');
                $result['CHI_TIET_HOP_DONG'] =  $result['CHI_TIET_HOP_DONG_HANG_HOA_THIET_BI'] = $result['CHI_TIET_DON_HANG_MAU_1']
                = $result['CHI_TIET_DON_HANG_MAU_2']  = $this->getProductAnnexTableList($contract, $data);
            } else {
                $result['CHI_TIET_HOP_DONG'] =  $result['CHI_TIET_HOP_DONG_HANG_HOA_THIET_BI'] = $result['CHI_TIET_DON_HANG_MAU_1']
                = $result['CHI_TIET_DON_HANG_MAU_2']  = $this->getProductGroupTab($contract, $data);
            }
        }

        $result['DIA_CHI_GIAO_HANG'] = $contract->delivery_place;
        $result['THANH_TOAN'] = $this->getPaymentPrintAttribute($contract);
        $result['NGUOI_LIEN_HE_B'] = mb_strtoupper($contract->approver->fullname ?? '', "UTF-8");
        if ($contract->firm_quotation) {
            $sum_vat = $contract->firm_quotation['total_product_vat'] + $contract->firm_quotation['total_revenue_vat'] + $contract->firm_quotation['total_other_vat'] + $contract->firm_quotation['delivery_vat'];
            $vat_note = $sum_vat ? 'Giá trên đã bao gồm thuế VAT' : 'Giá trên chưa bao gồm thuế VAT';
            $van_chuyen_note = formatCurrency($contract->firm_quotation['delivery_cost']) ? 'đã bao gồm chi phí vận chuyển' : 'chưa bao gồm chi phí vận chuyển';

            $footer = str_replace('{{VAT_NOTE}}', $vat_note, $contract->firm_quotation['footer']);
            $result['DIEU_KHOAN_BAO_GIA'] = str_replace('{{VAN_CHUYEN_NOTE}}', $van_chuyen_note, $footer);
        }

        return $result;
    }

    public function getProductGroupTab($contract, $objs = null)
    {
        $data = '<tr>
                <td style="text-align: center"><b>I</b></td>
                <td style="text-align: left" colspan="7"><b>HÀNG HÓA</b></td>
            </tr>';
        $tabs = $contract->tabs;
        $index = 1;
        $total_cost_products = 0;
        foreach ($tabs as $tab) {
            if($tab->tab_combo_product) {

                $combo_campaigns = [];
                $gifts = [];
                foreach ($objs['combo_categories'] as $combo_category) {
                    foreach ($combo_category['combo_campaigns'] as $combo_campaign) {
                        array_push($combo_campaigns, $combo_campaign);
                    }

                    foreach ($combo_category['gifts'] as $gift) {
                        array_push($gifts, $gift);
                    }
                }

                $combo_campaigns = collect($combo_campaigns);
                $gifts = collect($gifts);
                $combo = $combo_campaigns->first(function ($val) use ($tab) {
                    return $tab->combo_campaign_id == $val->id;
                });

                if(!$combo) {
                    $combo = $gifts->first(function ($val) use ($tab) {
                        return $tab->combo_campaign_id == $val->id;
                    });
                }
                $products = [];
                foreach ($combo['calculated_combo'] as $item) {
                    foreach ($item['options'] as $option) {
                        if($option['select_qty'] > 0){
                            foreach ($option['products'] as $product) {
                                array_push($products, $product);
                            }
                        }
                    }
                }
                $total_cost_after_extra = 0;
                foreach ($products as $k => $product) {
                    $total_cost_after_extra += 0;
                    $data .= '<tr>';
                    $data .= '<td style="text-align: center">' . ($index++) . '</td>';
                    $data .= '<td style="vertical-align: center" colspan="2">' . ($product->product_name) .'<br>'
                    . ($product->model_name ? '<span style="font-weight: bold">Model: </span>' . $product->model_name : '') . '<br>'
                    . ($product->brand_name ? '<span style="font-weight: bold">Thương hiệu: </span>' . $product->brand_name : '') . '<br>'
                    . ($product->origin_name ? '<span style="font-weight: bold">Xuất xứ: </span>' . $product->origin_name : '')
                    . '</td>';
                    $data .= '<td style="vertical-align: center">' . ($product->unit_name) . '</td>';
                    $data .= '<td style="vertical-align: center ; text-align: right">' . formatCurrency($product->take_qty) . '</td>';
                    $data .= '<td style="vertical-align: center ; text-align: right"></td>';
                    $data .= '<td style="vertical-align: center ; text-align: right"></td>';
                    $data .= '<td style="vertical-align: center ; text-align: right"></td>';
                    $data .= '</td> <tr>';
                }
            }
            else {
                foreach ($tab->products as $product) {
                    $total_cost_products += $product->price_with_extra * $product->root_quantity;
                    $data .= '<tr>';
                    $data .= '<td style="text-align: center">' . ($index++) . '</td>';
                    $data .= '<td style="vertical-align: center" colspan="2">' . ($product->product_name) . '<br>'
                    . ($product->model_name ? '<span style="font-weight: bold">Model: </span>' . $product->model_name : '') . '<br>'
                    . ($product->brand_name ? '<span style="font-weight: bold">Thương hiệu: </span>' . $product->brand_name : '') . '<br>'
                    . ($product->origin_name ? '<span style="font-weight: bold">Xuất xứ: </span>' . $product->origin_name : '')
                    . '</td>';
                    $data .= '<td style="vertical-align: center">' . ($product->unit_name) . '</td>';
                    $data .= '<td style="vertical-align: center ; text-align: right">' . formatCurrency($product->root_quantity) . '</td>';
                    $data .= '<td style="vertical-align: center; text-align: right">' . formatCurrency($product->price_with_extra) . '</td>';
                    $data .= '<td style="vertical-align: center; text-align: right">' . formatCurrency($product->price_with_extra * $product->root_quantity) . '</td>';
                    $data .= '<td style="vertical-align: center">' . $product->guarantee_data . '</td>';

                    $data .= '</tr>';
                }
            }



        }

        $costs = $contract->costs;
        $revenue_costs = $contract->revenue_costs;
        $total_value_discount_costs = 0;
        $total_value_costs = 0;
        $str = 'II';

        if (count($costs)) {
            $data .= '<tr>
                <td style="text-align: center"><b>' . $str . '</b></td>
                <td style="text-align: left" colspan="7"><b>CHI PHÍ DỊCH VỤ</b></td>
                </tr>

                 <tr>
                    <td></td>
                    <td style="text-align: center" colspan="4"><b>Tên chi phí</b></td>
                    <td style="text-align: center" colspan="2"><b>Thành tiền</b></td>
                    <td style="text-align: center" colspan="1"><b>Ghi chú</b></td>
                </tr>
                ';

            foreach ($costs as $key => $cost) {
                $total_value_discount_costs += $cost->value_discount;
                $total_value_costs += $cost->price + $cost->value_extra;

                $data .= '<tr>';
                $data .= '<td style="text-align: center; width: 40px">' . ($key + 1) . '</td>';
                $data .= '<td colspan="4">' . ($cost->name) . '</td>';
                $data .= '<td style="text-align: right" colspan="2">' . formatCurrency($cost->price + $cost->value_extra) . '</td>';
                $data .= '<td style="text-align: center" colspan="1">' . ($cost->note) . '</td>';
                $data .= '</tr>';
            }
            $str = 'III';
        }

        if (count($revenue_costs)) {
            $data .= '<tr>
                <td style="text-align: center"><b>' . $str . '</b></td>
                <td style="text-align: left" colspan="7"><b>DỊCH VỤ ĐI KÈM</b></td>
                </tr>

                 <tr>
                    <td></td>
                    <td style="text-align: center" colspan="4"><b>Tên chi phí</b></td>
                    <td style="text-align: center" colspan="2"><b>Thành tiền</b></td>
                    <td style="text-align: center" colspan="1"><b>Ghi chú</b></td>
                </tr>
                ';

            foreach ($revenue_costs as $key => $revenue_cost) {
                $total_value_discount_costs += $revenue_cost->value_discount;
                $total_value_costs += $revenue_cost->price + $revenue_cost->value_extra;

                $data .= '<tr>';
                $data .= '<td style="text-align: center; width: 40px">' . ($key + 1) . '</td>';
                $data .= '<td colspan="4">' . ($revenue_cost->name) . '</td>';
                $data .= '<td style="text-align: right" colspan="2">' . formatCurrency($revenue_cost->price + $revenue_cost->value_extra) . '</td>';
                $data .= '<td style="text-align: center" colspan="1">' . ($revenue_cost->note) . '</td>';
                $data .= '</tr>';
            }
            $str = 'IV';
        }

        if (floatval($contract->delivery_after_vat) > 0) {
            $data .= '<tr>
                <td style="text-align: center"><b>' . $str . '</b></td>
                <td style="text-align: left" colspan="4"><b>VẬN CHUYỂN</b></td>
                <td style="text-align: right"colspan="3">' . formatCurrency($contract->delivery_cost + $contract->delivery_extra) . '</td>
                </tr>';
            if ($str === 'III') {
                $str = 'IV';
            } elseif($str === 'II') {
                $str = 'III';
            }
            else {
                $str = 'V';
            }
        }

        // tổng tiền giảm giá
        $total_cost_discount = $contract->total_product_discount + $total_value_discount_costs + $contract->delivery_discount;

        $result['TONG_THANH_TIEN'] = formatCurrency(
            $total_value_costs + $contract->delivery_cost + $contract->delivery_extra +
            $total_cost_products);

        $result['TONG_GIAM_GIA'] = formatCurrency($total_cost_discount);
        $result['TONG_TIEN_SAU_GIAM_GIA'] = formatCurrency(($total_value_costs + $contract->delivery_cost + $contract->delivery_extra + $total_cost_products) - $total_cost_discount);

        $result['TONG_THUE'] = formatCurrency($contract->total_vat);
        $result['THANH_TIEN'] = formatCurrency($contract->total_after_vat);
        $result['THANH_TIEN_BANG_CHU'] = ucfirst(convertNumberToWords($contract->total_after_vat)). ' đồng';

        $data .= '<tr>
                    <td style="text-align: center"><b>' . $str . '</b></td>
                    <td style="text-align: left"colspan="7"><b>TỔNG THANH TOÁN</b></td>
                </tr>
                <tr >
                    <td> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thành tiền</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . $result['TONG_THANH_TIEN'] . '</b></td>
                </tr>';

        if ($result['TONG_GIAM_GIA']) {
            $data .= '
                <tr>
                    <td></td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng giảm giá</strong></td>
                    <td colspan="3"  style="text-align:right"><b>' . $result['TONG_GIAM_GIA'] . '</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng tiền sau giảm giá</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . $result['TONG_TIEN_SAU_GIAM_GIA'] . '</b></td>
                </tr>';
        }

        if ($contract->total_vat > 0) {
            $data .= '
                <tr>
                    <td></td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Thuế VAT</strong></td>
                    <td colspan="3"  style="text-align:right"><b>' . $result['TONG_THUE'] . '</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . $result['THANH_TIEN'] . '</b></td>
                </tr>';
        }


        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center" colspan="2"><b>Tên sản phẩm</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá</b></td>
                    <td style="text-align: center"><b>Thành tiền</b></td>
                    <td style="text-align: center"><b>Bảo hành</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public function getProductAnnexTableList($contract, $data)
    {
        $data = '<tr>
                <td style="text-align: center"><b>I</b></td>
                <td style="text-align: left" colspan="7"><b>HÀNG HÓA</b></td>
            </tr>';
        $products = $contract->products;
        $total_cost_products = 0;
        foreach ($products as $index => $product) {
            $total_cost_products += $product->price_with_extra * $product->quantity;
            $data .= '<tr>';
            $data .= '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data .= '<td style="vertical-align: center" colspan="2">' . ($product->product_name) . '<br>'
            . ($product->model_name ? '<span style="font-weight: bold">Model: </span>' . $product->model_name : '') . '<br>'
            . ($product->brand_name ? '<span style="font-weight: bold">Thương hiệu: </span>' . $product->brand_name : '') . '<br>'
            . ($product->origin_name ? '<span style="font-weight: bold">Xuất xứ: </span>' . $product->origin_name : '')
            . '</td>';
            $data .= '<td style="vertical-align: center">' . ($product->unit_name) . '</td>';
            $data .= '<td style="vertical-align: center ; text-align: right">' . formatCurrency($product->quantity) . '</td>';
            $data .= '<td style="vertical-align: center; text-align: right">' . formatCurrency($product->price_with_extra) . '</td>';
            $data .= '<td style="vertical-align: center; text-align: right">' . formatCurrency($product->price_with_extra * $product->quantity) . '</td>';
            $data .= '</tr>';
        }
        $str = 'II';

        // if (count($revenue_costs)) {
        //     $data .= '<tr>
        //         <td style="text-align: center"><b>' . $str . '</b></td>
        //         <td style="text-align: left" colspan="7"><b>DỊCH VỤ ĐI KÈM</b></td>
        //         </tr>

        //          <tr>
        //             <td></td>
        //             <td style="text-align: center" colspan="4"><b>Tên chi phí</b></td>
        //             <td style="text-align: center" colspan="2"><b>Thành tiền</b></td>
        //             <td style="text-align: center" colspan="1"><b>Ghi chú</b></td>
        //         </tr>
        //         ';

        //     foreach ($revenue_costs as $key => $revenue_cost) {
        //         $total_value_discount_costs += $revenue_cost->value_discount;
        //         $total_value_costs += $revenue_cost->price + $revenue_cost->value_extra;

        //         $data .= '<tr>';
        //         $data .= '<td style="text-align: center; width: 40px">' . ($key + 1) . '</td>';
        //         $data .= '<td colspan="4">' . ($revenue_cost->name) . '</td>';
        //         $data .= '<td style="text-align: right" colspan="2">' . formatCurrency($revenue_cost->price + $revenue_cost->value_extra) . '</td>';
        //         $data .= '<td style="text-align: center" colspan="1">' . ($revenue_cost->note) . '</td>';
        //         $data .= '</tr>';
        //     }
        //     $str = 'IV';
        // }

        // tổng tiền giảm giá
        $total_cost_discount = $contract->total_product_discount + $contract->delivery_discount;

        $result['TONG_THANH_TIEN'] = formatCurrency($contract->parent_contract->total_after_vat);

        $result['GIA_TRI_PHAT_SINH_GIAM'] = formatCurrency($contract->total_before_vat);
        $result['THU_VAT_GIA_TRI_PHAT_SINH_GIAM'] = formatCurrency($contract->total_vat);

        $result['TONG_GIA_TRI_PHAT_SINH_GIAM'] = formatCurrency($contract->total_after_vat);
        $result['THANH_TIEN'] = formatCurrency($contract->parent_contract->total_after_vat - $contract->total_after_vat);
        $result['THANH_TIEN_BANG_CHU'] = ucfirst(convertNumberToWords($contract->parent_contract->total_after_vat - $contract->total_after_vat)). ' đồng';

        $data .= '<tr>
                    <td style="text-align: center"><b>' . $str . '</b></td>
                    <td style="text-align: left"colspan="7"><b>TỔNG THANH TOÁN</b></td>
                </tr>
                <tr >
                    <td> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng giá trị trước điều chỉnh phát sinh giảm</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . $result['TONG_THANH_TIEN'] . '</b></td>
                </tr>';

        $data .= '
            <tr>
                <td></td>
                <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Giá trị phát sinh giảm</strong></td>
                <td colspan="3"  style="text-align:right"><b>' . $result['GIA_TRI_PHAT_SINH_GIAM'] . '</b></td>
            </tr>
            <tr>
                <td></td>
                <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Thuế VAT giá trị phát sinh giảm</strong></td>
                <td colspan="3" style="text-align:right"><b>' . $result['THU_VAT_GIA_TRI_PHAT_SINH_GIAM'] . '</b></td>
            </tr>';

        $data .= '
            <tr>
                <td></td>
                <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng giá trị phát sinh giảm sau VAT</strong></td>
                <td colspan="3"  style="text-align:right"><b>' . $result['TONG_GIA_TRI_PHAT_SINH_GIAM'] . '</b></td>
            </tr>
            <tr>
                <td></td>
                <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng giá trị thanh toán sau điều chỉnh giảm</strong></td>
                <td colspan="3" style="text-align:right"><b>' . $result['THANH_TIEN'] . '</b></td>
            </tr>';


        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center" colspan="2"><b>Tên sản phẩm</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL Giảm</b></td>
                    <td style="text-align: center"><b>Đơn giá</b></td>
                    <td style="text-align: center"><b>Thành tiền</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    /**
     * @param $contract
     * @return string
     * mới
     */
    public function getProductGroupTabByGroup($contract, $data)
    {
        $extend = app()->request->get('extend');
        $table_html = '';
        $tabs = $contract->tabs;
        $index = 0;
        $total_cost = 0;
        $total_discount = 0;
        $total_vat = 0;
        $total_cost_products = 0;
        $tab_costs = [];

        foreach ($tabs as $tab) {
            foreach ($tab->products as $product) {
                $total_cost_products += $product->price_with_extra * $product->quantity;
            }
            $index += 1;
            list($tab_cost, $tab_cost_final, $vat_cost, $total_discount, $table_str) = $this->getTableProductTab($index, $tab, $extend, $data);
            $table_html .= $table_str;
            $tab_costs[] = [
                'name' => $tab->name,
                'total_cost' => $tab_cost_final
            ];
            $total_cost += $tab_cost;
            $total_vat += $vat_cost;
        }

        $costs = $contract->costs;
        $revenue_costs = $contract->revenue_costs;
        $total_value_discount_costs = 0;
        $total_value_costs = 0;


        if (count($revenue_costs)) {
            foreach ($revenue_costs as $key => $revenue_cost) {
                $total_value_discount_costs += $revenue_cost->value_discount;
                $total_value_costs += $revenue_cost->price + $revenue_cost->value_extra;
            }
            $index += 1;
            list($total_value_revenue_cost, $total_value_cost_revenue_final, $total_discount_cost, $total_vat_cost, $table_str) = $this->getTableRevenueProductCost($index, $revenue_costs);

            $table_html .= $table_str;
        }

        if (count($costs)) {
            foreach ($costs as $key => $cost) {
                $total_value_discount_costs += $cost->value_discount;
                $total_value_costs += $cost->price + $cost->value_extra;
            }
            $index += 1;
            list($total_value_cost, $total_value_cost_final, $total_vat_cost, $total_discount_cost,  $table_str) = $this->getTableProductCost($index, $costs);
            $table_html .= $table_str;
        }



        if (floatval($contract->delivery_cost + $contract->delivery_extra) > 0) {
            $index += 1;
            $table_html .= $this->getTableProductDelivery($index, $contract);

            $total_cost += ($contract->delivery_cost + $contract->delivery_cost_extra);
            $total_discount += $contract->delivery_cost_discount;
            $total_vat += $contract->delivery_vat;
        }


        // tổng tiền giảm giá
        $total_cost_discount = $contract->total_product_discount + $total_value_discount_costs + $contract->delivery_discount;

        $result['TONG_THANH_TIEN'] = formatCurrency(
            $total_value_costs + $contract->delivery_cost + $contract->delivery_extra +
            $total_cost_products);
//        dd($total_value_costs, $contract->delivery_cost, $contract->delivery_extra, $total_cost_products);
        $result['TONG_GIAM_GIA'] = formatCurrency($total_cost_discount);
        $result['TONG_TIEN_SAU_GIAM_GIA'] = formatCurrency(($total_value_costs + $contract->delivery_cost + $contract->delivery_extra + $total_cost_products) - $total_cost_discount);

        $result['TONG_THUE'] = formatCurrency($contract->total_vat);
        $result['THANH_TIEN'] = ($contract->total_after_vat);
        $result['THANH_TIEN_BANG_CHU'] = ucfirst(convertNumberToWords($contract->total_after_vat)). ' đồng';

        $index += 1;

        $str_total_discount = '';
        if($result['TONG_GIAM_GIA'] > 0) {
            $str_total_discount .= ' <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td style="text-align:left"><strong>Tổng giảm giá</strong></td>
                    <td style="text-align:right"><strong>'.($result['TONG_GIAM_GIA']).'</strong></td>
                </tr>
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td style="text-align:left"><strong>Tổng thành tiền sau giảm giá</strong></td>
                    <td style="text-align:right"><strong>'.($result['TONG_TIEN_SAU_GIAM_GIA']).'</td>
                </tr>
                ';
        }


        $table_html .= '
            <b style="margin-bottom: 10px; display: block">'.(intToNumberRoman($index)).'. TỔNG HỢP THANH TOÁN</b>
            <table style="width: 100%">
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td style="text-align:left"><strong>Tổng thành tiền</strong></td>
                    <td style="text-align:right"><strong>'.($result['TONG_THANH_TIEN']).'</strong></td>
                </tr>

                '.$str_total_discount.'


                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td style="text-align:left"><strong>Thuế VAT</strong></td>
                    <td style="text-align:right"><strong>'.($result['TONG_THUE']).'</strong></td>
                </tr>
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td style="text-align:left"><strong style="white-space: nowrap">Tổng cộng thanh toán</strong></td>
                    <td style="text-align:right"><b>'.formatCurrency($result['THANH_TIEN']).'</b></td>
                </tr>
                <tr >
                    <td> </td>
                    <td colspan="2" style="text-align:left"><strong>Bằng chữ: <b>'.ucfirst(convertNumberToWords($result['THANH_TIEN'], false)). ' đồng</b></strong></td>
                </tr>
            </table>';

        return $table_html;
    }

    public function getPrintProductData($template_type, $contract)
    {
        $result = [];
        $result['SO_PHU_LUC'] = $contract->parent_contract ? $contract->code : '';
        $result['SO_HOP_DONG'] = $contract->parent_contract ? $contract->parent_contract->code : $contract->code;
        $result['CHI_TIET'] = $template_type == 1 ?
            $this->getProductTableExtraContentByGroupAttribute($contract) :
            $this->getProductTableExtraContentByGroup2Attribute($contract);

        return $result;
    }

    public function getProductTableExtraContentByGroupAttribute($contract)
    {
        // hàng hoá sản phẩm
        $extend = app()->request->get('extend');
        $data = '';
        $tabs = $contract->tabs;
        $index = 0;
        $tab_costs = [];

        $total_discount = 0;
        $total_vat = 0;

        foreach ($tabs as $tab) {
            $index += 1;
            list($tab_cost, $tab_cost_final, $sale_invoice, $vat_cost, $table_str) = $this->getTableProductTab($index, $tab, $extend);
            $data .= $table_str;
            $tab_costs[] = [
                'name' => $tab->name,
                'total_cost' => $tab_cost_final
            ];

            $total_vat += $vat_cost;

            $total_discount += $sale_invoice;
        }
        $costs = $contract->costs;
        $revenue_costs = $contract->revenue_costs;
        $total_value_cost_final = $total_discount_cost = $total_vat_cost = $total_discount_revenue_cost = 0;
        $total_value_revenue_cost_final = 0;
        $total_value_revenue_cost = 0;
        $total_vat_revenue_cost = 0;
        $total_value_cost = 0;

        if (count($costs)) {
            $index += 1;
            list($total_value_cost, $total_value_cost_final, $total_discount_cost, $total_vat_cost, $table_str) = $this->getTableProductCost($index, $costs);
            $data .= $table_str;
        }

        if (count($revenue_costs)) {
            $index += 1;
            list($total_value_revenue_cost, $total_value_revenue_cost_final, $total_discount_revenue_cost, $total_vat_revenue_cost, $table_str) = $this->getTableRevenueProductCost($index, $revenue_costs);
            $data .= $table_str;
        }

        $total_discount += ($total_discount_cost + $total_discount_revenue_cost);
        $total_vat += ($total_vat_cost + $total_vat_revenue_cost);


        if (floatval($contract->delivery_cost + $contract->delivery_extra) > 0) {
            $index += 1;
            $data .= $this->getTableProductDelivery($index, $contract);

            $total_discount += $contract->delivery_discount;
            $total_vat += $contract->delivery_vat;

        }

        $total_cost_tabs = 0;
        foreach ($tab_costs as $tab_cost) {
            $total_cost_tabs += $tab_cost['total_cost'];
        }

        $total_cost_service = $total_value_revenue_cost + $total_value_cost + $contract->delivery_cost;

        $index += 1;
        $data .= '
            <b style="margin-bottom: 10px; display: block">' . (intToNumberRoman($index)) . '. TỔNG HỢP THANH TOÁN</b>
            <table style="width: 100%">
                ';
        $data .= '<tr >
                <td style="text-align: center; width: 40px"> </td>
                <td colspan="4" style="text-align:left"><strong>Tổng hàng hóa</td>
                <td colspan="3" style="text-align:right"><strong>' . formatCurrency($total_cost_tabs) . '</strong></td>
            </tr>';

        // if ($total_value_revenue_cost_final) {
        //     $data .= '<tr>
        //             <td style="text-align: center; width: 40px"> </td>
        //             <td colspan="4" style="text-align:left"><strong>Tổng dịch vụ đi kèm</td>
        //             <td colspan="3" style="text-align:right"><strong>' . formatCurrency($total_value_revenue_cost_final) . '</strong></td>
        //         </tr>';
        // }

        // if ($total_value_cost_final) {
        //     $data .= '<tr >
        //             <td style="text-align: center; width: 40px"> </td>
        //             <td colspan="4" style="text-align:left"><strong>Tổng chi phí khác</td>
        //             <td colspan="3" style="text-align:right"><strong>' . formatCurrency($total_value_cost_final) . '</strong></td>
        //         </tr>';
        // }

        // if ($total_value_cost_final || $total_value_revenue_cost_final) {
        //     $data .= '<tr >
        //             <td style="text-align: center; width: 40px"> </td>
        //             <td colspan="4" style="text-align:left"><strong>Tổng chi phí</td>
        //             <td colspan="3" style="text-align:right"><strong>' . formatCurrency($contract->delivery_after_vat) . '</strong></td>
        //         </tr>';
        // }

        if ($total_cost_service) {
            $data .= '<tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong>Tổng dịch vụ</td>
                    <td colspan="3" style="text-align:right"><strong>' . formatCurrency($total_cost_service) . '</strong></td>
                </tr>';
        }

        if ($total_discount) {
            $data .= '<tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong>Tổng giảm giá</td>
                    <td colspan="3" style="text-align:right"><strong>' . formatCurrency($total_discount) . '</strong></td>
                </tr>';
        }

        if ($total_vat) {
            $data .= '<tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong>Tiền VAT</td>
                    <td colspan="3" style="text-align:right"><strong>' . formatCurrency($total_vat) . '</strong></td>
                </tr>';
        }

        $data .= '
            <tr >
                <td style="text-align: center; width: 40px"> </td>
                <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                <td colspan="3" style="text-align:right"><b>' . formatCurrency($contract->total_after_vat) . '</b></td>
            </tr>';
        $data .= '<tr >
                <td colspan="7" style="text-align:left"><strong>Bằng chữ: <b>' . ucfirst(convertNumberToWords($contract->total_after_vat, false)) . ' đồng</b></strong></td>

                </tr> </table>';

        return $data;
    }

    public function getProductTableExtraContentByGroup2Attribute($contract)
    {
        // hàng hoá sản phẩm
        $extend = app()->request->get('extend');
        $data = '';
        $index = 0;
        $total_cost = 0;
        $total_discount = 0;
        $total_vat = 0;
        $tabs = $contract->tabs;
        $tab_costs = [];
        foreach ($tabs as $tab) {
            $index += 1;
            list($tab_cost, $tab_cost_final, $sale_invoice, $vat_cost, $table_str) = $this->getTableProductTab($index, $tab, $extend);
            $data .= $table_str;
            $tab_costs[] = [
                'name' => $tab->name,
                'total_cost' => $tab_cost_final
            ];
            $total_cost += $tab_cost;
            $total_discount += $sale_invoice;
            $total_vat += $vat_cost;
        }
        $costs = $contract->costs;
        $revenue_costs = $contract->revenue_costs;

        $total_value_cost = $total_discount_cost = $total_vat_cost = 0;
        $total_value_revenue_cost = 0;

        if (count($costs)) {
            $index += 1;
            list($total_value_cost, $total_value_cost_final, $total_discount_cost, $total_vat_cost, $table_str) = $this->getTableProductCost($index, $costs);
            $data .= $table_str;
        }

        if (count($revenue_costs)) {
            $index += 1;
            list($total_value_revenue_cost, $total_value_cost_revenue_final, $total_discount_revenue_cost, $total_vat_revenue_cost, $table_str) = $this->getTableRevenueProductCost($index, $revenue_costs);
            $data .= $table_str;
        }

        $total_cost += ($total_value_cost + $total_value_revenue_cost);
        $total_discount += ($total_discount_cost + $total_discount_revenue_cost);
        $total_vat += ($total_vat_cost + $total_vat_revenue_cost);

        if (floatval($contract->delivery_cost + $contract->delivery_extra) > 0) {
            $index += 1;
            $data .= $this->getTableProductDelivery($index, $contract);

            $total_cost += ($contract->delivery_cost + $contract->delivery_extra);
            $total_discount += $contract->delivery_discount;
            $total_vat += $contract->delivery_vat;
        }


        $index += 1;
        $data .= '
            <b style="margin-bottom: 10px; display: block">' . (intToNumberRoman($index)) . '. TỔNG HỢP THANH TOÁN</b>
            <table style="width: 100%">
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td style="text-align:left"><strong>Tổng thành tiền</strong></td>
                    <td style="text-align:right"><strong>' . formatCurrency($total_cost) . '</strong></td>
                </tr>
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td style="text-align:left"><strong>Tổng giảm giá</strong></td>
                    <td style="text-align:right"><strong>' . formatCurrency($total_discount) . '</strong></td>
                </tr>
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td style="text-align:left"><strong>Tổng thành tiền sau giảm giá</strong></td>
                    <td style="text-align:right"><strong>' . formatCurrency($total_cost - $total_discount) . '</td>
                </tr>
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td style="text-align:left"><strong>Thuế VAT</strong></td>
                    <td style="text-align:right"><strong>' . formatCurrency($total_vat) . '</strong></td>
                </tr>
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td style="text-align:left"><strong style="white-space: nowrap">Tổng cộng thanh toán</strong></td>
                    <td style="text-align:right"><b>' . formatCurrency($contract->total_after_vat) . '</b></td>
                </tr>
                <tr >
                    <td> </td>
                    <td colspan="2" style="text-align:left"><strong>Bằng chữ: <b>' . ucfirst(convertNumberToWords($contract->total_after_vat, false)) . ' đồng</b></strong></td>
                </tr>
            </table>';

        return $data;
    }

    public function getTableProductTab($index, $tab, $extend, $data = null)
    {
        $table_str = '';
        $table_str2 = '';

        $combo_campaigns = [];
        $gifts = [];

        if(@$data['combo_categories']) {
            foreach ($data['combo_categories'] as $combo_category) {
                foreach ($combo_category['combo_campaigns'] as $combo_campaign) {
                    array_push($combo_campaigns, $combo_campaign);
                }

                foreach ($combo_category['gifts'] as $gift) {
                    array_push($gifts, $gift);
                }
            }
        }


        if($tab->tab_combo_product) {
            $combo_campaigns = collect($combo_campaigns);
            $gifts = collect($gifts);
            $combo = $combo_campaigns->first(function ($val) use ($tab) {
               return $tab->combo_campaign_id == $val->id;
            });

            if(!$combo) {
                $combo = $gifts->first(function ($val) use ($tab) {
                    return $tab->combo_campaign_id == $val->id;
                });
            }
            $products = [];

            if(@$combo['calculated_combo'] ) {
                foreach ($combo['calculated_combo'] as $item) {
                    foreach ($item['options'] as $option) {
                        if($option['select_qty'] > 0){
                            foreach ($option['products'] as $product) {
                                array_push($products, $product);
                            }
                        }
                    }
                }
            }

            $total_cost_after_extra = 0;

            foreach ($products as $k => $product) {
                $k += 1;
                $total_cost_after_extra += 0;
                $table_str2 .= '<tr>';
                $table_str2 .= '<td style="text-align: center">' . ($k) . '</td>';
                $table_str2 .=
                    '<td>
                            <div><b>' . $product->product_name . '</b></div>
                            <span style="font-weight: bold">Model: </span>' . $product->model_name . '<br>
                            <span style="font-weight: bold">Thương hiệu: </span>' . $product->brand_name . '<br>
                            <span style="font-weight: bold">Xuất xứ: </span>' . $product->origin_name . '<br>';
                $table_str2 .= ($product->attribute_extra_content ? '<span><b><i>Thông số cơ bản: </i></b><br>' . $product->attribute_extra_content . '</span>' : '');
                if ($extend == 1) {
                    $table_str2 .= ($product->extend_attributes ? '<span><b><i>- Đặc điểm:</i></b> <br>' . $product->extend_attributes . '</span>' : '')
                        . ($product->standard_accessories ? '<span><b><i>- Phụ kiện tiêu chuẩn:</i></b> <br>' . $product->standard_accessories . '</span>' : '');
                }
                $table_str2 .= '</td>';

                $table_str2 .= '<td style="vertical-align: center">' . ($product->code) . '</td>';
                $table_str2 .= '<td style="vertical-align: center">' . ($product->unit_name) . '</td>';
                $table_str2 .= '<td style="vertical-align: center ; text-align: right">' . formatCurrency($product->take_qty) . '</td>';
                // $table_str2 .= '<td style="vertical-align: center; text-align: center">';
                // $table_str2 .= ($product->product->avatar ? '<div><img width="75" height="75" src="' . $product->product->avatar . '"></div>' : '');
                // if ($extend && $product->product_galleries) {
                //     $galleries = json_decode($product->product_galleries);
                //     foreach ($galleries as $img) {
                //         $table_str .= '<div><img width="75" height="75" src="' . $img->url . '"></div>';
                //     }
                // }
                // $table_str2 .= '</td>';
                $table_str2 .= '</tr>';

            }
        } else {
            $products = $tab->products;
            $total_cost_after_extra = 0;

            foreach ($products as $k => $product) {
                    $k += 1;
                    $total_cost_after_extra += $product->total_cost;
                    // $total_cost_after_extra += $product->price * $product->quantity;
                    $table_str .= '<tr>';
                    $table_str .= '<td style="text-align: center">' . ($k) . '</td>';
                    $table_str .=
                        '<td>
                            <div><b>' . $product->product_name . '</b></div>
                            <span style="font-weight: bold">Model: </span>' . $product->model_name . '<br>
                            <span style="font-weight: bold">Thương hiệu: </span>' . $product->brand_name . '<br>
                            <span style="font-weight: bold">Xuất xứ: </span>' . $product->origin_name . '<br>';
                    $table_str .= ($product->attribute_extra_content ? '<span><b><i>Thông số cơ bản: </i></b><br>' . $product->attribute_extra_content . '</span>' : '');
                    if ($extend == 1) {
                        $table_str .= ($product->extend_attributes ? '<span><b><i>- Đặc điểm:</i></b> <br>' . $product->extend_attributes . '</span>' : '')
                            . ($product->standard_accessories ? '<span><b><i>- Phụ kiện tiêu chuẩn:</i></b> <br>' . $product->standard_accessories . '</span>' : '');
                    }
                    $table_str .= '</td>';

                    $table_str .= '<td style="vertical-align: center">' . ($product->unit_name) . '</td>';
                    $table_str .= '<td style="vertical-align: center ; text-align: right">' . formatCurrency($product->root_quantity) . '</td>';
                    $table_str .= '<td style="vertical-align: center; text-align: right">' . formatCurrency($product->price_with_extra) . '</td>';
                    $table_str .= '<td style="vertical-align: center; text-align: right">' . formatCurrency($product->price_with_extra * $product->root_quantity) . '</td>';
                    $table_str .= '<td style="vertical-align: center">' . $product->guarantee_data . '</td>';
                    // $table_str .= '<td style="vertical-align: center; text-align: center">';
                    // $table_str .= ($product->avatar ? '<div><img width="75" height="75" src="' . $product->avatar . '"></div>' : '');
                    // if ($extend && $product->product_galleries) {
                    //     $galleries = json_decode($product->product_galleries);
                    //     foreach ($galleries as $img) {
                    //         $table_str .= '<div><img width="75" height="75" src="' . $img->url . '"></div>';
                    //     }
                    // }
                    // $table_str .= '</td>';
                    $table_str .= '</tr>';
                }

            $table_str .= '
            <tr>
                <td></td>
                <td colspan="4" style="text-align: left"><b>Thành tiền</b></td>
                <td colspan="2" style="text-align: right"><b>' . formatCurrency($total_cost_after_extra) . '</b></td>
            </tr>
        ';

            if (intval($tab->total_discount)) {
                $table_str .= '<tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Giảm giá</strong></td>
                    <td colspan="2" style="text-align:right"><b>' . formatCurrency($tab->total_discount) . '</b></td>
                </tr>
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Thành tiền sau giảm giá</strong></td>
                    <td colspan="2" style="text-align:right"><b>' . formatCurrency($tab->total_before_vat) . '</b></td>
                </tr>';
            }

            if (intval($tab->vat_percent)) {
                $table_str .= '
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Thuế VAT (' . truncate_number($tab->vat_percent) . '%)</strong></td>
                    <td colspan="2"  style="text-align:right"><b>' . formatCurrency($tab->total_before_vat * $tab->vat_percent / 100) . '</b></td>
                </tr>
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td colspan="2" style="text-align:right"><b>' . formatCurrency($tab->total_after_vat) . '</b></td>
                </tr>';
            }
        }


        if($tab->tab_combo_product) {
            return [
                $total_cost_after_extra,
                $tab->total_cost,
                $tab->total_discount,
                ($tab->total_before_vat * $tab->vat_percent / 100),
                '
            <b style="margin-bottom: 10px; display: block">' . (intToNumberRoman($index)) . '. ' . $tab->name . '</b>
            <table style="width: 100%">
                <thead>
                    <tr>
                        <td style="text-align: center"><b>STT</b></td>
                        <td style="text-align: center"><b>Tên sản phẩm</b></td>
                        <td style="text-align: center"><b>Mã sản phẩm</b></td>
                        <td style="text-align: center"><b>ĐVT</b></td>
                        <td style="text-align: center"><b>SL</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $table_str2 .
                '</tbody>

            </table>
            <br/>'
            ];
        } else {
            return [
                $total_cost_after_extra,
                $tab->total_cost,
                $tab->total_discount,
                ($tab->total_before_vat * $tab->vat_percent / 100),
                '
            <b style="margin-bottom: 10px; display: block">' . (intToNumberRoman($index)) . '. ' . $tab->name . '</b>
            <table style="width: 100%">
                <thead>
                    <tr>
                        <td style="text-align: center"><b>STT</b></td>
                        <td style="text-align: center"><b>Tên sản phẩm</b></td>
                        <td style="text-align: center"><b>ĐVT</b></td>
                        <td style="text-align: center"><b>SL</b></td>
                        <td style="text-align: center"><b>Đơn giá<br />(VNĐ)</b></td>
                        <td style="text-align: center"><b>Thành tiền<br />(VNĐ)</b></td>
                        <td style="text-align: center"><b>Bảo hành</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $table_str .
                '</tbody>

            </table>
            <br/>'
            ];
        }


    }

    public function getTableProductCost($index, $costs)
    {
        $total_value_cost = 0;
        $total_discount_cost = 0;
        $total_vat_cost = 0;
        $data_cost = '<b style="margin-bottom: 10px; display: block">' . (intToNumberRoman($index)) . '. DỊCH VỤ</b>';
        $data_cost .= '
                    <table style="width: 100%">
                    <thead>
                        <tr>
                            <td style="text-align: center"><b></b></td>
                            <td style="text-align: center"><b>Tên dịch vụ</b></td>
                            <td style="text-align: center"><b>Ghi chú</b></td>
                            <td style="text-align: center"><b>Thành tiền</b></td>
                        </tr>
                    </thead>
                    <tbody>';

        foreach ($costs as $key => $cost) {
            $total_discount_cost += $cost->value_discount;
            $total_vat_cost += $cost->vat_cost;
            $total_value_cost += $cost->price + $cost->value_extra;
            $data_cost .= '<tr>';
            $data_cost .= '<td style="text-align: center; width: 40px">' . ($key + 1) . '</td>';
            $data_cost .= '<td style="vertical-align: top">' . ($cost->name) . '</td>';
            $data_cost .= '<td>' . ($cost->note) . '</td>';
            $data_cost .= '<td style="vertical-align: top; text-align: right">' . formatCurrency($cost->price + $cost->value_extra) . '</td>';
            $data_cost .= '</tr>';
        }

        $data_cost .= '<tr>
                    <td></td>
                    <td style="text-align: left"><b>Thành tiền</b></td>
                    <td colspan="2" style="text-align: right"><b>' . formatCurrency($total_value_cost) . '</b></td>
                </tr>';

        if ($total_discount_cost) {
            $data_cost .= '<tr>
                    <td></td>
                    <td style="text-align: left"><b>Giảm giá</b></td>
                    <td colspan="2" style="text-align: right"><b>' . formatCurrency($total_discount_cost) . '</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td style="text-align: left"><b>Thành tiền sau giảm giá</b></td>
                    <td colspan="2" style="text-align: right"><b>' . formatCurrency($total_value_cost - $total_discount_cost) . '</b></td>
                </tr>';
        }
        if ($total_vat_cost) {
            $data_cost .= '
                <tr>
                    <td></td>
                    <td style="text-align: left"><b>Thuế VAT</b></td>
                    <td colspan="2" style="text-align: right"><b>' . formatCurrency($total_vat_cost) . '</b></td>
                </tr>
                ';
        }
        if ($total_discount_cost || $total_vat_cost) {
            $data_cost .= '
                <tr>
                    <td></td>
                    <td style="text-align: left"><b>Tổng cộng chi phí</b></td>
                    <td colspan="2" style="text-align: right"><b>' . formatCurrency($total_value_cost - $total_discount_cost + $total_vat_cost) . '</b></td>
                </tr>';
        }

        $data_cost .= '</tbody></table><br/>';

        return [
            $total_value_cost,
            $total_value_cost - $total_discount_cost + $total_vat_cost,
            $total_discount_cost,
            $total_vat_cost,
            $data_cost
        ];
    }

    public function getTableRevenueProductCost($index, $revenue_costs)
    {
        $total_value_revenue_cost = 0;
        $total_discount_cost = 0;
        $total_vat_cost = 0;
        $data_cost = '<b style="margin-bottom: 10px; display: block">' . (intToNumberRoman($index)) . '. DỊCH VỤ ĐI KÈM</b>';
        $data_cost .= '
                    <table style="width: 100%">
                    <thead>
                        <tr>
                            <td style="text-align: center"><b></b></td>
                            <td style="text-align: center"><b>Tên dịch vụ</b></td>
                            <td style="text-align: center"><b>Ghi chú</b></td>
                            <td style="text-align: center"><b>Thành tiền</b></td>
                        </tr>
                    </thead>
                    <tbody>';

        foreach ($revenue_costs as $key => $revenue_cost) {
            $total_discount_cost += $revenue_cost->value_discount;
            $total_vat_cost += $revenue_cost->vat_cost;
            $total_value_revenue_cost += $revenue_cost->price + $revenue_cost->value_extra;
            $data_cost .= '<tr>';
            $data_cost .= '<td style="text-align: center; width: 40px">' . ($key + 1) . '</td>';
            $data_cost .= '<td style="vertical-align: top">' . ($revenue_cost->name) . '</td>';
            $data_cost .= '<td>' . ($revenue_cost->note) . '</td>';
            $data_cost .= '<td style="vertical-align: top; text-align: right">' . formatCurrency($revenue_cost->price + $revenue_cost->value_extra) . '</td>';
            $data_cost .= '</tr>';
        }

        $data_cost .= '<tr>
                    <td></td>
                    <td style="text-align: left"><b>Thành tiền</b></td>
                    <td colspan="2" style="text-align: right"><b>' . formatCurrency($total_value_revenue_cost) . '</b></td>
                </tr>';

        if ($total_discount_cost) {
            $data_cost .= '<tr>
                    <td></td>
                    <td style="text-align: left"><b>Giảm giá</b></td>
                    <td colspan="2" style="text-align: right"><b>' . formatCurrency($total_discount_cost) . '</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td style="text-align: left"><b>Thành tiền sau giảm giá</b></td>
                    <td colspan="2" style="text-align: right"><b>' . formatCurrency($total_value_revenue_cost - $total_discount_cost) . '</b></td>
                </tr>';
        }
        if ($total_vat_cost) {
            $data_cost .= '
                <tr>
                    <td></td>
                    <td style="text-align: left"><b>Thuế VAT</b></td>
                    <td colspan="2" style="text-align: right"><b>' . formatCurrency($total_vat_cost) . '</b></td>
                </tr>
                ';
        }
        if ($total_discount_cost || $total_vat_cost) {
            $data_cost .= '
                <tr>
                    <td></td>
                    <td style="text-align: left"><b>Tổng cộng chi phí</b></td>
                    <td colspan="2" style="text-align: right"><b>' . formatCurrency($total_value_revenue_cost - $total_discount_cost + $total_vat_cost) . '</b></td>
                </tr>';
        }

        $data_cost .= '</tbody></table><br/>';

        return [
            $total_value_revenue_cost,
            $total_value_revenue_cost - $total_discount_cost + $total_vat_cost,
            $total_discount_cost,
            $total_vat_cost,
            $data_cost
        ];
    }

    public function getTableProductDelivery($index, $contract)
    {
        $table_str = '
            <b style="margin-bottom: 10px; display: block">' . (intToNumberRoman($index)) . '. VẬN CHUYỂN</b>
            <table  style="width: 100%; boder-top:none">
                <tr>
                    <td style="text-align: center; width: 40px"></td>
                    <td style="text-align: left"><b>Thành tiền</b></td>
                    <td style="vertical-align: top; text-align: right"><b>' . formatCurrency($contract->delivery_cost + $contract->delivery_extra) . '</b></td>
                </tr>';

        // if ($contract->delivery_discount) {
            $table_str .= '<tr>
                    <td></td>
                    <td style="text-align: left"><b>Giảm giá</b></td>
                    <td style="text-align: right"><b>' . formatCurrency($contract->delivery_discount) . '</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td style="text-align: left"><b>Thành tiền sau giảm giá</b></td>
                    <td style="text-align: right"><b>' . formatCurrency($contract->delivery_before_vat) . '</b></td>
                </tr>';
        // }

        // if ($contract->delivery_vat) {
            $table_str .= '
                <tr>
                    <td></td>
                    <td style="text-align: left"><b>Thuế VAT (' . truncate_number($contract->delivery_vat_percent) . '%)</b></td>
                    <td style="text-align: right"><b>' . formatCurrency($contract->delivery_vat) . '</b></td>
                </tr>
                ';
        // }
        // if ($contract->delivery_discount || $contract->delivery_vat) {
            $table_str .= '
                <tr>
                    <td></td>
                    <td style="text-align: left"><b>Tổng cộng chi phí vận chuyển</b></td>
                    <td style="text-align: right"><b>' . formatCurrency($contract->delivery_after_vat) . '</b></td>
                </tr>';
        // }

        $table_str .= '</table><br/>';
        return $table_str;
    }

    public function getPaymentPrintAttribute($contract)
    {
        $result = "";
        foreach ($contract->payments as $index => $payment) {
            $title = (count($contract->payments) > 1) ? '- Thanh toán lần ' . ($index + 1) : '- Thanh toán';
            $result = $result . '<b>' . $title . ':</b> ';
            $result = $result . ' Bên mua thanh toán cho Bên bán ' . formatCurrency($payment->percent) . '% tổng giá trị hợp đồng, tương đương số tiền là: ' . formatCurrency($payment->amount) . ' đồng (Bằng chữ: ' . ucfirst(convertNumberToWords($payment->amount)) . ' đồng) ' . $payment->addition_content . '<br>';
        }
        return $result;
    }


    public function getAcceptanceDeliveryTemplate($request, $contract)
    {
        if (!$request->employee_id) return "";
        $employee_create_info_company = $contract->employee_create->info->company;
        $result = [];
        // base info
        $result['LOGO'] = $employee_create_info_company->logo;
        $result['HEADER'] = $employee_create_info_company->header;
        $result['DATE'] = date('d');
        $result['MONTH'] = date('m');
        $result['YEAR'] = date('Y');
        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');
        $result['DIA_CHI_GIAO_HANG'] = $contract->delivery_place;
        $result['SO_HOP_DONG'] = $result['HOP_DONG'] = $contract->code;
        $result['VAT_NOTE'] = formatCurrency($contract->vat_percent) ? 'Đã bao gồm thuế VAT' : 'Chưa bao gồm thuế VAT';
        // Ben A
        $result['KHACH_HANG'] = $result['KHACH_HANG_UP'] = $contract->customer_name;

        $result['DIA_CHI'] = $result['DIA_CHI_KHACH_HANG'] = $contract->invoice_export_address ?: $contract->customer_address;
        $result['DIEN_THOAI'] = $result['DIEN_THOAI_KH'] = $contract->customer_mobile;
        $result['EMAIL'] = $contract->customer->email ?: '........................';
        $result['DAI_DIEN_NGUOI_NHAN'] = $contract->customer_contact_name ?: '........................';
//        $result['CHUC_VU_DAI_DIEN_NGUOI_NHAN'] = $contract->quotations[0]->contact ? $this->quotations[0]->contact->role : '';
        //$result['DIEN_THOAI_DAI_DIEN_NGUOI_NHAN'] = $contract->customer_contact_phone ?: $contract->customer_mobile;
        $result['NGUOI_NHAN'] = $request->employee_receiver;
        $result['CHUC_VU_NGUOI_NHAN'] = $request->role_name;
        $result['DIEN_THOAI_NGUOI_NHAN'] = $request->telephone;

        // Ben B
        $result['FAX_CONG_TY'] = $employee_create_info_company->fax;
        $result['DAI_DIEN_NGUOI_GIAO'] = Employee::find($request->employee_id)->info->fullname;
        $result['SDT_DAI_DIEN_NGUOI_GIAO'] = Employee::find($request->employee_id)->info->telephone;
        $result['NVKD'] = createHolder($contract->employee_create->fullname, 40);
        $result['NVKD_DTDD'] = $result['SDT_NVKD'] = $contract->employee_create->info->telephone;
        $template_id = $request->get('template_id', ReportTemplate::BPBG_NTTB);

        $result['NGUOI_THEO_DOI_BEN_A'] = $contract->customer_contact_name;
        $result['NVKD'] = createHolder($contract->employee_create->fullname, 40, '');

        $company_info = $contract->employee_create->info->company;
        $result['CONG_TY'] = $company_info->name;
        $result['DIA_CHI_CONG_TY'] = $company_info->address;
        $result['SDT_CONG_TY'] = $company_info->phone;
        $result['MST_CONG_TY'] = $company_info->tax_code;
        $result['STK_CONG_TY'] = $result['STK_B']  = $contract->company_account_number . ' tại ngân hàng' . str_replace(['NGÂN HÀNG', 'NH'], '', $contract->company_bank_name) . ' - Chi nhánh ' . ($contract->company_bank_branch);

        $roleSigner= Role::query()->find($contract->signer_role_id);

        $result['CHUC_VU_NGUOI_DAI_DIEN'] = $roleSigner->name ?? '';
        $result['NGUOI_DAI_DIEN'] = $contract->signer->info->fullname ?? '';

        $result['CHI_TIET_CO_GIA'] = $this->getDeliveryReportProductTable($contract);
        $result['CHI_TIET_KHONG_CO_GIA'] = $this->getProductTableAcceptanceReport($contract);
        $result['CHI_TIET_CO_GIA_CO_SERIAL'] = $this->getDeliveryReportProductTableHasSerial($contract);
        $result['CHI_TIET_KHONG_CO_GIA_CO_SERIAL'] = $this->getProductTableAcceptanceReportHasSerial($contract);
        // $result['CHI_TIET_HOP_DONG'] = $this->getDeliveryReportCommodity($contract);

        $template = PrintTemplate::where('id', $template_id)->firstOrFail();
        $template = fillReport($template->template, $result);
        return clearNull($template);
    }


    public function getAcceptanceAnnexesDeliveryTemplate($request, $contract)
    {
        if (!$request->employee_id) return "";
        $employee_create_info_company = $contract->employee_create->info->company;
        $result = [];
        // base info
        $result['LOGO'] = $employee_create_info_company->logo;
        $result['HEADER'] = $employee_create_info_company->header;
        $result['DATE'] = date('d');
        $result['MONTH'] = date('m');
        $result['YEAR'] = date('Y');
        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');
        $result['DIA_CHI_GIAO_HANG'] = $contract->delivery_place;
        $result['SO_HOP_DONG'] = $result['HOP_DONG'] = $contract->code;
        $result['VAT_NOTE'] = formatCurrency($contract->vat_percent) ? 'Đã bao gồm thuế VAT' : 'Chưa bao gồm thuế VAT';
        // Ben A
        $result['KHACH_HANG'] = $result['KHACH_HANG_UP'] = $contract->customer_name;

        $result['DIA_CHI'] = $result['DIA_CHI_KHACH_HANG'] = $contract->invoice_export_address ?: $contract->customer_address;
        $result['DIEN_THOAI'] = $result['DIEN_THOAI_KH'] = $contract->customer_mobile;
        $result['EMAIL'] = $contract->customer->email ?: '........................';
        $result['DAI_DIEN_NGUOI_NHAN'] = $contract->customer_contact_name ?: '........................';
//        $result['CHUC_VU_DAI_DIEN_NGUOI_NHAN'] = $contract->quotations[0]->contact ? $this->quotations[0]->contact->role : '';
        //$result['DIEN_THOAI_DAI_DIEN_NGUOI_NHAN'] = $contract->customer_contact_phone ?: $contract->customer_mobile;
        $result['NGUOI_NHAN'] = $request->employee_receiver;
        $result['CHUC_VU_NGUOI_NHAN'] = $request->role_name;
        $result['DIEN_THOAI_NGUOI_NHAN'] = $request->telephone;

        // Ben B
        $result['FAX_CONG_TY'] = $employee_create_info_company->fax;
        $result['DAI_DIEN_NGUOI_GIAO'] = Employee::find($request->employee_id)->info->fullname;
        $result['SDT_DAI_DIEN_NGUOI_GIAO'] = Employee::find($request->employee_id)->info->telephone;
        $result['NVKD'] = createHolder($contract->employee_create->fullname, 40);
        $result['NVKD_DTDD'] = $result['SDT_NVKD'] = $contract->employee_create->info->telephone;
        $template_id = $request->get('template_id', ReportTemplate::BPBG_NTTB);

        $result['NGUOI_THEO_DOI_BEN_A'] = $contract->customer_contact_name;
        $result['NVKD'] = createHolder($contract->employee_create->fullname, 40, '');

        $company_info = $contract->employee_create->info->company;
        $result['CONG_TY'] = $company_info->name;
        $result['DIA_CHI_CONG_TY'] = $company_info->address;
        $result['SDT_CONG_TY'] = $company_info->phone;
        $result['MST_CONG_TY'] = $company_info->tax_code;
        $result['STK_CONG_TY'] = $result['STK_B']  = $contract->company_account_number . ' tại ngân hàng' . str_replace(['NGÂN HÀNG', 'NH'], '', $contract->company_bank_name) . ' - Chi nhánh ' . ($contract->company_bank_branch);

        $roleSigner= Role::query()->find($contract->signer_role_id);

        $result['CHUC_VU_NGUOI_DAI_DIEN'] = $roleSigner->name ?? '';
        $result['NGUOI_DAI_DIEN'] = $contract->signer->info->fullname ?? '';

        $result['CHI_TIET_CO_GIA'] = $this->getDeliveryReportProductTable($contract);
        $result['CHI_TIET_KHONG_CO_GIA'] = $this->getAnnexesProductTableAcceptanceReport($contract);
        $result['CHI_TIET_CO_GIA_CO_SERIAL'] = $this->getDeliveryReportProductTableHasSerial($contract);
        $result['CHI_TIET_KHONG_CO_GIA_CO_SERIAL'] = $this->getAnnexesProductTableAcceptanceReportHasSerial($contract);
        // $result['CHI_TIET_HOP_DONG'] = $this->getDeliveryReportCommodity($contract);

        $template = PrintTemplate::where('id', $template_id)->firstOrFail();
        $template = fillReport($template->template, $result);
        return clearNull($template);
    }

    //chi tiết có giá
    public function getDeliveryReportProductTable($contract)
    {
        $data = '<tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>I</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: left" colspan="7"><b>HÀNG HÓA</b></td>
            </tr>';
        $tabs = $contract->tabs;
        $index = 1;
        $total_cost_products = 0;
        // Lấy danh sách phục lục bổ sung
        $annexesContract = FirmContract::where('parent_contract_id', $contract->id)->where('type', FirmContract::PL_BO_SUNG)
            ->where('status', FirmContract::CO_HIEU_LUC)
            ->get();
        // Lấy danh sách phục lục giảm
        $reductionContract = FirmContract::where('parent_contract_id', $contract->id)->where('type', FirmContract::PL_GIAM)
            ->where('status', FirmContract::CO_HIEU_LUC)
            ->get();
        $dataAll = [];
        foreach ($tabs as $tab) {
            foreach ($tab->products as $product) {
                if (!isset($dataAll[$product->product_id])) {
                    $dataAll[$product->product_id] = $product->toArray();
                } else {
                    $dataAll[$product->product_id]['quantity'] += $product->quantity;
                }
            }
        }

        foreach ($annexesContract as $ann) {
            foreach ($ann->tabs ?? [] as $tab) {
                foreach ($tab->products as $product) {
                    if (!($dataAll[$product->product_id] ?? '')) {
                        $dataAll[$product->product_id] = $product->toArray();
                    } else {
                        $dataAll[$product->product_id]['quantity'] += $product->quantity;
                    }
                }
            }
        }

        foreach ($reductionContract as $reduction) {
            foreach ($reduction->products as $product) {
                if (($dataAll[$product->product_id] ?? '')) {
                    $productNew = $dataAll[$product->product_id];
                    $quantity = $productNew['quantity'] - $product->quantity;
                    if ($quantity > 0) {
                        $dataAll[$product->product_id]['quantity'] = $quantity;
                    } else {
                        unset($dataAll[$product->product_id]);
                    }
                }
            }
        }

        foreach ($dataAll as $product) {
            $origin = $product['origin_name'] ?? Product::find($product['product_id'])->origin->name;
            $data .= '<tr>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center">' . ($index++) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word">'
            . ($product['product_name']) . '<br>'

            . '<b>Thương hiệu: </b>' . $product['brand_name'] . '<br>'
            . '<b>Xuất xứ: </b>' . $origin . '<br>'
            . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word">' . ($product['model_name']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word">' . ($product['unit_name']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['quantity']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['price_with_extra']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['price_with_extra'] * $product['quantity']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word">' . $product['note'] . '</td>';
            $data .= '</tr>';
        }

        $costs = $contract->costs;
        $revenue_costs = $contract->revenue_costs;
        $total_value_discount_costs = 0;
        $total_value_costs = $contract->total_cost + $contract->total_extra;
        $stt = [
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
        ];
        $strIndex = 2;

        $promotions = FirmContractPromotion::where('firm_contract_id', $contract->id)->get();
        if (count($promotions)) {
            $data .= '<tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>' . $stt[$strIndex] . '</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: left" colspan="7"><b>HÀNG KHUYẾN MÃI</b></td>
            </tr>';
            foreach ($promotions as $index => $promotion) {
                $origin = $promotion->origin_name ?? Product::find($promotion->product_id)->origin->name;
                $data .= '<tr>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center">' . ($index + 1) . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word">'
                . ($promotion->product_name) . '<br>'
                . '<b>Mã hàng: </b>' . $promotion->code . '<br>'
                . '<b>Thương hiệu: </b>' . $promotion->brand_name . '<br>'
                . '<b>Xuất xứ: </b>' . $origin . '<br>'
                . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word">' . ($promotion->model_name) . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word">' . ($promotion->unit_name) . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($promotion->quantity) . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency(0) . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency(0) . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word">' . ($promotion->note ?? '') . '</td>';
                $data .= '</tr>';
            }
            $strIndex++;
        }

        if (count($costs)) {
            $data .= '<tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>' . $stt[$strIndex] . '</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: left" colspan="7"><b>CHI PHÍ DỊCH VỤ</b></td>
                </tr>

                 <tr>
                    <td></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center" colspan="3"><b>Tên chi phí</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center" colspan="2"><b>Thành tiền</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center" colspan="2"><b>Ghi chú</b></td>
                </tr>
                ';
            foreach ($costs as $key => $cost) {
                $total_value_discount_costs += $cost->value_discount;

                $data .= '<tr>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 40px">' . ($key + 1) . '</td>';
                $data .= '<td colspan="3" style="vertical-align: center; word-wrap: break-word">' . ($cost->name) . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right" colspan="2">' . formatCurrency($cost->price + $cost->value_extra) . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word" colspan="2">' . ($cost->note) . '</td>';
                $data .= '</tr>';
            }
            $strIndex++;
        }

        if (count($revenue_costs)) {
            $data .= '<tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>' . $stt[$strIndex] . '</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: left" colspan="7"><b>DỊCH VỤ ĐI KÈM</b></td>
                </tr>

                 <tr>
                    <td></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center" colspan="3"><b>Tên chi phí</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center" colspan="2"><b>Thành tiền</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center" colspan="2"><b>Ghi chú</b></td>
                </tr>
                ';

            foreach ($revenue_costs as $key => $revenue_cost) {
                $total_value_discount_costs += $revenue_cost->value_discount;

                $data .= '<tr>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 40px">' . ($key + 1) . '</td>';
                $data .= '<td colspan="3" style="vertical-align: center; word-wrap: break-word">' . ($revenue_cost->name) . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right" colspan="2">' . formatCurrency($revenue_cost->price + $revenue_cost->value_extra) . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word" colspan="2">' . ($revenue_cost->note) . '</td>';
                $data .= '</tr>';
            }
            $strIndex++;
        }

        if (floatval($contract->delivery_after_vat) > 0) {
            $data .= '<tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>' . $stt[$strIndex] . '</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: left" colspan="3"><b>VẬN CHUYỂN</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: right" colspan="4">' . formatCurrency($contract->delivery_cost + $contract->delivery_extra) . '</td>
                </tr>';
            $strIndex++;
        }

        // tổng tiền giảm giá
        $total_cost_discount = $contract->total_product_discount + $total_value_discount_costs + $contract->delivery_discount;
        $result['TONG_THANH_TIEN'] = formatCurrency($total_value_costs);

        $result['TONG_GIAM_GIA'] = formatCurrency($total_cost_discount);
        $result['TONG_TIEN_SAU_GIAM_GIA'] = formatCurrency(($total_value_costs + $contract->delivery_cost + $contract->delivery_extra + $total_cost_products) - $total_cost_discount);

        $result['TONG_THUE'] = formatCurrency($contract->total_vat);
        $result['THANH_TIEN'] = formatCurrency($contract->total_after_vat);

        $data .= '<tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>' . $stt[$strIndex] . '</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: left" colspan="7"><b>TỔNG THANH TOÁN</b></td>
                </tr>
                <tr >
                    <td> </td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><strong style="white-space: nowrap">Tổng thành tiền</strong></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right" colspan="5"><b>' . $result['TONG_THANH_TIEN'] . '</b></td>
                </tr>';
        if ($result['TONG_GIAM_GIA']) {
            $data .= '
                <tr>
                    <td></td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><strong style="white-space: nowrap">Tổng giảm giá</strong></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right" colspan="5"><b>' . $result['TONG_GIAM_GIA'] . '</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><strong style="white-space: nowrap">Tổng tiền sau giảm giá</strong></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right" colspan="5"><b>' . $result['TONG_TIEN_SAU_GIAM_GIA'] . '</b></td>
                </tr>';
        }

        if ($contract->total_vat > 0) {
            $data .= '
                <tr>
                    <td></td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><strong style="white-space: nowrap">Thuế VAT</strong></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right" colspan="5"><b>' . $result['TONG_THUE'] . '</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right" colspan="5"><b>' . $result['THANH_TIEN'] . '</b></td>
                </tr>';
        }


        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Model</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>ĐVT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>SL</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Đơn giá</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Thành tiền</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    //chi tiết có giá có serial
    public function getDeliveryReportProductTableHasSerial($contract)
    {
        $data = '<tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>I</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: left" colspan="8"><b>HÀNG HÓA</b></td>
            </tr>';
        $tabs = $contract->tabs;
        $index = 1;
        $total_cost_products = 0;
        // Lấy danh sách phục lục bổ sung
        $annexesContract = FirmContract::where('parent_contract_id', $contract->id)->where('type', FirmContract::PL_BO_SUNG)
            ->where('status', FirmContract::CO_HIEU_LUC)
            ->get();
        // Lấy danh sách phục lục giảm
        $reductionContract = FirmContract::where('parent_contract_id', $contract->id)->where('type', FirmContract::PL_GIAM)
            ->where('status', FirmContract::CO_HIEU_LUC)
            ->get();
        $dataAll = [];
        foreach ($tabs as $tab) {
            foreach ($tab->products as $product) {
                if (!($dataAll[$product->product_id] ?? '')) {
                    $dataAll[$product->product_id] = $product->toArray();
                } else {
                    $dataAll[$product->product_id]['quantity'] += $product->quantity;
                }
            }
        }

        foreach ($annexesContract as $ann) {
            foreach ($ann->tabs ?? [] as $tab) {
                foreach ($tab->products as $product) {
                    if (!($dataAll[$product->product_id] ?? '')) {
                        $dataAll[$product->product_id] = $product->toArray();
                    } else {
                        $dataAll[$product->product_id]['quantity'] += $product->quantity;
                    }
                }
            }
        }

        foreach ($reductionContract as $reduction) {
            foreach ($reduction->products as $product) {
                if (($dataAll[$product->product_id] ?? '')) {
                    $productNew = $dataAll[$product->product_id];
                    $quantity = $productNew['quantity'] - $product->quantity;
                    if ($quantity > 0) {
                        $dataAll[$product->product_id]['quantity'] = $quantity;
                    } else {
                        unset($dataAll[$product->product_id]);
                    }
                }
            }
        }

        foreach ($dataAll as $product) {
            $origin = $product['origin_name'] ?? Product::find($product['product_id'])->origin->name;
            $data .= '<tr>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center">' . ($index++) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word">'
            . ($product['product_name']) . '<br>'

            . '<b>Thương hiệu: </b>' . $product['brand_name'] . '<br>'
            . '<b>Xuất xứ: </b>' . $origin . '<br>'
            . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word">' . ($product['model_name']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word">' . ($product['unit_name']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['quantity']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['price_with_extra']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['price_with_extra'] * $product['quantity']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word"></td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word">' . $product['note'] . '</td>';
            $data .= '</tr>';
        }

        $costs = $contract->costs;
        $revenue_costs = $contract->revenue_costs;
        $total_value_discount_costs = 0;
       // $total_value_costs = 0;
        $total_value_costs = $contract->total_cost + $contract->total_extra;
        $stt = [
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
        ];
        $strIndex = 2;

        $promotions = FirmContractPromotion::where('firm_contract_id', $contract->id)->get();
        if (count($promotions)) {
            $data .= '<tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>' . $stt[$strIndex] . '</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: left" colspan="8"><b>HÀNG KHUYẾN MÃI</b></td>
            </tr>';
            foreach ($promotions as $index => $promotion) {
                $origin = $promotion->origin_name ?? Product::find($promotion->product_id)->origin->name;
                $data .= '<tr>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center">' . ($index + 1) . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word">'
                . ($promotion->product_name) . '<br>'
                . '<b>Mã hàng: </b>' . $promotion->code . '<br>'
                . '<b>Thương hiệu: </b>' . $promotion->brand_name . '<br>'
                . '<b>Xuất xứ: </b>' . $origin . '<br>'
                . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word">' . ($promotion->model_name) . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word">' . ($promotion->unit_name) . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($promotion->quantity) . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency(0) . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency(0) . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word"></td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word">' . ($promotion->note ?? '') . '</td>';
                $data .= '</tr>';
            }
            $strIndex++;
        }

        if (count($costs)) {
            $data .= '<tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>' . $stt[$strIndex] . '</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: left" colspan="8"><b>CHI PHÍ DỊCH VỤ</b></td>
                </tr>

                <tr>
                    <td></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center" colspan="3"><b>Tên chi phí</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center" colspan="2"><b>Thành tiền</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Serial</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center" colspan="2"><b>Ghi chú</b></td>
                </tr>
                ';
            foreach ($costs as $key => $cost) {
                $total_value_discount_costs += $cost->value_discount;

                $data .= '<tr>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 40px">' . ($key + 1) . '</td>';
                $data .= '<td colspan="3" style="vertical-align: center; word-wrap: break-word">' . ($cost->name) . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right" colspan="2">' . formatCurrency($cost->price + $cost->value_extra) . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word"></td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word" colspan="2">' . ($cost->note) . '</td>';
                $data .= '</tr>';
            }
            $strIndex++;
        }

        if (count($revenue_costs)) {
            $data .= '<tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>' . $stt[$strIndex] . '</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: left" colspan="8"><b>DỊCH VỤ ĐI KÈM</b></td>
                </tr>

                <tr>
                    <td></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center" colspan="3"><b>Tên chi phí</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center" colspan="2"><b>Thành tiền</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Số serial</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center" colspan="2"><b>Ghi chú</b></td>
                </tr>
                ';

            foreach ($revenue_costs as $key => $revenue_cost) {
                $total_value_discount_costs += $revenue_cost->value_discount;
                //$total_value_costs += $revenue_cost->price + $revenue_cost->value_extra;

                $data .= '<tr>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 40px">' . ($key + 1) . '</td>';
                $data .= '<td colspan="3" style="vertical-align: center; word-wrap: break-word">' . ($revenue_cost->name) . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right" colspan="2">' . formatCurrency($revenue_cost->price + $revenue_cost->value_extra) . '</td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word"></td>';
                $data .= '<td style="vertical-align: center; word-wrap: break-word" colspan="2">' . ($revenue_cost->note) . '</td>';
                $data .= '</tr>';
            }
            $strIndex++;
        }

        if (floatval($contract->delivery_after_vat) > 0) {
            $data .= '<tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>' . $stt[$strIndex] . '</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: left" colspan="3"><b>VẬN CHUYỂN</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: right" colspan="5">' . formatCurrency($contract->delivery_cost + $contract->delivery_extra) . '</td>
                </tr>';
            $strIndex++;
        }

        // tổng tiền giảm giá
        $total_cost_discount = $contract->total_product_discount + $total_value_discount_costs + $contract->delivery_discount;
        $result['TONG_THANH_TIEN'] = formatCurrency($total_value_costs);

        $result['TONG_GIAM_GIA'] = formatCurrency($total_cost_discount);
        $result['TONG_TIEN_SAU_GIAM_GIA'] = formatCurrency(($total_value_costs + $contract->delivery_cost + $contract->delivery_extra + $total_cost_products) - $total_cost_discount);

        $result['TONG_THUE'] = formatCurrency($contract->total_vat);
        $result['THANH_TIEN'] = formatCurrency($contract->total_after_vat);

        $data .= '<tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>' . $stt[$strIndex] . '</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: left" colspan="8"><b>TỔNG THANH TOÁN</b></td>
                </tr>
                <tr >
                    <td> </td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><strong style="white-space: nowrap">Tổng thành tiền</strong></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right" colspan="6"><b>' . $result['TONG_THANH_TIEN'] . '</b></td>
                </tr>';
        if ($result['TONG_GIAM_GIA']) {
            $data .= '
                <tr>
                    <td></td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><strong style="white-space: nowrap">Tổng giảm giá</strong></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right" colspan="6"><b>' . $result['TONG_GIAM_GIA'] . '</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><strong style="white-space: nowrap">Tổng tiền sau giảm giá</strong></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right" colspan="6"><b>' . $result['TONG_TIEN_SAU_GIAM_GIA'] . '</b></td>
                </tr>';
        }

        if ($contract->total_vat > 0) {
            $data .= '
                <tr>
                    <td></td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><strong style="white-space: nowrap">Thuế VAT</strong></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right" colspan="6"><b>' . $result['TONG_THUE'] . '</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right" colspan="6"><b>' . $result['THANH_TIEN'] . '</b></td>
                </tr>';
        }


        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Model</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>ĐVT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>SL</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Đơn giá</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Thành tiền</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Số serial</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public function getDeliveryReportCommodity($contract)
    {
        $data = '';
        $tabs = $contract->tabs;
        $index = 1;
        $total_cost_products = 0;
        // Lấy danh sách phục lục bổ sung
        $annexesContract = FirmContract::where('parent_contract_id', $contract->id)->where('type', FirmContract::PL_BO_SUNG)
            ->where('status', FirmContract::CO_HIEU_LUC)
            ->get();
        // Lấy danh sách phục lục giảm
        $reductionContract = FirmContract::where('parent_contract_id', $contract->id)->where('type', FirmContract::PL_GIAM)
            ->where('status', FirmContract::CO_HIEU_LUC)
            ->get();
        $dataAll = [];
        foreach ($tabs as $tab) {
            foreach ($tab->products as $product) {
                if (!isset($dataAll[$product->product_id])) {
                    $dataAll[$product->product_id] = $product->toArray();
                } else {
                    $dataAll[$product->product_id]['quantity'] += $product->quantity;
                }
            }
        }

        foreach ($annexesContract as $ann) {
            foreach ($ann->tabs ?? [] as $tab) {
                foreach ($tab->products as $product) {
                    if (!($dataAll[$product->product_id] ?? '')) {
                        $dataAll[$product->product_id] = $product->toArray();
                    } else {
                        $dataAll[$product->product_id]['quantity'] += $product->quantity;
                    }
                }
            }
        }

        foreach ($reductionContract as $reduction) {
            foreach ($reduction->products as $product) {
                if (($dataAll[$product->product_id] ?? '')) {
                    $productNew = $dataAll[$product->product_id];
                    $quantity = $productNew['quantity'] - $product->quantity;
                    if ($quantity > 0) {
                        $dataAll[$product->product_id]['quantity'] = $quantity;
                    } else {
                        unset($dataAll[$product->product_id]);
                    }
                }
            }
        }

        foreach ($dataAll as $product) {
            $data .= '<tr>';
            $data .= '<td style="text-align: center">' . ($index++) . '</td>';
            $data .= '<td style="vertical-align: center">' . ($product['product_name']) . '</td>';
            $data .= '<td style="vertical-align: center">' . ($product['model_name'] ?? '') . '</td>';
            $data .= '<td style="vertical-align: center">' . ($product['brand->name'] ?? '') . '</td>';
            $data .= '<td style="vertical-align: center">' . ($product['unit_name']) . '</td>';
            $data .= '<td style="vertical-align: center ; text-align: right">' . formatCurrency($product['quantity']) . '</td>';
            $data .= '<td style="vertical-align: center">' . $product['note'] . '</td>';
            $data .= '</tr>';
        }

        $costs = $contract->costs;
        $revenue_costs = $contract->revenue_costs;
        $total_value_discount_costs = 0;
        $total_value_costs = 0;
        $str = 'II';

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Thương hiệu</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>

                    <td style="text-align: center"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    //chi tiết không có giá
    public function getProductTableAcceptanceReport($contract)
    {
        $data = '';
        $tabs = $contract->tabs;
        // Lấy danh sách phục lục bổ sung
        $annexesContract = FirmContract::where('parent_contract_id', $contract->id)->where('type', FirmContract::PL_BO_SUNG)
            ->where('status', FirmContract::CO_HIEU_LUC)
            ->get();
        // Lấy danh sách phục lục giảm
        $reductionContract = FirmContract::where('parent_contract_id', $contract->id)->where('type', FirmContract::PL_GIAM)
            ->where('status', FirmContract::CO_HIEU_LUC)
            ->get();

        $index = 1;
        $total_cost_products = 0;
        $dataAll = [];
        foreach ($tabs as $tab) {
            foreach ($tab->products as $product) {
                if (!($dataAll[$product->product_id] ?? '')) {
                    $dataAll[$product->product_id] = $product->toArray();
                } else {
                    $dataAll[$product->product_id]['quantity'] += $product->quantity;
                }
            }
        }
        foreach ($annexesContract as $ann) {
            foreach ($ann->tabs ?? [] as $tab) {
                foreach ($tab->products as $product) {
                    if (!($dataAll[$product->product_id] ?? '')) {
                        $dataAll[$product->product_id] = $product->toArray();
                    } else {
                        $dataAll[$product->product_id]['quantity'] += $product->quantity;
                    }
                }
            }
        }

        foreach ($reductionContract as $reduction) {
            foreach ($reduction->products as $product) {
                if (($dataAll[$product->product_id] ?? '')) {
                    $productNew = $dataAll[$product->product_id];
                    $quantity = $productNew['quantity'] - $product->quantity;
                    if ($quantity > 0) {
                        $dataAll[$product->product_id]['quantity'] = $quantity;
                    } else {
                        unset($dataAll[$product->product_id]);
                    }
                }
            }
        }

        foreach ($dataAll as $product) {
            $origin = $product['origin_name'] ?? Product::find($product['product_id'])->origin->name;
            $data .= '<tr>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center">' . ($index++) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word">'
            . ($product['product_name']) . '<br>'

            . '<b>Thương hiệu: </b>' . $product['brand_name'] . '<br>'
            . '<b>Xuất xứ: </b>' . $origin
            . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word">' . ($product['model_name']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word">' . ($product['unit_name']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word ; text-align: right">' . formatCurrency($product['quantity']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word ; text-align: right"></td>';
            $data .= '</tr>';
        }

        $costs = $contract->costs;
        $revenue_costs = $contract->revenue_costs;
        $total_value_discount_costs = 0;
        $total_value_costs = 0;
        $str = 'II';

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 5%"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 35%"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 20%"><b>Model</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 10%"><b>ĐVT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 5%"><b>SL</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 25%"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    //chi tiết không có giá có serial
    public function getProductTableAcceptanceReportHasSerial($contract)
    {
        $data = '';
        $tabs = $contract->tabs;
        // Lấy danh sách phục lục bổ sung
        $annexesContract = FirmContract::where('parent_contract_id', $contract->id)->where('type', FirmContract::PL_BO_SUNG)
            ->where('status', FirmContract::CO_HIEU_LUC)
            ->get();
        // Lấy danh sách phục lục giảm
        $reductionContract = FirmContract::where('parent_contract_id', $contract->id)->where('type', FirmContract::PL_GIAM)
            ->where('status', FirmContract::CO_HIEU_LUC)
            ->get();

        $index = 1;
        $total_cost_products = 0;
        $dataAll = [];
        foreach ($tabs as $tab) {
            foreach ($tab->products as $product) {
                if (!isset($dataAll[$product->product_id])) {
                    $dataAll[$product->product_id] = $product->toArray();
                } else {
                    $dataAll[$product->product_id]['quantity'] += $product->quantity;
                }
            }
        }

        foreach ($annexesContract as $ann) {
            foreach ($ann->tabs ?? [] as $tab) {
                foreach ($tab->products as $product) {
                    if (!($dataAll[$product->product_id] ?? '')) {
                        $dataAll[$product->product_id] = $product->toArray();
                    } else {
                        $dataAll[$product->product_id]['quantity'] += $product->quantity;
                    }
                }
            }
        }

        foreach ($reductionContract as $reduction) {
            foreach ($reduction->products as $product) {
                if (($dataAll[$product->product_id] ?? '')) {
                    $productNew = $dataAll[$product->product_id];
                    $quantity = $productNew['quantity'] - $product->quantity;
                    if ($quantity > 0) {
                        $dataAll[$product->product_id]['quantity'] = $quantity;
                    } else {
                        unset($dataAll[$product->product_id]);
                    }
                }
            }
        }

        foreach ($dataAll as $product) {
            $origin = $product['origin_name'] ?? Product::find($product['product_id'])->origin->name;
            $data .= '<tr>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center">' . ($index++) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word">'
            . ($product['product_name']) . '<br>'
            . '<b>Thương hiệu: </b>' . $product['brand_name'] . '<br>'
            . '<b>Xuất xứ: </b>' . $origin
            . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word">' . ($product['model_name']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word">' . ($product['unit_name']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word ; text-align: right">' . formatCurrency($product['quantity']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word ; text-align: right"></td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word ; text-align: right"></td>';
            $data .= '</tr>';
        }

        $costs = $contract->costs;
        $revenue_costs = $contract->revenue_costs;
        $total_value_discount_costs = 0;
        $total_value_costs = 0;
        $str = 'II';

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 5%"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 30%"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 20%"><b>Model</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 10%"><b>ĐVT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 5%"><b>SL</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 10%"><b>Số serial</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 20%"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    // chi tiết không có giá
    public function getAnnexesProductTableAcceptanceReport($contract)
    {
        $data = '';
        $tabs = $contract->tabs;
        // Lấy danh sách phục lục giảm
        $reductionContract = FirmContract::where('parent_contract_id', $contract->id)->where('type', FirmContract::PL_GIAM)
            ->where('status', FirmContract::CO_HIEU_LUC)
            ->get();

        $index = 1;
        $total_cost_products = 0;
        $dataAll = [];
        foreach ($tabs as $tab) {
            foreach ($tab->products as $product) {
                if (!isset($dataAll[$product->product_id])) {
                    $dataAll[$product->product_id] = $product->toArray();
                } else {
                    $dataAll[$product->product_id]['quantity'] += $product->quantity;
                }
            }
        }

        foreach ($reductionContract as $reduction) {
            foreach ($reduction->products as $product) {
                if (($dataAll[$product->product_id] ?? '')) {
                    $productNew = $dataAll[$product->product_id];
                    $quantity = $productNew['quantity'] - $product->quantity;
                    if ($quantity > 0) {
                        $dataAll[$product->product_id]['quantity'] = $quantity;
                    } else {
                        unset($dataAll[$product->product_id]);
                    }
                }
            }
        }

        foreach ($dataAll as $product) {
            $origin = $product['origin_name'] ?? Product::find($product['product_id'])->origin->name;
            $data .= '<tr>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center">' . ($index++) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: left">'
            . ($product['product_name']) . '<br>'
            . '<b>Thương hiệu: </b>' . $product['brand_name'] . '<br>'
            . '<b>Xuất xứ: </b>' . $origin
            . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: left">' . ($product['model_name']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: left">' . ($product['unit_name']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['quantity']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right"></td>';
            $data .= '</tr>';
        }

        $costs = $contract->costs;
        $revenue_costs = $contract->revenue_costs;
        $total_value_discount_costs = 0;
        $total_value_costs = 0;
        $str = 'II';

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 5%"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 35%"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 20%"><b>Model</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 10%"><b>ĐVT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 5%"><b>SL</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 25%"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    // chi tiết không có giá có serial
    public function getAnnexesProductTableAcceptanceReportHasSerial($contract)
    {
        $data = '';
        $tabs = $contract->tabs;
        // Lấy danh sách phục lục giảm
        $reductionContract = FirmContract::where('parent_contract_id', $contract->id)->where('type', FirmContract::PL_GIAM)
            ->where('status', FirmContract::CO_HIEU_LUC)
            ->get();

        $index = 1;
        $total_cost_products = 0;
        $dataAll = [];
        foreach ($tabs as $tab) {
            foreach ($tab->products as $product) {
                if (!isset($dataAll[$product->product_id])) {
                    $dataAll[$product->product_id] = $product->toArray();
                } else {
                    $dataAll[$product->product_id]['quantity'] += $product->quantity;
                }
            }
        }

        foreach ($reductionContract as $reduction) {
            foreach ($reduction->products as $product) {
                if (($dataAll[$product->product_id] ?? '')) {
                    $productNew = $dataAll[$product->product_id];
                    $quantity = $productNew['quantity'] - $product->quantity;
                    if ($quantity > 0) {
                        $dataAll[$product->product_id]['quantity'] = $quantity;
                    } else {
                        unset($dataAll[$product->product_id]);
                    }
                }
            }
        }

        foreach ($dataAll as $product) {
            $origin = $product['origin_name'] ?? Product::find($product['product_id'])->origin->name;
            $data .= '<tr>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center">' . ($index++) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: left">'
            . ($product['product_name']) . '<br>'
            . '<b>Thương hiệu: </b>' . $product['brand_name'] . '<br>'
            . '<b>Xuất xứ: </b>' . $origin
            . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: left">' . ($product['model_name']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: left">' . ($product['unit_name']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product['quantity']) . '</td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right"></td>';
            $data .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right"></td>';
            $data .= '</tr>';
        }

        $costs = $contract->costs;
        $revenue_costs = $contract->revenue_costs;
        $total_value_discount_costs = 0;
        $total_value_costs = 0;
        $str = 'II';

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 5%"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 30%"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 20%"><b>Model</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 10%"><b>ĐVT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 5%"><b>SL</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 10%"><b>Số serial</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 20%"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

}
