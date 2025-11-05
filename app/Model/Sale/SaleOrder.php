<?php

namespace App\Model\Sale;

use App\BaseModel;
use Auth;
use \Carbon\Carbon;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\ContractPromotion;
use App\Contract;
use App\Product;
use App\Model\Common\Config;
use App\Model\Sale\QuotationProduct;
use App\Model\Sale\ContractHasQuotation;
use App\Model\Sale\ContractProduct;
use App\Model\Product\Unit;
use DB;
use App\Employee;
use App\Model\Common\EmployeeHasRole;
use App\CustomClasses\Report;
use Spatie\Permission\Models\Role;

class SaleOrder extends Contract
{
    protected $table = "contracts";

    public function newQuery()
    {
        $query = parent::newQuery();
        $query->where('type', '=', self::DON_HANG);
        return $query;
    }

    public static function getDataForShow($id) {
        $object = self::where('id', $id)
            ->with([
                'customer',
                'company_account.currency',
                'identity_card_place_province' => function($q) {
                    $q->select(['id', 'name']);
                },
                'bank_province' => function($q) {
                    $q->select(['id', 'name']);
                },
                'promotions' => function($q) {
                    $q->select(['*', 'product_attributes as attribute_products']);
                },
                'quotations' => function($q) {
                    $q->with(['costs.cost']);
                },
                'products' => function($q) {
                    $q->select(['*', 'product_attributes as attribute_products']);
                },
                'final_products',
                'combo_campaigns' => function($q) {
                    $q->with([
                        'calculated_combo' => function($q1) {
                            $q1->with([
                                'options' => function($q3) {
                                    $q3->with([
                                        'products' => function($q4) {
                                            $q4->with([
                                                'product' => function($q5) {
                                                    $q5->with([
                                                        'brand' => function($q6) {
                                                            $q6->select(['id', 'name']);
                                                        }
                                                    ])->select(['id', 'brand_id', 'avatar']);
                                                },
                                            ]);
                                        }
                                    ])->where('is_selected', true);
                                }
                            ]);
                        },
                        'products',
                        'combo_campaign'
                    ]);
                },
                'employee_create' => function($q) {
                    $q->select(['id', 'employee_info_id'])
                        ->with([
                            'info' => function($q2) {
                                $q2->select(['id', 'fullname', 'company_id', 'department_id', 'part_id']);
                            }
                        ]);
                },
				'costs.cost'
            ])
            ->first();

        // bổ sung phần thông tin dịch vụ sửa chữa, chi phí
        $costs = $object->costs;
        $sum_revenue_cost_before_discount = 0;
        $sum_revenue_cost_discount = 0;
        $sum_revenue_cost_discount_rate = 0;
        $revenue_cost_net_price = 0;
        $sum_cost_before_discount = 0;
        $sum_cost_discount = 0;
        $sum_cost_discount_rate = 0;
        $cost_net_price = 0;
        foreach ($costs as $cost) {
            if ($cost->revenue_calculation) {
                $sum_revenue_cost_before_discount += ($cost->price + $cost->value_extra);
                $sum_revenue_cost_discount += $cost->value_discount;
                $sum_revenue_cost_discount_rate += $cost->price * $cost->company_discount_percent / 100;
                $revenue_cost_net_price += $cost->price * (100 - $cost->company_discount_percent) / 100;
            } else {
                $sum_cost_before_discount += ($cost->price + $cost->value_extra);
                $sum_cost_discount += $cost->value_discount;
                $sum_cost_discount_rate += $cost->price * $cost->company_discount_percent / 100;
                $cost_net_price += $cost->price * (100 - $cost->company_discount_percent) / 100;
            }
        }

        $result = $object->toArray();
        $department = $object->employee_create->info->department;
        $part = $object->employee_create->info->part;
        $result['company_cost_price'] = $object->company_cost_price;
        $result['product_net_price'] = $object->product_net_price;
//        $result['cost_net_price'] = $object->cost_net_price;
		$result['total_price'] = $object->total_price;
        $result['risk_fund'] = $department->risk_fund;
		$result['commission_get_percent'] = $department->commission_get_percent;
        $result['month_department_percent'] = $department->month_department_percent;
        $result['month_department_lead_percent'] = $department->month_department_lead_percent;
        $result['month_part_lead_percent'] = $part ? $part->month_part_lead_percent : 0;

		$result['diff_department_lead_percent'] = $department->diff_department_lead_percent;
        $result['diff_part_lead_percent'] = $part ? $part->diff_part_lead_percent : 0;
		$result['commission_department_lead_percent'] = $department->commission_department_lead_percent;
        $result['commission_part_lead_percent'] = $part ? $part->commission_part_lead_percent : 0;

        $result['sum_revenue_cost_before_discount'] = $sum_revenue_cost_before_discount;
        $result['sum_revenue_cost_discount'] = $sum_revenue_cost_discount;
        $result['sum_revenue_cost_after_discount'] = $sum_revenue_cost_before_discount - $sum_revenue_cost_discount;
        $result['sum_revenue_cost_discount_rate'] = $sum_revenue_cost_discount_rate;
        $result['revenue_cost_net_price'] = $revenue_cost_net_price;
        $result['sum_cost_before_discount'] = $sum_cost_before_discount;
        $result['sum_cost_discount'] = $sum_cost_discount;
        $result['sum_cost_after_discount'] = $sum_cost_before_discount - $sum_cost_discount;
        $result['sum_cost_discount_rate'] = $sum_cost_discount_rate;
        $result['cost_net_price'] = $cost_net_price;
        return $result;
    }

