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
            <td colspan="9" style="font-weight: bold; vertical-align: center; font-size: 15px; text-align: center">Phiếu hạch toán chuyến xe chở hàng</td>
        </tr>
        <tr>
            <td colspan="6" style="font-weight: bold">Số phiếu: {{$data['SO_PHIEU']}}</td>
            <td colspan="6" style="font-weight: bold">Ngày lập: {{$data['NGAY_LAP']}}</td>
        </tr>
        <tr>
        </tr>
        <tr>
            <td colspan="1" style="font-weight: bold">Số chuyến xe: </td>
            <td colspan="1">{{$data['CHUYEN_XE']}}</td>
        </tr>
        <tr>
            <td colspan="1" style="font-weight: bold">Biển số xe: </td>
            <td colspan="1">{{$data['BSX']}}</td>

            <td colspan="1" style="font-weight: bold">Lái xe: </td>
            <td colspan="1">{{$data['LAI_XE']}}</td>

            <td colspan="1" style="font-weight: bold">SĐT liên hệ: </td>
            <td colspan="1">{{$data['SDT_LX']}}</td>

            <td colspan="1" style="font-weight: bold">Nhà cung cấp: </td>
            <td colspan="1">{{$data['NCC_VAN_CHUYEN']}}</td>
        </tr>
        <tr>
            <td colspan="1" style="font-weight: bold">Dòng xe: </td>
            <td colspan="1">{{$data['DONG_XE_TINH_CUOC']}}</td>

            <td colspan="1" style="font-weight: bold">Tải trọng xe tính cước: </td>
            <td colspan="1">{{$data['TAI_TRONG_XE_TINH_CUOC']}}</td>

            <td colspan="1" style="font-weight: bold">Tuyến đường: </td>
            <td colspan="1">{{$data['TUYEN_DUONG']}}</td>

            <td colspan="1" style="font-weight: bold">Số km 1 chiều: </td>
            <td colspan="1">{{$data['KM_1_CHIEU']}}</td>
        </tr>
        <tr>
            <td colspan="1" style="font-weight: bold">Cước 1 chiều: </td>
            <td colspan="1">{{$data['CUOC_1_CHIEU']}}</td>

            <td colspan="1" style="font-weight: bold">Số km 2 chiều: </td>
            <td colspan="1">{{$data['KM_2_CHIEU']}}</td>

            <td colspan="1" style="font-weight: bold">Số km chốt: </td>
            <td colspan="1">{{$data['KM_CHOT']}}</td>

            <td colspan="1" style="font-weight: bold">Số km bắt đầu tính cước vượt trội: </td>
            <td colspan="1">{{$data['KM_BAT_DAU_TINH_CUOC_VUOT_TROI']}}</td>
        </tr>

        <tr>
            <td colspan="1" style="font-weight: bold">Đơn giá cước vượt trội: </td>
            <td colspan="1">{{$data['CUOC_VUOT_TROI_THUC_TE']}}</td>

            <td colspan="1" style="font-weight: bold">Km vượt trội thực tế: </td>
            <td colspan="1">{{$data['KM_VUOT_TROI_THUC_TE']}}</td>

            <td colspan="1" style="font-weight: bold">Cước vận chuyển theo công thức: </td>
            <td colspan="1">{{$data['CUOC_VAN_CHUYEN_THEO_CONG_THUC']}}</td>

            <td colspan="1" style="font-weight: bold">Chênh lệch: </td>
            <td colspan="1">{{$data['CHENH_LECH']}}</td>
        </tr>

        <tr>
            <td colspan="1" style="font-weight: bold">Cước vận chuyển thực tế: </td>
            <td colspan="1">{{$data['CUOC_VAN_CHUYEN_THUC_TE']}}</td>

            <td colspan="1" style="font-weight: bold">Ghi chú: </td>
            <td colspan="1">{{$data['GHI_CHU']}}</td>
        </tr>

    </table>
</div>

<div>

    {!! $data['CHI_TIET'] !!}

</div>
</body>
</html>
