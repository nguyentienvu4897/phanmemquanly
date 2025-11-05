<?php

namespace App\Services\PrintTemplate;

use App\Contract;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Customer;
use App\Model\Sale\CustomerDemand;
use App\Quotation;
use Carbon\Carbon;
use App\Model\Sale\Firm\Quotation\FirmQuotationComboGroupOptionProduct;
use App\Product;
use NumberFormatter;

class FirmQuotationPrint
{
    /**
     * @param $template_type
     * @param $print_group
     * @return array
     */
    public function getPrintSyntheTemplate($quotation, $template_type, $print_short, $ex_pdf = false)
    {
        $result = [];
        $result['HEADER'] = $ex_pdf ? safeImage($quotation->employee_create->info->company->header) : $quotation->employee_create->info->company->header;
        $result['SO_BAO_GIA'] = $quotation->code;
        $result['TEN_KHACH_HANG'] = $quotation->customer_type == 1 ? $quotation->customer_name : $quotation->customer_contact_name;
        $result['TEN_DON_VI'] = $quotation->customer_type == 1 ? $quotation->customer->gara_name : ($quotation->customer_short_name ? $quotation->customer_short_name : $quotation->customer_name);
        $result['DIA_CHI'] = $quotation->customer_address;
        $result['NGAY'] = Carbon::now()->format("d");
        $result['THANG'] = Carbon::now()->format("m");
        $result['NAM'] = Carbon::now()->format("Y");
        if ($quotation->customer_type == 1) {
            $result['DIEN_THOAI_LIEN_HE'] = $quotation->customer_mobile;
            $result['EMAIL_LIEN_HE'] = $quotation->customer_email;
        } else {
            $result['DIEN_THOAI_LIEN_HE'] = $quotation->customer_contact_phone;
            $result['EMAIL_LIEN_HE'] = '';
        }
        $result['NGAY_BAO_GIA'] = Carbon::parse($quotation->created_at)->format("d/m/Y");
        $result['NGUOI_BAO_GIA'] = $quotation->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_BAO_GIA'] = $quotation->employee_create->info->telephone;
        $result['EMAIL_NGUOI_BAO_GIA'] = $quotation->employee_create->info->email;
        $result['HIEU_LUC_BAO_GIA'] = $quotation->date_of_entering ? Carbon::parse($quotation->created_at->addDays($quotation->date_of_entering))->format("d/m/Y"): '';
        $result['MA_KHACH_HANG'] = $quotation->customer_name;

        $result['DIEU_KHOAN_BAO_GIA'] = preg_replace('/<\/?br\s*\/?>/', '<br>', $quotation->footer);
        $result['DIA_CHI_GIAO_HANG'] = $quotation->delivery_place;

        if($quotation->customer_demand_ids) {
            $customer_demands = CustomerDemand::query()->whereIn('id', json_decode($quotation->customer_demand_ids))->get();
            $str_nhu_cau_kh = '';
            foreach ($customer_demands as $customer_demand) {
                $str_nhu_cau_kh .= '- '.$customer_demand->name.'<br/>';
            }
            $result['NHU_CAU_KH'] = $str_nhu_cau_kh;
        } else {
            $result['NHU_CAU_KH'] = '';
        }

        $result['GHI_CHU_KH'] = $quotation->note ? ('- '.$quotation->note) : '';

        //
        if ($template_type == 1 && !$print_short) {
            $result['CHI_TIET_BAO_GIA'] = $this->getProductTableExtraContentAttribute($quotation, $ex_pdf);
        }
        if ($template_type == 2 && !$print_short) {
            $result['CHI_TIET_BAO_GIA'] = $this->getProductTableExtraContentByGroup2Attribute($quotation, $ex_pdf);
        }

        if ($template_type == 1 && $print_short) {
            $result['CHI_TIET_BAO_GIA'] = $this->getProductTableShortAttribute($quotation, $ex_pdf);
        }

        if ($template_type == 2 && $print_short) {
            $result['CHI_TIET_BAO_GIA'] = $this->getProductTableExtraContentByGroup2Attribute($quotation, $ex_pdf);
        }

//        if ($template_type == 1 && $print_short) {
//            $result['CHI_TIET_BAO_GIA'] = $this->getProductTableExtraContentByGroupAttribute($quotation);
//        }
//        if ($template_type == 2 && $print_short) {
//            $result['CHI_TIET_BAO_GIA'] = $this->getProductTableExtraContentByGroup2Attribute($quotation);
//        }

        $sum_vat = $quotation->total_product_vat + $quotation->total_revenue_vat + $quotation->total_other_vat + $quotation->delivery_vat;

        $result['VAT_NOTE'] = $sum_vat ? 'Giá trên đã bao gồm thuế VAT' : 'Giá trên chưa bao gồm thuế VAT';

        $result['VAN_CHUYEN_NOTE'] = formatCurrency($quotation->delivery_cost) ? 'đã bao gồm chi phí vận chuyển' : 'chưa bao gồm chi phí vận chuyển';
        return $result;
    }


    /**
     * @return string
     */
    public function getProductTableExtraContentAttribute($quotation, $ex_pdf)
    {
        $extend = app()->request->get('extend');
        $data = '<tr>
                <td style="text-align: center"><b>I</b></td>
                <td style="text-align: left" colspan="7"><b>HÀNG BÁN</b></td>
            </tr>';

        $total_cost_products = 0;
        $tabs = $quotation->tabs;
        $index = 1;
        foreach ($tabs as $tab) {
            foreach ($tab->products as $product) {
                $total_cost_products += $product->price * $product->quantity;
                $data .= '<tr>';
                $data .= '<td style="text-align: center">'.($index++).'</td>';
                if ($product->note) {
                    $note =  "<span>Ghi chú: ".$product->note."</span><br>" ;
                } else {
                    $note = '';
                }

                $data .=
                    '<td style="word-break: break-word;">
                            <div><b>'.$product->product_name.'</b></div>
                           '.$note.'
                            <span>Model: '.$product->model_name.'</span><br>
                            <span>Thương hiệu: '.$product->brand_name.'</span><br>
                            <span>Xuất xứ: '.$product->origin_name.'</span><br>';
                $data .= ($product->attribute_extra_content ? '<span><b><i>Thông số cơ bản: </i></b><br>'.$product->attribute_extra_content.'</span>' : '');
                if ($extend == 1) {
                    $data .= ($product->extend_attributes ? '<span><b><i>- Đặc điểm:</i></b> <br>'.($product->extend_attributes).'</span>' : '')
                        .($product->standard_accessories ? '<span><b><i>- Phụ kiện tiêu chuẩn:</i></b> <br>'.($product->standard_accessories).'</span>' : '');
                }
                $data .= '</td>';
                $data .= '<td style="vertical-align: center">'.($product->unit_name).'</td>';
                $data .= '<td style="vertical-align: center ; text-align: center">'.formatCurrency($product->quantity).'</td>';
                $data .='<td style="vertical-align:  center; text-align: right">'.formatCurrency($product->price).'</td>';
                $data .=  '<td style="vertical-align: center; text-align: right">'.formatCurrency($product->price * $product->quantity).'</td>';
                $data .= '<td style="vertical-align: center">'.$product->guarantee_data.'</td>';
                $data .=  '<td style="vertical-align: center; text-align: center">';


                if($ex_pdf) {
                    if(file_exists(public_path($product->avatar))) {
                        $patch_image = 'data:image/png;base64,'.base64_encode(file_get_contents(public_path($product->avatar)));
                    } else $patch_image = '';
                } else {
                    $patch_image = $product->avatar;
                }
                $data .= ($product->avatar ? '<div><img width="75" height="75" src="'.$patch_image.'"></div>' : '');
                if ($extend && $product->product_galleries) {
                    $galleries = json_decode($product->product_galleries);
                    foreach($galleries as $img) {
                        $data .= '<div><img width="75" height="75" src="'.$img->url.'"></div>';
                    }
                }
                $data .=  '</td> </tr>';
            }
        }

        $costs = $quotation->costs;
        $revenue_costs = $quotation->revenue_costs;

        $total_value_cost = 0;
        $total_value_revenue_cost = 0;

        $str = 'II';

        foreach ($tabs as $tab) {
            if ($tab->tab_combo_product) {
                $products = FirmQuotationComboGroupOptionProduct::where('combo_campaign_id', $tab->combo_campaign_id)
                                                            ->where('take_qty', '>', 0)
                                                            ->where('firm_quotation_id', $tab->firm_quotation_id)
                                                            ->get();
                $data .= '<tr>
                    <td style="text-align: center"><b>'.$str.'</b></td>
                    <td style="text-align: left" colspan="7"><b>HÀNG KHUYẾN MẠI</b></td>
                </tr>';
                foreach ($products as $k => $product) {
                    $pro = Product::findOrFail($product->product_id);
                    $k +=1;
                    $data .= '<tr>';
                    $data .= '<td style="text-align: center">'.($k).'</td>';
                    $data .=
                        '<td style="word-break: break-word;">
                                    <div><b>'.$product->product_name.'</b></div>
                                    <span>Model: '.$product->model_name.'</span><br>
                                    <span>Thương hiệu: '.$pro->brand->name.'</span><br>
                                    <span>Xuất xứ: '.$pro->origin->name.'</span><br>';
                    $data .= '<td style="text-align: left">'.$product->unit_name.'</td>';
                    $data .= '<td style="text-align: center">'.formatCurrency($product->take_qty).'</td>';
                    $data .= '<td style="text-align: right">0</td>';
                    $data .= '<td style="text-align: right">0</td>';
                    $data .= '<td style="text-align: right"></td>';
                    $data .= '<td style="text-align: center">';
                    $data .= ($pro->avatar ? '<div><img width="75" height="75" src="'.$pro->avatar.'"></div>' : '');
                    $data .=  '</td> </tr>';
                }
                $str = 'III';
            }
        }

        if(count($revenue_costs))
        {
            $data .= '<tr>
                <td style="text-align: center"><b>'.$str.'</b></td>
                <td style="text-align: left"colspan="7"><b>DỊCH VỤ ĐI KÈM</b></td>
                </tr>

                 <tr>
                    <td></td>

                    <td style="text-align: center" colspan="3"><b>Tên dịch vụ</b></td>

                    <td style="text-align: center" colspan="2"><b>Thành tiền</b></td>
                    <td style="text-align: center" colspan="2"><b>Ghi chú</b></td>
                </tr>
                ';

            foreach ($revenue_costs as $key => $revenue_cost)
            {
                $total_value_revenue_cost += $revenue_cost->price;
                $data .= '<tr>';
                $data .= '<td style="text-align: center; width: 40px">'.($key + 1).'</td>';
                $data .= '<td colspan="3">'.($revenue_cost->name).'</td>';

                $data .= '<td style="text-align: right" colspan="2">'.formatCurrency($revenue_cost->price).'</td>';

                $data .= '<td style="text-align: center" colspan="2">'.($revenue_cost->note).'</td>';
                $data .= '</tr>';
            }
            $str = 'IV';

        }

        if(count($costs))
        {
            $data .= '<tr>
                <td style="text-align: center"><b>'.$str.'</b></td>
                <td style="text-align: left"colspan="7"><b>CHI PHÍ KHÁC</b></td>
                </tr>

                 <tr>
                    <td></td>
                    <td style="text-align: center" colspan="3"><b>Tên chi phí</b></td>
                    <td style="text-align: center" colspan="2"><b>Thành tiền</b></td>
                    <td style="text-align: center" colspan="2"><b>Ghi chú</b></td>
                </tr>
                ';

            foreach ($costs as $key => $cost)
            {
                $total_value_cost += $cost->price;

                $data .= '<tr>';
                $data .= '<td style="text-align: center; width: 40px">'.($key + 1).'</td>';
                $data .= '<td colspan="3">'.($cost->name).'</td>';
                $data .= '<td style="text-align: right" colspan="2">'.formatCurrency($cost->price).'</td>';
                $data .= '<td style="text-align: center" colspan="2">'.($cost->note).'</td>';
                $data .= '</tr>';
            }
            $str = 'V';
        }

        if (floatval($quotation->delivery_after_vat) > 0)
        {
            $data .= '<tr>
                <td style="text-align: center"><b>'.$str.'</b></td>
                <td style="text-align: left" colspan="3"><b>VẬN CHUYỂN</b></td>
                <td style="text-align: right"colspan="4">'.formatCurrency($quotation->delivery_cost).'</td>
                </tr>';
            if ($str === 'IV') {
                $str = 'V';
            } else {
                $str = 'VI';
            }
        }

        $result['TONG_THANH_TIEN'] =
            ($total_cost_products + $total_value_cost + $total_value_revenue_cost + $quotation->delivery_cost);
        $result['TONG_THUE'] = ($quotation->total_product_vat + $quotation->total_revenue_vat + $quotation->total_other_vat + $quotation->delivery_vat);

        $result['THANH_TIEN'] = ( $result['TONG_THANH_TIEN'] + $result['TONG_THUE']);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($result['TONG_THANH_TIEN'] + $result['TONG_THUE'], false)) .' đồng';

