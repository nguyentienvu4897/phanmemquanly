<tr>
    <td style="text-align:right; width: 60px"><strong>{{convertToRoman($index)}}</strong></td>
    <td colspan="3"><strong>PHÒNG HỖ TRỢ: {{$department->objectable_name}}</strong></td>
</tr>

<tr>
    <td style="text-align:right;font-weight: bold">{{$index * 4 + 10}}</td>
    <td style=";font-weight: bold">Doanh số tính Thưởng năng suất được ghi nhận</td>
    <td style="text-align:right;;font-weight: bold">{{truncate_number($department->commission_sale_percent, 2)}}%</td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency($department->commission_sale)}}</td>
</tr>

@if(!$print_short)
    @foreach($department->employees as $key => $e)
        <tr>
            <td style="text-align:right;">{{$index * 4 + 10}}.{{$key+1}}</td>
            <td style="">{{$e->employee_name}}</td>
            <td style="text-align:right;">{{truncate_number($e->commission_sale_percent, 2)}}%</td>
            <td style="text-align:right;">{{formatCurrency($e->commission_sale)}}</td>
        </tr>
    @endforeach
@endif

<tr>
    <td style="text-align:right;font-weight: bold">{{$index * 4 + 11}}</td>
    <td style=";font-weight: bold">Thưởng năng suất (Theo quy chế CT) = 19 *%</td>
    <td style="text-align:right;font-weight: bold">{{truncate_number($department->commission_get_percent, 2)}}%</td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency($department->commission_get)}}</td>
</tr>

@if(!$print_short)
    <tr>
        <td style="text-align:right">{{$index * 4 + 11}}.1</td>
        <td style="">Theo tháng</td>
        <td style="text-align:right;">{{truncate_number($department->month_percent, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency($department->month_percent * $department->commission_sale / 100)}}</td>
    </tr>
    <tr>
        <td style="text-align:right;">{{$index * 4 + 11}}.2</td>
        <td style="">Sau quyết toán</td>
        <td style="text-align:right;">{{truncate_number($department->after_commission_percent, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency($department->after_commission_percent * $department->commission_sale / 100)}}</td>
    </tr>
@endif

<tr>
    <td style="text-align:right;font-weight: bold">{{$index * 4 + 12}}</td>
    <td style=";font-weight: bold">Phân chia Thưởng năng suất</td>
    <td style=";font-weight: bold"></td>
    <td style="text-align:right;;font-weight: bold">{{formatCurrency($department->commission_get)}}</td>
</tr>
<tr>
    <td style="text-align:right;font-weight: bold">{{$index * 4 + 12}}.2.1</td>
    <td style=";font-weight: bold">Theo tháng</td>
    <td style="text-align:right;font-weight: bold">{{truncate_number($department->month_percent, 2)}}%</td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency($department->month_percent * $department->commission_sale / 100)}}</td>
</tr>
@if(!$print_short)
    <tr>
        <td style="text-align:right;">{{$index * 4 + 12}}.2.1.1</td>
        <td style="">- Nhân viên</td>
        <td style="text-align:right;">{{truncate_number($department->month_employee_percent, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency(($department->month_employee_amount))}}</td>
    </tr>
    <tr>
        <td style="text-align:right">{{$index * 4 + 12}}.2.1.2</td>
        <td style="">- Trưởng bộ phận</td>
        <td style="text-align:right;">{{truncate_number($department->month_part_lead_percent, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency(($department->month_part_lead_amount))}}</td>
    </tr>
    <tr>
        <td style="text-align:right;">{{$index * 4 + 12}}.2.1.3</td>
        <td style="">- Trưởng phòng</td>
        <td style="text-align:right;">{{truncate_number($department->month_department_lead_percent, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency(($department->month_department_lead_amount))}}</td>
    </tr>
@endif
<tr>
    <td style="text-align:right;font-weight: bold">{{$index * 4 + 12}}.2.2</td>
    <td style=";font-weight: bold">Sau quyết toán</td>
    <td style="text-align:right;font-weight: bold">{{truncate_number($department->after_commission_percent, 2)}}%</td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency($department->after_commission_percent * $department->commission_sale / 100)}}</td>
</tr>
@if(!$print_short)
    <tr>
        <td style="text-align:right;">{{$index * 4 + 12}}.2.2.1</td>
        <td style="">- Nhân viên</td>
        <td style="text-align:right;">{{truncate_number($department->regulation->employee_percent ?? 0, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency((($department->regulation->employee_percent ?? 0) * ($department->after_commission_percent * $department->commission_sale / 100)) / 100)}}</td>
    </tr>
    <tr>
        <td style="text-align:right;">{{$index * 4 + 12}}.2.2.2</td>
        <td style="">- Trưởng bộ phận</td>
        <td style="text-align:right;">{{truncate_number($department->regulation->part_percent ?? 0, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency((($department->regulation->part_percent ?? 0) * ($department->after_commission_percent * $department->commission_sale / 100)) / 100)}}</td>
    </tr>
    <tr>
        <td style="text-align:right;">{{$index * 4 + 12}}.2.2.3</td>
        <td style="">- Trưởng phòng</td>
        <td style="text-align:right;">{{truncate_number($department->regulation->department_percent ?? 0, 2)}}%</td>
        <td style="text-align:right;">{{formatCurrency((($department->regulation->department_percent ?? 0) * ($department->after_commission_percent * $department->commission_sale / 100) / 100))}}</td>
    </tr>
@endif
<tr>
    <td style="text-align:right;font-weight: bold">{{$index * 4 + 13}}</td>
    <td style=";font-weight: bold">Qũy thưởng cuối năm (=%*19)</td>
    <td style="text-align:right;font-weight: bold">{{truncate_number($department->risk_fund_percent, 2)}}%</td>
    <td style="text-align:right;font-weight: bold">{{formatCurrency(($department->risk_fund_amount))}}</td>
</tr>
