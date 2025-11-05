<tr>
    <td style="text-align:right; width: 60px"><strong>{{convertToRoman($index)}}</strong></td>
    <td colspan="3"><strong>PHÒNG THỰC HIỆN: {{$accounting['department_main'] ? $accounting['department_main']['objectable_name'] : ''}}</strong></td>
</tr>
<?php
if($index == 1) {
    $order = 1;
} else {
    $order = 19;
}
?>
<tr>
    <td style="text-align:right;font-weight: bold">{{$order}}</td>
    <td style=";font-weight: bold">Doanh số tính thưởng năng suất được ghi nhận(=19*%)</td>
    <td style="text-align:right;font-weight: bold">{{truncate_number((float)$accounting['department_main']['commission_sale_percent'] ?? 0, 2)}}%</td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency((float)$accounting['department_main']['commission_sale'])}}</td>
</tr>

@if(!$print_short)
    @foreach($accounting['department_main']['employees'] as $idx => $emp)
        <tr>
            <td style="text-align:right;">{{$order}}.{{$idx + 1}}</td>
            <td style="">{{$emp['employee_name']}}</td>
            <td style="text-align:right;">{{round($emp['commission_sale_percent'], 2)}}%</td>
            <td style="text-align:right;">{{formatCurrency(($emp['commission_sale_percent']  * $accounting['department_main']['commission_sale'] / 100))}}</td>
        </tr>
    @endforeach
@endif

<tr>
    <td style="text-align:right;font-weight: bold">{{$order + 1}}</td>

    <td style=";font-weight: bold">Thưởng năng suất %</td>
    <?php
    ?>

    <td style="text-align:right;font-weight: bold">{{truncate_number((float)$accounting['department_main']['commission_get_percent'], 2)  }}%</td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency((float)$accounting['department_main']['commission_get'])}}</td>
</tr>
@if(!$print_short)
    <tr>
        <td style="text-align:right;">{{$order + 1}}.1</td>
        <td style="">Theo tháng</td>
        <td style="text-align:right;">{{truncate_number((float)$accounting['department_main']['month_percent'] ?? 0, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency(($accounting['department_main']['month_amount']))}}</td>
    </tr>
    <tr>
        <td style="text-align:right;">{{$order + 1}}.2</td>
        <td style="">Theo quý</td>
        <td style="text-align:right;">{{truncate_number((float)$accounting['department_main']['after_commission_percent'] ?? 0, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency(($accounting['department_main']['after_settlement_amount']))}}</td>
    </tr>
@endif

<tr>
    <td style="text-align:right; ;font-weight: bold">{{$order + 2}}</td>
    <td style=";font-weight: bold">Phân chia tỷ lệ thưởng năng suất</td>
    <td style="text-align:right;font-weight: bold"></td>
    <td style="text-align:right;font-weight: bold">{{
      ($accounting['department_main']['commission_get'] + $accounting['department_main']['diff']) > 0 ?  formatCurrency($accounting['department_main']['commission_get'] + $accounting['department_main']['diff']) : 0
        }}</td>
</tr>


<tr>
    <td style="text-align:right;font-weight: bold">{{$order + 2}}.1</td>
    <td style=";font-weight: bold">Thưởng thực hiện hợp đồng</td>
    <td></td>
    <td style="text-align:right;font-weight: bold">{{$accounting['department_main']['diff'] > 0 ? formatCurrency($accounting['department_main']['diff']) : 0}}</td>

</tr>

@if(!$print_short)
    <tr>
        <td style="text-align:right;">{{$order + 2}}.1.1</td>
        <td style="">- Nhân viên</td>
        <td style="text-align:right;">{{truncate_number((float)$accounting['department_main']['diff_employee_percent'] ?? 0, 2)}}%</td>
        <td style="text-align:right;">{{$accounting['department_main']['diff_employee_amount'] > 0 ? formatCurrency($accounting['department_main']['diff_employee_amount']) : 0}}</td>
    </tr>
    <tr>
        <td style="text-align:right; ">{{$order + 2}}.1.2</td>
        <td style="">- Trưởng bộ phận</td>

        <td style="text-align:right;">{{truncate_number((float)$accounting['department_main']['diff_part_lead_percent'] ?? 0, 2)}}%</td>
        <td style="text-align:right;">{{$accounting['department_main']['diff_part_amount'] > 0 ? formatCurrency($accounting['department_main']['diff_part_amount']) : 0}}</td>

    </tr>
    <tr>
        <td style="text-align:right;">{{$order + 2}}.1.3</td>
        <td style="">- Trưởng phòng</td>
        <td style="text-align:right;">{{truncate_number((float)$accounting['department_main']['diff_department_lead_percent'] ?? 0, 2)}}%</td>
        <td style="text-align:right;">{{$accounting['department_main']['diff_department_amount'] > 0 ? formatCurrency($accounting['department_main']['diff_department_amount']) : 0}}</td>
    </tr>
@endif

<tr>
    <td style="text-align:right;font-weight: bold">{{$order + 2}}.2</td>
    <td style=";font-weight: bold">Thưởng năng suất</td>
    <td style="text-align:right;font-weight: bold"></td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency((float)$accounting['department_main']['commission_get'])}}</td>