    public function generateCode() {
        $count = 1;
        if (self::whereIn('created_by', Auth::user()->department_members)->whereYear('created_at', date('Y'))->count() > 0) {
            $count = self::whereIn('created_by', Auth::user()->department_members)->whereYear('created_at', date('Y'))->max('count') + 1;
        }
        $code = "DH_".Auth::user()->info->department->code.'_'.date("Y").'.'.$count;
        $this->count = $count;
        $this->code = $code;
        $this->save();
    }

    // Lấy dữ liệu để in
    public function getPrintDataAttribute($value)
    {
        $result = [];
        $result['HEADER'] = $this->quotations[0]->quotation_header;
        $result['SO_HOP_DONG'] = $this->code;

        $result['KHACH_HANG'] = $this->customer_name;
        $result['DIA_CHI_KH'] = $this->invoice_export_address ?: $this->customer_address;
        $result['MST_KH'] = $this->identity_card_number;
        $result['NGUOI_LH'] = $this->customer_contact_name;
        $result['DIEN_THOAI_KH'] = $this->customer_contact_phone;
        $result['EMAIL_KH'] = '';
        $result['TEN_TK_KH'] = mb_strtoupper($this->account_name);
        $result['SO_TK'] = $this->account_number;
        $result['TEN_NH'] = ucfirst(mb_strtolower($this->bank_name));
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;

        $result['TEN_CONG_TY'] = $this->company_name;
        $result['DIA_CHI_CONG_TY'] = $this->company_address;
        $result['MST_CONG_TY'] = $this->company_tax_code;
        $result['NGUOI_LIEN_HE_B'] = $this->employee_create->fullname;
        $result['DIEN_THOAI_LH_B'] = $this->employee_create->info->telephone;
        $result['EMAIL_LH_B'] = $this->employee_create->info->email;
        $result['TEN_TK_B'] = mb_strtoupper($this->company_account_name);
        $result['SO_TK_B'] = $this->company_account_number;
        $result['TEN_NH_B'] = ucfirst(mb_strtolower($this->company_bank_name));

        $result['CHI_TIET_DON_HANG_MAU_1'] = $this->product_table_merchandise_equipment1;
        $result['CHI_TIET_DON_HANG_MAU_2'] = $this->product_table_merchandise_equipment2;
        $result['DIEU_KHOAN_BAO_GIA'] = preg_replace('/<\/?br\s*\/?>/', '<br>', $this->quotations[0]->footer);
        $result['VAT_NOTE'] = formatCurrency($this->vat_percent) ? 'Đã bao gồm thuế VAT' : 'Chưa bao gồm thuế VAT';

        $result['NGUOI_BAO_GIA'] = $this->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_BAO_GIA'] = $this->employee_create->info->telephone;

        $result['GHI_CHU_DS_KHUYEN_MAI'] = $this->promotions()->count() ? 'Danh sách hàng khuyến mãi chi tiết theo phụ lục đính kèm' : '';

        return $result;
    }

