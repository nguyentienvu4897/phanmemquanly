<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>
{{--$result['CHI_TIET'] =  BillProfit::getPrintData($data);--}}
{{--$result['MA_PHIEU'] =  $data->code;--}}
{{--$result['KHACH_HANG'] =  $data->customer_code. ' - ' . $data->customer_name;--}}
{{--$result['NVKD'] =  $data->employee_code. ' - ' . $data->employee_name;--}}

{{--$result['TAI_KHOAN_NO'] =  Account::query()->find($data->account_dept)->identify_number. ' - ' .Account::query()->find($data->account_dept)->name;--}}
{{--$result['TAI_KHOAN_CO'] =  Account::query()->find($data->account_has)->identify_number. ' - ' .Account::query()->find($data->account_has)->name;--}}
{{--$result['TINH_DEN_NGAY'] =  $data->to_date;--}}
{{--$result['NGAY_HACH_TOAN'] =  $data->date_accounting;--}}
{{--$result['LAI_SUAT'] =  $data->interest_rate .'%';--}}
{{--$result['PHONG_BAN'] =  $data->department_name;--}}
{{--$result['NGUOI_TAO'] =  $data->created_by_name;--}}

{{--$result['NGAY'] = date('d');--}}
{{--$result['THANG'] = date('m');--}}
{{--$result['NAM'] = date('Y');--}}
<?php
$accountDept = \App\Model\Accounting\Account::query()->find($data['data']->account_dept);
$accountHas = \App\Model\Accounting\Account::query()->find($data['data']->account_has);
?>
<table style="width:100%">
    <thead>
    <tr class="no-border">
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 20px">Phiếu tính lãi</td>
    </tr>
    </thead>
    <tr>
        <td colspan="2" style="font-weight: bold">Mã phiếu: </td>
        <td colspan="2">{{$data['data']->code}}</td>

        <td colspan="2" style="font-weight: bold">Khách hàng: </td>
        <td colspan="2">{{$data['data']->customer_code. ' - ' .$data['data']->customer_name}}</td>
    </tr>
    <tr>
        <td colspan="2" style="font-weight: bold">NVKD:</td>
        <td colspan="2">{{$data['data']->employee_code. ' - ' .$data['data']->employee_name}}</td>

        <td colspan="2" style="font-weight: bold">Tài khoản nợ:</td>
        <td colspan="2">{{$accountDept ? ($accountDept->identify_number. ' - ' .$accountDept->name) : ''}}</td>
    </tr>
    <tr>
        <td colspan="2" style="font-weight: bold">Người tạo:</td>
        <td colspan="2">{{$data['data']->created_by_name}}</td>

        <td colspan="2" style="font-weight: bold">Tài khoản có:</td>
        <td colspan="2">{{$accountHas ? ($accountHas->identify_number. ' - ' .$accountHas->name) : ''}}</td>
    </tr>
    <tr>
        <td colspan="2" style="font-weight: bold">Phòng ban:</td>
        <td colspan="2">{{$data['data']->department_name}}</td>

        <td colspan="2" style="font-weight: bold">Lãi suất:</td>
        <td colspan="2">{{$data['data']->interest_rate}}%</td>
    </tr>
    <tr>
        <td colspan="2" style="font-weight: bold">Tính đến ngày:</td>
        <td colspan="2">{{$data['data']->to_date}}</td>

        <td colspan="2" style="font-weight: bold">Ngày hạch toán:</td>
        <td colspan="2">{{$data['data']->date_accounting}}</td>
    </tr>
</table>
{!! $data['table'] !!}
</body>
</html>