        $data .= '<tr>
                    <td style="text-align: center"><b>'.$str.'</b></td>
                    <td style="text-align: left"colspan="7"><b>TỔNG THANH TOÁN</b></td>
                </tr>
                <tr >
                    <td> </td>
                    <td colspan="3" style="text-align:left"><strong style="white-space: nowrap">Tổng thành tiền</strong></td>
                    <td colspan="4" style="text-align:right"><b>'.formatCurrency($result['TONG_THANH_TIEN']).'</b></td>
                </tr>';

        if ($result['TONG_THUE']) {
            $data .= '
                <tr>
                    <td></td>
                    <td colspan="3" style="text-align:left"><strong style="white-space: nowrap">Thuế VAT</strong></td>
                    <td colspan="4"  style="text-align:right"><b>'.formatCurrency($result['TONG_THUE']).'</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="3" style="text-align:left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td colspan="4" style="text-align:right"><b>'.formatCurrency($result['THANH_TIEN']).'</b></td>
                </tr>';
        }

        $data .= '<tr>
                    <td> </td>
                    <td colspan="7" style="text-align:left"><strong>Bằng chữ: '.$result['BANG_CHU'].'</strong></td>
                </tr>';


        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá<br />(VNĐ)</b></td>
                    <td style="text-align: center"><b>Thành tiền<br />(VNĐ)</b></td>
                    <td style="text-align: center"><b>Bảo hành</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';

