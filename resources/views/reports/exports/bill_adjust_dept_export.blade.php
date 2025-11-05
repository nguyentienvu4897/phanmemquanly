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
            <td colspan="9" style="font-weight: bold; vertical-align: center; font-size: 15px; text-align: center">PHIẾU ĐIỀU CHỈNH CÔNG NỢ</td>
        </tr>
        <tr>
            <td colspan="9" style="vertical-align: center; text-align: center"><i>Ngày {{$data['NGAY']}} Tháng {{$data['THANG']}} Năm {{$data['NAM']}}</i></td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold">Mã phiếu: </td>
            <td colspan="2">{{$data['MA_PHIEU']}}</td>

            <td colspan="2" style="font-weight: bold">Mã phiếu yêu cầu điều chỉnh công nợ: </td>
            <td colspan="2">{{$data['MA_PHIEU_YEU_CAU_DIEU_CHINH']}}</td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold">Người tạo:</td>
            <td colspan="2">{{$data['NGUOI_TAO']}}</td>

            <td colspan="2" style="font-weight: bold">Phòng ban:</td>
            <td colspan="2">{{$data['PHONG_BAN']}}</td>
        </tr>


        <tr>
            <td colspan="2" style="font-weight: bold;">Loại tiền: </td>
            <td colspan="2" >{{$data['LOAI_TIEN']}}</td>

            <td colspan="2" style="font-weight: bold">Diễn giải:</td>
            <td colspan="2">{{$data['DIEN_GIAI']}}</td>
        </tr>

    </table>
</div>

<div>

    {!! $data['CHI_TIET'] !!}

    @if(@$data['TY_GIA'])
        {!! $data['TY_GIA'] !!}
    @endif
    <table style="width:100%">
        <tr>
            <td style="text-align:center" colspan="2">
                <strong>Ban giám đốc</strong>
            </td>
            <td style="text-align:center" colspan="2">
                <strong>Kế toán trưởng</strong>
            </td>
            <td style="text-align:center" colspan="2">
                <strong>Người nộp tiền</strong>
            </td>
            <td style="text-align:center" colspan="2">
                <strong>Người lập phiếu</strong>
            </td>
            <td style="text-align:center" colspan="2">
                <strong>Thủ quỹ</strong>
            </td>
        </tr>
        <tr>
            <td colspan="2"></td>
            <td colspan="2"></td>
            <td colspan="2"></td>
            <td colspan="2"></td>
            <td colspan="2"></td>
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
    </table>

</div>
</body>
</html>
