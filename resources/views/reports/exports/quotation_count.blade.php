<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>
<table style="width:100%">
    <tr class="no-border">
        <td colspan="15" style="text-align: center; font-weight: bold; font-size: 25px">Danh sách tổng hợp giá</td>
    </tr>
    <tr>
        <td style="text-align: center; font-weight: bold; border: 1px solid black">STT</td>
        <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 60px">Tiêu đề</td>
        <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 15px">SL báo giá</td>
        <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 18px">Giá trị báo giá</td>
    </tr>
    @foreach($data as $index => $record)
        <?php
        if (isset($record['company']) && !isset($record['employee_name'])) {
            $title = $record['company'];
            $fontWeight = 'bold';
        } elseif (isset($record['department']) && !isset($record['employee_name'])) {
            $title = $record['department'];
            if(!empty($record['part_ids'])) {
                $fontWeight = 'bold';
            } else {
                $fontWeight = 'normal';
            }
        } elseif (isset($record['part']) && !isset($record['employee_name'])) {
            $title = $record['part'];
            $fontWeight = 'normal';
        } elseif (isset($record['employee_name'])) {
            $title = $record['employee_name'];
            $fontWeight = 'normal';
        } else {
            $title = '';
            $fontWeight = 'normal';
        }
        ?>

        <tr>
            <td style="text-align: center; border: 1px solid black; font-weight: {{$fontWeight}}">{{$record['number_order'] }}</td>
            <td style="border: 1px solid black; font-weight: {{$fontWeight}}">{{$title}}</td>
            <td style="border: 1px solid black; text-align: right">{{ number_format($record['quotation_qty'])}}</td>
            <td style="border: 1px solid black; text-align: right">{{ number_format($record['quotation_value'])}}</td>
        </tr>

    @endforeach
    <tr>
        <td colspan="2" style="text-align: center"><strong>Tổng cộng</strong></td>
        <td style="text-align: right">{{number_format($summary['quotation_qty'])}}</td>
        <td style="text-align: right">{{number_format($summary['quotation_value'])}}</td>
    </tr>
</table>
</body>
</html>
