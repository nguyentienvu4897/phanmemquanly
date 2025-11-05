<?php

namespace App\Services\Sale;

use App\Employee;
use App\Model\Accounting\Cost;
use Carbon\Carbon;

class PrintPurchaseInvoiceDetailService
{
    protected $object;

    public function __construct($object)
    {
        $this->object = $object;
    }

    public function geTableData($object)
    {
        $result = '';
        $total_amount_product = 0;
        $total_cost = $object->costs->sum('value');
        $total_vat_cost = 0;


        foreach ($object->products as $product) {
            $total_amount_product += $product->deliveries->sum('amount_after_discount');
        }

        $total_amount_product += $object->promotions->sum('amount_after_discount');

        foreach ($object->products as $product) {
            $total_vat_cost += $product->deliveries->sum('vat_cost');
        }

        $total_vat_cost += $object->promotions->sum('vat_cost');
        $total_vat_cost += $object->costs->sum('vat_cost');

        $total_pay = $total_amount_product + $total_cost + $total_vat_cost;


        $title1 = '<b style="margin-bottom: 10px; margin-top:10px; display: block">I. HÀNG HÓA - CHI PHÍ</b>';
        $title2 = '<b style="margin-bottom: 10px; margin-top:10px; display: block">II. GIAO HÀNG - THANH TOÁN</b>';


        $rows1 = '';
        $rows2 = '';
        $rows3 = '';
        $rows4 = '';

        $_stt1 = 1;
        $_stt2 = 1;

        if (count($object->products) > 0) {
            foreach ($object->products as $index1 => $product) {
                $rowspanProduct = $product->deliveries->sum(function ($d) {
                    return $d->customers()->count();
                });

                $deliveries = $product->deliveries;
                $deliveryShift = $deliveries->shift();

                $rows1 .= '<tr>';
                $rows1 .= '<td style="border: 1px solid black" rowspan="'.$rowspanProduct.'">'.($index1 + 1).'</td>';
                $rows1 .= '<td style="border: 1px solid black" rowspan="'.$rowspanProduct.'">'.($product->product_name).'</td>';
                $rows1 .= '<td style="border: 1px solid black" rowspan="'.$rowspanProduct.'">'.($product->unit_name).'</td>';

                $rowDelivery = $deliveryShift->customers()->count();

                $customers = $deliveryShift->customers;
                $customerShift = $customers->shift();


                $customerName = $customerShift->customer_code;
                $date_needed = Carbon::parse($customerShift->date_needed)->format('d/m/Y');
                $customerName .= "<br> Tên khách: $customerShift->customer_name ";
                $customerName .= "<br> Ngày cần: $date_needed ";
                $rows1 .= '<td style="border: 1px solid black">'.($customerName).'</td>';
                $rows1 .= '<td style="border: 1px solid black" >'.(Carbon::parse($customerShift->delivery_expected_time)->format('d/m/Y')).'</td>';
                $rows1 .= '<td style="border: 1px solid black" >'.number_format($customerShift->order_qty).'</td>';
                $rows1 .= '<td style="border: 1px solid black" >'.number_format($customerShift->qty).'</td>';
                $rows1 .= '<td style="border: 1px solid black" rowspan="'.$rowspanProduct.'">'.number_format($product->list_price).'</td>';
                $rows1 .= '<td style="border: 1px solid black" rowspan="'.$rowspanProduct.'">'.number_format($deliveryShift->price).'</td>';
                $rows1 .= '<td style="border: 1px solid black" rowspan="'.$rowspanProduct.'">'.number_format($deliveryShift->amount).'</td>';
                $rows1 .= '<td style="border: 1px solid black" rowspan="'.$rowspanProduct.'">'.number_format($deliveryShift->price_after_discount).'</td>';
                $rows1 .= '<td style="border: 1px solid black" rowspan="'.$rowspanProduct.'">'.number_format($deliveryShift->amount_after_discount).'</td>';
                $rows1 .= '<td style="border: 1px solid black" rowspan="'.$rowspanProduct.'">'.number_format($deliveryShift->vat_percent).'</td>';
                $rows1 .= '<td style="border: 1px solid black" rowspan="'.$rowspanProduct.'">'.number_format($deliveryShift->vat_cost).'</td>';
                $rows1 .= '<td style="border: 1px solid black" rowspan="'.$rowspanProduct.'">'.(number_format($product->guarantee)).'</td>';
                $rows1 .= '<td style="border: 1px solid black" rowspan="'.$rowspanProduct.'">'.(Carbon::parse($customerShift->expected_time)->format('d/m/Y')).'</td>';

                $rows1 .= '</tr>';

                foreach ($customers as $indexCustomer => $customer) {
                    $customerName = $customer->customer_code;
                    $date_needed = Carbon::parse($customer->date_needed)->format('d/m/Y');
                    $customerName .= "<br> Tên khách: $customer->customer_name ";
                    $customerName .= "<br> Ngày cần: $date_needed ";

                    $rows1 .= '<tr>';
                    $rows1 .= '<td style="border: 1px solid black">'.($customerName).'</td>';
                    $rows1 .= '<td style="border: 1px solid black" >'.(Carbon::parse($customer->delivery_expected_time)->format('d/m/Y')).'</td>';
                    $rows1 .= '<td style="border: 1px solid black">'.number_format($customer->order_qty).'</td>';
                    $rows1 .= '<td style="border: 1px solid black">'.number_format($customer->qty).'</td>';
                    $rows1 .= '</tr>';
                }
            }

            $table1 = '<b style="margin-bottom: 10px; margin-top:10px; display: block">'.$_stt1.'. HÀNG HÓA</b>';

            $table1 .= '<table style="width: 100%">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 90px;" rowspan="2" ><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px" rowspan="2"><b>Hàng hóa</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px" rowspan="2"><b>ĐVT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px" rowspan="2"><b>Khách hàng</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px" rowspan="2"><b>Ngày DK giao hàng</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>SL đặt</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>SL về</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Đơn giá bán</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Đơn giá mua</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Thành tiền</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Đơn giá sau giảm</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Thành tiền sau giảm giá</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" colspan="2"><b>VAT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Bảo hành</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Ngày DK về kho</b></td>
                    </tr>

                     <tr>
                         <td style="text-align: center; border: 1px solid black; width: 100px"><b>%</b></td>
                         <td style="text-align: center; border: 1px solid black; width: 100px"><b>Số tiền</b></td>
                     </tr>
                </thead>
                <tbody>'
                . $rows1 .
                '</tbody>
            </table>';

            $_stt1 += 1;
        }

        if (count($object->promotions) > 0) {
            $table2 = '<b style="margin-bottom: 10px; margin-top:10px; display: block">'.$_stt1.'. KHUYẾN MẠI</b>';

            foreach ($object->promotions as $index2 => $promotion) {
                $rows2 .= '<tr>';
                $rows2 .= '<td style="border: 1px solid black" >'.($index2 + 1).'</td>';
                $rows2 .= '<td style="border: 1px solid black" >'.($promotion->product->name ?? $promotion->name).'</td>';
                $rows2 .= '<td style="border: 1px solid black" ></td>';
                $rows2 .= '<td style="border: 1px solid black" >'.number_format($promotion->qty).'</td>';
                $rows2 .= '<td style="border: 1px solid black" >'.formatCurrency($promotion->price).'</td>';
                $rows2 .= '<td style="border: 1px solid black" >'.formatCurrency($promotion->amount).'</td>';
                $rows2 .= '<td style="border: 1px solid black" >'.formatCurrency($promotion->price_after_discount).'</td>';
                $rows2 .= '<td style="border: 1px solid black" >'.formatCurrency($promotion->amount_after_discount).'</td>';
                $rows2 .= '<td style="border: 1px solid black" >'.number_format($promotion->vat_percent).'</td>';
                $rows2 .= '<td style="border: 1px solid black" >'.formatCurrency($promotion->vat_cost).'</td>';
                $rows2 .= '</tr>';

            }

            $table2 .= '<table style="width: 100%">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 90px;" rowspan="2" ><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px" rowspan="2"><b>Hàng hóa</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px" rowspan="2"><b>ĐVT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px" rowspan="2"><b>Số lượng</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px" rowspan="2"><b>Đơn giá</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Thành tiền</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Đơn giá sau giảm</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Thành tiền sau giảm</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Đơn giá mua</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Thành tiền</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Đơn giá sau giảm</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Thành tiền sau giảm giá</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" colspan="2"><b>VAT</b></td>
                    </tr>

                     <tr>
                         <td style="text-align: center; border: 1px solid black; width: 100px"><b>%</b></td>
                         <td style="text-align: center; border: 1px solid black; width: 100px"><b>Số tiền</b></td>
                     </tr>
                </thead>
                <tbody>'
                . $rows2 .
                '</tbody>
            </table>';

            $_stt1 += 1;
        }

        if (count($object->costs) > 0) {
            $table3 = '<b style="margin-bottom: 10px; margin-top:10px; display: block">'.$_stt1.'. CHI PHÍ</b>';

            foreach ($object->costs as $index3 => $cost) {
                $costName = Cost::query()->find($cost->cost_id);

                $rows3 .= '<tr>';
                $rows3 .= '<td style="border: 1px solid black" >'.($index3 + 1).'</td>';
                $rows3 .= '<td style="border: 1px solid black" >'.($costName->name).'</td>';
                $rows3 .= '<td style="border: 1px solid black" ></td>';
                $rows3 .= '<td style="border: 1px solid black" >'.formatCurrency($cost->root_value).'</td>';
                $rows3 .= '<td style="border: 1px solid black" >'.formatCurrency($cost->discount_value).'</td>';
                $rows3 .= '<td style="border: 1px solid black" >'.formatCurrency($cost->value).'</td>';
                $rows3 .= '<td style="border: 1px solid black" >'.number_format($cost->vat_percent).'</td>';
                $rows3 .= '<td style="border: 1px solid black" >'.formatCurrency($cost->vat_cost).'</td>';
                $rows3 .= '<td style="border: 1px solid black" >'.formatCurrency($cost->value_after_vat).'</td>';
                $rows3 .= '</tr>';

            }

            $table3 .= '<table style="width: 100%">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 90px;" rowspan="2" ><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px" rowspan="2"><b>Chi phí</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px" rowspan="2"><b>Giá trị</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px" rowspan="2"><b>Giảm giá</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px" rowspan="2"><b>Giá trị sau giảm</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" colspan="2"><b>VAT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Giá trị sau VAT</b></td>

                    </tr>

                     <tr>
                         <td style="text-align: center; border: 1px solid black; width: 100px"><b>%</b></td>
                         <td style="text-align: center; border: 1px solid black; width: 100px"><b>Số tiền</b></td>
                     </tr>
                </thead>
                <tbody>'
                . $rows3 .
                '</tbody>
            </table>';

            $_stt1 += 1;
        }

        $table4 = '<b style="margin-bottom: 10px; margin-top:10px; display: block">'.$_stt1.'. THÔNG TIN THANH TOÁN</b>';
        $table4 .= '<table style="width: 100%">

            <tbody>
                <tr>
                    <td style="text-align: left; border: 1px solid black; width: 90px; font-weight: bold" ><b>Tổng tiền hàng</b></td>
                    <td style="text-align: right; border: 1px solid black; width: 90px; font-weight: bold" ><b>'.formatCurrency($total_amount_product).'</b></td>
                </tr>
                <tr>
                    <td style="text-align: left; border: 1px solid black; width: 90px; font-weight: bold" ><b>Tổng chi phí</b></td>
                    <td style="text-align: right; border: 1px solid black; width: 90px; font-weight: bold" ><b>'.formatCurrency($total_vat_cost).'</b></td>
                </tr>

                <tr>
                    <td style="text-align: left; border: 1px solid black; width: 90px; font-weight: bold" ><b>Tổng tiền thuế</b></td>
                    <td style="text-align: right; border: 1px solid black; width: 90px; font-weight: bold" ><b>'.formatCurrency($total_pay).'</b></td>
                </tr>
            </tbody>
        </table>';




        if (count($object->deliveries) > 0) {
            foreach ($object->deliveries as $index5 => $delivery) {

                $productsString = '';
                foreach ($delivery->products as $product) {
                    $productsString .= '- '.$product['product_name'].'<br>';
                }

                $rows4 .= '<tr>';
                $rows4 .= '<td style="border: 1px solid black" >'.($index5 + 1).'</td>';
                $rows4 .= '<td style="border: 1px solid black" >'.(Carbon::parse($delivery->time)->format('d/m/Y')).'</td>';
                $rows4 .= '<td style="border: 1px solid black" >'.$delivery->address.'</td>';
                $rows4 .= '<td style="border: 1px solid black" >'.$productsString.'</td>';
                $rows4 .= '</tr>';

            }
            $table5 = '<b style="margin-bottom: 10px; margin-top:10px; display: block">'.$_stt2.'. GIAO HÀNG</b>';

            $table5 .= '<table style="width: 100%">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 90px;"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 90px;"><b>Thời gian giao</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 90px;"><b>Địa chỉ giao hàng</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 90px;"><b>List hàng</b></td>

                    </tr>


                </thead>
                <tbody>'
                . $rows4 .
                '</tbody>
            </table>';

            $_stt2 += 1;
        }

        if (count($object->payments) > 0) {
            $rows6 = '';
            foreach ($object->payments as $index6 => $payment) {
                $rows6 .= '<tr>';
                $rows6 .= '<td style="border: 1px solid black" >'.($index6 + 1).'</td>';
                $rows6 .= '<td style="border: 1px solid black" >'.number_format($payment->percent).'</td>';
                $rows6 .= '<td style="border: 1px solid black" >'.formatCurrency($payment->amount).'</td>';
                $rows6 .= '<td style="border: 1px solid black" >'.($payment->payment_method).'</td>';
                $rows6 .= '<td style="border: 1px solid black" >'.($payment->payment_time).'</td>';
                $rows6 .= '<td style="border: 1px solid black" >'.$payment->note.'</td>';
                $rows6 .= '</tr>';

            }
            $table6 = '<b style="margin-bottom: 10px; margin-top:10px; display: block">'.$_stt2.'. Thanh toán</b>';

            $table6 .= '<table style="width: 100%">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 90px;"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 90px;"><b>% Thanh toán</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 90px;"><b>Số tiền thanh toán</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 90px;"><b>Hình thức thanh toán</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 90px;"><b>Thời điểm thanh toán</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 90px;"><b>Ghi chú</b></td>

                    </tr>


                </thead>
                <tbody>'
                . $rows6 .
                '</tbody>
            </table>';
        }

        return $title1. (isset($table1) ? $table1 . '<br>' : '') . (isset($table2) ? $table2 . '<br>' : '') . (isset($table3) ? $table3 . '<br>' : '') .$table4 . '<br>' . $title2 . (isset($table5) ? $table5 . '<br>' : '') . (isset($table6) ? $table6 : '');
    }
}