    public function getProductTableMerchandiseEquipment1Attribute()
    {
        $extend = app()->request->get('extend');
        $not_show_attribute = app()->request->get('not_show_attribute');
        $data = '<tr>
                <td style="text-align: center"><b>I</b></td>
                <td style="text-align: left" colspan="7"><b>HÀNG HÓA</b></td>
            </tr>';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data .= '<tr>';
            $data .= '<td style="text-align: center">'.($index + 1).'</td>';
            $data .=
                '<td style="word-break: break-word;">
                        <div><b>'.$product->product_name.'</b></div>
                        <span>Model: '.$product->model_name.'</span><br>
                        <span>Thương hiệu: '.$product->brand_name.'</span><br>
                        <span>Xuất xứ: '.$product->origin_name.'</span><br>';
            if (!$not_show_attribute) {
                $data .= ($product->attribute_extra_content ? '<span><b><i>Thông số cơ bản: </i></b><br>'.$product->attribute_extra_content.'</span>' : '');
                if ($extend == 1) {
                    $data .= ($product->extend_attributes ? '<span><b><i>- Đặc điểm:</i></b> <br>'.$product->extend_attributes.'</span>' : '')
                        .($product->standard_accessories ? '<span><b><i>- Phụ kiện tiêu chuẩn:</i></b> <br>'.$product->standard_accessories.'</span>' : '');
                }
            }
            $data .= '</td>';
            $data .= '<td style="vertical-align: center">'.($product->unit_name).'</td>';
            $data .= '<td style="vertical-align: center ; text-align: right">'.formatCurrency($product->quantity).'</td>';
            $data .='<td style="vertical-align:  center; text-align: right">'.formatCurrency($product->price).'</td>';
            $data .=  '<td style="vertical-align: center; text-align: right">'.formatCurrency($product->price * $product->quantity).'</td>';
            $data .=  '<td style="vertical-align: center; text-align: center">';
            $data .= ($product->avatar ? '<div><img width="75" height="75" src="'.$product->avatar.'"></div>' : '');
            if (!$not_show_attribute && $product->product_galleries) {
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
        if(count($costs)) {
            $cost_services = $this->getCostByType('service');
            $cost_other = $this->getCostByType('other');

            if (count($cost_services)) {
                $data .= '<tr>
                <td style="text-align: center"><b>'.$str.'</b></td>
                <td style="text-align: left" colspan="7"><b>DỊCH VỤ ĐI KÈM</b></td>
                </tr>
                 <tr>
                 <td  style="text-align: center; width: 40px"></td>
                 <td  style="text-align: center;font-weight: bold" colspan="4">Tên dịch vụ</td>
                 <td style="text-align: center;font-weight: bold" colspan="">Thành tiền</td>
                 <td style="text-align: center;font-weight: bold" colspan="">Ghi chú</td>
                </tr>
                ';

                foreach ($cost_services as $key => $cost) {
                    $total_value_cost += $cost->total_price;
                    $data .= '<tr>';
                    $data .= '<td style="text-align: center; width: 40px">'.($key + 1).'</td>';
                    $data .= '<td colspan="4">'.($cost->name).'</td>';
                    $data .= '<td style="text-align: right" colspan="">'.formatCurrency($cost->total_price).'</td>';
                    $data .= '<td style="text-align: center" colspan="">'.$cost->note.'</td>';
                    $data .= '</tr>';
                }
                $str = 'III';
            }

            if (count($cost_other)) {
                $data .= '<tr>
                <td style="text-align: center"><b>'.$str.'</b></td>
                <td style="text-align: left" colspan="7"><b>CHI PHÍ KHÁC</b></td>
                </tr>
                <tr>
                 <td  style="text-align: center; width: 40px"></td>
                 <td  style="text-align: center; font-weight: bold" colspan="4">Tên chi phí</td>
                 <td style="text-align: center; font-weight: bold" colspan="">Thành tiền</td>
                 <td style="text-align: center; font-weight: bold" colspan="">Ghi chú</td>
                </tr>
                ';

                foreach ($cost_other as $key => $cost) {
                    $total_value_cost += $cost->total_price;
                    $data .= '<tr>';
                    $data .= '<td style="text-align: center; width: 40px">'.($key + 1).'</td>';
                    $data .= '<td colspan="4">'.($cost->name).'</td>';
                    $data .= '<td style="text-align: right" colspan="">'.formatCurrency($cost->total_price).'</td>';
                    $data .= '<td style="text-align: center" colspan="">'.$cost->note.'</td>';
                    $data .= '</tr>';
                }

                if($str == 'II') {
                    $str = 'III';
                } else {
                    $str = 'IV';
                }
            }

        }

        if (floatval($this->delivery_cost) > 0)
        {
            $data .= '<tr>
                <td style="text-align: center"><b>'.$str.'</b></td>
                <td style="text-align: left" colspan="4"><b>VẬN CHUYỂN</b></td>
                <td style="text-align: right" colspan="2">'.formatCurrency($this->delivery_cost - $this->delivery_cost_discount).'</td>
                </tr>';
            if ($str === 'III') {
                $str = 'IV';
            } else {
                $str = 'V';
            }
        }

        $result['TONG_THANH_TIEN'] = formatCurrency($this->total_cost + ($this->delivery_cost - $this->delivery_cost_discount) + $total_value_cost);
        $result['THANH_TIEN'] = formatCurrency($this->payed_cost);
        $result['VAT'] = formatCurrency($this->vat_percent);
        $result['THUE_VAT'] = formatCurrency($this->vat_cost);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost)) .' đồng';

