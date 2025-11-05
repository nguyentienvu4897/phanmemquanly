<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css"/>
</head>
<body>
<div>

    <table style="width:100%">
        <tr>
            <td colspan="9"></td>
        </tr>
        <tr>
            <td colspan="9" style="font-weight: bold; vertical-align: center; font-size: 15px; text-align: center">PHIẾU CHI TIỀN
            </td>
        </tr>
        <tr>
            <td colspan="9" style="vertical-align: center; text-align: center"><i>Ngày {{$data['NGAY']}}
                    Tháng {{$data['THANG']}} Năm {{$data['NAM']}}</i></td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold">Họ và tên người nhận tiền:</td>
            <td colspan="2">{{$data['NGUOI_NHAN_TIEN']}}</td>

            <td colspan="2" style="font-weight: bold">Phòng ban:</td>
            <td colspan="2">{{$data['PHONG_BAN']}}</td>
        </tr>

        <tr>
            <td colspan="2" style="font-weight: bold">Lý do chi:</td>
            <td colspan="2">{{$data['LY_DO_CHI']}}</td>

            <td colspan="2" style="font-weight: bold">Số tiền thực chi:</td>
            <td colspan="2">{{ $data['LY_DO_CHI']}} </td>
        </tr>

        <tr>
            <td colspan="2" style="font-weight: bold">Bằng chữ:</td>
            <td colspan="2">{{$data['BANG_CHU']}}</td>
        </tr>
    </table>
</div>

<div>

    <table style="width:100%">
        <tr>
            <td colspan="9"></td>
        </tr>
        <tr>
            <td colspan="9" style="font-weight: bold; vertical-align: center; font-size: 12px; text-align: center">BẢNG KÊ CHI TIẾT SỐ TIỀN CHI

            </td>
        </tr>
        <tr>
            <td colspan="9" style="vertical-align: center; text-align: center">
                <i>Số phiếu: {{$data['SO_PHIEU']}}</i>
            </td>
        </tr>
    </table>



</div>

<div>

    {!! $data['BANG_KE_CHI_TIET_SO_TIEN_CHI'] !!}

</div>


<div>

    <table style="width:100%">
        <tr>
            <td colspan="9"></td>
        </tr>
        <tr>
            <td colspan="9" style="font-weight: bold; vertical-align: center; font-size: 12px; text-align: center">BẢNG KÊ CHI TIẾT THEO VỤ VIỆC


            </td>
        </tr>
        <tr>
            <td colspan="9" style="vertical-align: center; text-align: center"><i>Số phiếu: {{$data['SO_PHIEU']}}
                </i></td>
        </tr>
    </table>



</div>

<div>

    {!! $data['BANG_KE_CHI_TIET_THEO_VU_VIEC'] !!}

</div>
</body>
</html>
