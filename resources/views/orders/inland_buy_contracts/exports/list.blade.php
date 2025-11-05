<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <table style="width:100%">
            <tr class="no-border">
                <td colspan="8" style="text-align: center; font-weight: bold; font-size: 25px">Danh sách quản lý yêu cầu đặt hàng ngoài</td>
            </tr>
            <tr>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">STT</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Số hợp đồng</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Nhà cung cấp</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Tổng thanh toán</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Người lập</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Ngày lập</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Người duyệt</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Ngày duyệt</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid black">Trạng thái</td>
            </tr>
            @foreach($data as $index => $object)
            <tr>
                <td style="text-align: center; border: 1px solid black">{{ $index + 1}}</td>
                <td style="border: 1px solid black">{{ $object->code }}</td>
                <td style="border: 1px solid black">{{ object_get($object, 'supplier.code') . '-' . $object->supplier_name }}</td>
                <td style="border: 1px solid black">{{ formatCurrency($object->payed_cost) }}</td>
                <td style="border: 1px solid black">{{ $object->employee_create->fullname }}</td>
                <td style="border: 1px solid black">{{ \Carbon\Carbon::parse($object->date)->format("d/m/Y") }}</td>
                <td style="border: 1px solid black">{{ $object->approver ? $object->approver->fullname : '' }}</td>
                <td style="border: 1px solid black">{{  $object->approved_time  ?\Carbon\Carbon::parse($object->approved_time)->format("d/m/Y") : '' }}</td>
                <td style="border: 1px solid black">
                    @if ($object->status == 1)
                        Đã duyệt
                    @elseif ($object->status == 2)
                        Chờ duyệt
                    @elseif ($object->status == 3)
                        Đang tạo
                    @elseif ($object->status == 0)
                        Đã hủy
                    @endif
                </td>
            </tr>
            @endforeach
        </table>
    </body>
</html>