        $data .= '<tr>
                <td style="text-align: center"><b>'.$str.'</b></td>
                <td style="text-align: left" colspan="7"><b>TỔNG THANH TOÁN</b></td>
                </tr>';

        $data .= '<tr >
                    <td> </td>
                    <td colspan="4 style="text-align:left"><strong style="white-space: nowrap">Tổng thành tiền</strong></td>
                    <td colspan="2" style="text-align:right"><b>'.$result['TONG_THANH_TIEN'].'</b></td>
                </tr>';
        if (floatval($this->sale_invoice) > 0) {
            $data .= '
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Giảm giá</strong></td>
                    <td colspan="2"  style="text-align:right"><b>'.formatCurrency($this->sale_invoice).'</b></td>
                </tr>';
            if (($result['VAT'])) {
                $data .= '
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng tiền sau giảm giá</strong></td>
                    <td colspan="2"  style="text-align:right"><b>'.formatCurrency($this->cost_before_vat).'</b></td>
                </tr>';
            }
        }
        if (($result['VAT'])) {
            $data .= '
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Thuế VAT ('.$result['VAT'].'%)</strong></td>
                    <td colspan="2"  style="text-align:right"><b>'.$result['THUE_VAT'].'</b></td>
                </tr>';
        }

        if ($result['VAT'] || floatval($this->sale_invoice) > 0) {
            $data .= '
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4 style="text-align:left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td colspan="2" style="text-align:right"><b>'.$result['THANH_TIEN'].'</b></td>
                </tr>';
        }
        $data .= '<tr>
                    <td> </td>
                    <td colspan="6" style="text-align:left"><strong>Bằng chữ: '.$result['BANG_CHU'].'</strong></td>
                </tr>';


        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá (VNĐ)</b></td>
                    <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

