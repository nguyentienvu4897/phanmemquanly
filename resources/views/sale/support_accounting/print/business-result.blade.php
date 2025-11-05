<tr>
    <td style="text-align:right; width: 60px"><strong>{{convertToRoman($index)}}</strong></td>
    <td colspan="3"><strong>DỰ KIẾN KẾT QUẢ KINH DOANH</strong></td>
</tr>
<tr>
    <td style="text-align:right;font-weight: bold">{{$index * 4 + 10}}</td>
    <td style=";font-weight: bold">Tổng công ty thu về</td>
    <td style="text-align:right;;font-weight: bold"></td>
    <td style="text-align:right;;font-weight: bold">{{formatCurrency($accounting->gain_from_contract)}}</td>
</tr>
<tr>
    <td style="text-align:right;;font-weight: bold">{{$index * 4 + 11}}</td>
    <td style=";font-weight: bold">Giá vốn</td>
    <td style=";font-weight: bold"></td>
    <td style="text-align:right;;font-weight: bold">{{formatCurrency($accounting->capital_cost)}}</td>
</tr>
<tr>
    <td style="text-align:right;;font-weight: bold">{{$index * 4 + 12}}</td>
    <td style=";font-weight: bold">Chi phí thực hiện HĐ</td>
    <td style=";font-weight: bold"></td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency($accounting->total_contract_execution_costs)}}</td>
</tr>
@if(!$print_short)
    <?php
    $contract_execution_costs = json_decode($accounting->contract_execution_costs, true);
    ?>
<tr>
    <td style="text-align:right;">{{$index * 4 + 12}}.1</td>
    <td style="">Chi phí vận chuyển</td>
    <td style="text-align: right">{{@$contract_execution_costs['delivery_cost'] ? formatCurrency($contract_execution_costs['delivery_cost']) : ''}}</td>
    <td style=""></td>
</tr>
<tr>
    <td style="text-align:right; ">{{$index * 4 + 12}}.2</td>
    <td style="">Chi phí bốc xếp</td>
    <td style="text-align: right">{{@$contract_execution_costs['loading_cost'] ? formatCurrency($contract_execution_costs['loading_cost']) : ''}}</td>
    <td style=""></td>
</tr>
<tr>
    <td style="text-align:right;">{{$index * 4 + 12}}.3</td>
    <td style="">Chi phí lắp đặt</td>
    <td style="text-align: right">{{@$contract_execution_costs['install_cost'] ? formatCurrency($contract_execution_costs['install_cost']) : ''}}</td>
    <td style=""></td>
</tr>
<tr>
    <td style="text-align:right;">{{$index * 4 + 12}}.4</td>
    <td style="">Chi phí chuyển giao</td>
    <td style="text-align: right">{{@$contract_execution_costs['transfer_cost'] ? formatCurrency($contract_execution_costs['transfer_cost']) : ''}}</td>
    <td style=""></td>
</tr>
<tr>
    <td style="text-align:right;">{{$index * 4 + 12}}.5</td>
    <td style="">Chi phí chuyển tiền</td>
    <td style="text-align: right">{{@$contract_execution_costs['money_transfer_cost'] ? formatCurrency($contract_execution_costs['money_transfer_cost'] ): ''}}</td>
    <td style=""></td>
</tr>
<tr>
    <td style="text-align:right;">{{$index * 4 + 12}}.6</td>
    <td style="">Lãi vay tồn kho</td>
    <td style="text-align: right">{{@$contract_execution_costs['stock_interest_cost'] ? ($contract_execution_costs['stock_interest_cost']) : ''}}</td>
    <td style=""></td>
</tr>
<tr>
    <td style="text-align:right;">{{$index * 4 + 12}}.7</td>
    <td style="">Chi phí khác</td>
    <td style="text-align: right">{{@$contract_execution_costs['other_cost'] ? ($contract_execution_costs['other_cost']) : ''}}</td>
    <td style=""></td>
</tr>
@endif

<tr>
    <td style="text-align:right;font-weight: bold">{{$index * 4 + 13}}</td>
    <td style=";font-weight: bold">Lợi nhuận gộp XĐKQKD</td>
    <td style=";font-weight: bold"></td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency($accounting->gross_profit)}}</td>
</tr>
<tr>
    <td style="text-align:right;font-weight: bold">{{$index * 4 + 14}}</td>
    <td style=";font-weight: bold">Lợi nhuận gộp tính thuế </td>
    <td style=";font-weight: bold"></td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency($accounting->gross_profit_tax)}}</td>
</tr>
<tr>
    <td style="text-align:right;font-weight: bold">{{$index * 4 + 15}}</td>
    <td style=";font-weight: bold">Thuế TNCN tạm tính (hợp đồng) </td>
    <td style="text-align:right;font-weight: bold">{{truncate_number($accounting->tndn_tax, 2)}}%</td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency($accounting->contract_tndn)}}</td>
</tr>
<?php
//$department_support = $accounting->departments->filter(function ($item) {
//    return !$item->is_main;
//});
//
//$total_commission_get = $department_support->sum('commission_get');
//$interest_after_tax = $accounting->gross_profit - $accounting->contract_tndn - $total_commission_get;
//
//?>
<tr>
    <td style="text-align:right;font-weight: bold">{{$index * 4 + 16}}</td>
    <td style=";font-weight: bold">Lãi sau thuế XĐ KQKD </td>
    <td style=";font-weight: bold"></td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency($accounting->interest_after_tax)}}</td>
</tr>
<tr>
    <td style="text-align:right; ;font-weight: bold">{{$index * 4 + 17}}</td>
    <td style=";font-weight: bold">Hiệu quả thực hiện hợp đồng </td>
    <td style="text-align:right;;font-weight: bold">{{truncate_number($accounting->effective_performance_of_contract,2)}}%</td>
    <td style=";font-weight: bold"></td>
</tr>
