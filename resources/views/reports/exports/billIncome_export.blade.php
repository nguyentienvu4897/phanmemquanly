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
            <td colspan="9" style="font-weight: bold; vertical-align: center; font-size: 15px; text-align: center">PHIẾU THU</td>
        </tr>
        <tr>
            <td colspan="9" style="vertical-align: center; text-align: center"><i>Ngày {{$data['NGAY']}} Tháng {{$data['THANG']}} Năm {{$data['NAM']}}</i></td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold">Người nộp tiền: </td>
            <td colspan="2">{{$data['NGUOI_NOP_TIEN']}}</td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold">Người đề nghị:</td>
            <td colspan="2">{{$data['NGUOI_DE_NGHI']}}</td>
        </tr>

        @if($billIncome->details()->count() == 1)
            @if($billIncome->isTypeCustomer())
            <tr>
                <td colspan="2" style="font-weight: bold">Khách hàng:</td>
                <td colspan="2">{{$data['KHACH_HANG']}}</td>
            </tr>
            @else
                <tr>
                    <td colspan="2" style="font-weight: bold">Nhà cung cấp:</td>
                    <td colspan="2">{{$data['NHA_CUNG_CAP']}}</td>
                </tr>
            @endif
            <tr>
                <td colspan="2" style="font-weight: bold">Số hóa đơn/Hợp đồng:</td>
                <td colspan="2">{{$data['DON_HANG_HOP_DONG']}}</td>
            </tr>

                <tr>
                    <td colspan="2" style="font-weight: bold">Số tiền:</td>
                    <td colspan="2">{{$data['SO_TIEN']}}</td>
                </tr>
        @endif
        <tr>
            <td colspan="2" style="font-weight: bold;">Phòng ban: </td>
            <td colspan="2" >{{$data['PHONG_BAN']}}</td>
        </tr>

        <tr>
            <td colspan="2" style="font-weight: bold">Lý do thu:</td>
            <td colspan="2">{{$data['LY_DO_THU']}}</td>
        </tr>
    </table>
</div>

<div>
    @if($billIncome->details()->count() > 1)
        {!! $data['CHI_TIET'] !!}
    @endif
    <p><span style="font-family:Times New Roman,serif; font-size:16px"><em><strong>Bằng chữ</strong>:.............................................................................................................................................................................</em> </span></p>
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