        return $result;
    }

    public function getProductTableExtraContent4ExcelAttribute($quotation)
    {
        $extend = app()->request->get('extend');
        $data = '<tr>
                <td style="text-align: center; border: 1px solid black"><b>I</b></td>
                <td style="text-align: left; border: 1px solid black" colspan="7"><b>HÀNG HÓA</b></td>
            </tr>';

        $total_cost_products = 0;
        $tabs = $quotation->tabs;
        $index = 1;
        foreach ($tabs as $tab) {
            foreach ($tab->products as $product) {
                $total_cost_products += $product->price * $product->quantity;
                $data .= '<tr>';
                $data .= '<td style="text-align: center; border: 1px solid black">'.($index++).'</td>';

                if ($product->note) {
                    $note =  "<span>Ghi chú: ".$product->note."</span><br>" ;
                } else {
                    $note = '';
                }

                $data .=
                    '<td style="word-break: break-word;; border: 1px solid black">
                            <div><b>'.str_replace('&', ' &amp; ', $product->product_name).'</b></div>
                            '.$note.'
                            <span>Model: '.str_replace('&', ' &amp; ', $product->model_name) .'</span><br>
                            <span>Thương hiệu: '.str_replace('&', ' &amp; ', $product->brand_name) .'</span><br>
                            <span>Xuất xứ: '.str_replace('&', ' &amp; ', $product->origin_name) .'</span><br>';
                $data .= ($product->attribute_extra_content ? '<span><b><i>Thông số cơ bản: </i></b><br>'.$product->attribute_extra_content.'</span>' : '');
                if ($extend == 1) {
                    $data .= ($product->extend_attributes ? '<span><b><i>- Đặc điểm:</i></b> <br>'.$product->extend_attributes.'</span>' : '')
                        .($product->standard_accessories ? '<span><b><i>- Phụ kiện tiêu chuẩn:</i></b> <br>'.$product->standard_accessories.'</span>' : '');
                }
                $data .= '</td>';
                $data .= '<td style="vertical-align: center; border: 1px solid black">'.($product->unit_name).'</td>';
                $data .= '<td style="vertical-align: center ; text-align: center; border: 1px solid black">'.formatCurrency($product->quantity).'</td>';
                $data .='<td style="vertical-align:  center; text-align: right; border: 1px solid black">'.formatCurrency($product->price).'</td>';
                $data .=  '<td style="vertical-align: center; text-align: right; border: 1px solid black">'.formatCurrency($product->price * $product->quantity).'</td>';
                $data .= '<td style="vertical-align: center; border: 1px solid black">'.$product->guarantee_data.'</td>';
                $data .=  '<td style="vertical-align: center; text-align: center; border: 1px solid black">';
                $data .= ($product->avatar ? '<div><img width="75" height="75" src="'.safeImage($product->avatar).'"></div>' : '');
                if ($extend && $product->product_galleries) {
                    $galleries = json_decode($product->product_galleries);
                    foreach($galleries as $img) {
                        $data .= '<div><img width="75" height="75" src="'.safeImage($img->url).'"></div>';
                    }
                }
                $data .=  '</td> </tr>';
            }
        }

        $costs = $quotation->costs;
        $revenue_costs = $quotation->revenue_costs;

        $total_value_cost = 0;
        $total_value_revenue_cost = 0;

        $str = 'II';

        if(count($revenue_costs))
        {
            $data .= '<tr>
                <td style="text-align: center; border: 1px solid black"><b>'.$str.'</b></td>
                <td style="text-align: left; border: 1px solid black" colspan="7"><b>DỊCH VỤ ĐI KÈM</b></td>
                </tr>

                 <tr>
                    <td></td>

                    <td style="text-align: center; border: 1px solid black" colspan="4"><b>Tên dịch vụ</b></td>

                    <td style="text-align: center; border: 1px solid black" colspan="2"><b>Thành tiền</b></td>
                    <td style="text-align: center; border: 1px solid black" colspan="1"><b>Ghi chú</b></td>
                </tr>
                ';

            foreach ($revenue_costs as $key => $revenue_cost)
            {
                $total_value_revenue_cost += $revenue_cost->price;
                $data .= '<tr>';
                $data .= '<td style="text-align: center; width: 40px; border: 1px solid black">'.($key + 1).'</td>';
                $data .= '<td colspan="4">'.($revenue_cost->name).'</td>';

                $data .= '<td style="text-align: right; border: 1px solid black" colspan="2">'.formatCurrency($revenue_cost->price).'</td>';

                $data .= '<td style="text-align: center; border: 1px solid black" colspan="1">'.($revenue_cost->note).'</td>';
                $data .= '</tr>';
            }
            $str = 'III';

        }

        if(count($costs))
        {
            $data .= '<tr>
                <td style="text-align: center; border: 1px solid black"><b>'.$str.'</b></td>
                <td style="text-align: left; border: 1px solid black" colspan="7"><b>CHI PHÍ KHÁC</b></td>
                </tr>

                 <tr>
                    <td></td>
                    <td style="text-align: center; border: 1px solid black" colspan="4"><b>Tên chi phí</b></td>
                    <td style="text-align: center; border: 1px solid black" colspan="2"><b>Thành tiền</b></td>
                    <td style="text-align: center; border: 1px solid black" colspan="1"><b>Ghi chú</b></td>
                </tr>
                ';

            foreach ($costs as $key => $cost)
            {
                $total_value_cost += $cost->price;

                $data .= '<tr>';
                $data .= '<td style="text-align: center; width: 40px; border: 1px solid black">'.($key + 1).'</td>';
                $data .= '<td style=";border: 1px solid black" colspan="4">'.($cost->name).'</td>';
                $data .= '<td style="text-align: right; border: 1px solid black" colspan="2">'.formatCurrency($cost->price).'</td>';
                $data .= '<td style="text-align: center; border: 1px solid black" colspan="1">'.($cost->note).'</td>';
                $data .= '</tr>';
            }
            $str = 'IV';
        }

        if (floatval($quotation->delivery_after_vat) > 0)
        {
            $data .= '<tr>
                <td style="text-align: center; border: 1px solid black"><b>'.$str.'</b></td>
                <td style="text-align: left; border: 1px solid black" colspan="4"><b>VẬN CHUYỂN</b></td>
                <td style="text-align: right; border: 1px solid black" colspan="3">'.formatCurrency($quotation->delivery_cost).'</td>
                </tr>';
            if ($str === 'III') {
                $str = 'IV';
            } else {
                $str = 'V';
            }
        }

        $result['TONG_THANH_TIEN'] =
            ($total_cost_products + $total_value_cost + $total_value_revenue_cost + $quotation->delivery_cost);
        $result['TONG_THUE'] = ($quotation->total_product_vat + $quotation->total_revenue_vat + $quotation->total_other_vat + $quotation->delivery_vat);

        $result['THANH_TIEN'] = ( $result['TONG_THANH_TIEN'] + $result['TONG_THUE']);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($result['TONG_THANH_TIEN'] + $result['TONG_THUE'], false)) .' đồng';

        $data .= '<tr>
                    <td style="text-align: center; border: 1px solid black"><b>'.$str.'</b></td>
                    <td style="text-align: left; border: 1px solid black" colspan="7"><b>TỔNG THANH TOÁN</b></td>
                </tr>
                <tr >
                    <td> </td>
                    <td colspan="4" style="text-align:left; border: 1px solid black"><strong style="white-space: nowrap">Tổng thành tiền</strong></td>
                    <td colspan="3" style="text-align:right; border: 1px solid black"><b>'.formatCurrency($result['TONG_THANH_TIEN']).'</b></td>
                </tr>';

        if ($result['TONG_THUE']) {
            $data .= '
                <tr>
                    <td></td>
                    <td colspan="4" style="text-align:left; border: 1px solid black"><strong style="white-space: nowrap">Thuế VAT</strong></td>
                    <td colspan="3"  style="text-align:right; border: 1px solid black"><b>'.formatCurrency($result['TONG_THUE']).'</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="4" style="text-align:left; border: 1px solid black"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td colspan="3" style="text-align:right; border: 1px solid black"><b>'.formatCurrency($result['THANH_TIEN']).'</b></td>
                </tr>';
        }

        $data .= '<tr>
                    <td style="border: 1px solid black"> </td>
                    <td colspan="7" style="text-align:left; border: 1px solid black"><strong>Bằng chữ: '.$result['BANG_CHU'].'</strong></td>
                </tr>';


        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Tên sản phẩm</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>ĐVT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 90px"><b>SL</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Đơn giá<br />(VNĐ)</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Thành tiền<br />(VNĐ)</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Bảo hành</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';

        return $result;
    }

    /**
     * @return string
     */
    public function getProductTableExtraContent2Attribute($quotation)
    {
        // hàng hoá sản phẩm
        $extend = app()->request->get('extend');
        $data = '<b style="margin-bottom: 10px; display: block">I. HÀNG HÓA</b>';
        $tabs = $quotation->tabs;
        $index = 1;
        $total_cost_products = 0;
        foreach ($tabs as $tab) {
            $products = $tab->products;
            foreach ($products as $product) {
                $total_cost_products += $product->price * $product->quantity;
                $data .= '<tr>';
                $data .= '<td style="text-align: center">'.($index++).'</td>';
                if ($product->note) {
                    $note =  "<span>Ghi chú: ".$product->note."</span><br>" ;
                } else {
                    $note = '';
                }

                $data .=
                    '<td style="word-break: break-word;">
                            <div><b>'.$product->product_name.'</b></div>
                            '.$note.'
                            <span>Model: '.$product->model_name.'</span><br>
                            <span>Thương hiệu: '.$product->brand_name.'</span><br>
                            <span>Xuất xứ: '.$product->origin_name.'</span><br>';
                $data .= ($product->attribute_extra_content ? '<span><b><i>Thông số cơ bản: </i></b><br>'.$product->attribute_extra_content.'</span>' : '');
                if ($extend == 1) {
                    $data .= ($product->extend_attributes ? '<span><b><i>- Đặc điểm:</i></b> <br>'.$product->extend_attributes.'</span>' : '')
                        .($product->standard_accessories ? '<span><b><i>- Phụ kiện tiêu chuẩn:</i></b> <br>'.$product->standard_accessories.'</span>' : '');
                }
                $data .= '</td>';

                $data .= '<td style="vertical-align: center">'.($product->unit_name).'</td>';
                $data .= '<td style="vertical-align: center ; text-align: right">'.formatCurrency($product->quantity).'</td>';
                $data .='<td style="vertical-align: center; text-align: right">'.formatCurrency($product->price).'</td>';
                $data .=  '<td style="vertical-align: center; text-align: right">'.formatCurrency($product->price * $product->quantity).'</td>';
                $data .= '<td style="vertical-align: center">'.$product->guarantee_data.'</td>';
                $data .=  '<td style="vertical-align: center; text-align: center">';
                $data .= ($product->avatar ? '<div><img width="75" height="75" src="'.$product->avatar.'"></div>' : '');
                if ($extend && $product->product_galleries) {
                    $galleries = json_decode($product->product_galleries);
                    foreach($galleries as $img) {
                        $data .= '<div><img width="75" height="75" src="'.$img->url.'"></div>';
                    }
                }
                $data .=  '</td> <tr>';
            }
        }

        $data .= '<tr>
            <td></td>
            <td colspan="4" style="text-align: left"><b>Tổng tiền hàng</b></td>
            <td colspan="3" style="text-align: right"><b>'.formatCurrency($total_cost_products).'</b></td>
        </tr>';

        $data = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá</b></td>
                    <td style="text-align: center"><b>Thành tiền</b></td>
                    <td style="text-align: center"><b>Bảo hành</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table><br/>';
        $str = 'II';

        $costs = $quotation->costs;
        $revenue_costs = $quotation->revenue_costs;

        $total_value_cost = 0;
        $total_value_revenue_cost = 0;

        if(count($revenue_costs))
        {
            $data_cost = '<b style="margin-bottom: 10px; display: block">'.$str.' - DỊCH VỤ ĐI KÈM</b>';
            $data_cost .= '
                    <table style="width: 100%">
                    <thead>
                        <tr>
                            <td style="text-align: center"><b></b></td>
                            <td colspan="4" style="text-align: center"><b>Tên dịch vụ</b></td>
                            <td style="text-align: center"><b>Thành tiền</b></td>
                            <td colspan="2" style="text-align: center"><b>Ghi chú</b></td>
                        </tr>
                    </thead>
                    <tbody>';
            foreach ($revenue_costs as $key => $revenue_cost)
            {
                $total_value_revenue_cost += $revenue_cost->price;
                $data_cost .= '<tr>';
                $data_cost .= '<td style="text-align: center; width: 40px">'.($key + 1).'</td>';
                $data_cost .= '<td colspan="4" style="vertical-align: top">'.($revenue_cost->name).'</td>';
                $data_cost .= '<td style="vertical-align: top; text-align: right">'.formatCurrency($revenue_cost->price).'</td>';
                $data_cost .= '<td colspan="2" >'.($revenue_cost->note).'</td>';
                $data_cost .= '</tr>';
            }

            $data_cost .= '<tr>
                    <td></td>
                    <td colspan="4" style="text-align: left"><b>Tổng chi phí đi kèm</b></td>
                    <td  style="text-align: right"><b>'.formatCurrency($total_value_revenue_cost).'</b></td>
                    <td ></td>
                </tr>';
            $data_cost .= '</tbody></table><br/>';
            $data .= $data_cost;
            $str = 'III';
        }

        if(count($costs))
        {
            $data_cost = '<b style="margin-bottom: 10px; display: block">'.$str.' - CHI PHÍ KHÁC</b>';
            $data_cost .= '
                    <table style="width: 100%">
                    <thead>
                        <tr>
                            <td style="text-align: center"><b></b></td>
                            <td colspan="4" style="text-align: center"><b>Tên chi phí</b></td>
                            <td style="text-align: center"><b>Thành tiền</b></td>
                            <td colspan="2" style="text-align: center"><b>Ghi chú</b></td>
                        </tr>
                    </thead>
                    <tbody>';
            foreach ($costs as $key => $cost)
            {
                $total_value_cost += $cost->price;
                $data_cost .= '<tr>';
                $data_cost .= '<td style="text-align: center; width: 40px">'.($key + 1).'</td>';
                $data_cost .= '<td colspan="4" style="vertical-align: top">'.($cost->name).'</td>';
                $data_cost .= '<td style="vertical-align: top; text-align: right">'.formatCurrency($cost->price).'</td>';
                $data_cost .= '<td colspan="2" >'.($cost->note).'</td>';
                $data_cost .= '</tr>';
            }

            $data_cost .= '<tr>
                    <td></td>
                    <td colspan="4" style="text-align: left"><b>Tổng chi phí dịch vụ</b></td>
                    <td style="text-align: right"><b>'.formatCurrency($total_value_cost).'</b></td>
                    <td ></td>
                </tr>';
            $data_cost .= '</tbody></table><br/>';
            $data .= $data_cost;
            $str = 'III';
        }

        if(count($costs))
        {
            $data_cost = '<b style="margin-bottom: 10px; display: block">'.$str.' - CHI PHÍ KHÁC</b>';
            $data_cost .= '
                    <table style="width: 100%">
                    <thead>
                        <tr>
                            <td style="text-align: center"><b></b></td>
                            <td colspan="4" style="text-align: center"><b>Tên chi phí</b></td>
                            <td colspan="2" style="text-align: center"><b>Ghi chú</b></td>
                            <td style="text-align: center"><b>Thành tiền</b></td>
                        </tr>
                    </thead>
                    <tbody>';
            foreach ($costs as $key => $cost)
            {
                $total_value_cost += $cost->price;
                $data_cost .= '<tr>';
                $data_cost .= '<td style="text-align: center; width: 40px">'.($key + 1).'</td>';
                $data_cost .= '<td colspan="4" style="vertical-align: top">'.($cost->name).'</td>';
                $data_cost .= '<td colspan="2" >'.($cost->note).'</td>';
                $data_cost .= '<td style="vertical-align: top; text-align: right">'.formatCurrency($cost->price).'</td>';
                $data_cost .= '</tr>';
            }

            $data_cost .= '<tr>
                    <td></td>
                    <td colspan="4" style="text-align: left"><b>Tổng chi phí dịch vụ</b></td>
                    <td colspan="3" style="text-align: right"><b>'.formatCurrency($total_value_cost).'</b></td>
                </tr>';
            $data_cost .= '</tbody></table><br/>';
            $data .= $data_cost;
            $str = 'IV';
        }

        if (floatval($quotation->delivery_after_vat) > 0) {
            $data .= '
            <b style="margin-bottom: 10px; display: block">'.$str.'. VẬN CHUYỂN</b>
            <table  style="width: 100%; boder-top:none">
                <tr>
                    <td style="text-align: center; width: 40px"></td>
                    <td colspan="4" style="text-align: left"><b>Chi phí vận chuyển</b></td>
                    <td colspan="3" style="vertical-align: top; text-align: right"><b>'.formatCurrency($quotation->delivery_cost).'</b></td>
                </tr>
            </table><br/>';
            if ($str === 'III') {
                $str = 'IV';
            } else {
                $str = 'V';
            }
        }

        $result['TONG_THANH_TIEN'] = ($total_cost_products +
            $quotation->delivery_cost + $total_value_cost + $total_value_revenue_cost);
        $result['TONG_THUE'] = ($quotation->total_product_vat + $quotation->total_revenue_vat + $quotation->total_other_vat + $quotation->delivery_vat);

        $result['THANH_TIEN'] = ( $result['TONG_THANH_TIEN'] + $result['TONG_THUE']);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($result['TONG_THANH_TIEN'] + $result['TONG_THUE'], false)) .' đồng';

        $data .= '
            <b style="margin-bottom: 10px; display: block">'.$str.'. TỔNG THANH TOÁN</b>
            <table style="width: 100%">
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thành tiền</strong></td>
                    <td colspan="3" style="text-align:right"><b>'.formatCurrency($result['TONG_THANH_TIEN']).'</b></td>
                </tr>';

        if (($result['TONG_THUE'])) {
            $data .= '
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Thuế VAT </strong></td>
                    <td colspan="3"  style="text-align:right"><b>'.formatCurrency($result['TONG_THUE']).'</b></td>
                </tr>
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td colspan="3" style="text-align:right"><b>'.formatCurrency($result['THANH_TIEN']).'</b></td>
                </tr>';
        }

        $data .= '<tr >
                    <td> </td>
                    <td colspan="7" style="text-align:left"><strong>Bằng chữ: <b>'.$result['BANG_CHU'].'</b></strong></td>
                </tr> </table>';

        return $data;
    }

    /**
     * @return string
     */
    public function getProductTableShortAttribute($quotation, $ex_pdf)
    {
        $extend = app()->request->get('extend');
        $printShort = app()->request->get('print_short');
        $data = '<tr>
                <td style="text-align: center"><b>I</b></td>
                <td style="text-align: left" colspan="7"><b>HÀNG BÁN</b></td>
            </tr>';
        $total_cost_products = 0;
        $tabs = $quotation->tabs;
        $index = 1;
        foreach ($tabs as $tab) {
            foreach ($tab->products as $product) {
                $total_cost_products += $product->price * $product->quantity;
                $data .= '<tr>';
                $data .= '<td style="text-align: center">'.($index++).'</td>';
                if ($product->note) {
                    $note =  "<span>Ghi chú: ".$product->note."</span><br>" ;
                } else {
                    $note = '';
                }

                $data .=
                    '<td style="word-break: break-word;">
                            <div><b>'.$product->product_name.'</b></div>
                            '.$note.'
                            <span>Model: '.$product->model_name.'</span><br>
                            <span>Thương hiệu: '.$product->brand_name.'</span><br>
                            <span>Xuất xứ: '.$product->origin_name.'</span><br>';

                if ($printShort != 1) {
                    $data .= ($product->attribute_extra_content ? '<span><b><i>Thông số cơ bản: </i></b><br>'.$product->attribute_extra_content.'</span>' : '');
                }

                if ($extend == 1) {
                    $data .= ($product->extend_attributes ? '<span><b><i>- Đặc điểm:</i></b> <br>'.$product->extend_attributes.'</span>' : '')
                        .($product->standard_accessories ? '<span><b><i>- Phụ kiện tiêu chuẩn:</i></b> <br>'.$product->standard_accessories.'</span>' : '');
                }
                $data .= '</td>';
                $data .= '<td style="vertical-align: center">'.($product->unit_name).'</td>';
                $data .= '<td style="vertical-align: center ; text-align: center">'.formatCurrency($product->quantity).'</td>';
                $data .='<td style="vertical-align:  center; text-align: right">'.formatCurrency($product->price).'</td>';
                $data .=  '<td style="vertical-align: center; text-align: right">'.formatCurrency($product->price * $product->quantity).'</td>';
                $data .= '<td style="vertical-align: center">'.$product->guarantee_data.'</td>';
                $data .=  '<td style="vertical-align: center; text-align: center">';
                $data .= ($product->avatar ? '<div><img width="75" height="75" src="'.$product->avatar.'"></div>' : '');
                if ($extend && $product->product_galleries) {
                    $galleries = json_decode($product->product_galleries);
                    foreach($galleries as $img) {
                        $data .= '<div><img width="75" height="75" src="'.$img->url.'"></div>';
                    }
                }
                $data .=  '</td> </tr>';
            }
        }

        $costs = $quotation->costs;
        $revenue_costs = $quotation->revenue_costs;

        $total_value_cost = 0;
        $total_value_revenue_cost = 0;

        $arr_str = [
            1  => 'I',
            2  => 'II',
            3  => 'III',
            4  => 'IV',
            5  => 'V'
        ];
        $str = 2;

        foreach ($tabs as $tab) {
            if ($tab->tab_combo_product) {
                $products = FirmQuotationComboGroupOptionProduct::where('combo_campaign_id', $tab->combo_campaign_id)
                                                            ->where('take_qty', '>', 0)
                                                            ->where('firm_quotation_id', $tab->firm_quotation_id)
                                                            ->get();
                $data .= '<tr>
                    <td style="text-align: center"><b>'.$arr_str[$str].'</b></td>
                    <td style="text-align: left" colspan="7"><b>HÀNG KHUYẾN MẠI</b></td>
                </tr>';
                foreach ($products as $k => $product) {
                    $pro = Product::findOrFail($product->product_id);
                    $k +=1;
                    $data .= '<tr>';
                    $data .= '<td style="text-align: center">'.($k).'</td>';
                    $data .=
                        '<td style="word-break: break-word;">
                                    <div><b>'.$product->product_name.'</b></div>
                                    <span>Model: '.$product->model_name.'</span><br>
                                    <span>Thương hiệu: '.$pro->brand->name.'</span><br>
                                    <span>Xuất xứ: '.$pro->origin->name.'</span><br>';
                    $data .= '<td style="text-align: left">'.$product->unit_name.'</td>';
                    $data .= '<td style="text-align: center">'.formatCurrency($product->take_qty).'</td>';
                    $data .= '<td style="text-align: right">0</td>';
                    $data .= '<td style="text-align: right">0</td>';
                    $data .= '<td style="text-align: right"></td>';
                    $data .= '<td style="text-align: center">';
                    $data .= ($pro->avatar ? '<div><img width="75" height="75" src="'.$pro->avatar.'"></div>' : '');
                    $data .=  '</td> </tr>';
                }
                $str += 1;
            }
        }

        if(count($revenue_costs))
        {
            $data .= '<tr>
                <td style="text-align: center"><b>'.$arr_str[$str].'</b></td>
                <td style="text-align: left"colspan="7"><b>DỊCH VỤ ĐI KÈM</b></td>
                </tr>

                 <tr>
                    <td></td>

                    <td style="text-align: center" colspan="3"><b>Tên dịch vụ</b></td>

                    <td style="text-align: center" colspan="2"><b>Thành tiền</b></td>
                    <td style="text-align: center" colspan="2"><b>Ghi chú</b></td>
                </tr>
                ';

            foreach ($revenue_costs as $key => $revenue_cost)
            {
                $total_value_revenue_cost += $revenue_cost->price;
                $data .= '<tr>';
                $data .= '<td style="text-align: center; width: 40px">'.($key + 1).'</td>';
                $data .= '<td colspan="3">'.($revenue_cost->name).'</td>';

                $data .= '<td style="text-align: right" colspan="2">'.formatCurrency($revenue_cost->price).'</td>';

                $data .= '<td style="text-align: center" colspan="2">'.($revenue_cost->note).'</td>';
                $data .= '</tr>';
            }
            $str += 1;

        }

        if(count($costs))
        {
            $data .= '<tr>
                <td style="text-align: center"><b>'.$arr_str[$str].'</b></td>
                <td style="text-align: left"colspan="7"><b>CHI PHÍ KHÁC</b></td>
                </tr>

                 <tr>
                    <td></td>
                    <td style="text-align: center" colspan="3"><b>Tên chi phí</b></td>
                    <td style="text-align: center" colspan="2"><b>Thành tiền</b></td>
                    <td style="text-align: center" colspan="2"><b>Ghi chú</b></td>
                </tr>
                ';

            foreach ($costs as $key => $cost)
            {
                $total_value_cost += $cost->price;

                $data .= '<tr>';
                $data .= '<td style="text-align: center; width: 40px">'.($key + 1).'</td>';
                $data .= '<td colspan="3">'.($cost->name).'</td>';
                $data .= '<td style="text-align: right" colspan="2">'.formatCurrency($cost->price).'</td>';
                $data .= '<td style="text-align: center" colspan="2">'.($cost->note).'</td>';
                $data .= '</tr>';
            }
            $str += 1;
        }

        if (floatval($quotation->delivery_after_vat) > 0)
        {
            $data .= '<tr>
                <td style="text-align: center"><b>'.$arr_str[$str].'</b></td>
                <td style="text-align: left" colspan="3"><b>VẬN CHUYỂN</b></td>
                <td style="text-align: right"colspan="4">'.formatCurrency($quotation->delivery_cost).'</td>
                </tr>';
            // if ($str === 'IV') {
            //     $str = 'V';
            // } else {
            //     $str = 'VI';
            // }
            $str += 1;
        }

        $result['TONG_THANH_TIEN'] =
            ($total_cost_products + $total_value_cost + $total_value_revenue_cost + $quotation->delivery_cost);
        $result['TONG_THUE'] = ($quotation->total_product_vat + $quotation->total_revenue_vat + $quotation->total_other_vat + $quotation->delivery_vat);
        $result['THANH_TIEN'] = ($result['TONG_THANH_TIEN'] +  $result['TONG_THUE']);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($result['TONG_THANH_TIEN'] +  $result['TONG_THUE'], false)) .' đồng';

        $data .= '<tr>
                    <td style="text-align: center"><b>'.$arr_str[$str].'</b></td>
                    <td style="text-align: left" colspan="7"><b>TỔNG THANH TOÁN</b></td>
                </tr>
                <tr >
                    <td> </td>
                    <td colspan="3" style="text-align:left"><strong style="white-space: nowrap">Tổng thành tiền</strong></td>
                    <td colspan="4" style="text-align:right"><b>'.formatCurrency($result['TONG_THANH_TIEN']).'</b></td>
                </tr>';

        if ($result['TONG_THUE']) {
            $data .= '
                <tr>
                    <td></td>
                    <td colspan="3" style="text-align:left"><strong style="white-space: nowrap">Thuế VAT</strong></td>
                    <td colspan="4"  style="text-align:right"><b>'.formatCurrency($result['TONG_THUE']).'</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="3" style="text-align:left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td colspan="4" style="text-align:right"><b>'.formatCurrency($result['THANH_TIEN']).'</b></td>
                </tr>';
        }

        $data .= '<tr>
                    <td> </td>
                    <td colspan="7" style="text-align:left"><strong>Bằng chữ: '.$result['BANG_CHU'].'</strong></td>
                </tr>';


        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá<br />(VNĐ)</b></td>
                    <td style="text-align: center"><b>Thành tiền<br />(VNĐ)</b></td>
                    <td style="text-align: center"><b>Bảo hành</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';

        return $result;
    }

    /**
     * @return string
     */
    public function getProductTableShort2Attribute($quotation)
    {
        $extend = app()->request->get('extend');
        $printShort = app()->request->get('print_short');
        $data = '<tr>
                <td style="text-align: center"><b>I</b></td>
                <td style="text-align: left" colspan="7"><b>HÀNG HÓA</b></td>
            </tr>';
        $total_cost_products = 0;
        $tabs = $quotation->tabs;
        $index = 1;
        foreach ($tabs as $tab) {
            foreach ($tab->products as $product) {
                $total_cost_products += $product->price * $product->quantity;
                $data .= '<tr>';
                $data .= '<td style="text-align: center">'.($index++).'</td>';
                if ($product->note) {
                    $note =  "<span>Ghi chú: ".$product->note."</span><br>" ;
                } else {
                    $note = '';
                }

                $data .=
                    '<td style="word-break: break-word;">
                            <div><b>'.$product->product_name.'</b></div>
                            '.$note.'
                            <span>Model: '.$product->model_name.'</span><br>
                            <span>Thương hiệu: '.$product->brand_name.'</span><br>
                            <span>Xuất xứ: '.$product->origin_name.'</span><br>';
                if ($printShort == 1) {
                    $data .= ($product->attribute_extra_content ? '<span><b><i>Thông số cơ bản: </i></b><br>'.$product->attribute_extra_content.'</span>' : '');
                }
                if ($extend == 1) {
                    $data .= ($product->extend_attributes ? '<span><b><i>- Đặc điểm:</i></b> <br>'.$product->extend_attributes.'</span>' : '')
                        .($product->standard_accessories ? '<span><b><i>- Phụ kiện tiêu chuẩn:</i></b> <br>'.$product->standard_accessories.'</span>' : '');
                }
                $data .= '</td>';
                $data .= '<td style="vertical-align: center">'.($product->unit_name).'</td>';
                $data .= '<td style="vertical-align: center ; text-align: right">'.formatCurrency($product->quantity).'</td>';
                $data .='<td style="vertical-align:  center; text-align: right">'.formatCurrency($product->price).'</td>';
                $data .=  '<td style="vertical-align: center; text-align: right">'.formatCurrency($product->price * $product->quantity).'</td>';
                $data .= '<td style="vertical-align: center">'.$product->guarantee_data.'</td>';
                $data .=  '<td style="vertical-align: center; text-align: center">';
                $data .= ($product->avatar ? '<div><img width="75" height="75" src="'.$product->avatar.'"></div>' : '');
                if ($extend && $product->product_galleries) {
                    $galleries = json_decode($product->product_galleries);
                    foreach($galleries as $img) {
                        $data .= '<div><img width="75" height="75" src="'.$img->url.'"></div>';
                    }
                }
                $data .=  '</td> <tr>';
            }
        }

        $costs = $quotation->costs;
        $revenue_costs = $quotation->revenue_costs;

        $total_value_cost = 0;
        $total_value_revenue_cost = 0;

        $str = 'II';

        if(count($revenue_costs))
        {
            $data .= '<tr>
                <td style="text-align: center"><b>'.$str.'</b></td>
                <td style="text-align: left"colspan="7"><b>DỊCH VỤ ĐI KÈM</b></td>
                </tr>

                 <tr>
                    <td></td>

                    <td style="text-align: center" colspan="4"><b>Tên dịch vụ</b></td>

                    <td style="text-align: center" colspan="2"><b>Thành tiền</b></td>
                    <td style="text-align: center" colspan="1"><b>Ghi chú</b></td>
                </tr>
                ';

            foreach ($revenue_costs as $key => $revenue_cost)
            {
                $total_value_revenue_cost += $revenue_cost->price;
                $data .= '<tr>';
                $data .= '<td style="text-align: center; width: 40px">'.($key + 1).'</td>';
                $data .= '<td colspan="4">'.($revenue_cost->name).'</td>';

                $data .= '<td style="text-align: right" colspan="2">'.formatCurrency($revenue_cost->price).'</td>';

                $data .= '<td style="text-align: center" colspan="1">'.($revenue_cost->note).'</td>';
                $data .= '</tr>';
            }
            $str = 'III';

        }

        if(count($costs))
        {
            $data .= '<tr>
                <td style="text-align: center"><b>'.$str.'</b></td>
                <td style="text-align: left"colspan="7"><b>CHI PHÍ KHÁC</b></td>
                </tr>

                 <tr>
                    <td></td>
                    <td style="text-align: center" colspan="4"><b>Tên chi phí</b></td>
                    <td style="text-align: center" colspan="2"><b>Thành tiền</b></td>
                    <td style="text-align: center" colspan="1"><b>Ghi chú</b></td>
                </tr>
                ';

            foreach ($costs as $key => $cost)
            {
                $total_value_cost += $cost->price;

                $data .= '<tr>';
                $data .= '<td style="text-align: center; width: 40px">'.($key + 1).'</td>';
                $data .= '<td colspan="4">'.($cost->name).'</td>';
                $data .= '<td style="text-align: right" colspan="2">'.formatCurrency($cost->price).'</td>';
                $data .= '<td style="text-align: center" colspan="1">'.($cost->note).'</td>';
                $data .= '</tr>';
            }
            $str = 'IV';
        }

        if (floatval($quotation->delivery_after_vat) > 0)
        {
            $data .= '<tr>
                <td style="text-align: center"><b>'.$str.'</b></td>
                <td style="text-align: left" colspan="4"><b>VẬN CHUYỂN</b></td>
                <td style="text-align: right" colspan="3">'.formatCurrency($quotation->delivery_cost).'</td>
                </tr>';
            if ($str === 'III') {
                $str = 'IV';
            } else {
                $str = 'V';
            }
        }

        $result['TONG_THANH_TIEN'] =
            ($total_cost_products + $total_value_cost + $total_value_revenue_cost + $quotation->delivery_cost);
        $result['TONG_THUE'] = ($quotation->total_product_vat + $quotation->total_revenue_vat + $quotation->total_other_vat + $quotation->delivery_vat);
        $result['THANH_TIEN'] = ( $result['TONG_THANH_TIEN'] +  $result['TONG_THUE']);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($result['TONG_THANH_TIEN'] +  $result['TONG_THUE'], false)) .' đồng';

        $data .= '<tr>
                    <td style="text-align: center"><b>'.$str.'</b></td>
                    <td style="text-align: left" colspan="7"><b>TỔNG THANH TOÁN</b></td>
                </tr>
                <tr >
                    <td> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thành tiền</strong></td>
                    <td colspan="3" style="text-align:right"><b>'.formatCurrency($result['TONG_THANH_TIEN']).'</b></td>
                </tr>';

        if ($result['TONG_THUE']) {
            $data .= '
                <tr>
                    <td></td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Thuế VAT</strong></td>
                    <td colspan="3"  style="text-align:right"><b>'.formatCurrency($result['TONG_THUE']).'</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td colspan="3" style="text-align:right"><b>'.formatCurrency($result['THANH_TIEN']).'</b></td>
                </tr>';
        }

        $data .= '<tr>
                    <td> </td>
                    <td colspan="7" style="text-align:left"><strong>Bằng chữ: '.$result['BANG_CHU'].'</strong></td>
                </tr>';


        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá<br />(VNĐ)</b></td>
                    <td style="text-align: center"><b>Thành tiền<br />(VNĐ)</b></td>
                    <td style="text-align: center"><b>Bảo hành</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';

        return $result;
    }

    /**
     * @return string
     */
    public function getProductTableExtraContentByGroupAttribute($quotation)
    {
        // hàng hoá sản phẩm
        $extend = app()->request->get('extend');
        $data = '';
        $tabs = $quotation->tabs;
        $index = 0;
        $tab_costs = [];
        foreach ($tabs as $tab) {
            $index += 1;
            list($tab_cost, $tab_cost_final, $vat_cost, $table_str) = $this->getTableProductTab($index, $tab, $extend);
            $data .= $table_str;
            $tab_costs[] = [
                'name' => $tab->name,
                'total_cost' => $tab_cost_final
            ];
        }
        $costs = $quotation->costs;
        $revenue_costs = $quotation->revenue_costs;

        $total_value_cost_final = $total_discount_cost = $total_vat_cost = 0;
        $total_value_revenue_cost_final = 0;

        if(count($revenue_costs))
        {
            $index += 1;
            list($total_value_revenue_cost, $total_value_revenue_cost_final, $total_vat_cost, $table_str) = $this->getTableRevenueProductCost($index, $revenue_costs);
            $data .= $table_str;
        }

        if(count($costs))
        {
            $index += 1;
            list($total_value_cost, $total_value_cost_final, $total_vat_cost, $table_str) = $this->getTableProductCost($index, $costs);
            $data .= $table_str;
        }

        if (floatval($quotation->delivery_cost) > 0) {
            $index += 1;
            $data .= $this->getTableProductDelivery($index, $quotation);
        }

        $index += 1;
        $data .= '
            <b style="margin-bottom: 10px; display: block">'.(intToNumberRoman($index)).'. TỔNG HỢP THANH TOÁN</b>
            <table style="width: 100%">
                ';
        foreach ($tab_costs as $tab_cost) {
            $data .= '<tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong>'.$tab_cost['name'].'</td>
                    <td colspan="3" style="text-align:right"><strong>'.formatCurrency($tab_cost['total_cost']).'</strong></td>
                </tr>';
        }
        if ($total_value_cost_final) {
            $data .= '<tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong>Tổng chi phí khác</td>
                    <td colspan="3" style="text-align:right"><strong>'.formatCurrency($total_value_cost_final).'</strong></td>
                </tr>';
        }
        if ($total_value_revenue_cost_final) {
            $data .= '<tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong>Tổng chi phí dịch vụ đi kèm</td>
                    <td colspan="3" style="text-align:right"><strong>'.formatCurrency($total_value_revenue_cost_final).'</strong></td>
                </tr>';
        }
        if ($total_value_cost_final || $total_value_revenue_cost_final) {
            $data .= '<tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong>Tổng chi vận chuyển</td>
                    <td colspan="3" style="text-align:right"><strong>'.formatCurrency($quotation->delivery_cost + $quotation->delivery_cost_extra - $quotation->delivery_cost_discount + $quotation->delivery_vat).'</strong></td>
                </tr>';
        }
        $data .= '
            <tr >
                <td style="text-align: center; width: 40px"> </td>
                <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                <td colspan="3" style="text-align:right"><b>'.formatCurrency($quotation->total_after_vat).'</b></td>
            </tr>';
        $data .= '<tr >
                    <td> </td>
                    <td colspan="7" style="text-align:left"><strong>Bằng chữ: <b>'.ucfirst(convertNumberToWords($quotation->total_after_vat, false)). ' đồng</b></strong></td>
                </tr> </table>';

        return $data;
    }

    /**
     * @return string
     */
    public function getProductTableExtraContentByGroup2Attribute($quotation, $ex_pdf)
    {
        // hàng hoá sản phẩm
        $extend = app()->request->get('extend');
        $short = app()->request->get('print_short');
        $data = '';
        $index = 0;
        $total_cost = 0;
        $total_discount = 0;
        $total_vat = 0;
        $tabs = $quotation->tabs;
        $tab_costs = [];
        foreach ($tabs as $tab) {
            $index += 1;
            list($tab_cost, $tab_cost_final, $vat_cost, $table_str) = $this->getTableProductTab($index, $tab, $extend, $short, $ex_pdf);
            $data .= $table_str;
            $tab_costs[] = [
                'name' => $tab->name,
                'total_cost' => $tab_cost_final
            ];
            $total_cost += $tab_cost;
            $total_vat += $vat_cost;
        }
        $costs = $quotation->costs;
        $revenue_costs = $quotation->revenue_costs;

        $total_value_cost = $total_discount_cost = $total_vat_revenue_cost = $total_vat_cost = 0;
        $total_value_revenue_cost = 0;

        if(count($revenue_costs))
        {
            $index += 1;
            list($total_value_revenue_cost, $total_value_cost_revenue_final, $total_vat_revenue_cost, $table_str) = $this->getTableRevenueProductCost($index, $revenue_costs);
            $data .= $table_str;
        }

        if(count($costs))
        {
            $index += 1;
            list($total_value_cost, $total_value_cost_final, $total_vat_cost, $table_str) = $this->getTableProductCost($index, $costs);
            $data .= $table_str;
        }

        $total_cost += ($total_value_cost + $total_value_revenue_cost);
        $total_vat += ($total_vat_cost + $total_vat_revenue_cost);

        if (floatval($quotation->delivery_cost) > 0) {
            $index += 1;
            $data .= $this->getTableProductDelivery($index, $quotation);

            $total_cost += ($quotation->delivery_cost + $quotation->delivery_cost_extra);
            $total_discount += $quotation->delivery_cost_discount;
            $total_vat += $quotation->delivery_vat;
        }

        $index += 1;

        $table_str_total_discount = '';
        if($total_discount > 0) {
            $table_str_total_discount .= '<tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 40px"> </td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align:left; width: 396px"><strong>Tổng giảm giá</strong></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align:right; width: 150px"><strong>'.formatCurrency($total_discount).'</strong></td>
                </tr>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 40px"> </td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align:left; width: 396px"><strong>Tổng thành tiền sau giảm giá</strong></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align:right; width: 150px"><strong>'.formatCurrency($total_cost - $total_discount).'</strong></td>
                </tr>';
        }

        $data .= '
            <b style="margin-bottom: 10px; display: block">'.(intToNumberRoman($index)).'. TỔNG HỢP THANH TOÁN</b>
            <table style="width: 100%">
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 40px"> </td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align:left; width: 396px"><strong>Tổng thành tiền</strong></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align:right; width: 150px"><strong>'.formatCurrency($total_cost).'</strong></td>
                </tr>
                '.$table_str_total_discount.'
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 40px"> </td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align:left; width: 396px"><strong>Thuế VAT</strong></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align:right; width: 150px"><strong>'.formatCurrency($total_vat).'</strong></td>
                </tr>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 40px"> </td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align:left; width: 396px"><strong style="white-space: nowrap">Tổng cộng thanh toán</strong></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align:right; width: 150px"><b>'.formatCurrency($total_cost + $total_vat).'</b></td>
                </tr>
                <tr >
                    <td> </td>
                    <td colspan="2" style="vertical-align: center; word-wrap: break-word; text-align:left"><strong>Bằng chữ: <b>'.ucfirst(convertNumberToWords($total_cost + $total_vat, false)). ' đồng</b></strong></td>
                </tr>
            </table>';

        return $data;
    }

    public function getPrintSpecifications($quotation)
    {
        $result = [];
        $ex_pdf = app()->request->get('get_link');
        $result['HEADER'] = $ex_pdf ? safeImage($quotation->employee_create->info->company->header) : $quotation->employee_create->info->company->header;
        $result['NGAY_BAO_GIA'] = Carbon::parse($quotation->created_at)->format("d/m/Y");
        $result['SO_BAO_GIA'] = $quotation->code;
        $result['CHI_TIET'] =  $this->getProductTableForExtraInfoAttribute($quotation);
        $result['NGUOI_BAO_GIA'] = $quotation->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_BAO_GIA'] = $quotation->employee_create->info->telephone;
        return $result;
    }

    /**
     * @param $value
     * @return string
     */
    public function getProductTableForExtraInfoAttribute($quotation)
    {
        $data = '';
        $tabs = $quotation->tabs;
        $ex_pdf = app()->request->get('get_link');

        $index = 1;
        foreach ($tabs as $tab) {
            foreach ($tab->products as $k => $product) {
                $data = $data.'<tr>';
                $data = $data.'<td style="text-align: center">'.($index++).'</td>';
                $data = $data.
                    '<td><div>
                        <div><b>'.$product->product_name.'</b></div>
                        <span>Thương hiệu: '.$product->brand_name.'</span><br>
                        <span>Xuất xứ: '.$product->origin_name.'</span><br>'.
                    ($product->attribute_extra_content ? '<span>Thông số kỹ thuật: <br>'.($product->attribute_extra_content).'</span>' : '')
                    .($product->extend_attributes ? '<span><b><i>Đặc điểm:</i></b> <br>'.($product->extend_attributes).'</span>' : '')
                    .($product->standard_accessories ? '<span><b><i>Phụ kiện tiêu chuẩn:</i></b> <br>'.($product->standard_accessories).'</span>' : '')
                   .'</div>' .
                    '</td>';
                $data = $data.'<td style="vertical-align: top">'.$product->model_name.'</td>';
                $data = $data.'<td style="vertical-align: top; text-align: center">';
                if($ex_pdf) {
                    $path_image = safeImage($product->avatar);
                } else {
                    $path_image = ($product->avatar);
                }
                $data = $data.($product->avatar ? '<div><img width="75" height="75" src="'.$path_image.'"></div>' : '');
                if ($product->product_galleries) {
                    $galleries = json_decode($product->product_galleries);
                    foreach($galleries as $img) {
                        $data = $data.'<div><img width="75" height="75" src="'.$img->url.'"></div>';
                    }
                }
                $data = $data.'</td>';
                $data = $data.'</tr>';
            }
        }

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm và thông số kỹ thuật</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

    /**
     * @param $index
     * @param $tab
     * @param $extend
     * @return array
     */
    public function getTableProductTab($index, $tab, $extend, $short, $ex_pdf) {
        $table_str = '';
        $total_cost_after_extra = 0;
        if($tab->tab_combo_product) {
            $products = FirmQuotationComboGroupOptionProduct::where('combo_campaign_id', $tab->combo_campaign_id)
                                                            ->where('take_qty', '>', 0)
                                                            ->where('firm_quotation_id', $tab->firm_quotation_id)
                                                            ->get();
            foreach ($products as $k => $product) {
                $k +=1;
                $table_str .= '<tr>';
                $table_str .= '<td style="text-align: center">'.($k).'</td>';
                $table_str .=
                    '<td style="vertical-align: center; word-wrap: break-word;">
                                <div><b>'.$product->product_name.'</b></div>
                                <span>Model: '.$product->model_name.'</span><br>';
                $table_str .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center">'.$product->unit_name.'</td>';
                $table_str .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right">'.formatCurrency($product->take_qty).'</td>';
                $table_str .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right"></td>';
            }
        } else {
            $products = $tab->products;
            foreach ($products as $k => $product) {
                $k +=1;
                $total_cost_after_extra += $product->price * $product->quantity;
                $table_str .= '<tr>';
                $table_str .= '<td style="text-align: center">'.($k).'</td>';
                if ($product->note) {
                    $note =  "<span>Ghi chú: ".$product->note."</span><br>" ;
                } else {
                    $note = '';
                }
                $table_str .=
                    '<td style="vertical-align: center; word-wrap: break-word;">
                                <div><b>'.$product->product_name.'</b></div>
                                '.$note.'
                                <span>Model: '.$product->model_name.'</span><br>
                                <span>Thương hiệu: '.$product->brand_name.'</span><br>
                                <span>Xuất xứ: '.$product->origin_name.'</span><br>';
                if($short != 1) {
                    $table_str .= ($product->attribute_extra_content ? '<span><b><i>Thông số cơ bản: </i></b><br>'.$product->attribute_extra_content.'</span>' : '');
                }
                if ($extend == 1) {
                    $table_str .= ($product->extend_attributes ? '<span><b><i>- Đặc điểm:</i></b> <br>'.$product->extend_attributes.'</span>' : '')
                        .($product->standard_accessories ? '<span><b><i>- Phụ kiện tiêu chuẩn:</i></b> <br>'.$product->standard_accessories.'</span>' : '');
                }
                $table_str .= '</td>';

                $table_str .= '<td style="vertical-align: center; word-wrap: break-word">'.($product->unit_name).'</td>';
                $table_str .= '<td style="vertical-align: center; word-wrap: break-word ; text-align: center">'.formatCurrency($product->quantity).'</td>';
                $table_str .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right">'.formatCurrency($product->price).'</td>';
                $table_str .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right">'.formatCurrency($product->price * $product->quantity).'</td>';
                $table_str .= '<td style="vertical-align: center; word-wrap: break-word">'.$product->guarantee_data.'</td>';
                $table_str .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center">';
                if($ex_pdf) {
                    $pathImage = safeImage($product->avatar);
                } else {
                    $pathImage = $product->avatar;
                }

                $table_str .= ($product->avatar ? '<div><img width="75" height="75" src="'.$pathImage.'"></div>' : '');
                if ($extend && $product->product_galleries) {
                    $galleries = json_decode($product->product_galleries);
                    foreach($galleries as $img) {
                        $table_str .= '<div><img width="75" height="75" src="'.$img->url.'"></div>';
                    }
                }
                $table_str .=  '</td> </tr>';
            }

            $table_str.= '
                <tr>
                    <td></td>
                    <td colspan="4" style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Thành tiền</b></td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: right"><b>'.formatCurrency($total_cost_after_extra).'</b></td>
                </tr>
            ';
        }

        if (intval($tab->vat_cost)) {
            $table_str .= '
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="vertical-align: center; word-wrap: break-word; text-align: left"><strong style="white-space: nowrap">Thuế VAT ('.truncate_number($tab->vat_percent).'%)</strong></td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: right"><b>'.formatCurrency($tab->vat_cost).'</b></td>
                </tr>
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="vertical-align: center; word-wrap: break-word; text-align: left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; text-align: right"><b>'.formatCurrency($tab->total_after_vat).'</b></td>
                </tr>';
        }

        if($tab->tab_combo_product) {

            return [
                $total_cost_after_extra,
                $tab->total_after_vat,
                $tab->vat_cost,
                '
                <b style="margin-bottom: 10px; display: block">'. (intToNumberRoman($index)). '. ' .$tab->name.'</b>
                <table style="width: 100%">
                    <thead>
                        <tr>
                            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 40px"><b>STT</b></td>
                            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 230px"><b>Tên sản phẩm</b></td>
                            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 50px"><b>ĐVT</b></td>
                            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 50px"><b>SL</b></td>
                            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 50px"><b>Hình ảnh tham khảo</b></td>
                        </tr>
                    </thead>
                    <tbody>'
                .$table_str.
                '</tbody>

                </table>
                <br/>'
            ];

        } else {

            return [
                $total_cost_after_extra,
                $tab->total_after_vat,
                $tab->vat_cost,
                '
                <b style="margin-bottom: 10px; display: block">'. (intToNumberRoman($index)). '. ' .$tab->name.'</b>
                <table style="width: 100%;">
                    <thead>
                        <tr>
                            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 40px"><b>STT</b></td>
                            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 230px"><b>Tên sản phẩm</b></td>
                            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 50px"><b>ĐVT</b></td>
                            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 50px"><b>SL</b></td>
                            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 50px"><b>Đơn giá<br />(VNĐ)</b></td>
                            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 50px"><b>Thành tiền<br />(VNĐ)</b></td>
                            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 50px"><b>Bảo hành</b></td>
                            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 50px"><b>Hình ảnh tham khảo</b></td>
                        </tr>
                    </thead>
                    <tbody>'
                .$table_str.
                '</tbody>

                </table>
                <br/>'
            ];
        }
    }

    /**
     * @param $index
     * @param $costs
     * @return array
     */
    public function getTableProductCost($index, $costs) {
        $total_value_cost = 0;
        $total_vat_cost = 0;
        $data_cost = '<b style="margin-bottom: 10px; display: block">'.(intToNumberRoman($index)).'. CHI PHÍ KHÁC</b>';
        $data_cost .= '
                    <table style="width: 100%">
                    <thead>
                        <tr>
                            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 40px"><b></b></td>
                            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 280px"><b>Tên dịch vụ</b></td>
                            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px"><b>Thành tiền</b></td>
                            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 150px"><b>Ghi chú</b></td>
                        </tr>
                    </thead>
                    <tbody>';

        foreach ($costs as $key => $cost)
        {
            $total_vat_cost += $cost->vat_cost;
            $total_value_cost += $cost->price;
            $data_cost .= '<tr>';
            $data_cost .= '<td style="text-align: center; width: 40px">'.($key + 1).'</td>';
            $data_cost .= '<td style="vertical-align: center; word-wrap: break-word">'.($cost->name).'</td>';
            $data_cost .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right">'.formatCurrency($cost->price).'</td>';
            $data_cost .= '<td style="vertical-align: center; word-wrap: break-word">'.($cost->note).'</td>';
            $data_cost .= '</tr>';
        }

        $data_cost .= '<tr>
                    <td></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Thành tiền</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right"><b>'.formatCurrency($total_value_cost).'</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right"></td>
                </tr>';

        if ($total_vat_cost) {
            $data_cost .= '
                <tr>
                    <td></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Thuế VAT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right"><b>'.formatCurrency($total_vat_cost).'</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right"></td>
                </tr>
                ';
        }
        if ($total_vat_cost) {
            $data_cost .= '
                <tr>
                    <td></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Tổng cộng chi phí</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right"><b>'.formatCurrency($total_value_cost + $total_vat_cost).'</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right"></td>
                </tr>';
        }

        $data_cost .= '</tbody></table><br/>';

        return [
            $total_value_cost,
            $total_value_cost + $total_vat_cost,
            $total_vat_cost,
            $data_cost
        ];
    }

    public function getTableRevenueProductCost($index, $revenue_costs) {
        $total_value_revenue_cost = 0;
        $total_discount_cost = 0;
        $total_vat_cost = 0;
        $data_cost = '<b style="margin-bottom: 10px; display: block">'.(intToNumberRoman($index)).'. DỊCH VỤ ĐI KÈM</b>';
        $data_cost .= '
                    <table style="width: 100%">
                    <thead>
                        <tr>
                            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 40px"><b></b></td>
                            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 280px"><b>Tên dịch vụ</b></td>
                            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px"><b>Thành tiền</b></td>
                            <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 150px"><b>Ghi chú</b></td>
                        </tr>
                    </thead>
                    <tbody>';

        foreach ($revenue_costs as $key => $revenue_cost)
        {
            $total_vat_cost += $revenue_cost->vat_cost;
            $total_value_revenue_cost += $revenue_cost->price;
            $data_cost .= '<tr>';
            $data_cost .= '<td style="text-align: center; width: 40px">'.($key + 1).'</td>';
            $data_cost .= '<td style="vertical-align: center; word-wrap: break-word">'.($revenue_cost->name).'</td>';
            $data_cost .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right">'.formatCurrency($revenue_cost->price).'</td>';
            $data_cost .= '<td style="vertical-align: center; word-wrap: break-word">'.($revenue_cost->note).'</td>';
            $data_cost .= '</tr>';
        }

        $data_cost .= '<tr>
                    <td></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Thành tiền</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right"><b>'.formatCurrency($total_value_revenue_cost).'</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right"></td>
                </tr>';

        if ($total_vat_cost) {
            $data_cost .= '
                <tr>
                    <td></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Thuế VAT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right"><b>'.formatCurrency($total_vat_cost).'</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right"></td>
                </tr>
                ';
        }
        if ($total_vat_cost) {
            $data_cost .= '
                <tr>
                    <td></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Tổng cộng chi phí</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right"><b>'.formatCurrency($total_value_revenue_cost + $total_vat_cost).'</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right"></td>
                </tr>';
        }

        $data_cost .= '</tbody></table><br/>';

        return [
            $total_value_revenue_cost,
            $total_value_revenue_cost + $total_vat_cost,
            $total_vat_cost,
            $data_cost
        ];
    }

    /**
     * @param $index
     * @return string
     */
    public function getTableProductDelivery($index, $quotation) {
        $table_str = '
            <b style="margin-bottom: 10px; display: block">'.(intToNumberRoman($index)).'. VẬN CHUYỂN</b>
            <table  style="width: 100%; boder-top:none">
                <tr>
                    <td style="text-align: center; width: 40px"></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: left; width: 396px"><b>Thành tiền</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right; width: 150px"><b>'.formatCurrency($quotation->delivery_cost).'</b></td>
                </tr>';

        if ($quotation->delivery_vat != 0) {
            $table_str .= '
                <tr>
                    <td></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Thuế VAT ('.truncate_number($quotation->delivery_vat_percent).'%)</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right"><b>'.formatCurrency($quotation->delivery_vat).'</b></td>
                </tr>
                ';
        }
        if ($quotation->delivery_vat != 0) {
            $table_str .= '
                <tr>
                    <td></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: left"><b>Tổng cộng chi phí vận chuyển</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: right"><b>'.formatCurrency($quotation->delivery_after_vat).'</b></td>
                </tr>';
        }

        $table_str .= '</table><br/>';
        return $table_str;
    }

    public function getPrintSyntheTemplate4Excel($quotation, $template_type, $print_short)
    {
        $result = [];
        $result['HEADER'] = $quotation->employee_create->info->company->header;
        $result['SO_BAO_GIA'] = $quotation->code;
        $result['TEN_KHACH_HANG'] = $quotation->customer_type == 1 ? $quotation->customer_name : $quotation->customer_contact_name;
        $result['TEN_DON_VI'] = $quotation->customer_type == 1 ? $quotation->customer->gara_name : ($quotation->customer_short_name ? $quotation->customer_short_name : $quotation->customer_name);
        $result['DIA_CHI'] = $quotation->customer_address;
        if ($quotation->customer_type == 1) {
            $result['DIEN_THOAI_LIEN_HE'] = $quotation->customer_mobile;
            $result['EMAIL_LIEN_HE'] = $quotation->customer_email;
        } else {
            $result['DIEN_THOAI_LIEN_HE'] = $quotation->customer_contact_phone;
        }
        $result['NGAY_BAO_GIA'] = Carbon::parse($quotation->created_at)->format("d/m/Y");
        $result['NGUOI_BAO_GIA'] = $quotation->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_BAO_GIA'] = $quotation->employee_create->info->telephone;
        $result['EMAIL_NGUOI_BAO_GIA'] = $quotation->employee_create->info->email;
        $result['HIEU_LUC_BAO_GIA'] = $quotation->date_of_entering ? Carbon::parse($quotation->created_at->addDays($quotation->date_of_entering))->format("d/m/Y"): '';
        $result['MA_KHACH_HANG'] = $quotation->customer_name;

        $result['DIEU_KHOAN_BAO_GIA'] = preg_replace('/<\/?br\s*\/?>/', '<br>', $quotation->footer);
        $result['DIA_CHI_GIAO_HANG'] = $quotation->delivery_place;

        if($quotation->customer_demand_ids) {
            $customer_demands = CustomerDemand::query()->whereIn('id', json_decode($quotation->customer_demand_ids))->get();
            $str_nhu_cau_kh = '';
            foreach ($customer_demands as $customer_demand) {
                $str_nhu_cau_kh .= '- '.$customer_demand->name.'<br/>';
            }
            $result['NHU_CAU_KH'] = $str_nhu_cau_kh;
            $result['ROW_NHU_CAU_KH'] = count($customer_demands);
        } else {
            $result['NHU_CAU_KH'] = '';
            $result['ROW_NHU_CAU_KH'] = 0;
        }

        $result['GHI_CHU_KH'] = $quotation->note ? ('- '.$quotation->note) : '';

        if ($template_type == 1 && !$print_short) {
            $result['CHI_TIET_BAO_GIA'] = $this->getProductTableExtraContent4ExcelAttribute($quotation);
        }
        if ($template_type == 2 && !$print_short) {
            $result['CHI_TIET_BAO_GIA'] = $this->getProductTableExtraContentByGroup2Attribute($quotation);
        }

        if ($template_type == 1 && $print_short) {
            $result['CHI_TIET_BAO_GIA'] = $this->getProductTableShortAttribute($quotation);
        }

        if ($template_type == 2 && $print_short) {
            $result['CHI_TIET_BAO_GIA'] = $this->getProductTableExtraContentByGroup2Attribute($quotation);
        }

//        if ($template_type == 1 && $print_short) {
//            $result['CHI_TIET_BAO_GIA'] = $this->getProductTableExtraContentByGroupAttribute($quotation);
//        }
//        if ($template_type == 2 && $print_short) {
//            $result['CHI_TIET_BAO_GIA'] = $this->getProductTableExtraContentByGroup2Attribute($quotation);
//        }

        $sum_vat = $quotation->total_product_vat + $quotation->total_revenue_vat + $quotation->total_other_vat + $quotation->delivery_vat;

        $result['VAT_NOTE'] = $sum_vat ? 'Giá trên đã bao gồm thuế VAT' : 'Giá trên chưa bao gồm thuế VAT';

        $result['VAN_CHUYEN_NOTE'] = formatCurrency($quotation->delivery_cost) ? 'đã bao gồm chi phí vận chuyển' : 'chưa bao gồm chi phí vận chuyển';
        return $result;
    }

    /**
     * @param $tab
     * @return string
     * xuất từng tab product
     */
    public function getTabProuductTable4Excel($tab) {
        $table_str = '';
        $products = $tab->products;
        $total_cost_after_extra = 0;
        foreach ($products as $k => $product) {
            $k +=1;
            $total_cost_after_extra += $product->price * $product->quantity;
            $table_str .= '<tr>';
            $table_str .= '<td style="text-align: center">'.($k).'</td>';
            $table_str .=
                '<td style="word-break: break-word;">
                            <div><b>'.str_replace('&', ' &amp; ',$product->product_name).'</b></div>
                            <span>Model: '.str_replace('&', ' &amp; ',$product->model_name).'</span><br>
                            <span>Thương hiệu: '.str_replace('&', ' &amp; ',$product->brand_name).'</span><br>
                            <span>Xuất xứ: '.str_replace('&', ' &amp; ',$product->origin_name).'</span><br>';

            $table_str .= '</td>';

            $table_str .= '<td style="vertical-align: center; border: 1px solid black">'.($product->unit_name).'</td>';
            $table_str .= '<td style="vertical-align: center ; text-align: center; border: 1px solid black">'.formatCurrency($product->quantity).'</td>';
            $table_str .='<td style="vertical-align: center; text-align: right; border: 1px solid black">'.formatCurrency($product->price).'</td>';
            $table_str .=  '<td style="vertical-align: center; text-align: right; border: 1px solid black">'.formatCurrency($product->price * $product->quantity).'</td>';
            $table_str .= '<td style="vertical-align: center; border: 1px solid black">'.$product->guarantee_data.'</td>';
            $table_str .=  '<td style="vertical-align: center; text-align: center; border: 1px solid black">';
            $table_str .= ($product->avatar ? '<div><img width="75" height="75" src="'.safeImage($product->avatar).'"></div>' : '');

            $table_str .=  '</td> </tr>';
        }

        $table_str.= '
            <tr>
                <td style="border: 1px solid black"></td>
                <td colspan="4" style="text-align: left; border: 1px solid black"><b>Thành tiền</b></td>
                <td colspan="3" style="text-align: right; border: 1px solid black"><b>'.formatCurrency($total_cost_after_extra).'</b></td>
            </tr>
        ';

        if (intval($tab->vat_cost)) {
            $table_str .= '
                <tr>
                    <td style="text-align: center; width: 40px; border: 1px solid black"> </td>
                    <td colspan="4" style="text-align:left; border: 1px solid black"><strong style="white-space: nowrap">Thuế VAT ('.truncate_number($tab->vat_percent).'%)</strong></td>
                    <td colspan="3"  style="text-align:right; border: 1px solid black"><b>'.formatCurrency($tab->vat_cost).'</b></td>
                </tr>
                <tr >
                    <td style="text-align: center; width: 40px; border: 1px solid black"> </td>
                    <td colspan="4" style="text-align:left; border: 1px solid black"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td colspan="3" style="text-align:right; border: 1px solid black"><b>'.formatCurrency($tab->total_after_vat).'</b></td>
                </tr>';
        }

        return  '

            <table style="width: 100%">
                <thead>
                    <tr>
                        <td style="text-align: center; width: 90px; border: 1px solid black"><b>STT</b></td>
                        <td style="text-align: center; width: 280px; border: 1px solid black"><b>Tên sản phẩm</b></td>
                        <td style="text-align: center; width: 90px; border: 1px solid black"><b>ĐVT</b></td>
                        <td style="text-align: center; width: 90px; border: 1px solid black"><b>SL</b></td>
                        <td style="text-align: center; width: 200px; border: 1px solid black"><b>Đơn giá<br />(VNĐ)</b></td>
                        <td style="text-align: center; width: 200px; border: 1px solid black"><b>Thành tiền<br />(VNĐ)</b></td>
                        <td style="text-align: center; width: 90px; border: 1px solid black"><b>Bảo hành</b></td>
                        <td style="text-align: center; width: 100px; border: 1px solid black"><b>Hình ảnh tham khảo</b></td>
                    </tr>
                </thead>
                <tbody>'
            .$table_str.
            '</tbody>

            </table>
            <br/>';
    }

    /**
     * @param $index
     * @param $revenue_costs
     * xuất dịch vụ đi kèm theo tab
     */
    public function getTableRevenueProductCost4Excel($revenue_costs) {
        $total_value_revenue_cost = 0;
        $total_discount_cost = 0;
        $total_vat_cost = 0;
        $data_cost = '';
        $data_cost .= '
                    <table style="width: 100%">
                    <thead>
                        <tr>
                            <td style="text-align: center; border: 1px solid black; width: 90px"><b></b></td>
                            <td style="text-align: center; border: 1px solid black; width: 210px"><b>Tên dịch vụ</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 180px"><b>Thành tiền</b></td>
                            <td style="text-align: center; border: 1px solid black; width: 180px"><b>Ghi chú</b></td>
                        </tr>
                    </thead>
                    <tbody>';

        foreach ($revenue_costs as $key => $revenue_cost)
        {
            $total_vat_cost += $revenue_cost->vat_cost;
            $total_value_revenue_cost += $revenue_cost->price;
            $data_cost .= '<tr>';
            $data_cost .= '<td style="text-align: center; width: 40px; border: 1px solid black">'.($key + 1).'</td>';
            $data_cost .= '<td style="vertical-align: top; border: 1px solid black">'.($revenue_cost->name).'</td>';
            $data_cost .= '<td style="vertical-align: top; text-align: right; border: 1px solid black">'.formatCurrency($revenue_cost->price).'</td>';
            $data_cost .= '<td style=" border: 1px solid black">'.($revenue_cost->note).'</td>';
            $data_cost .= '</tr>';
        }

        $data_cost .= '<tr>
                    <td style="border: 1px solid black"></td>
                    <td style="text-align: left; border: 1px solid black"><b>Thành tiền</b></td>
                    <td  style="text-align: right; border: 1px solid black"><b>'.formatCurrency($total_value_revenue_cost).'</b></td>
                    <td  style="text-align: right; border: 1px solid black"></td>
                </tr>';

        if ($total_vat_cost) {
            $data_cost .= '
                <tr>
                    <td style="border: 1px solid black"></td>
                    <td style="text-align: left; border: 1px solid black"><b>Thuế VAT</b></td>
                    <td  style="text-align: right; border: 1px solid black"><b>'.formatCurrency($total_vat_cost).'</b></td>
                    <td  style="text-align: right; border: 1px solid black"></td>
                </tr>
                ';
        }
        if ($total_vat_cost) {
            $data_cost .= '
                <tr>
                    <td style="border: 1px solid black"></td>
                    <td style="text-align: left; border: 1px solid black"><b>Tổng cộng chi phí</b></td>
                    <td style="text-align: right; border: 1px solid black"><b>'.formatCurrency($total_value_revenue_cost + $total_vat_cost).'</b></td>
                    <td style="border: 1px solid black" ></td>
                </tr>';
        }

        $data_cost .= '</tbody></table><br/>';

        return $data_cost;
    }

    /**
     * @param $index
     * @param $costs
     * xuất chi phí khác theo tab
     */
    public function getTableProductCost4Excel($costs) {
        $total_value_cost = 0;
        $total_vat_cost = 0;
        $data_cost = '';
        $data_cost .= '
                    <table style="width: 100%">
                    <thead>
                        <tr>
                            <td style="text-align: center; width: 90px; border: 1px solid black"><b></b></td>
                            <td style="text-align: center; width: 210px; border: 1px solid black"><b>Tên dịch vụ</b></td>
                            <td style="text-align: center; width: 210px; border: 1px solid black"><b>Thành tiền</b></td>
                            <td style="text-align: center; width: 180px; border: 1px solid black"><b>Ghi chú</b></td>
                        </tr>
                    </thead>
                    <tbody>';

        foreach ($costs as $key => $cost)
        {
            $total_vat_cost += $cost->vat_cost;
            $total_value_cost += $cost->price;
            $data_cost .= '<tr>';
            $data_cost .= '<td style="text-align: center; width: 40px; border: 1px solid black">'.($key + 1).'</td>';
            $data_cost .= '<td style="vertical-align: top; border: 1px solid black">'.($cost->name).'</td>';
            $data_cost .= '<td style="vertical-align: top; text-align: right; border: 1px solid black">'.formatCurrency($cost->price).'</td>';
            $data_cost .= '<td style="border: 1px solid black">'.($cost->note).'</td>';
            $data_cost .= '</tr>';
        }

        $data_cost .= '<tr>
                    <td style="border: 1px solid black"></td>
                    <td style="text-align: left; border: 1px solid black"><b>Thành tiền</b></td>
                    <td style="text-align: right; border: 1px solid black"><b>'.formatCurrency($total_value_cost).'</b></td>
                    <td style="border: 1px solid black"></td>
                </tr>';

        if ($total_vat_cost) {
            $data_cost .= '
                <tr>
                    <td style="border: 1px solid black"></td>
                    <td style="text-align: left; border: 1px solid black"><b>Thuế VAT</b></td>
                    <td style="text-align: right; border: 1px solid black"><b>'.formatCurrency($total_vat_cost).'</b></td>
                    <td style="border: 1px solid black" ></td>
                </tr>
                ';
        }
        if ($total_vat_cost) {
            $data_cost .= '
                <tr>
                    <td style="border: 1px solid black"></td>
                    <td style="text-align: left; border: 1px solid black"><b>Tổng cộng chi phí</b></td>
                    <td style="text-align: right; border: 1px solid black"><b>'.formatCurrency($total_value_cost + $total_vat_cost).'</b></td>
                    <td style="border: 1px solid black"></td>
                </tr>';
        }

        $data_cost .= '</tbody></table><br/>';

        return $data_cost;
    }

    public function getTableProductDelivery4Execl($quotation) {
        $table_str = '
            <b style="margin-bottom: 10px; display: block"></b>
            <table  style="width: 100%; boder-top:none">
                <tr>
                    <td style="text-align: center; width: 90px; border: 1px solid black"></td>
                    <td style="text-align: left; width: 210px; border: 1px solid black"><b>Thành tiền</b></td>
                    <td style="vertical-align: top; width: 210px; text-align: right; border: 1px solid black"><b>'.formatCurrency($quotation->delivery_cost).'</b></td>
                </tr>';

        if ($quotation->delivery_vat) {
            $table_str .= '
                <tr>
                    <td style="border: 1px solid black"></td>
                    <td style="text-align: left; border: 1px solid black"><b>Thuế VAT ('.truncate_number($quotation->delivery_vat_percent).'%)</b></td>
                    <td style="text-align: right; border: 1px solid black"><b>'.formatCurrency($quotation->delivery_vat).'</b></td>
                </tr>
                ';
        }
        if ($quotation->delivery_vat) {
            $table_str .= '
                <tr>
                    <td style="border: 1px solid black"></td>
                    <td style="text-align: left; border: 1px solid black"><b>Tổng cộng chi phí vận chuyển</b></td>
                    <td style="text-align: right; border: 1px solid black"><b>'.formatCurrency($quotation->delivery_after_vat).'</b></td>
                </tr>';
        }

        $table_str .= '</table><br/>';
        return $table_str;
    }

    public function getTotalPaymentTable4Excel($sum) {
        return '
            <table style="width: 100%">
                <tr>
                    <td style="text-align: center; width: 40px; border: 1px solid black"> </td>
                    <td style="text-align:left; border: 1px solid black; width: 190px"><strong>Tổng thành tiền</strong></td>
                    <td style="text-align:right; border: 1px solid black; width: 190px"><strong>'.formatCurrency($sum['TONG_THANH_TIEN']).'</strong></td>
                </tr>

                <tr>
                    <td style="text-align: center; width: 40px; border: 1px solid black"> </td>
                    <td style="text-align:left; border: 1px solid black; width: 190px"><strong>Thuế VAT</strong></td>
                    <td style="text-align:right; border: 1px solid black; width: 190px"><strong>'.formatCurrency($sum['TONG_THUE']).'</strong></td>
                </tr>
                <tr>
                    <td style="text-align: center; width: 40px; border: 1px solid black"> </td>
                    <td style="text-align:left; border: 1px solid black; width: 190px"><strong style="white-space: nowrap">Tổng cộng thanh toán</strong></td>
                    <td style="text-align:right; border: 1px solid black; width: 190px"><b>'.formatCurrency($sum['THANH_TIEN']).'</b></td>
                </tr>
                <tr >
                    <td style="border: 1px solid black"> </td>
                    <td colspan="2" style="text-align:left; border: 1px solid black; width: 190px"><strong>Bằng chữ: <b>'.$sum['BANG_CHU'].'</b></strong></td>
                </tr>
            </table>';
    }
}