    public function getProductTableMerchandiseEquipment2Attribute()
    {
        $data = '<b style="margin-bottom: 10px; display: block">I. HÀNG HÓA</b>';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data .= '<tr>';
            $data .= '<td style="text-align: center">'.($index + 1).'</td>';
            $data .=
                '<td style="word-break: break-word;">
                    <div><b>'.$product->product_name.'</b></div>
                    <span>Model: '.$product->model_name.'</span><br>
                    <span>Thương hiệu: '.$product->brand_name.'</span><br>
                    <span>Xuất xứ: '.$product->origin_name.'</span><br>
                </td>';

            $data .= '<td style="vertical-align: center">'.($product->unit_name).'</td>';
            $data .= '<td style="vertical-align: center ; text-align: right">'.formatCurrency($product->quantity).'</td>';
            $data .='<td style="vertical-align: center; text-align: right">'.formatCurrency($product->price).'</td>';
            $data .=  '<td style="vertical-align: center; text-align: right">'.formatCurrency($product->price * $product->quantity).'</td>';
            $data .=  '<td style="vertical-align: center; text-align: center">';
            $data .= ($product->avatar ? '<div><img width="75" height="75" src="'.$product->avatar.'"></div>' : '');
            $data .=  '</td></tr>';
        }
        $data .= '<tr>
            <td></td>
            <td colspan="4" style="text-align: left"><b>Tổng tiền hàng</b></td>
            <td colspan="3" style="text-align: right"><b>'.formatCurrency($this->total_cost).'</b></td>
        </tr>';

        $data = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá (VNĐ)</b></td>
                    <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>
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
        $total_value_cost_service = 0;
        $total_value_cost_other = 0;
        if(count($costs))
        {
            $cost_services = $this->getCostByType('service');
            $cost_other = $this->getCostByType('other');

            if (count($cost_services)) {
                $data_service_cost = '<b style="margin-bottom: 10px; display: block">'.$str.' - DỊCH VỤ ĐI KÈM</b>';
                $data_service_cost .= '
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
                foreach ($cost_services as $key => $cost)
                {
                    $total_value_cost += $cost->total_price;
                    $total_value_cost_service += $cost->total_price;
                    $data_service_cost .= '<tr>';
                    $data_service_cost .= '<td style="text-align: center; width: 40px">'.($key + 1).'</td>';
                    $data_service_cost .= '<td colspan="4" style="vertical-align: top">'.($cost->name).'</td>';

                    $data_service_cost .= '<td style="vertical-align: top; text-align: right">'.formatCurrency($cost->total_price).'</td>';
                    $data_service_cost .= '<td colspan="2" >'.($cost->note).'</td>';
                    $data_service_cost .= '</tr>';
                }

                $data_service_cost .= '<tr>
                    <td></td>
                    <td colspan="4" style="text-align: left"><b>Tổng chi phí dịch vụ</b></td>
                    <td colspan="3" style="text-align: right"><b>'.formatCurrency($total_value_cost_service).'</b></td>
                </tr>';
                $data_service_cost .= '</tbody></table><br/>';
                $data .= $data_service_cost;
                $str = 'III';
            }

            if (count($cost_other)) {
                $data_other_cost = '<b style="margin-bottom: 10px; display: block">'.$str.' - CHI PHÍ KHÁC</b>';
                $data_other_cost .= '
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
                foreach ($cost_other as $key => $cost)
                {
                    $total_value_cost += $cost->total_price;
                    $total_value_cost_other += $cost->total_price;
                    $data_other_cost .= '<tr>';
                    $data_other_cost .= '<td style="text-align: center; width: 40px">'.($key + 1).'</td>';
                    $data_other_cost .= '<td colspan="4" style="vertical-align: top">'.($cost->name).'</td>';

                    $data_other_cost .= '<td style="vertical-align: top; text-align: right">'.formatCurrency($cost->total_price).'</td>';
                    $data_other_cost .= '<td colspan="2" >'.($cost->note).'</td>';
                    $data_other_cost .= '</tr>';
                }

                $data_other_cost .= '<tr>
                    <td></td>
                    <td colspan="4" style="text-align: left"><b>Tổng chi phí dịch vụ</b></td>
                    <td colspan="3" style="text-align: right"><b>'.formatCurrency($total_value_cost_other).'</b></td>
                </tr>';
                $data_other_cost .= '</tbody></table><br/>';
                $data .= $data_other_cost;

                if ($str == 'II') {
                    $str = 'III';
                } else {
                    $str = 'IV';
                }
            }

        }

