<tr>
    <td style="text-align:right; width: 60px"><strong>{{convertToRoman($index)}}</strong></td>
    <td style="" colspan="3"><strong>DỰ TOÁN THỰC HIỆN HỢP ĐỒNG</strong></td>
</tr>
<tr class="">
    <td style="text-align:right;;font-weight: bold">1</td>
    <td style=""><strong>Nguồn vốn</strong></td>
    <td style=""></td>

    <td style="text-align: right"><strong></strong></td>
</tr>

<tr class="">
    <td style="text-align:right;;font-weight: bold">2</td>
    <td style=""><strong>Hiệu quả quy định tối thiểu của HĐ</strong></td>
    <td style=""></td>

    <td style="text-align: right"><strong>{{$accounting['minimum_effective_performance_of_contract']}}%</strong></td>
</tr>

<tr class="">
    <td style="text-align:right;;font-weight: bold">3</td>
    <td style=""><strong>Giá công ty công bố</strong></td>
    <td style=""></td>

    <td style="text-align: right"><strong>{{formatCurrency($accounting['price']['total'])}}</strong></td>
</tr>

@if(!$print_short)
    <tr>
        <td style="text-align:right; ">3.1</td>
        <td style="">Hàng hóa</td>
        <td style=""></td>
        <td style="text-align:right;" >{{formatCurrency($accounting['price']['product'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right;">3.2</td>
        <td style="">Dịch vụ sửa chữa</td>
        <td style="text-align:right;"></td>
        <td style="text-align:right;">{{formatCurrency($accounting['price']['repair_service'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right;">3.3</td>
        <td style="">Chi phí khác</td>
        <td style="text-align:right; "></td>
        <td style="text-align:right;">{{formatCurrency($accounting['price']['other_cost'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right;">3.4</td>
        <td style="">Vận chuyển</td>
        <td style="text-align:right;"></td>
        <td style="text-align:right;">{{formatCurrency($accounting['price']['delivery_cost'])}}</td>
    </tr>
@endif


<tr>
    <td style="text-align:right; 34px;font-weight: bold">4</td>
    <td style="423px; font-weight: bold">Doanh số vượt trội</td>
    <td style="text-align:right; 116px;font-weight: bold">{{number_format($accounting['extra']['percent'])}}%</td>
    <td style="text-align:right; 275px; font-weight: bold">{{formatCurrency($accounting['extra']['total'])}}</td>
</tr>

@if(!$print_short)
<tr>
    <td style="text-align:right; 34px">4.1</td>
    <td style="423px">Hàng hóa</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting['extra']['product'])}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">4.2</td>
    <td style="423px">Dịch vụ sửa chữa</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting['extra']['repair_service'])}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">4.3</td>
    <td style="423px">Chi phí khác</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting['extra']['other_cost'])}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">4.4</td>
    <td style="423px">Vận chuyển</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting['extra']['delivery_cost'])}}</td>
</tr>
@endif

<tr>
    <td style="text-align:right; 34px; font-weight: bold">5</td>
    <td style="423px; font-weight: bold">Giá bán</td>
    <td style="text-align:right; 116px; font-weight: bold">{{number_format($accounting['after_extra']['percent'])}}%</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting['after_extra']['total'])}}</td>
</tr>

@if(!$print_short)
<tr>
    <td style="text-align:right; 34px">5.1</td>
    <td style="423px">Hàng hóa</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting['after_extra']['product'])}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">5.2</td>
    <td style="423px">Dịch vụ sửa chữa</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting['after_extra']['repair_service'])}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">5.3</td>
    <td style="423px">Chi phí khác</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting['after_extra']['other_cost'])}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">5.4</td>
    <td style="423px">Vận chuyển</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting['after_extra']['delivery_cost'])}}</td>
</tr>
@endif

<tr>
    <td style="text-align:right; 34px; font-weight: bold">6</td>
    <td style="423px; font-weight: bold">Giảm giá trên hợp đồng</td>
    <td style="text-align:right; 116px; font-weight: bold">{{number_format($accounting['discount']['percent'])}}%</td>
    <td style="text-align:right; 275px; font-weight: bold">{{formatCurrency($accounting['discount']['total'])}}</td>
</tr>

@if(!$print_short)
<tr>
    <td style="text-align:right; 34px">6.1</td>
    <td style="423px">Hàng hóa</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting['discount']['product'])}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">6.2</td>
    <td style="423px">Dịch vụ sửa chữa</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting['discount']['repair_service'])}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">6.3</td>
    <td style="423px">Chi phí khác</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting['discount']['other_cost'])}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">6.4</td>
    <td style="423px">Vận chuyển</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting['discount']['delivery_cost'])}}</td>
