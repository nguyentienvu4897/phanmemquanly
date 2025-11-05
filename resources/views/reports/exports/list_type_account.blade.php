<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>
<table style="width:100%">
    <tr class="no-border">
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 25px">Danh sách loại tài khoản</td>
    </tr>

    <tr>
        <td style="text-align: center; font-weight: bold; border: 1px solid black">STT</td>
        <td style="text-align: center; font-weight: bold; border: 1px solid black;">Mã loại tài khoản</td>
        <td style="text-align: center; font-weight: bold; border: 1px solid black;">Tên loại tài khoản</td>
        <td style="text-align: center; font-weight: bold; border: 1px solid black;">Ghi chú</td>
        <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 28px">Trạng thái</td>
        <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 28px">Người tạo</td>
        <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 28px">Ngày tạo</td>
        <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 28px">Người cập nhật</td>
        <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 28px">Ngày cập nhật</td>
    </tr>
    @foreach($data as $index => $record)
        <tr>
            <td style="text-align: center; border: 1px solid black;">{{$index + 1 }}</td>
            <td style="border: 1px solid black;">{{ $record->code}}</td>
            <td style="border: 1px solid black;">{{ $record->name}}</td>
            <td style="border: 1px solid black;">{{ $record->note}}</td>
            <td style="border: 1px solid black;">{{ $record->status == 1 ? 'Hoạt động' : 'Khóa'}}</td>
            <td style="border: 1px solid black; text-align: center">{{ $record->employee_create->fullname }}</td>
            <td style="border: 1px solid black; text-align: center">{{ \Carbon\Carbon::parse($record->created_at)->format('d/m/Y') }}</td>
            <td style="border: 1px solid black; text-align: center">{{ $record->employee_update->fullname }}</td>
            <td style="border: 1px solid black; text-align: center">{{ \Carbon\Carbon::parse($record->updated_at)->format('d/m/Y') }}</td>
        </tr>

    @endforeach

</table>
</body>
</html>