</tr>

<tr>
    <td style="text-align:right;font-weight: bold">{{$order + 2}}.2.1</td>
    <td style=";font-weight: bold">Theo tháng</td>
    <td style="text-align:right;">{{truncate_number((float)$accounting['department_main']['month_percent'] ?? 0, 2)}}%</td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency((float)$accounting['department_main']['month_amount'])}}</td>
</tr>

@if(!$print_short)
    <tr>
        <td style="text-align:right;">{{$order + 2}}.2.1.1</td>
        <td style="">- Nhân viên</td>
        <td style="text-align:right;">{{truncate_number((float)$accounting['department_main']['month_employee_percent'] ?? 0, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency($accounting['department_main']['month_employee_amount'])}}</td>
    </tr>
    <tr>
        <td style="text-align:right; ">{{$order + 2}}.2.1.2</td>
        <td style="">- Trưởng bộ phận</td>

        <td style="text-align:right;">{{truncate_number((float)$accounting['department_main']['month_part_lead_percent'] ?? 0, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency($accounting['department_main']['month_part_amount'])}}</td>

    </tr>
    <tr>
        <td style="text-align:right;">{{$order + 2}}.2.1.3</td>
        <td style="">- Trưởng phòng</td>
        <td style="text-align:right;">{{truncate_number((float)$accounting['department_main']['month_department_lead_percent'] ?? 0, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency($accounting['department_main']['month_department_amount'])}}</td>
    </tr>
@endif


<tr>
    <td style="text-align:right;font-weight: bold">{{$order + 2}}.2.2</td>
    <td style=";font-weight: bold">Theo quý (=20.2)</td>
    <td style="text-align:right;">{{truncate_number((float)$accounting['department_main']['after_commission_percent'] ?? 0, 2)}}%</td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency((float)$accounting['department_main']['after_settlement_amount'])}}</td>
</tr>

@if(!$print_short)
    <tr>
        <td style="text-align:right;">{{$order + 2}}.2.2.1</td>
        <td style="">- Nhân viên</td>
        <td style="text-align:right;">{{truncate_number((float)$accounting['department_main']['month_employee_percent'] ?? 0, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency($accounting['department_main']['month_employee_percent'] * $accounting['department_main']['after_settlement_amount'] / 100)}}</td>
    </tr>
    <tr>
        <td style="text-align:right; ">{{$order + 2}}.2.1.2</td>
        <td style="">- Trưởng bộ phận</td>

        <td style="text-align:right;">{{truncate_number((float)$accounting['department_main']['month_part_lead_percent'] ?? 0, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency($accounting['department_main']['month_part_lead_percent'] * $accounting['department_main']['after_settlement_amount'] / 100)}}</td>

    </tr>
    <tr>
        <td style="text-align:right;">{{$order + 2}}.2.1.3</td>
        <td style="">- Trưởng phòng</td>
        <td style="text-align:right;">{{truncate_number((float)$accounting['department_main']['month_department_lead_percent'] ?? 0, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency($accounting['department_main']['month_department_lead_percent'] * $accounting['department_main']['after_settlement_amount'] / 100)}}</td>
    </tr>
@endif

<tr>
    <td style="text-align:right;font-weight: bold">{{$order + 3}}</td>
    <td style="font-weight: bold">Qũy phòng tạm tính (=%*20)</td>
    <td style="text-align:right;font-weight: bold">{{truncate_number((float)@$accounting['department_main']['risk_fund'], 2)}}%</td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency(($accounting['department_main']['risk_fund_amount']))}}</td>
</tr>
