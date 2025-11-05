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
            <td colspan="{{$data['COLSPAN']}}"><img alt="" width="{{$data['WIDTH']}}" src="{{safeImage($data['HEADER'])}}"/></td>
        </tr>
        <tr>
            <td colspan="{{$data['COLSPAN']}}" style="font-weight: bold; vertical-align: center; font-size: 15px; text-align: center">PHIẾU BÁO HÀNG VỀ</td>
        </tr>
        <tr>
            <td colspan="{{$data['COLSPAN']}}" style="vertical-align: center; text-align: center"><i>Ngày {{$data['NGAY']}} Tháng {{$data['THANG']}} Năm {{$data['NAM']}}</i></td>
        </tr>
        @if ($data['COLSPAN'] > 4)
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; font-weight: bold">Số invoice: </td>
                <td style="vertical-align: center; word-wrap: break-word;">{{$data['SO_INVOICE']}}</td>
                <td style="vertical-align: center; word-wrap: break-word; font-weight: bold">Kho nhập:</td>
                <td style="vertical-align: center; word-wrap: break-word;">{{$data['KHO_NHAN']}}</td>
                <td style="vertical-align: center; word-wrap: break-word; font-weight: bold">Dự kiến về kho:</td>
                <td style="vertical-align: center; word-wrap: break-word;">{{$data['NGAY_DU_KIEN_VE_KHO']}}</td>
                <td style="vertical-align: center; word-wrap: break-word; font-weight: bold">Số Hợp dồng:</td>
                <td style="vertical-align: center; word-wrap: break-word;">{{$data['SO_HOP_DONG']}}</td>
            </tr>
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; font-weight: bold">Người lập: </td>
                <td style="vertical-align: center; word-wrap: break-word;">{{$data['NGUOI_TAO']}}</td>
                <td style="vertical-align: center; word-wrap: break-word; font-weight: bold">Ngày lập:</td>
                <td style="vertical-align: center; word-wrap: break-word;">{{$data['NGAY_TAO']}}</td>
                <td style="vertical-align: center; word-wrap: break-word; font-weight: bold">Ghi chú:</td>
                <td style="vertical-align: center; word-wrap: break-word;">{{$data['GHI_CHU']}}</td>
            </tr>
        @else
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; font-weight: bold">Số invoice: </td>
                <td style="vertical-align: center; word-wrap: break-word;">{{$data['SO_INVOICE']}}</td>
                <td style="vertical-align: center; word-wrap: break-word; font-weight: bold">Kho nhập:</td>
                <td style="vertical-align: center; word-wrap: break-word;">{{$data['KHO_NHAN']}}</td>
            </tr>
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; font-weight: bold">Dự kiến về kho:</td>
                <td style="vertical-align: center; word-wrap: break-word;">{{$data['NGAY_DU_KIEN_VE_KHO']}}</td>
                <td style="vertical-align: center; word-wrap: break-word; font-weight: bold">Số Hợp dồng:</td>
                <td style="vertical-align: center; word-wrap: break-word;">{{$data['SO_HOP_DONG']}}</td>
            </tr>
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; font-weight: bold">Người lập: </td>
                <td style="vertical-align: center; word-wrap: break-word;">{{$data['NGUOI_TAO']}}</td>
                <td style="vertical-align: center; word-wrap: break-word; font-weight: bold">Ngày lập:</td>
                <td style="vertical-align: center; word-wrap: break-word;">{{$data['NGAY_TAO']}}</td>
            </tr>
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; font-weight: bold">Ghi chú:</td>
                <td style="vertical-align: center; word-wrap: break-word;">{{$data['GHI_CHU']}}</td>
            </tr>
        @endif

    </table>
</div>

<div>

        {!! $data['CHI_TIET'] !!}

    <table style="width:100%">
        @php
            $colspan = $data['COLSPAN'] / 2;
        @endphp
        <tr></tr>
        <tr>
            <td style="text-align:center" colspan="{{$colspan}}">
            </td>
            <td style="text-align:center" colspan="{{$colspan}}">
                Ngày .... Tháng .... Năm ....
            </td>
        </tr>
        <tr>
            <td style="text-align:center" colspan="{{$colspan}}">
            </td>
            <td style="text-align:center" colspan="{{$colspan}}">
                <b>Người lập phiếu</b>
            </td>
        </tr>
        <tr>
            <td style="text-align:center" colspan="{{$colspan}}">
            </td>
            <td style="text-align:center" colspan="{{$colspan}}">
                <span style="font-style: italic">(Ký, họ tên)</span>
            </td>
        </tr>
    </table>

</div>
</body>
</html>