</tr>
@endif

<tr>
    <td style="text-align:right; 34px; font-weight: bold">7</td>
    <td style="423px;font-weight: bold">Giá trị hợp đồng trước thuế</td>
    <td style="text-align:right; 116px;font-weight: bold">{{number_format($accounting['before_vat']['percent'])}}%</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting['before_vat']['total'])}}</td>
</tr>

@if(!$print_short)
<tr>
    <td style="text-align:right; 34px">7.1</td>
    <td style="423px">Hàng hóa</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting['before_vat']['product'])}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">7.2</td>
    <td style="423px">Dịch vụ sửa chữa</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting['before_vat']['repair_service'])}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">7.3</td>
    <td style="423px">Chi phí khác</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting['before_vat']['other_cost'])}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">7.4</td>
    <td style="423px">Vận chuyển</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting['before_vat']['delivery_cost'])}}</td>
</tr>
@endif

<tr>
    <td style="text-align:right; 34px;font-weight: bold">8</td>
    <td style="423px;font-weight: bold">Thuế VAT</td>
    <td style="text-align:right; 116px;font-weight: bold"></td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting['total_vat'])}}</td>
</tr>

<tr>
    <td style="text-align:right; 34px;font-weight: bold">9</td>
    <td style="423px;font-weight: bold">Giá trị hợp đồng sau thuế</td>
    <td style="text-align:right; 116px;font-weight: bold"></td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting['total_after_vat'])}}</td>
</tr>

<tr>
    <td style="text-align:right; 34px;font-weight: bold">10</td>
    <td style="423px;font-weight: bold">Định mức đàm phán giá</td>
    <td style="text-align:right; 116px;font-weight: bold"></td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting['discount_rate']['total'])}}</td>
</tr>

@if(!$print_short)
<tr>
    <td style="text-align:right; 34px;">10.1</td>
    <td style="423px">Hàng hóa</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting['discount_rate']['product'])}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">10.2</td>
    <td style="423px">Dịch vụ sửa chữa</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting['discount_rate']['repair_service'])}}</td>
</tr>

<tr>
    <td style="text-align:right; 34px">10.3</td>
    <td style="423px">Chi phí khác</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting['discount_rate']['other_cost'])}}</td>
</tr>

@endif

<tr>
    <td style="text-align:right; 34px;font-weight: bold">11</td>
    <td style="423px;font-weight: bold">Giá net thu về (=3-10)</td>
    <td style="text-align:right; 116px;font-weight: bold">{{number_format(floatval($accounting['net_price']['percent']))}}%</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting['net_price']['total'])}}</td>
</tr>

@if(!$print_short)
    <tr>
        <td style="text-align:right; 34px;">11.1</td>
        <td style="423px">Hàng hóa</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['net_price']['product'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right; 34px">11.2</td>
        <td style="423px">Dịch vụ sửa chữa</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['net_price']['repair_service'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">11.3</td>
        <td style="423px">Chi phí khác</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['net_price']['other_cost'])}}</td>
    </tr>

@endif

<tr>
    <td style="text-align:right; 34px;font-weight: bold">12</td>
    <td style="423px;font-weight: bold">Thưởng NVKD</td>
    <td style="text-align:right; 116px;font-weight: bold">{{(round($accounting['market_costs_percent'], 2))}}%</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting['total_market_costs'])}}</td>
</tr>

@if(!$print_short)
    @foreach($accounting['market_costs'] as $k => $maket_cost)
       <tr>
            <td style="text-align:right; 34px;font-weight: bold">12.{{$k + 1}}</td>
            <td style="423px;font-weight: bold">Thưởng NVKD {{$k + 1}}</td>
            <td style="text-align: right">{{round( ($maket_cost->amount / $accounting['cost_for_market_cost'] * 100), 2)}}%</td>
            <td style="text-align: right">{{formatCurrency($maket_cost->amount)}}</td>
        </tr>
    @endforeach
@endif


<tr>
    <td style="text-align:right; 34px;font-weight: bold">13</td>
    <td style="423px;font-weight: bold">Còn lại sau đàm phán theo ĐM (=10 - 6 - 12)</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency(($accounting['discount_rate_before_vat_percent']))}}</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency(($accounting['discount_rate_before_vat']))}}</td>
</tr>


