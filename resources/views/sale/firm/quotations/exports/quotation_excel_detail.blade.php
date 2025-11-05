<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
</head>
<body>
<table style="width:100%">
    <tr>
        <td colspan="9"><img alt="" width="870" src="{{safeImage($data['HEADER'])}}"/></td>
    </tr>
    <tr>
        <td colspan="9" style="font-weight: bold; vertical-align: center; font-size: 15px; text-align: center">BÁO GIÁ HÀNG HÓA</td>
    </tr>
    <tr>
        <td colspan="9" style="vertical-align: center; text-align: center"><i>No: {{$data['SO_BAO_GIA']}}</i></td>
    </tr>
    <tr>
        <td colspan="2" style="font-weight: bold">Kính gửi (Ông/Bà):</td>
        <td colspan="2">{{$data['TEN_KHACH_HANG']}}</td>
    </tr>
    <tr>
        <td colspan="2" style="font-weight: bold">Tên đơn vị:</td>
        <td colspan="2">{{$data['TEN_DON_VI']}}</td>
    </tr>
    <tr>
        <td rowspan="2" colspan="2" style="font-weight: bold; vertical-align: center;">Địa chỉ:</td>
        <td rowspan="2" colspan="2" style="vertical-align: center; word-wrap: break-word">{{$data['DIA_CHI']}}</td>
    </tr>

    <tr>
        <td colspan="9" style="height: 35px; vertical-align: center;">
        </td>
    </tr>

    <tr>
        <td colspan="9" style="height: 35px; vertical-align: center;">
            <strong><i>Như thông tin đã trao đổi giữa 2 bên, nhu cầu của khách hàng là:</i></strong>
        </td>
    </tr>

    @if($data['ROW_NHU_CAU_KH'])
        <tr>
            <td colspan="9" rowspan="{{$data['ROW_NHU_CAU_KH']}}" style="height: 35px; vertical-align: center;">
                <strong>{!! $data['NHU_CAU_KH'] . $data['GHI_CHU_KH'] !!}</strong>
            </td>
        </tr>
    @endif

    <tr>
        <td colspan="9" style="height: 35px; vertical-align: center;">
        </td>
    </tr>

    <tr>
        <td colspan="9" style="height: 35px; vertical-align: center;">
            <strong><i>Chúng tôi xin gửi đến quý khách hàng báo giá thiết bị hàng hóa và dịch vụ như sau:</i></strong>
        </td>
    </tr>

    {{--    <tr>--}}
    {{--        <td></td>--}}
    {{--        <td style="width: 10px"></td>--}}
    {{--        <td style="width: 30px"></td>--}}
    {{--    </tr>--}}
    {{--    <tr>--}}
    {{--        <td colspan="4"></td>--}}
    {{--        <td colspan="2"><strong>Tổng thành tiền:</strong></td>--}}
    {{--        <td colspan="3" style="text-align: right">{{formatCurrency($sum['TONG_THANH_TIEN'])}}</td>--}}
    {{--    </tr>--}}

    {{--    <tr>--}}
    {{--        <td colspan="4"></td>--}}
    {{--        <td colspan="2"><strong>Thuế VAT:</strong></td>--}}
    {{--        <td colspan="3" style="text-align: right">{{formatCurrency($sum['TONG_THUE'])}}</td>--}}
    {{--    </tr>--}}
    {{--    <tr>--}}
    {{--        <td colspan="4"></td>--}}
    {{--        <td colspan="2"><strong>Thành tiền:</strong></td>--}}
    {{--        <td colspan="3" style="text-align: right">{{formatCurrency($sum['THANH_TIEN'])}}</td>--}}
    {{--    </tr>--}}
    {{--    <tr>--}}
    {{--        <td colspan="4"></td>--}}
    {{--        <td colspan="2"><strong>Bằng chữ:</strong></td>--}}
    {{--        <td colspan="3" rowspan="2" style="text-align: right; word-wrap: break-word; vertical-align: top">{{($sum['BANG_CHU'])}} đồng</td>--}}
    {{--    </tr>--}}


</table>

{!! $data['PRODUCT_TAB_1'] !!}

<table style="width: 100%">
    <tr>
        <td colspan="9">
            <u><strong>Địa chỉ giao hàng: {{$data['DIA_CHI_GIAO_HANG']}}</strong></u>
        </td>
    </tr>

    <tr>
        <?php
        $footer = str_replace('{{VAT_NOTE}}', $data['VAT_NOTE'], $data['DIEU_KHOAN_BAO_GIA']);
        $footer_last = str_replace('{{VAN_CHUYEN_NOTE}}', $data['VAN_CHUYEN_NOTE'], $footer);
        ?>
        <td colspan="9">
            <pre>
                {!! ($footer_last)   !!}
            </pre>

        </td>
    </tr>
    <tr>
        <td colspan="9"><strong>Quý khách cần biết thêm chi tiết hoặc để được tư vấn kỹ hơn xin đừng ngần ngại liên hệ với tôi.</strong></td>
    </tr>

    <tr>
        <td></td>
        <td style="text-align:center" colspan="2">

        </td>
        <td colspan="3"></td>
        <td style="text-align:center" colspan="3">
            <strong>Đại diện kinh doanh</strong>
        </td>
    </tr>
    <tr>
        <td></td>
        <td colspan="2"></td>
        <td colspan="3"></td>
        <td style="height: 35px" colspan="3">
        </td>
    </tr>
    <tr>
        <td></td>
        <td style="text-align:center; font-weight: bold" colspan="2">

        </td>
        <td colspan="3"></td>
        <td style="text-align:center; font-weight: bold" colspan="3">
        </td>
    </tr>
    <tr>
        <td></td>
        <td style="text-align:center; font-weight: bold" colspan="2">

        </td>
        <td colspan="3"></td>
        <td style="text-align:center" colspan="3">
        </td>
    </tr>

    <tr>

    </tr>
</table>


</body>
</html>
