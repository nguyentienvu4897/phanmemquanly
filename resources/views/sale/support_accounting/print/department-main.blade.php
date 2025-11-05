<tr>
    <td style="text-align:right; width: 60px"><strong>{{convertToRoman($index)}}</strong></td>
    <td colspan="3"><strong>PHÒNG THỰC HIỆN: {{$accounting->department_main ? $accounting->department_main->objectable_name : ''}}</strong></td>
</tr>
<?php
if($index == 1) {
    $order = 1;
} else {
    $order = 18;
}
?>
<tr>
    <td style="text-align:right;font-weight: bold">{{$order}}</td>
    <td style=";font-weight: bold">Doanh số tính Thưởng năng suất được ghi nhận</td>
    <td style="text-align:right;font-weight: bold">{{truncate_number((float)$accounting->department_main->commission_sale_percent ?? 0, 2)}}%</td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency((float)$accounting->department_main->commission_sale)}}</td>
</tr>

@if(!$print_short)
@foreach($accounting->department_main->employees as $key => $e)
    <tr>
        <td style="text-align:right;">{{$order}}.{{$key+1}}</td>
        <td style="">{{$e->employee_name}}</td>
        <td style="text-align:right;">{{truncate_number($e->commission_sale_percent, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency($e->commission_sale)}}</td>
    </tr>
@endforeach
@endif

<tr>
    <td style="text-align:right;font-weight: bold">{{$order + 1}}</td>

    <td style=";font-weight: bold">Thưởng năng suất (Theo quy chế CT) = 19 *%</td>
    <td style="text-align:right;font-weight: bold">{{truncate_number((float)$accounting->department_main->commission_get_percent, 2)}}%</td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency((float)$accounting->department_main->commission_get)}}</td>
</tr>

@if(!$print_short)
<tr>
    <td style="text-align:right;">{{$order + 1}}.1</td>
    <td style="">Theo tháng</td>
    <td style="text-align:right;">{{truncate_number((float)$accounting->department_main->month_percent ?? 0, 2)}}%</td>
    <td style="text-align:right;">{{formatCurrency(($accounting->department_main->month_percent ?? 0) * $accounting->department_main->commission_sale / 100)}}</td>
</tr>
<tr>
    <td style="text-align:right;">{{$order + 1}}.2</td>
    <td style="">Theo quý</td>
    <td style="text-align:right;">{{truncate_number((float)$accounting->department_main->after_commission_percent ?? 0, 2)}}%</td>
    <td style="text-align:right;">{{formatCurrency(($accounting->department_main->after_commission_percent ?? 0) * $accounting->department_main->commission_sale / 100)}}</td>
</tr>
@endif

<tr>
    <td style="text-align:right; ;font-weight: bold">{{$order + 2}}</td>
    <td style=";font-weight: bold">Phân chia tỷ lệ thưởng</td>
    <td style="text-align:right;font-weight: bold"></td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency((float)$accounting->department_main->commission_get + $accounting->department_main->diff)}}</td>
</tr>


<tr>
    <td style="text-align:right;font-weight: bold">{{$order + 2}}.1</td>
    <td style=";font-weight: bold">Chênh lệch</td>
    <td style="text-align:right;font-weight: bold"></td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency((float)$accounting->department_main->diff)}}</td>
</tr>

@if(!$print_short)
<tr>
    <td style="text-align:right;">{{$order + 2}}.1.1</td>
    <td style="">- Nhân viên</td>
    <td style="text-align:right;">{{truncate_number((float)$accounting->department_main->diff_employee_percent ?? 0, 2)}}%</td>
    <td style="text-align:right;">{{formatCurrency(($accounting->department_main->diff_employee_percent ?? 0) * $accounting->department_main->diff / 100)}}</td>
</tr>
<tr>
    <td style="text-align:right; ">{{$order + 2}}.1.2</td>
    <td style="">- Trưởng bộ phận</td>
    <td style="text-align:right;">{{truncate_number((float)$accounting->department_main->diff_part_lead_percent ?? 0, 2)}}%</td>
    <td style="text-align:right;">{{formatCurrency(($accounting->department_main->diff_part_lead_percent ?? 0) * $accounting->department_main->diff / 100)}}</td>

