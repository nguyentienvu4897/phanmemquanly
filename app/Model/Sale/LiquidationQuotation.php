<?php

namespace App\Model\Sale;

use App\Model\Common\EmployeeInfo;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Quotation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class LiquidationQuotation extends Quotation
{
    protected $table = 'quotations';

    public function newQuery()
    {
        $query = parent::newQuery();
        $query->where('quotation_type', '=', self::THANH_LY);
        return $query;
    }

    public static function getDataForEdit($id) {
        $quotation = self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->with([
                        'real_product' => function($query) {
                            $query->with(['unit', 'brand', 'origin', 'group', 'product_galleries', 'model']);
                        },
                    ]);
                },
                'customer' => function($q) {
                    $q->with([
                        'delivery_places' => function($query) {
                            $query->with(['nation', 'province', 'district', 'ward', 'hamlet']);
                        }
                    ]);
                },
                'contact',
                'parent' => function($q) {
                    $q->select(['id', 'code']);
                },
				'costs.cost'
            ])
            ->first();
        $products = [];
        foreach($quotation->products as $product) {

            $real_product = $product->real_product;
            $product->rate_liquidation = $real_product->group && $real_product->group->rate_liquidation ? $real_product->group->rate_liquidation : null;

            $products[] = $product->getDataForQuotationEdit();
        }
        if ($quotation->approver && $quotation->approver->info) $quotation->approver->fullname = $quotation->approver->info->fullname;

        $costs = [];
        $revenue_costs = [];
        foreach ($quotation->costs as $c) {
            if ($c->cost->revenue_calculation) {
                $revenue_costs[] = $c;
            } else {
                $costs[] = $c;
            }
        }

        $result = $quotation->toArray();
        $result['products'] = $products;
        $result['costs'] = $costs;
        $result['revenue_costs'] = $revenue_costs;
        return $result;
    }

    public function getPrintMerchandisePromoteSaleTemplate($template_type)
    {
        $result = [];
        $result['HEADER'] = $this->quotation_header;
        $result['SO_BAO_GIA'] = $this->code;
        $result['TEN_KHACH_HANG'] = $this->customer_type == 1 ? $this->customer_name : $this->customer_contact_name;
        $result['TEN_DON_VI'] = $this->customer_type == 1 ? $this->gara_name : ($this->customer_short_name ? $this->customer_short_name : $this->customer_name);
        $result['DIA_CHI'] = $this->customer_address;
        if ($this->customer_type == 1) {
            $result['DIEN_THOAI_LIEN_HE'] = $this->customer_mobile;
            $result['EMAIL_LIEN_HE'] = $this->customer_email;
        } else {
            $result['DIEN_THOAI_LIEN_HE'] = $this->customer_contact_phone;
        }
        $result['NGAY_BAO_GIA'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['NGAY'] = Carbon::parse($this->created_at)->format("d");
        $result['THANG'] = Carbon::parse($this->created_at)->format("m");
        $result['NAM'] = Carbon::parse($this->created_at)->format("Y");

        $result['NGUOI_BAO_GIA'] = $this->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_BAO_GIA'] = $this->employee_create->info->telephone;
        $result['EMAIL_NGUOI_BAO_GIA'] = $this->employee_create->info->email;
        $result['HIEU_LUC_BAO_GIA'] = $this->date_of_entering ? Carbon::parse($this->created_at->addDays($this->date_of_entering))->format("d/m/Y"): '';
        $result['MA_KHACH_HANG'] = $this->customer_name;

        $result['TINH_TP_CTY'] = $this->company->name_province;
        $result['QUAN_HUYEN_CTY'] = $this->company->name_district;
        $result['PHUONG_XA_CTY'] = $this->company->name_ward;
        $result['DUONG_THON_XOM_CTY'] = $this->company->name_hamlet;

        $result['DIEU_KHOAN_BAO_GIA'] = preg_replace('/<\/?br\s*\/?>/', '<br>', $this->footer);
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;

        if ($template_type == 2) {
            $result['CHI_TIET_BAO_GIA'] = $this->product_table_extra_content2;
        } else {
            $result['CHI_TIET_BAO_GIA'] = $this->product_table_extra_content;
        }
        $result['VAT_NOTE'] = formatCurrency($this->vat_percent) ? 'Giá trên đã bao gồm thuế VAT' : 'Giá trên chưa bao gồm thuế VAT';
        return $result;
    }

    public function getProductTableExtraContentAttribute()
    {
        $extend = app()->request->get('extend');
        $data = '<tr>
                <td style="text-align: center"><b>I</b></td>
                <td style="text-align: left" colspan="8"><b>HÀNG HÓA</b></td>
            </tr>';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data .= '<tr>';
            $data .= '<td style="text-align: center">'.($index + 1).'</td>';
            $data .=
                '<td style="word-break: break-word;">
                        <div><b>'.$product->product_name.'</b></div>' . ($product->note ? ('Ghi chú: ' . $product->note . '<br>') : '') .'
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
            $data .='<td style="vertical-align:  center; text-align: right">'.formatCurrency($product->price_before_liquidation).'</td>';
            $data .=  '<td style="vertical-align: center; text-align: right">'.formatCurrency($product->total_amount_before_liquidation).'</td>';
            $data .=  '<td style="vertical-align: center; text-align: right">'.formatCurrency($product->total_liquidation_sale).'</td>';
            $data .=  '<td style="vertical-align: center; text-align: right">'.formatCurrency($product->total_amount).'</td>';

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

        $costs = $this->costs;
        $total_value_cost = 0;
        $str = 'II';

        if(count($costs))
        {
            $data .= '<tr>
                <td style="text-align: center"><b>'.$str.'</b></td>
                <td style="text-align: left" colspan="8"><b>CHI PHÍ DỊCH VỤ</b></td>
                </tr>

                 <tr>
                    <td></td>
                    <td style="text-align: center" colspan="4"><b>Tên chi phí</b></td>
                    <td style="text-align: center" colspan="2"><b>Thành tiền</b></td>
                    <td style="text-align: center" colspan="2"><b>Ghi chú</b></td>
                </tr>
                ';

            foreach ($costs as $key => $cost)
            {
                $total_value_cost += $cost->value;
                $data .= '<tr>';
                $data .= '<td style="text-align: center; width: 40px">' . ($key + 1) . '</td>';
                $data .= '<td colspan="4" >' . ($cost->name) . '</td>';
                $data .= '<td style="text-align: center" colspan="2" >' . formatCurrency($cost->value) . '</td>';
                $data .= '<td style="text-align: center" colspan="2">' . ($cost->note) . '</td>';
                $data .= '</tr>';
            }
            $str = 'III';
        }
        if (floatval($this->delivery_cost) > 0)
        {
            $data .= '<tr>
                <td style="text-align: center"><b>'.$str.'</b></td>
                <td style="text-align: left" colspan="4"><b>VẬN CHUYỂN</b></td>
                <td style="text-align: right"colspan="4">'.formatCurrency($this->delivery_cost).'</td>
                </tr>';
            if ($str === 'II') {
                $str = 'III';
            } else {
                $str = 'IV';
            }
        }

        $result['TONG_THANH_TIEN'] = formatCurrency($this->total_cost + $this->delivery_cost + $total_value_cost);
        $result['CHI_PHI_VAN_CHUYEN'] = formatCurrency($this->delivery_cost);
        $result['THANH_TIEN'] = formatCurrency($this->payed_cost);
		$result['TONG_CHI_PHI'] = formatCurrency($this->sum_cost);
        $result['VAT'] = formatCurrency($this->vat_percent);
        $result['THUE_VAT'] = formatCurrency($this->vat_cost);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost)) .' đồng';
        $result['DIEU_KHOAN_BAO_GIA'] = preg_replace('/<\/?br\s*\/?>/', '<br>', $this->footer);
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;

        $data .= '
                <tr>
                    <td style="text-align: center"><b>'.$str.'</b></td>
                    <td style="text-align: left"colspan="8"><b>TỔNG THANH TOÁN</b></td>
                </tr>
                <tr >
                    <td> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thành tiền</strong></td>
                    <td colspan="4" style="text-align:right"><b>'.$result['TONG_THANH_TIEN'].'</b></td>
                </tr>';
        if ($result['VAT']) {
            $data .= '
                <tr>
                    <td></td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Thuế VAT ('.$result['VAT'].'%):</strong></td>
                    <td colspan="4"  style="text-align:right"><b>'.$result['THUE_VAT'].'</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td colspan="4" style="text-align:right"><b>'.$result['THANH_TIEN'].'</b></td>
                </tr>';
        }
        $data .= '<tr>
                    <td> </td>
                    <td colspan="8" style="text-align:left"><strong>Bằng chữ: '.$result['BANG_CHU'].'</strong></td>
                </tr>';


        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá<br>(VNĐ)</b></td>
                    <td style="text-align: center"><b>Thành tiền<br>(VNĐ)</b></td>
                    <td style="text-align: center"><b>Giảm giá<br>(VNĐ)</b></td>
                    <td style="text-align: center"><b>Thành tiền sau giảm giá<br>(VNĐ)</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

    public function getProductTableExtraContent2Attribute()
    {
        $extend = app()->request->get('extend');
        $data = '<b style="margin-bottom: 10px; display: block">I. HÀNG HÓA</b>';
        $products = QuotationProduct::where('quotation_id', $this->id)->get();
        foreach ($products as $index => $product) {
            $data .= '<tr>';
            $data .= '<td style="text-align: center">'.($index + 1).'</td>';
            $data .=
                '<td style="word-break: break-word;">
                        <div><b>'.$product->product_name.'</b></div>' . ($product->note ? ('Ghi chú: ' . $product->note . '<br>') : '') .'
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
            $data .= '<td style="vertical-align: center; text-align: right">'.formatCurrency($product->price_before_liquidation).'</td>';
            $data .=  '<td style="vertical-align: center; text-align: right">'.formatCurrency($product->total_amount_before_liquidation).'</td>';
            $data .=  '<td style="vertical-align: center; text-align: right">'.formatCurrency($product->total_liquidation_sale).'</td>';
            $data .=  '<td style="vertical-align: center; text-align: right">'.formatCurrency($product->total_amount).'</td>';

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
        $data .= '<tr>
            <td></td>
            <td colspan="4" style="text-align: left"><b>Tổng tiền hàng</b></td>
            <td colspan="4" style="text-align: right"><b>'.formatCurrency($this->total_cost).'</b></td>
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
                    <td style="text-align: center"><b>Giảm giá</b></td>
                    <td style="text-align: center"><b>Thành tiền sau giảm giá</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table><br/>';
        $str = 'II';

        $costs = $this->costs;
        $total_value_cost = 0;
        if(count($costs))
        {
            $data_cost = '<b style="margin-bottom: 10px; display: block">'.$str.' - DỊCH VỤ</b>';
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
            foreach ($costs as $key => $cost)
            {
                $total_value_cost += $cost->value;
                $data_cost .= '<tr>';
                $data_cost .= '<td style="text-align: center; width: 40px">'.($key + 1).'</td>';
                $data_cost .= '<td colspan="4" style="vertical-align: top">'.($cost->name).'</td>';

                $data_cost .= '<td style="vertical-align: top; text-align: right">'.formatCurrency($cost->value).'</td>';
                $data_cost .= '<td colspan="2" >'.($cost->note).'</td>';
                $data_cost .= '</tr>';
            }

            $data_cost .= '<tr>
                    <td></td>
                    <td colspan="4" style="text-align: left"><b>Tổng chi phí dịch vụ</b></td>
                    <td colspan="4" style="text-align: right"><b>'.formatCurrency($total_value_cost).'</b></td>
                </tr>';
                $data_cost .= '</tbody></table><br/>';
            $data .= $data_cost;
            $str = 'III';
        }

        if (floatval($this->delivery_cost) > 0) {
            $data .= '
            <b style="margin-bottom: 10px; display: block">'.$str.'. VẬN CHUYỂN</b>
            <table  style="width: 100%; boder-top:none">
                <tr>
                    <td style="text-align: center; width: 40px"></td>
                    <td colspan="4" style="text-align: left"><b>Chi phí vận chuyển</b></td>
                    <td colspan="4" style="vertical-align: top; text-align: right"><b>'.formatCurrency($this->delivery_cost).'</b></td>
                </tr>
            </table><br/>';
            if ($str === 'II') {
                $str = 'III';
            } else {
                $str = 'IV';
            }
        }

        $result['TONG_THANH_TIEN'] = formatCurrency($this->total_cost + $this->delivery_cost + $total_value_cost);
        $result['CHI_PHI_VAN_CHUYEN'] = formatCurrency($this->delivery_cost);
        $result['THANH_TIEN'] = formatCurrency($this->payed_cost);
		$result['TONG_CHI_PHI'] = formatCurrency($this->sum_cost);
        $result['VAT'] = formatCurrency($this->vat_percent);
        $result['THUE_VAT'] = formatCurrency($this->vat_cost);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost)) .' đồng';
        $result['DIEU_KHOAN_BAO_GIA'] = preg_replace('/<\/?br\s*\/?>/', '<br>', $this->footer);
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;

        $data .= '
            <b style="margin-bottom: 10px; display: block">'.$str.'. TỔNG THANH TOÁN</b>
            <table style="width: 100%">
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thành tiền</strong></td>
                    <td colspan="4" style="text-align:right"><b>'.$result['TONG_THANH_TIEN'].'</b></td>
                </tr>';
        if (($result['VAT'])) {
            $data .= '
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Thuế VAT ('.$result['VAT'].'%)</strong></td>
                    <td colspan="4"  style="text-align:right"><b>'.$result['THUE_VAT'].'</b></td>
                </tr>
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td colspan="4" style="text-align:right"><b>'.$result['THANH_TIEN'].'</b></td>
                </tr>';
        }

        $data .= '<tr >
                    <td> </td>
                    <td colspan="8" style="text-align:left"><strong>Bằng chữ: <b>'.$result['BANG_CHU'].'</b></strong></td>
                </tr> </table>';

        return $data;
    }
}
