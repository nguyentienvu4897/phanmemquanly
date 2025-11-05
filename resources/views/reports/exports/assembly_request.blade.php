<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>
<table class="table" style="width:100%">
    <thead>
    <tr class="">
        <td colspan="7" style="text-align: center"><img alt="" width="890" src="{{safeImage($data['HEADER'])}}"/>
        </td>
    </tr>
    <tr class="">
        <td colspan="7" style="text-align: center; font-weight: bold; font-size: 20px">PHIẾU YÊU CẦU LẮP ĐẶT BÀN GIAO
        </td>
    </tr>
    <tr class="">
        <td colspan="7" style="text-align: center; font-size: 10px">Số phiếu: {{ $data['SO_PHIEU'] }}
        </td>
    </tr>
    <tr class="">
        <td colspan="7" style="text-align: center; font-size: 10px">Ngày: {{ $data['DATE'] }}
        </td>
    </tr>
    <tr></tr>
    <tr></tr>
    <tr class="">
        <td colspan="1" style="vertical-align: center; font-weight: bold; word-wrap: break-word;">Khách hàng: </td>
        <td colspan="6" style="vertical-align: center; word-wrap: break-word;">{{ $data['KHACH_HANG'] }}</td>
    </tr>
    <tr class="">
        <td colspan="1" style="vertical-align: center; font-weight: bold; word-wrap: break-word;">Người liên hệ: </td>
        <td colspan="6" style="vertical-align: center; word-wrap: break-word;"> {{ $data['NGUOI_LIEN_HE'] }}</td>
    </tr>
    <tr class="">
        <td colspan="1" style="vertical-align: center; font-weight: bold; word-wrap: break-word;">Hợp đồng: </td>
        <td colspan="6" style="vertical-align: center; word-wrap: break-word;">{{ $data['HOP_DONG'] }}</td>
    </tr>
    <tr class="">
        <td colspan="1" style="vertical-align: center; font-weight: bold; word-wrap: break-word;">Địa chỉ lắp đặt: </td>
        <td colspan="6" style="vertical-align: center; word-wrap: break-word;"> {{ $data['DIA_CHI_LAP_DAT'] }}</td>
    </tr>
    <tr class="">
        <td colspan="1" style="vertical-align: center; font-weight: bold; word-wrap: break-word;">Thời gian dự kiến: </td>
        <td colspan="6" style="vertical-align: center; word-wrap: break-word;">{{ $data['THOI_GIAN'] }}</td>
    </tr>
    <tr class="">
        <td colspan="1" style="vertical-align: center; font-weight: bold; word-wrap: break-word;">Người yêu cầu: </td>
        <td colspan="6" style="vertical-align: center; word-wrap: break-word;">{{ $data['NGUOI_YEU_CAU'] }}</td>
    </tr>
    <tr class="">
        <td colspan="1" style="vertical-align: center; font-weight: bold; word-wrap: break-word;">Phòng yêu cầu: </td>
        <td colspan="6" style="vertical-align: center; word-wrap: break-word;">{{ $data['PHONG_BAN'] }}</td>
    </tr>
    <tr></tr>
    <tr class="">
        <td colspan="7" style="font-weight: bold; word-wrap: break-word;">Danh sách thiết bị cần lắp đặt, bàn giao</td>
    </tr>
    </thead>
</table>

{!! $data['CHI_TIET'] !!}

<table class="table" style="width:100%">
    <thead>
        <tr></tr>
        <tr></tr>
        <tr>
            <td colspan="2" style="text-align: center;"><b>Người yêu cầu</b></td>
            <td colspan="2" style="text-align: center;"><b>Trưởng phòng yêu cầu</b></td>
            <td colspan="3" style="text-align: center;"><b>Bộ phận yêu cầu</b></td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: center;">(Ký, họ tên)</td>
            <td colspan="2" style="text-align: center;">(Ký, họ tên)</td>
            <td colspan="3" style="text-align: center;">(Ký, họ tên)</td>
        </tr>
    </thead>
</table>
</body>
</html>
