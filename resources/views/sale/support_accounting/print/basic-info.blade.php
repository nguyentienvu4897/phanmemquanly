<tr>
    <td style="text-align:right; width: 60px"><strong>{{convertToRoman($index)}}</strong></td>
    <td style="" colspan="3"><strong>DỰ TOÁN THỰC HIỆN HỢP ĐỒNG</strong></td>
</tr>
<tr class="">
    <td style="text-align:right;;font-weight: bold">1</td>
    <td style=""><strong>Giá công ty công bố</strong></td>
    <td style=""></td>

    <td style="text-align: right"><strong>{{formatCurrency($accounting->price_total)}}</strong></td>
</tr>

@if(!$print_short)
    <tr>
        <td style="text-align:right; ">1.1</td>
        <td style="">Hàng hóa</td>
        <td style=""></td>
        <td style="text-align:right;" >{{formatCurrency($accounting->price_product)}}</td>
    </tr>
    <tr>
        <td style="text-align:right;">1.2</td>
        <td style="">Gói dịch vụ</td>
        <td style="text-align:right;"></td>
        <td style="text-align:right;">{{formatCurrency($accounting->price_service_pack)}}</td>
    </tr>
    <tr>
        <td style="text-align:right;">1.3</td>
        <td style="">Dịch vụ đi kèm</td>
        <td style="text-align:right; "></td>
        <td style="text-align:right;">{{formatCurrency($accounting->price_repair_service)}}</td>
    </tr>
    <tr>
        <td style="text-align:right;">1.4</td>
        <td style="">Chi phí khác</td>
        <td style="text-align:right;"></td>
        <td style="text-align:right;">{{formatCurrency($accounting->price_other_cost)}}</td>
    </tr>
    <tr>
        <td style="text-align:right;">1.5</td>
        <td style="">Vận chuyển</td>
        <td style="text-align:right;"></td>
        <td style="text-align:right;">{{formatCurrency($accounting->price_delivery_cost)}}</td>
    </tr>
@endif


<tr>
    <td style="text-align:right; 34px;font-weight: bold">2</td>
    <td style="423px; font-weight: bold">Doanh số vượt trội</td>
    <td style="text-align:right; 116px;font-weight: bold">{{$accounting->price_total != 0 ? truncate_number($accounting->extra_total/$accounting->price_total * 100, 2) : ''}}%</td>
    <td style="text-align:right; 275px; font-weight: bold">{{formatCurrency($accounting->extra_total)}}</td>
</tr>

@if(!$print_short)
<tr>
    <td style="text-align:right; 34px">2.1</td>
    <td style="423px">Hàng hóa</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->extra_product)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">2.2</td>
    <td style="423px">Gói dịch vụ</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->extra_service_pack)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">2.3</td>
    <td style="423px">Dịch vụ đi kèm</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->extra_repair_service)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">2.4</td>
    <td style="423px">Chi phí khác</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->extra_other_cost)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">2.5</td>
    <td style="423px">Vận chuyển</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->extra_delivery_cost)}}</td>
</tr>
@endif

<tr>
    <td style="text-align:right; 34px; font-weight: bold">3</td>
    <td style="423px; font-weight: bold">Giảm giá</td>
    <td style="text-align:right; 116px; font-weight: bold">{{($accounting->price_total != 0 || $accounting->extra_total != 0) ? truncate_number($accounting->discount_total / ($accounting->price_total + $accounting->extra_total) * 100, 2) : ''}}%</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting->discount_total)}}</td>
</tr>

@if(!$print_short)
<tr>
    <td style="text-align:right; 34px">3.1</td>
    <td style="423px">Hàng hóa</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->discount_product)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">3.2</td>
    <td style="423px">Gói dịch vụ</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->discount_service_pack)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">3.3</td>
    <td style="423px">Dịch vụ đi kèm</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->discount_repair_service)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">3.4</td>
    <td style="423px">Chi phí khác</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->discount_other_cost)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">3.5</td>
    <td style="423px">Vận chuyển</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->discount_delivery_cost)}}</td>
</tr>
@endif

<tr>
    <td style="text-align:right; 34px; font-weight: bold">4</td>
    <td style="423px; font-weight: bold">Giá trị hợp đồng trước thuế</td>
    <td style="text-align:right; 116px; font-weight: bold">{{$accounting->price_total != 0 ? truncate_number($accounting->before_vat_total/$accounting->price_total * 100, 2) : ''}}%</td>
    <td style="text-align:right; 275px; font-weight: bold">{{formatCurrency($accounting->before_vat_total)}}</td>
</tr>

@if(!$print_short)
<tr>
    <td style="text-align:right; 34px">4.1</td>
    <td style="423px">Hàng hóa</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->before_vat_product)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">4.2</td>
    <td style="423px">Gói dịch vụ</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->before_vat_service_pack)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">4.3</td>
    <td style="423px">Dịch vụ đi kèm</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->before_vat_repair_service)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">4.4</td>
    <td style="423px">Chi phí khác</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->before_vat_other_cost)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">4.5</td>
    <td style="423px">Vận chuyển</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->before_vat_delivery_cost)}}</td>
</tr>
@endif

<tr>
    <td style="text-align:right; 34px; font-weight: bold">5</td>
    <td style="423px;font-weight: bold">ĐM đàm phán giá</td>
    <td style="text-align:right; 116px;font-weight: bold">{{$accounting->price_total != 0 ? truncate_number($accounting->discount_rate_total/$accounting->price_total * 100, 2) : ''}}%</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting->discount_rate_total)}}</td>
</tr>

