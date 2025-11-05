<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>

<table style="width:100%">
    <thead>
    <tr class="no-border">
        <td colspan="9" style="text-align: center; font-weight: bold; font-size: 20px">Bảng cân đối phát sinh nợ
        </td>
    </tr>
    <tr class="no-border">
        <td colspan="9" style="text-align: center; font-weight: bold; font-size: 10px">Tài khoản: {{$data['account']}}</td>
    </tr>
    <tr class="no-border">
        <td colspan="9" style="text-align: center; font-weight: bold; font-size: 10px">Từ ngày: {{$data['from_date']}} Đến ngày: {{$data['to_date']}}</td>
    </tr>
    </thead>
</table>

@include('accounting.account_details.print.balance_debt_table', ['data' => $data, 'request' => $request])
</body>
</html>
