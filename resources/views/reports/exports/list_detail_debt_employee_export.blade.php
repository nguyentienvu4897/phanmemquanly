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
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 20px">Sổ chi tiết công nợ nhân viên
        </td>
    </tr>
    </thead>
    <tr>
        <td colspan="2" style="font-weight: bold">Công ty: </td>
        <td colspan="2">{{$request->company_id ? \App\Model\Common\Company::find($request->company_id)->name : ''}}</td>

        <td colspan="2" style="font-weight: bold">Phòng ban: </td>
        <td colspan="2">{{$request->department_id ? \App\Model\Common\Department::find($request->department_id)->name : ''}}</td>
    </tr>
    <tr>
        <td colspan="2" style="font-weight: bold">Tài khoản:</td>
        <td colspan="2">{{\App\Model\Accounting\Account::query()->find($request->account_id)->name}}</td>

        <td colspan="2" style="font-weight: bold">Mẫu:</td>
        <td colspan="2">{{$request->type_report == 1 ? 'VNĐ' : 'Ngoại tệ'}}</td>
    </tr>

    <tr>
        <td colspan="2" style="font-weight: bold">Từ ngày:</td>
        <td colspan="2">{{$request->date_from}}</td>

        <td colspan="2" style="font-weight: bold">Đến ngày:</td>
        <td colspan="2">{{$request->date_to}}</td>
    </tr>

</table>

{!! $data !!}
</body>
</html>