@if(!$print_short)
<tr>
    <td style="text-align:right; 34px">5.1</td>
    <td style="423px">Hàng hóa</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->discount_rate_product)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">5.2</td>
    <td style="423px">Gói dịch vụ</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->discount_rate_service_pack)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">5.3</td>
    <td style="423px">Dịch vụ đi kèm</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->discount_rate_repair_service)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">5.4</td>
    <td style="423px">Chi phí khác</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->discount_rate_other_cost)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">5.5</td>
    <td style="423px">Vận chuyển</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->discount_rate_delivery_cost)}}</td>
</tr>
@endif

<tr>
    <td style="text-align:right; 34px;font-weight: bold">6</td>
    <td style="423px;font-weight: bold">Giá net thu về(=1-5)</td>
    <td style="text-align:right; 116px;font-weight: bold">{{$accounting->price_total != 0 ? truncate_number($accounting->net_price_total/$accounting->price_total * 100, 2) : ''}}%</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting->net_price_total)}}</td>
</tr>

@if(!$print_short)
<tr>
    <td style="text-align:right; 34px;">6.1</td>
    <td style="423px">Hàng hóa</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->net_price_product)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">6.2</td>
    <td style="423px">Gói dịch vụ</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->net_price_service_pack)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">6.3</td>
    <td style="423px">Dịch vụ đi kèm</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->net_price_repair_service)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">6.4</td>
    <td style="423px">Chi phí khác</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->net_price_other_cost)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">6.5</td>
    <td style="423px">Vận chuyển</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->net_price_delivery_cost)}}</td>
</tr>
@endif

<tr>
    <td style="text-align:right; 34px;font-weight: bold">7</td>
    <td style="423px;font-weight: bold">Thưởng NVKD</td>
    <td style="text-align:right; 116px;font-weight: bold">{{truncate_number($accounting->commission_cost_percent, 2)}}%</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting->commission_cost)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px;font-weight: bold">8</td>
    <td style="423px;font-weight: bold">Các khoản phải thu phần Doanh số vượt trội</td>
    <td style="text-align:right; 116px;font-weight: bold"></td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting->take_from_extra)}}</td>
</tr>
@if(!$print_short)
<tr>
    <td style="text-align:right;">8.1</td>
    <td style="">Thuế TNCN tạm tính (=2 x %)</td>
    <td style="text-align:right;">{{truncate_number($accounting->vat_extra_cost_percent, 2)}}%</td>
    <td style="text-align:right;">{{formatCurrency($accounting->vat_extra_cost)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px">8.2</td>
    <td style="423px">Thưởng NVKD khấu trừ Doanh số vượt trội (= 2 x 7)</td>
    <td style="text-align:right; 116px"></td>
    <td style="text-align:right; 275px">{{formatCurrency($accounting->commission_cost_reduce)}}</td>
</tr>
@endif
<tr>
    <td style="text-align:right; 34px;font-weight: bold">9</td>
    <td style="423px;font-weight: bold">Thưởng NVKD do Doanh số vượt trội (=2-8)</td>
    <td style="text-align:right; 116px;font-weight: bold"></td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting->customer_extra_cost)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px;font-weight: bold">10</td>
    <td style="423px;font-weight: bold">Tổng Thưởng NVKD cho kinh doanh (=7+9)</td>
    <td style="text-align:right; 116px;font-weight: bold">{{ $accounting->price_total != 0 ? truncate_number($accounting->customer_cost/$accounting->price_total * 100, 2) : ''}}%</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting->customer_cost)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px;font-weight: bold">11</td>
    <td style="423px;font-weight: bold">Thưởng NVKD phát sinh thêm(*)</td>
    <td style="text-align:right; 116px;font-weight: bold">{{truncate_number($accounting->market_development_percent, 2)}}%</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting->market_development_cost)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px;font-weight: bold">12</td>
    <td style="423px;font-weight: bold">Thuế Thưởng NVKD phát sinh thêm</td>
    <td style="text-align:right; 116px;font-weight: bold">0%</td>
    <td style="text-align:right; 275px;font-weight: bold">0</td>
</tr>
<tr>
    <td style="text-align:right; 34px;font-weight: bold">13</td>
    <td style="423px;font-weight: bold">Chi phí NVKD được hưởng (=4-6-7-2-11+8.2) </td>
    <td style="text-align:right; 116px;font-weight: bold">{{$accounting->net_price_total != 0 ? truncate_number($accounting->employee_get_before_tndn/$accounting->net_price_total * 100, 2) : ''}}%</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting->employee_get_before_tndn)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px;font-weight: bold">14</td>
    <td style="423px;font-weight: bold">Thuế TNCN tạm tính = (4-2-6)x %</td>
    <td style="text-align:right; 116px;font-weight: bold">{{truncate_number($accounting->tndn_tax, 2)}}%</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting->tndn)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px;font-weight: bold">15</td>
    <td style="423px;font-weight: bold">Thưởng định mức (=13-14)</td>
    <td style="text-align:right; 116px;font-weight: bold">{{$accounting->net_price_total != 0 ? truncate_number($accounting->employee_get/$accounting->net_price_total * 100, 2) : ''}}%</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting->employee_get)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px;font-weight: bold">16</td>
    <td style="423px;font-weight: bold">Tổng hợp đồng thu về
        - Nếu 15 < 0: = 4-10-11
            - Nếu 15 >= 0: = 4-10-11-15</td>
    <td style="text-align:right; 116px;font-weight: bold">{{$accounting->price_total != 0 ? truncate_number($accounting->gain_from_contract/$accounting->price_total * 100, 2) : ''}}%</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting->gain_from_contract)}}</td>
</tr>
<tr>
    <td style="text-align:right; 34px;font-weight: bold">17</td>
    <td style="423px;font-weight: bold">Doanh số tính thưởng năng suất</td>
    <td style="text-align:right; 116px;font-weight: bold">100%</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting->sale_commission)}}</td>
</tr>
