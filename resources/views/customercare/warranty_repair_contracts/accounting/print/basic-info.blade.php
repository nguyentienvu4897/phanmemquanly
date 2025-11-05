<tr>
    <td style="text-align:right; width: 60px"><strong>{{convertToRoman($index)}}</strong></td>
    <td style="" colspan="3"><strong>DỰ TOÁN THỰC HIỆN HỢP ĐỒNG</strong></td>
</tr>
<tr class="">
    <td style="text-align:right;;font-weight: bold">1</td>
    <td style=""><strong> Giá công bố</strong></td>
    <td style=""></td>

    <td style="text-align: right"><strong>{{formatCurrency($accounting['price']['total'])}}</strong></td>
</tr>

@if(! $print_short)
    <tr>
        <td style="text-align:right; ">1.1</td>
        <td style="">Sửa chữa - bảo dưỡng</td>
        <td style=""></td>
        <td style="text-align:right;" >{{formatCurrency($accounting['price']['repair']['total'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; ">1.1.1</td>
        <td style="">Công</td>
        <td style=""></td>
        <td style="text-align:right;" >{{formatCurrency($accounting['price']['repair']['work'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; ">1.1.2</td>
        <td style="">Dịch vụ thuê ngoài</td>
        <td style=""></td>
        <td style="text-align:right;" >{{formatCurrency($accounting['price']['repair']['service'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; ">1.1.3</td>
        <td style="">Vật tư</td>
        <td style=""></td>
        <td style="text-align:right;" >{{formatCurrency($accounting['price']['repair']['product'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; ">1.3</td>
        <td style="">Hàng hóa</td>
        <td style=""></td>
        <td style="text-align:right;" >{{formatCurrency($accounting['price']['product'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; ">1.4</td>
        <td style="">Chi phí khác</td>
        <td style=""></td>
        <td style="text-align:right;" >{{formatCurrency($accounting['price']['other_cost'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; ">1.5</td>
        <td style="">Vận chuyển</td>
        <td style=""></td>
        <td style="text-align:right;" >{{formatCurrency($accounting['price']['delivery_cost'])}}</td>
    </tr>
@endif


<tr>
    <td style="text-align:right; 34px;font-weight: bold">2</td>
    <td style="423px; font-weight: bold">Doanh số vượt trội</td>
    <td style="text-align:right; 116px;font-weight: bold"></td>
    <td style="text-align:right; 275px; font-weight: bold">{{formatCurrency($accounting['extra']['total'])}}</td>
</tr>

@if(!$print_short)
    <tr>
        <td style="text-align:right; 34px">2.1</td>
        <td style="423px">Sửa chữa - bảo dưỡng</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['extra']['repair']['total'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">2.1.1</td>
        <td style="423px">Công</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['extra']['repair']['work'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">2.1.2</td>
        <td style="423px">Dịch vụ thuê ngoài</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['extra']['repair']['service'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">2.1.3</td>
        <td style="423px">Vật tư</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['extra']['repair']['product'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">2.2</td>
        <td style="423px">Hàng hóa</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['extra']['product'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">2.3</td>
        <td style="423px">Chi phí khác</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['extra']['other_cost'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">2.4</td>
        <td style="423px">Vận chuyển</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['extra']['delivery_cost'])}}</td>
    </tr>
@endif

<tr>
    <td style="text-align:right; 34px; font-weight: bold">3</td>
    <td style="423px; font-weight: bold">Giá bán (=1+2)</td>
    <td style="text-align:right; 116px; font-weight: bold">{{number_format($accounting['after_extra']['percent'])}}%</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting['after_extra']['total'])}}</td>
</tr>

@if(!$print_short)
    <tr>
        <td style="text-align:right; 34px">3.1</td>
        <td style="423px">Sửa chữa - bảo dưỡng</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_extra']['repair']['total'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right; 34px">3.1.1</td>
        <td style="423px">Công</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_extra']['repair']['work'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right; 34px">3.1.2</td>
        <td style="423px">Dịch vụ thuê ngoài</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_extra']['repair']['service'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right; 34px">3.1.3</td>
        <td style="423px">Vật tư</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_extra']['repair']['product'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right; 34px">3.2</td>
        <td style="423px">Hàng hóa</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_extra']['product'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right; 34px">3.3</td>
        <td style="423px">Chi phí khác</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_extra']['other_cost'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right; 34px">3.3</td>
        <td style="423px">Vận chuyển</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_extra']['delivery_cost'])}}</td>
    </tr>
@endif

<tr>
    <td style="text-align:right; 34px; font-weight: bold">4</td>
    <td style="423px; font-weight: bold">Chiết khấu hàng TP sau doanh số vượt trội</td>
    <td style="text-align:right; 116px; font-weight: bold">{{number_format($accounting['discount']['percent'])}}%</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting['discount']['total'])}}</td>
</tr>


@if(!$print_short)
    <tr>
        <td style="text-align:right; 34px">4.1</td>
        <td style="423px">Sửa chữa - bảo dưỡng</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['discount']['repair']['total'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right; 34px">4.1.1</td>
        <td style="423px">Công</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['discount']['repair']['work'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right; 34px">4.1.2</td>
        <td style="423px">Dịch vụ thuê ngoài</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['discount']['repair']['service'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right; 34px">4.1.3</td>
        <td style="423px">Vật tư</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['discount']['repair']['product'])}}</td>
    </tr>
@endif

<tr>
    <td style="text-align:right; 34px; font-weight: bold">5</td>
    <td style="423px;font-weight: bold">Giá bán sau chiết khấu hàng TP</td>
    <td style="text-align:right; 116px;font-weight: bold">{{number_format($accounting['after_discount']['percent'])}}%</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting['after_discount']['total'])}}</td>
</tr>

@if(!$print_short)
    <tr>
        <td style="text-align:right; 34px">5.1</td>
        <td style="423px">Sửa chữa - bảo dưỡng</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_discount']['repair']['total'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right; 34px">5.1.1</td>
        <td style="423px">Công</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_discount']['repair']['work'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right; 34px">5.1.2</td>
        <td style="423px">Dịch vụ thuê ngoài</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_discount']['repair']['service'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right; 34px">5.1.3</td>
        <td style="423px">Vật tư</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_discount']['repair']['product'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">5.2</td>
        <td style="423px">Hàng hóa</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_discount']['product'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">5.3</td>
        <td style="423px">Chi phí khác</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_discount']['other_cost'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">5.4</td>
        <td style="423px">Vận chuyển</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_discount']['delivery_cost'])}}</td>
    </tr>
@endif

<tr>
    <td style="text-align:right; 34px; font-weight: bold">6</td>
    <td style="423px;font-weight: bold">Giảm giá trên hợp đồng</td>
    <td style="text-align:right; 116px;font-weight: bold"></td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting['discount_on_contract']['total'])}}</td>
</tr>

@if(!$print_short)
    <tr>
        <td style="text-align:right; 34px">6.1</td>
        <td style="423px">Sửa chữa - bảo dưỡng</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['discount_on_contract']['repair'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right; 34px">6.2</td>
        <td style="423px">Hàng hóa</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['discount_on_contract']['product'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">6.3</td>
        <td style="423px">Chi phí khác</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['discount_on_contract']['other_cost'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">6.4</td>
        <td style="423px">Vận chuyển</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['discount_on_contract']['delivery_cost'])}}</td>
    </tr>
@endif

<tr>
    <td style="text-align:right; 34px;font-weight: bold">7</td>
    <td style="423px;font-weight: bold">Giá trị hợp đồng trước thuế (=5 - 6)</td>
    <td style="text-align:right; 275px;font-weight: bold">{{number_format($accounting['before_vat']['percent'])}}</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting['before_vat']['total'])}}</td>
</tr>

@if(!$print_short)
    <tr>
        <td style="text-align:right; 34px">7.1</td>
        <td style="423px">Sửa chữa - bảo dưỡng</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['before_vat']['repair'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right; 34px">7.2</td>
        <td style="423px">Hàng hóa</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['before_vat']['product'])}}</td>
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
    <td style="423px;font-weight: bold">Giá trị hợp đồng sau thuế (=7 + 8)</td>
    <td style="text-align:right; 116px;font-weight: bold"></td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting['total_after_vat'])}}</td>
</tr>

<tr>
    <td style="text-align:right; 34px;font-weight: bold">10</td>
    <td style="423px;font-weight: bold">Định mức đàm phán giá của hợp đồng</td>
    <td style="text-align:right; 116px;font-weight: bold"></td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting['quota_discount']['total'])}}</td>
</tr>

@if(!$print_short)
    <tr>
        <td style="text-align:right; 34px">10.1</td>
        <td style="423px">Chiết khấu hàng TP theo giá công bố</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['discount_by_price']['total'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">10.1.1</td>
        <td style="423px">Sửa chữa - bảo dưỡng</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['discount_by_price']['repair']['total'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">10.1.1.1</td>
        <td style="423px">Công</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['discount_by_price']['repair']['work'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right; 34px">10.1.1.2</td>
        <td style="423px">Dịch vụ thuê ngoài</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['discount_by_price']['repair']['service'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right; 34px">10.1.1.3</td>
        <td style="423px">Vật tư</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['discount_by_price']['repair']['product'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">10.2</td>
        <td style="423px">Giá công bố sau chiết khấu hàng TP (=1-10.1)</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_discount_price']['total'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">10.2.1</td>
        <td style="423px">Sửa chữa - bảo dưỡng</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_discount_price']['repair']['total'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">10.2.1.1</td>
        <td style="423px">Công</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_discount_price']['repair']['work'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">10.2.1.2</td>
        <td style="423px">Dịch vụ thuê ngoài</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_discount_price']['repair']['service'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">10.2.1.3</td>
        <td style="423px">Vật tư</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_discount_price']['repair']['product'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">10.2.2</td>
        <td style="423px">Hàng hóa</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_discount_price']['product'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">10.2.3</td>
        <td style="423px">Chi phí khác</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_discount_price']['other_cost'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">10.2.4</td>
        <td style="423px">Vận chuyển</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['after_discount_price']['delivery_cost'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">10.3</td>
        <td style="423px">Định mức đàm phán giá sau chiết khấu hàng TP</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['quota_discount']['total'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">10.3.1</td>
        <td style="423px">Sửa chữa - bảo dưỡng</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['quota_discount']['repair']['total'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">10.3.1.1</td>
        <td style="423px">Công</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['quota_discount']['repair']['work'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">10.3.1.2</td>
        <td style="423px">Dịch vụ thuê ngoài</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['quota_discount']['repair']['service'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">10.3.1.3</td>
        <td style="423px">Vật tư</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['quota_discount']['repair']['product'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">10.3.2</td>
        <td style="423px">Hàng hóa</td>
        <td style="text-align:right; 116px">{{number_format($accounting['quota_discount']['item_sale_percent'])}}</td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['quota_discount']['product'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">10.3.3</td>
        <td style="423px">Chi phí khác</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['quota_discount']['other_cost'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">10.3.4</td>
        <td style="423px">Vận chuyển</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['quota_discount']['delivery_cost'])}}</td>
    </tr>
@endif

<tr>
    <td style="text-align:right; 34px;font-weight: bold">11</td>
    <td style="423px;font-weight: bold">Giá net (=10.2 - 10.3 - 10.3.5 )</td>
    <td style="text-align:right; 116px;font-weight: bold">{{number_format(floatval($accounting['net_price']['percent']))}}%</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting['net_price']['total'])}}</td>
</tr>

@if(!$print_short)
    <tr>
        <td style="text-align:right; 34px;">11.1</td>
        <td style="423px">Sửa chữa - bảo dưỡng</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['net_price']['repair']['total'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right; 34px">11.1.1</td>
        <td style="423px">Công</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['net_price']['repair']['work'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right; 34px">11.1.2</td>
        <td style="423px">Dịch vụ thuê ngoài</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['net_price']['repair']['service'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">11.1.3</td>
        <td style="423px">Vật tư</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['net_price']['repair']['product'])}}</td>
    </tr>

    <tr>
        <td style="text-align:right; 34px">11.2</td>
        <td style="423px">Hàng hóa</td>
        <td style="text-align:right; 116px"></td>
        <td style="text-align:right; 275px">{{formatCurrency($accounting['net_price']['product'])}}</td>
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
    <td style="text-align:right; 116px;font-weight: bold">{{(round($accounting['market_cost_percent'], 2))}}%</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting['market_cost'])}}</td>
</tr>

<tr>
    <td style="text-align:right; 34px;font-weight: bold">13</td>
    <td style="423px;font-weight: bold">Còn lại sau đàm phán theo ĐM (=10 - 6 - 12)</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency(($accounting['remaining_quota_percent']))}}</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency(($accounting['remaining_quota']))}}</td>
</tr>

<tr>
    <td style="text-align:right; 34px;font-weight: bold">14</td>
    <td style="423px;font-weight: bold">Thưởng thực hiện hợp đồng</td>
    <td style="text-align:right; 116px;font-weight: bold"></td>
    <td style="text-align:right;">{{$accounting['contract_performance_bonus_before_vat'] > 0 ? formatCurrency($accounting['contract_performance_bonus_before_vat']) : 0}}</td>
</tr>


@if(!$print_short)
    <tr>
        <td style="text-align:right;">14.1</td>
        <td style="">Thưởng thực hiện hợp đồng trước thuế	</td>
        <td style="text-align:right;"></td>
        <td style="text-align:right;">{{$accounting['contract_performance_bonus_before_vat'] > 0 ? formatCurrency($accounting['contract_performance_bonus_before_vat']) : 0}}</td>
    </tr>

    <tr>
        <td style="text-align:right;">14.2</td>
        <td style="">Thuế TNCN tạm tính	</td>
        <td style="text-align:right;">{{number_format($accounting['tndn_percent_config'])}}</td>
        <td style="text-align:right;">{{$accounting['contract_performance_bonus']['personal_income_tax'] > 0 ? formatCurrency($accounting['contract_performance_bonus']['personal_income_tax']) : 0}}</td>
    </tr>

    <tr>
        <td style="text-align:right;">14.3</td>
        <td style="">Thưởng thưc hiện hợp đồng sau thuế	</td>
        <td style="text-align:right;"></td>
        <td style="text-align:right;">{{$accounting['contract_performance_bonus']['after_vat'] > 0 ? formatCurrency($accounting['contract_performance_bonus']['after_vat']) : 0}}</td>
    </tr>

@endif
<tr>
    <td style="text-align:right; 34px;font-weight: bold">15</td>
    <td style="423px;font-weight: bold">Chi phí phát sinh thực hiện hợp đồng(=2-2.4+12+13-14.1)</td>
    <td style="text-align:right; 116px;font-weight: bold"></td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting['business_expense'])}}</td>
</tr>

<tr>
    <td style="text-align:right; 34px;font-weight: bold">16</td>
    <td style="423px;font-weight: bold">Chi phí dự phòng </td>
    <td style="text-align:right; 116px;font-weight: bold">{{formatCurrency($accounting['contingency_expense_percent'])}}</td>
    <td style="text-align:right; 275px;font-weight: bold">{{formatCurrency($accounting['contingency_expense'])}}</td>
</tr>

@if(!$print_short)
    {{--    <tr>--}}
    {{--        <td style="text-align:right; 34px;">16.1</td>--}}
    {{--        <td style="423px">Còn lại sau đàm phán trước thuế (= 10 - 6 - 12 + 13.1.2 + 13.3 - 10.4)</td>--}}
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
    <td style="text-align:right; 275px;font-weight: bold"></td>
    <td style="text-align:right; 275px;font-weight: bold">{{(formatCurrency($accounting['total_contract_received']))}}</td>
</tr>

<tr>
    <td style="text-align:right; 34px;font-weight: bold">18</td>
    <td style="423px;font-weight: bold">Doanh số tính thưởng năng suất</td>
    <td style="text-align:right; 116px;font-weight: bold"></td>
    <td style="text-align:right; 275px;font-weight: bold">{{(formatCurrency($accounting['commission_sale']))}}</td>
</tr>
