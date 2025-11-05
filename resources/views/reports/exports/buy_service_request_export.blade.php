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
        <td colspan="{{ $data['COLSPAN'] ? $data['COLSPAN'] : 6 }}" style="text-align: center; font-weight: bold; font-size: 10px">Số phiếu: {{ $data['SO_PHIEU'] }}
        </td>
    </tr>
    <tr class="">
        <td colspan="{{ $data['COLSPAN'] ? $data['COLSPAN'] : 6 }}" style="text-align: center; font-weight: bold; font-size: 10px">Ngày lập: {{ $data['NGAY_LAP'] }}
        </td>
    </tr>
    <tr></tr>
    <tr></tr>
    <tr class="">
        <td style="font-weight: bold;">Ghi chú</td>
        <td colspan="{{ $data['COLSPAN'] ? $data['COLSPAN'] - 1 : 6 }}">{{ $data['GHI_CHU'] }}</td>
    </tr>
    @endif
    </thead>
</table>

{!! $data['CHI_TIET'] !!}


@if (isset($data['TYPE']) && $data['TYPE'] == 'detail')
<table class="table" style="width:100%">
    @php
        $colspan = $data['COLSPAN'] ? $data['COLSPAN'] / 3 : 3;
    @endphp
    <thead>
    <tr>
        <td></td>
    </tr>
    <tr>
        <td colspan="{{ $colspan }}"></td>
        <td colspan="{{ $colspan }}"></td>
        <td colspan="{{ $colspan }}" style="vertical-align: center; text-align: center;">Ngày .... Tháng .... Năm ....</td>
    </tr>
    <tr>
        <td colspan="{{ $colspan }}" style="vertical-align: center; text-align: center;"><b>Ban kiểm soát</b></td>
        <td colspan="{{ $colspan }}" style="vertical-align: center; text-align: center;"><b>Trưởng phòng</b></td>
        <td colspan="{{ $colspan }}" style="vertical-align: center; text-align: center;"><b>Người lập</b></td>
    </tr>
    <tr>
        <td colspan="{{ $colspan }}" style="vertical-align: center; text-align: center;">(Ký, họ tên)</td>
        <td colspan="{{ $colspan }}" style="vertical-align: center; text-align: center;">(Ký, họ tên)</td>
        <td colspan="{{ $colspan }}" style="vertical-align: center; text-align: center;">(Ký, họ tên)</td>
    </tr>
    <tr></tr>
    <tr></tr>
    <tr></tr>
    <tr></tr>
    <tr>
        <td colspan="{{ $colspan }}" style="vertical-align: center; text-align: center;">{{ $data['BAN_KIEM_SOAT_DUYET'] }}</td>
        <td colspan="{{ $colspan }}" style="vertical-align: center; text-align: center;">{{ $data['TRUONG_PHONG_DUYET'] }}</td>
        <td colspan="{{ $colspan }}" style="vertical-align: center; text-align: center;">{{ $data['NGUOI_LAP'] }}</td>
    </tr>
    <tr>
        <td colspan="{{ $colspan }}" style="vertical-align: center; text-align: center; font-style: italic">{{ $data['BKS_DA_DUYET'] }}</td>
        <td colspan="{{ $colspan }}" style="vertical-align: center; text-align: center; font-style: italic">{{ $data['TP_DA_DUYET'] }}</td>
        <td colspan="{{ $colspan }}" style="vertical-align: center; text-align: center; font-style: italic">Đã ký</td>
    </tr>
    </thead>
</table>
@endif
</body>
</html>
