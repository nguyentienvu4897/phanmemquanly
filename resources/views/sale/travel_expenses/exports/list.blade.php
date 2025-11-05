<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <table style="width:100%">
            <tr class="no-border">
                <td colspan="8" style="text-align: center; font-weight: bold; font-size: 25px">Danh mục chi phí đi lại</td>
            </tr>
            <tr>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Tuyến đường</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Chi phí vé, xăng xe</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Lương đi lại</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Tổng chi phí</td>
            </tr>
            @foreach($data as $index => $travel_expense)
            <tr>
                <td style="border: 1px solid black">{{ $travel_expense->name }}</td>
                <td style="border: 1px solid black">{{ $travel_expense->fuel_cost ? $travel_expense->fuel_cost : 0 }}</td>
                <td style="border: 1px solid black">{{ $travel_expense->travel_cost ? $travel_expense->travel_cost : 0 }}</td>
                <td style="border: 1px solid black">{{ $travel_expense->total_cost ? $travel_expense->total_cost : 0 }}</td>
            </tr>
            @endforeach
        </table>
    </body>
</html>