@if(!$print_short)
{{--<tr>--}}
{{--    <td style="text-align:right;">13.1</td>--}}
{{--    <td style="">Doanh số vượt trội còn lại trước thuế	</td>--}}
{{--    <td style="text-align:right;"></td>--}}
{{--    <td style="text-align:right;">{{formatCurrency(($accounting['adjust_price']['before_vat']))}}</td>--}}
{{--</tr>--}}
{{--<tr>--}}
{{--    <td style="text-align:right;">13.1.1</td>--}}
{{--    <td style="">Doanh số vượt trội</td>--}}
{{--    <td style="text-align:right;"></td>--}}
{{--    <td style="text-align:right;">{{formatCurrency(($accounting['adjust_price']['extra']))}}</td>--}}
{{--</tr>--}}
{{--<tr>--}}
{{--    <td style="text-align:right;">13.1.2</td>--}}
{{--    <td style="">Giảm giá phần Doanh số vượt trội	</td>--}}
{{--    <td style="text-align:right;"></td>--}}
{{--    <td style="text-align:right;">{{formatCurrency(($accounting['adjust_price']['discount']))}}</td>--}}
{{--</tr>--}}

{{--<tr>--}}
{{--    <td style="text-align:right;">13.2</td>--}}
{{--    <td style="">Thuế TNCN tạm tính</td>--}}
{{--    <td style="text-align:right;">{{number_format(floatval($accounting['adjust_price']['vat_extra_cost_percent']))}}%</td>--}}
{{--    <td style="text-align:right;">{{formatCurrency(($accounting['adjust_price']['vat_extra_cost']))}}</td>--}}
{{--</tr>--}}

{{--<tr>--}}
{{--    <td style="text-align:right;">13.3</td>--}}
{{--    <td style="">Thưởng NVKD phần Doanh số vượt trội</td>--}}
{{--    <td style="text-align:right;"></td>--}}
{{--    <td style="text-align:right;">{{formatCurrency(($accounting['adjust_price']['market_cost']))}}</td>--}}
{{--</tr>--}}

{{--<tr>--}}
{{--    <td style="text-align:right;">13.4</td>--}}
{{--    <td style="">Doanh số vượt trội còn lại sau thuế</td>--}}
{{--    <td style="text-align:right;"></td>--}}
{{--    <td style="text-align:right;">{{formatCurrency(($accounting['adjust_price']['after_vat']))}}</td>--}}
{{--</tr>--}}
@endif

<tr>
    <td style="text-align:right; 34px;font-weight: bold">14</td>
    <td style="423px;font-weight: bold">Thưởng thực hiện hợp đồng</td>
    <td style="text-align:right; 116px;font-weight: bold"></td>
    <td style="text-align:right; 275px;font-weight: bold">{{$accounting['bonus_contract_before_vat'] > 0 ? formatCurrency($accounting['bonus_contract_before_vat']) : 0}}</td>
</tr>

@if(!$print_short)
    <tr>
        <td style="text-align:right;">14.1</td>
        <td style="">Thưởng thực hiện hợp đồng trước thuế	</td>
        <td style="text-align:right;"></td>
        <td style="text-align:right;">{{$accounting['bonus_contract_before_vat'] > 0 ? formatCurrency(($accounting['bonus_contract_before_vat'])) : 0  }}</td>
    </tr>

    <tr>
        <td style="text-align:right;">14.2</td>
        <td style="">Thuế TNCN tạm tính	</td>
        <td style="text-align:right;">{{ $accounting['discount_tndn_percent'] > 0 ? formatCurrency(($accounting['discount_tndn_percent'])) : 0 }}%</td>
        <td style="text-align:right;">{{$accounting['tndn_vat'] > 0 ? formatCurrency(($accounting['tndn_vat'])) : 0}}</td>
    </tr>

    <tr>
        <td style="text-align:right;">14.3</td>
        <td style="">Thưởng thưc hiện hợp đồng sau thuế	</td>
        <td style="text-align:right;"></td>
        <td style="text-align:right;">{{$accounting['bonus_contract'] > 0 ? formatCurrency(($accounting['bonus_contract'])) : 0}}</td>
    </tr>

@endif
<tr>
    <td style="text-align:right; 34px;font-weight: bold">15</td>
    <td style="423px;font-weight: bold">Chi phí phát sinh thực hiện hợp đồng (Ngoài định mức) (= 4 - 4.4 + 12 + 13 - 14.1)</td>
    <td style="text-align:right; 116px;font-weight: bold"></td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting['additional_cost_contract'])}}</td>
</tr>

