<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
</head>
<body>
<div>
    <table style="width:100%">
        <tr>
            <td colspan="9"></td>
        </tr>
        <tr>
            <td colspan="9" style="font-weight: bold; vertical-align: center; font-size: 15px; text-align: center">PHIẾU YÊU CẦU ĐẶT HÀNG SỐ: {{$data['SO_PHIEU']}}</td>
        </tr>
        <tr>
            <td colspan="9" style="vertical-align: center; text-align: center"><i>Ngày {{$data['NGAY_LAP']}}</i></td>
        </tr>
        <tr>
            <td colspan="1" style="font-weight: bold">Người đặt hàng: </td>
            <td colspan="1">{{$data['NGUOI_DAT_HANG']}}</td>

            <td colspan="1" style="font-weight: bold">Phòng đặt hàng: </td>
            <td colspan="1">{{$data['PHONG_DAT_HANG']}}</td>

            <td colspan="1" style="font-weight: bold">Công ty tiếp nhận: </td>
            <td colspan="2">{{$data['CONG_TY_TIEP_NHAN']}}</td>

            <td colspan="1" style="font-weight: bold">Người nhận đơn: </td>
            <td colspan="1">{{$data['NGUOI_NHAN_DON']}}</td>
        </tr>
        <tr>
            <td colspan="1" style="font-weight: bold">Thương hiệu: </td>
            <td colspan="1">{{$data['THUONG_HIEU']}}</td>

            <td colspan="1" style="font-weight: bold">Hãng sản xuất: </td>
            <td colspan="1">{{$data['HANG_SX']}}</td>

            <td colspan="1" style="font-weight: bold">Ngày nhận đơn: </td>
            <td colspan="2">{{$data['NGAY_LAP']}}</td>

            <td colspan="1" style="font-weight: bold">Ngày duyệt đơn: </td>
            <td colspan="1"></td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold">Ghi chú: </td>
            <td colspan="2">{{$data['GHI_CHU']}}</td>

        </tr>
    </table>
</div>

<div>

    {!! $data['CHI_TIET'] !!}

</div>
</body>
</html>
