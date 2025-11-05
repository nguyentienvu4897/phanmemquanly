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
        <td><b>Người nhận</b></td>
        <td colspan="{{ $data['COLSPAN'] ? $data['COLSPAN'] / 2 - 1 : 5 }}">{{$data['NGUOI_NHAN']}}</td>
        <td><b>Khách hàng nhận</b></td>
        <td colspan="{{ $data['COLSPAN'] ? $data['COLSPAN'] / 2 - 1 : 5 }}">{{$data['KHACH_HANG_NHAN']}}</td>
    </tr>
    <tr class="">
        <td><b>Hạn giữ</b></td>
        <td colspan="{{ $data['COLSPAN'] ? $data['COLSPAN'] - 1 : 5 }}">{{$data['HAN_GIU']}}</td>
        <td><b>Ghi chú</b></td>
        <td colspan="{{ $data['COLSPAN'] ? $data['COLSPAN'] - 1 : 5 }}">{{$data['GHI_CHU']}}</td>
    </tr>
    @endif
    </thead>
</table>

{!! $data['CHI_TIET'] !!}

<table class="table" style="width:100%">
    <thead>
        <tr></tr>
        <tr></tr>
        @if (isset($data['TYPE']) && $data['TYPE'] == 'detail')
            @php
                $colspan = $data['COLSPAN'] / 4;
            @endphp
            <tr>
                <td colspan="{{ $colspan }}" style="text-align: center;"></td>
                <td colspan="{{ $colspan }}" style="text-align: center;"></td>
                <td colspan="{{ $colspan }}" style="text-align: center;"></td>
                <td colspan="{{ $colspan }}" style="text-align: center;">Ngày...Tháng...Năm...</td>
            </tr>
            <tr>
                <td colspan="{{ $colspan }}" style="text-align: center; font-weight: bold;"><b>Kế toán</b></td>
                <td colspan="{{ $colspan }}" style="text-align: center; font-weight: bold;"><b>Ban giám đốc</b></td>
                <td colspan="{{ $colspan }}" style="text-align: center; font-weight: bold;"><b>Trưởng phòng nhận</b></td>
                <td colspan="{{ $colspan }}" style="text-align: center; font-weight: bold;"><b>Người lập</b></td>
            </tr>
            <tr>
                <td colspan="{{ $colspan }}" style="text-align: center;">(Ký, họ tên)</td>
                <td colspan="{{ $colspan }}" style="text-align: center;">(Ký, họ tên)</td>
                <td colspan="{{ $colspan }}" style="text-align: center;">(Ký, họ tên)</td>
                <td colspan="{{ $colspan }}" style="text-align: center;">(Ký, họ tên)</td>
            </tr>
        @else
            @php
                $colspan = $data['COLSPAN'] / 2;
            @endphp
            <tr>
                <td colspan="{{ $colspan }}" style="text-align: center;"></td>
                <td colspan="{{ $colspan }}" style="text-align: center;">Ngày...Tháng...Năm...</td>
            </tr>
            <tr>
                <td colspan="{{ $colspan }}" style="text-align: center;"></td>
                <td colspan="{{ $colspan }}" style="text-align: center; font-weight: bold;"><b>Người lập</b></td>
            </tr>
            <tr>
                <td colspan="{{ $colspan }}" style="text-align: center;"></td>
                <td colspan="{{ $colspan }}" style="text-align: center;">(Ký, họ tên)</td>
            </tr>
        @endif
    </thead>
</table>
</body>
</html>