<tr>
    <td style="text-align:right; 34px;font-weight: bold">16</td>
    <td style="423px;font-weight: bold">Chi phí dự phòng </td>
    <td style="text-align:right; 116px;font-weight: bold">{{formatCurrency($accounting['redundancy_cost_percent'])}}</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting['redundancy_cost'])}}</td>
</tr>

@if(!$print_short)
{{--    <tr>--}}
{{--        <td style="text-align:right; 34px;">16.1</td>--}}
{{--        <td style="423px">Còn lại sau đàm phán trước thuế (= 10 - 6 - 12 + 13.1.2 + 13.3)</td>--}}
{{--        <td style="text-align:right; 116px">{{number_format(floatval($accounting['discount_rate_before_vat_percent']))}}%</td>--}}
{{--        <td style="text-align:right; 275px">{{formatCurrency($accounting['discount_rate_before_vat'])}}</td>--}}
{{--    </tr>--}}
{{--    <tr>--}}
{{--        <td style="text-align:right; 34px;">16.2</td>--}}
{{--        <td style="423px">Thuế TNCN tạm tính</td>--}}
{{--        <td style="text-align:right; 116px">{{number_format(floatval($accounting['discount_tndn_percent']))}}%</td>--}}
{{--        <td style="text-align:right; 275px">{{formatCurrency($tndn_vat)}}</td>--}}
{{--    </tr>--}}

{{--    <tr>--}}
{{--        <td style="text-align:right; 34px">16.3</td>--}}
{{--        <td style="423px">Còn lại sau đàm phán sau thuế</td>--}}
{{--        <td style="text-align:right; 116px"></td>--}}
{{--        <td style="text-align:right; 275px">{{formatCurrency($accounting['discount_rate_before_vat'] - $tndn_vat)}}</td>--}}
{{--    </tr>--}}

@endif

{{--<tr>--}}
{{--    <td style="text-align:right; 34px;font-weight: bold">17</td>--}}
{{--    <td style="423px;font-weight: bold">Tiền vận chuyển còn lại của hợp đồng </td>--}}
{{--    <?php--}}
{{--    $tndn_vat = $accounting['discount_rate_before_vat'] > 0 ? ($accounting['discount_tndn_percent'] * $accounting['discount_rate_before_vat'] / 100) : 0;--}}
{{--    ?>--}}
{{--    <td style="text-align:right; 116px;font-weight: bold"></td>--}}
{{--    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting['delivery_after_vat'])}}</td>--}}
{{--</tr>--}}


@if(!$print_short)
{{--    <tr>--}}
{{--        <td style="text-align:right; 34px;">17.1</td>--}}
{{--        <td style="423px">Tiền vận chuyển còn lại trước thuế</td>--}}
{{--        <td style="text-align:right; 116px"></td>--}}
{{--        <td style="text-align:right; 275px">{{formatCurrency($accounting['before_vat']['delivery_cost'])}}</td>--}}
{{--    </tr>--}}
{{--    <tr>--}}
{{--        <td style="text-align:right; 34px;">17.2</td>--}}
{{--        <td style="423px">Thuế TNCN tạm tính</td>--}}
{{--        <td style="text-align:right; 116px">{{number_format(floatval($accounting['tndn_percent']))}}%</td>--}}
{{--        <td style="text-align:right; 275px">{{formatCurrency($accounting['delivery_tndn'])}}</td>--}}
{{--    </tr>--}}

{{--    <tr>--}}
{{--        <td style="text-align:right; 34px">17.3</td>--}}
{{--        <td style="423px">Tiền vận chuyển còn lại sau thuế</td>--}}
{{--        <td style="text-align:right; 116px"></td>--}}
{{--        <td style="text-align:right; 275px">{{formatCurrency($accounting['delivery_after_vat'])}}</td>--}}
{{--    </tr>--}}

@endif
<tr>
    <td style="text-align:right; 34px;font-weight: bold">17</td>
    <td style="423px;font-weight: bold">Tổng hợp đồng thu về </td>
    <td style="text-align:right; 275px;font-weight: bold">{{(formatCurrency($accounting['total_contract_received'] / $accounting['price']['total']))}}</td>
    <td style="text-align:right; 275px;font-weight: bold">{{(formatCurrency($accounting['total_contract_received']))}}</td>
</tr>

<tr>
    <td style="text-align:right; 34px;font-weight: bold">18</td>
    <td style="423px;font-weight: bold">Doanh số tiêu chuẩn</td>
    <td style="text-align:right; 116px;font-weight: bold"></td>
    <td style="text-align:right; 275px;font-weight: bold">{{(formatCurrency($accounting['commission_sale']))}}</td>
</tr>