        if (floatval($this->delivery_cost) > 0) {
            $data .= '
            <b style="margin-bottom: 10px; display: block">'.$str.'. VẬN CHUYỂN</b>
            <table  style="width: 100%; boder-top:none">
                <tr>
                    <td style="text-align: center; width: 40px"></td>
                    <td colspan="4" style="text-align: left"><b>Chi phí vận chuyển</b></td>
                    <td colspan="3" style="vertical-align: top; text-align: right"><b>'.formatCurrency($this->delivery_cost).'</b></td>
                </tr>
            </table><br/>';
            if ($str === 'III') {
                $str = 'IV';
            } else {
                $str = 'V';
            }
        }

        $result['TONG_THANH_TIEN'] = formatCurrency($this->total_cost + $this->delivery_cost + $total_value_cost);
        $result['THANH_TIEN'] = formatCurrency($this->payed_cost);
        $result['VAT'] = formatCurrency($this->vat_percent);
        $result['THUE_VAT'] = formatCurrency($this->vat_cost);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost)) .' đồng';

        $data .= '
            <b style="margin-bottom: 10px; display: block">'.$str.'. TỔNG THANH TOÁN</b>
            <table style="width: 100%">
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td style="text-align:left"><strong style="white-space: nowrap">Tổng thành tiền</strong></td>
                    <td style="text-align:right"><b>'.$result['TONG_THANH_TIEN'].'</b></td>
                </tr>';
        if (floatval($this->sale_invoice) > 0) {
            $data .= '
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td style="text-align:left"><strong style="white-space: nowrap">Giảm giá</strong></td>
                    <td style="text-align:right"><b>'.formatCurrency($this->sale_invoice).'</b></td>
                </tr>';
            if (($result['VAT'])) {
                $data .= '
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td style="text-align:left"><strong style="white-space: nowrap">Tổng tiền sau giảm giá</strong></td>
                    <td style="text-align:right"><b>'.formatCurrency($this->cost_before_vat).'</b></td>
                </tr>';
            }
        }
        if (($result['VAT'])) {
            $data .= '
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td style="text-align:left"><strong style="white-space: nowrap">Thuế VAT ('.$result['VAT'].'%)</strong></td>
                    <td style="text-align:right"><b>'.$result['THUE_VAT'].'</b></td>
                </tr>';
        }

        if ($result['VAT'] || floatval($this->sale_invoice) > 0) {
            $data .= '
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td style="text-align:left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td style="text-align:right"><b>'.$result['THANH_TIEN'].'</b></td>
                </tr>';
        }
        $data .= '
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="2" style="text-align:left"><strong>(Bằng chữ: <b>'.$result['BANG_CHU'].')</b></strong></td>
                </tr>
                </table>';

        return $data;
    }

    public function getPrintSpecifications()
    {
        $result = [];
        $result['HEADER'] = $this->quotations[0]->quotation_header;
        $result['SO_HOP_DONG'] = $this->code;
        $result['CHI_TIET'] =  $this->product_table_for_extra_info;
        $result['NGUOI_BAO_GIA'] = $this->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_BAO_GIA'] = $this->employee_create->info->telephone;
        return $result;
    }

    public function getProductTableForExtraInfoAttribute($value)
    {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.
                '<td style="word-break: break-word;">
                    <div><b>'.$product->product_name.'</b></div>
                    <span>Thương hiệu: '.$product->brand_name.'</span><br>
                    <span>Xuất xứ: '.$product->origin_name.'</span><br>'.
                ($product->attribute_extra_content ? '<span>Thông số kỹ thuật: <br>'.$product->attribute_extra_content.'</span>' : '')
                .($product->extend_attributes ? '<span><b><i>Đặc điểm:</i></b> <br>'.$product->extend_attributes.'</span>' : '')
                .($product->standard_accessories ? '<span><b><i>Phụ kiện tiêu chuẩn:</i></b> <br>'.$product->standard_accessories.'</span>' : '').
                '</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->model_name.'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: center">';
            $data = $data.($product->avatar ? '<div><img width="75" height="75" src="'.$product->avatar.'"></div>' : '');
            if ($product->product_galleries) {
                $galleries = json_decode($product->product_galleries);
                foreach($galleries as $img) {
                    $data = $data.'<div><img width="75" height="75" src="'.$img->url.'"></div>';
                }
            }
            $data = $data.'</td></tr>';
        }
        return '<table style="width: 100%">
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
    }

}
