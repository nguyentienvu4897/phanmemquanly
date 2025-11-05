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
        <td colspan="{{ $data['COLSPAN'] ? $data['COLSPAN'] : 6 }}" style="text-align: center"><img alt="" width="{{ $data['WIDTH'] ? $data['WIDTH'] : 1400 }}" src="{{safeImage($data['HEADER'])}}"/>
        </td>
    </tr>
    <tr class="">
        <td colspan="{{ $data['COLSPAN'] ? $data['COLSPAN'] : 6 }}" style="text-align: center; font-weight: bold; font-size: 20px">{{ $data['TITLE'] }}
        </td>
    </tr>
    @if (isset($data['TYPE']) && $data['TYPE'] == 'detail')
    <tr class="">
        <td colspan="{{ $data['COLSPAN'] ? $data['COLSPAN'] : 6 }}" style="text-align: center; font-size: 12px">Số phiếu: {{ $data['SO_PHIEU'] }}
        </td>
    </tr>
    <tr class="">
        <td colspan="{{ $data['COLSPAN'] ? $data['COLSPAN'] : 6 }}" style="text-align: center; font-size: 12px">Ngày lập: {{ $data['NGAY_LAP'] }}
        </td>
    </tr>
    <tr class="">
        <td><b>Nhà cung cấp</b></td>
        <td>{{$data['NHA_CUNG_CAP']}}</td>
        <td><b>Phiếu yêu cầu</b></td>
        <td>{{$data['PHIEU_YEU_CAU']}}</td>
        <td><b>Thương hiệu</b></td>
        <td>{{$data['THUONG_HIEU']}}</td>
    </tr>
    <tr class="">
        <td><b>Hãng sản xuất</b></td>
        <td>{{$data['HANG_SAN_XUAT']}}</td>
        <td><b>Người nhận đơn</b></td>
        <td>{{$data['NGUOI_NHAN_DON']}}</td>
        <td><b>Người yêu cầu</b></td>
        <td>{{$data['NGUOI_YEU_CAU']}}</td>
    </tr>
    <tr class="">
        <td><b>Phòng yêu cầu</b></td>
        <td>{{$data['PHONG_YEU_CAU']}}</td>
        <td><b>Ghi chú</b></td>
        <td colspan="3">{{$data['GHI_CHU']}}</td>
    </tr>
    @endif
    </thead>
</table>

{!! $data['CHI_TIET'] !!}

<table class="table" style="width:100%">
    <thead>
        <tr></tr>
        <tr></tr>
        @php
            $colspan = $data['COLSPAN'] / 2;
        @endphp
        <tr>
            @if (isset($data['TYPE']) && $data['TYPE'] == 'detail')
            <td colspan="{{ $colspan }}" style="text-align: left;"><b>Nội dung thư</b></td>
            @else
            <td colspan="{{ $colspan }}" style="text-align: center;"></td>
            @endif
            <td colspan="{{ $colspan }}" style="text-align: center;">Ngày...Tháng...Năm...</td>
        </tr>
        <tr>
            <td colspan="{{ $colspan }}" style="text-align: center;"><b></b></td>
            <td colspan="{{ $colspan }}" style="text-align: center; font-weight: bold;"><b>Người lập</b></td>
        </tr>
        <tr>
            <td colspan="{{ $colspan }}" style="text-align: center;"></td>
            <td colspan="{{ $colspan }}" style="text-align: center;">(Ký, họ tên)</td>
        </tr>
    </thead>
</table>
</body>
</html>
