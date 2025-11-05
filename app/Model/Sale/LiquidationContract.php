<?php

namespace App\Model\Sale;

use App\Contract;

class LiquidationContract extends Contract
{
    protected $table = 'contracts';

    public function newQuery()
    {
        $query = parent::newQuery();
        $query->where('type', '=', self::HOP_DONG_THANH_LY);
        return $query;
    }

//	public function getNetPriceAttribute() {
//        return $this->total_price;
//    }

    public function getExtraContent($index, $price = 0)
    {
        $result = [];
        $result['SO_HOP_DONG'] = $this->code;
        $result['CHI_TIET'] = $this->product_table_merchandise_equipment;
        return $result;
    }

    public function getProductTableMerchandiseEquipmentAttribute()
    {
        $extend = app()->request->get('extend');
        $data = '<b style="margin-bottom: 10px; display: block">I. HÀNG HÓA</b>';
        $products = $this->products;
        $total_cost = 0;
        foreach ($products as $index => $product) {
            $total_cost += ($product->total_amount + $product->extra_cost);
            $data .= '<tr>';
            $data .= '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data .=
                '<td style="word-break: break-word;">
                    <div><b>' . $product->product_name . '</b></div>
                    <span>Model: ' . $product->model_name . '</span><br>
                    <span>Thương hiệu: ' . $product->brand_name . '</span><br>
                    <span>Xuất xứ: ' . $product->origin_name . '</span><br>';
            $data .= ($product->attribute_extra_content ? '<span><b><i>Thông số cơ bản: </i></b><br>' . $product->attribute_extra_content . '</span>' : '');
            if ($extend == 1) {
                $data .= ($product->extend_attributes ? '<span><b><i>Đặc điểm:</i></b> <br>' . $product->extend_attributes . '</span>' : '')
                    . ($product->standard_accessories ? '<span><b><i>Phụ kiện tiêu chuẩn:</i></b> <br>' . $product->standard_accessories . '</span>' : '');
            }
            $data .= '</td>';

            $data .= '<td style="vertical-align: center">' . ($product->unit_name) . '</td>';
            $data .= '<td style="vertical-align: center ; text-align: right">' . formatCurrency($product->quantity) . '</td>';
            $data .= '<td style="vertical-align: center; text-align: right">' . formatCurrency($product->price_before_liquidation + $product->extra_cost) . '</td>';
            $data .= '<td style="vertical-align: center; text-align: right">' . formatCurrency(($product->price_before_liquidation + $product->extra_cost) * $product->quantity) . '</td>';
            $data .= '<td style="vertical-align: center; text-align: right">' . formatCurrency($product->total_liquidation_sale) . '</td>';
            $data .= '<td style="vertical-align: center; text-align: right">' . formatCurrency($product->total_amount + $product->extra_cost) . '</td>';
            $data .= '</tr>';
        }
        $data .= '<tr>
            <td></td>
            <td colspan="3" style="text-align: left"><b>Tổng tiền hàng</b></td>
            <td colspan="4" style="text-align: right"><b>' . formatCurrency($total_cost) . '</b></td>
        </tr>';

        $data = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá<br />(VNĐ)</b></td>
                    <td style="text-align: center"><b>Thành tiền<br />(VNĐ)</b></td>
                    <td style="text-align: center"><b>Giảm giá<br />(VNĐ)</b></td>
                    <td style="text-align: center"><b>Thành tiền<br />sau giảm giá<br />(VNĐ)</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table><br/>';
        $str = 'II';

        $costs = $this->costs;
        $total_value_cost = 0;
        $total_value_cost_service = 0;
        $total_value_cost_other = 0;
        if (count($costs)) {
            $cost_services = $this->getCostByType('service');
            $cost_other = $this->getCostByType('other');

            if (count($cost_services)) {
                $data_service_cost = '<b style="margin-bottom: 10px; display: block">' . $str . ' - DỊCH VỤ ĐI KÈM</b>';
                $data_service_cost .= '
                    <table style="width: 100%">
                    <thead>
                        <tr>
                            <td style="text-align: center"><b></b></td>
                            <td colspan="4" style="text-align: center"><b>Tên dịch vụ</b></td>
                            <td colspan="2" style="text-align: center"><b>Ghi chú</b></td>
                            <td style="text-align: center"><b>Thành tiền</b></td>
                        </tr>
                    </thead>
                    <tbody>';
                foreach ($cost_services as $key => $cost) {
                    $total_value_cost += $cost->total_price;
                    $total_value_cost_service += $cost->total_price;
                    $data_service_cost .= '<tr>';
                    $data_service_cost .= '<td style="text-align: center; width: 40px">' . ($key + 1) . '</td>';
                    $data_service_cost .= '<td colspan="4" style="vertical-align: top">' . ($cost->name) . '</td>';
                    $data_service_cost .= '<td colspan="2" >' . ($cost->note) . '</td>';

                    $data_service_cost .= '<td style="vertical-align: top; text-align: right">' . formatCurrency($cost->total_price) . '</td>';
                    $data_service_cost .= '</tr>';
                }

                $data_service_cost .= '<tr>
                    <td></td>
                    <td colspan="4" style="text-align: left"><b>Tổng chi phí dịch vụ</b></td>
                    <td colspan="3" style="text-align: right"><b>' . formatCurrency($total_value_cost_service) . '</b></td>
                </tr>';
                $data_service_cost .= '</tbody></table><br/>';
                $data .= $data_service_cost;

                $str = 'III';
            }

            if (count($cost_other)) {
                $data_other_cost = '<b style="margin-bottom: 10px; display: block">' . $str . ' - CHI PHÍ KHÁC</b>';
                $data_other_cost .= '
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
                foreach ($cost_other as $key => $cost) {
                    $total_value_cost += $cost->total_price;
                    $total_value_cost_other += $cost->total_price;
                    $data_other_cost .= '<tr>';
                    $data_other_cost .= '<td style="text-align: center; width: 40px">' . ($key + 1) . '</td>';
                    $data_other_cost .= '<td colspan="4" style="vertical-align: top">' . ($cost->name) . '</td>';
                    $data_other_cost .= '<td colspan="2" >' . ($cost->note) . '</td>';

                    $data_other_cost .= '<td style="vertical-align: top; text-align: right">' . formatCurrency($cost->total_price) . '</td>';
                    $data_other_cost .= '</tr>';
                }

                $data_other_cost .= '<tr>
                    <td></td>
                    <td colspan="4" style="text-align: left"><b>Tổng chi phí dịch vụ</b></td>
                    <td colspan="3" style="text-align: right"><b>' . formatCurrency($total_value_cost_other) . '</b></td>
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

        $delivery_cost = $this->delivery_cost_before_discount - $this->delivery_cost_discount + $this->delivery_cost_extra;
        if (floatval($delivery_cost) > 0) {
            $data .= '
            <b style="margin-bottom: 10px; display: block">' . $str . '. VẬN CHUYỂN</b>
            <table  style="width: 100%; boder-top:none">
                <tr>
                    <td style="text-align: center; width: 40px"></td>
                    <td colspan="4" style="text-align: left"><b>Chi phí vận chuyển</b></td>
                    <td colspan="3" style="vertical-align: top; text-align: right"><b>' . formatCurrency($delivery_cost) . '</b></td>
                </tr>
            </table><br/>';
            if ($str === 'II') {
                $str = 'III';
            } else {
                $str = 'IV';
            }
        }

        $result['TONG_THANH_TIEN'] = formatCurrency($total_cost + $delivery_cost + $total_value_cost);
        $result['THANH_TIEN'] = formatCurrency($this->payed_cost);
        $result['VAT'] = formatCurrency($this->vat_percent);
        $result['THUE_VAT'] = formatCurrency($this->vat_cost);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost)) . ' đồng';

        $data .= '
            <b style="margin-bottom: 10px; display: block">' . $str . '. TỔNG THANH TOÁN</b>
            <table style="width: 100%">
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4 style="text-align:left"><strong style="white-space: nowrap">Tổng thành tiền</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . $result['TONG_THANH_TIEN'] . '</b></td>
                </tr>';
        if (floatval($this->sale_invoice) > 0) {
            $data .= '
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Giảm giá</strong></td>
                    <td colspan="3"  style="text-align:right"><b>' . formatCurrency($this->sale_invoice) . '</b></td>
                </tr>';
            if (($result['VAT'])) {
                $data .= '
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng tiền sau giảm giá</strong></td>
                    <td colspan="3"  style="text-align:right"><b>' . formatCurrency($total_cost + $delivery_cost + $total_value_cost - $this->sale_invoice) . '</b></td>
                </tr>';
            }
        }
        if (($result['VAT'])) {
            $data .= '
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Thuế VAT (' . $result['VAT'] . '%)</strong></td>
                    <td colspan="3"  style="text-align:right"><b>' . $result['THUE_VAT'] . '</b></td>
                </tr>';
        }

        if ($result['VAT'] || floatval($this->sale_invoice) > 0) {
            $data .= '
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4 style="text-align:left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . $result['THANH_TIEN'] . '</b></td>
                </tr>';
        }

        $data .= '</table>
                <p style="text-align: center;"><strong>(Bằng chữ: <b>' . $result['BANG_CHU'] . ')</b></strong></p>
                ';

        return $data;
    }
}