</tr>
<tr>
    <td style="text-align:right;">{{$order + 2}}.1.3</td>
    <td style="">- Trưởng phòng</td>
    <td style="text-align:right;">{{truncate_number((float)$accounting->department_main->diff_department_lead_percent ?? 0, 2)}}%</td>
    <td style="text-align:right;">{{formatCurrency(($accounting->department_main->diff_department_lead_percent ?? 0) * $accounting->department_main->diff / 100)}}</td>
</tr>
@endif

<tr>
    <td style="text-align:right;font-weight: bold">{{$order + 2}}.2</td>
    <td style=";font-weight: bold">Thưởng năng suất</td>
    <td style="text-align:right;font-weight: bold"></td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency((float)$accounting->department_main->commission_get)}}</td>
</tr>


<tr>
    <td style="text-align:right;font-weight: bold">{{$order + 2}}.2.1</td>
    <td style=";font-weight: bold">Theo tháng</td>
    <td style="text-align:right;font-weight: bold">{{truncate_number((float)$accounting->department_main->month_percent ?? 0, 2)}}%</td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency(($accounting->department_main->month_percent ?? 0) * $accounting->department_main->commission_sale / 100)}}</td>
</tr>

@if(!$print_short)
    <tr>
        <td style="text-align:right;">{{$order + 2}}.2.1.1</td>
        <td style="">- Nhân viên</td>
        <td style="text-align:right;">{{truncate_number((float)$accounting->department_main->month_employee_percent, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency(($accounting->department_main->month_employee_amount))}}</td>
    </tr>
    <tr>
        <td style="text-align:right;">{{$order + 2}}.2.1.2</td>
        <td style="">- Trưởng bộ phận</td>
        <td style="text-align:right;">{{truncate_number((float)$accounting->department_main->month_part_lead_percent, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency(($accounting->department_main->month_part_lead_amount))}}</td>
    </tr>
    <tr>
        <td style="text-align:right;">{{$order + 2}}.2.1.3</td>
        <td style="">- Trưởng phòng</td>
        <td style="text-align:right;">{{truncate_number((float)$accounting->department_main->month_department_lead_percent, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency(($accounting->department_main->month_department_lead_amount))}}</td>
    </tr>
@endif


<tr>
    <td style="text-align:right;font-weight: bold">{{$order + 2}}.2.2</td>
    <td style=";font-weight: bold">Sau quyết toán</td>
    <td style="text-align:right;font-weight: bold">{{truncate_number((float)$accounting->department_main->after_commission_percent ?? 0, 2)}}%</td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency(($accounting->department_main->after_commission_percent ?? 0) * $accounting->department_main->commission_sale / 100)}}</td>
</tr>

@if(!$print_short)
    <tr>
        <td style="text-align:right;">{{$order + 2}}.2.2.1</td>
        <td style="">- Nhân viên</td>
        <td style="text-align:right;">{{truncate_number((float)$accounting->department_main->after_settlement_employee_percent, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency(($accounting->department_main->after_settlement_employee_amount))}}</td>
    </tr>
    <tr>
        <td style="text-align:right;">{{$order + 2}}.2.2.2</td>
        <td style="">- Trưởng bộ phận</td>
        <td style="text-align:right;">{{truncate_number((float)$accounting->department_main->after_settlement_part_lead_percent, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency(($accounting->department_main->after_settlement_part_lead_amount))}}</td>
    </tr>
    <tr>
        <td style="text-align:right;">{{$order + 2}}.2.2.3</td>
        <td style="">- Trưởng phòng</td>
        <td style="text-align:right;">{{truncate_number((float)$accounting->department_main->after_settlement_department_lead_percent, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency(($accounting->department_main->after_settlement_department_lead_amount))}}</td>
    </tr>
@endif

<tr>
    <td style="text-align:right;font-weight: bold">{{$order + 3}}</td>
    <td style="font-weight: bold">Qũy thưởng cuối năm (=%*19)</td>
    <td style="text-align:right;font-weight: bold">{{truncate_number((float)$accounting->department_main->risk_fund_percent, 2)}}%</td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency(($accounting->department_main->risk_fund_amount))}}</td>
</tr>
