<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
</head>
<body>
<table style="width:100%">
    <tr>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 70px" >STT</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 200px" >Mã vật tư</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">Model</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">Tên vật tư</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 250px">Thương hiệu</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">Nhóm công khoán</th>
        <th style="vertical-align: center; word-wrap: break-word; text-align: center; font-weight: bold; border: 1px solid black; width: 150px">Công khoán (Công)</th>

    </tr>

    @foreach($data as $index => $product)
        <tr>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $index + 1 }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ excelSafe($product->code)}}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product->model ? excelSafe($product->model->name) : '' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ excelSafe($product->name) }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">{{ $product->brand ? excelSafe($product->brand->name)  : 'chưa xác định' }}</td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black"></td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black"></td>
        </tr>
    @endforeach
</table>
</body>
</html>
