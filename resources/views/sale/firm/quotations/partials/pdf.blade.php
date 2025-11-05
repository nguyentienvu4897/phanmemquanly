<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
</head>
<body>

<table class="no-border" style="width:100%">
    <tbody>
    <tr>
        <td colspan="2"><span style="font-size:20px"><img alt="" data-widget="image" src="{{safeImage($data['HEADER'])}}" style="width:100%" /></span></td>
    </tr>
    <tr>
        <td colspan="2" style="text-align:center">
            <div><span style="font-size:20px"><strong>BÁO GIÁ HÀNG HÓA</strong></span><br />
                <span style="font-size:14px"><em>Số: {{$data['SO_BAO_GIA']}}</em></span></div>
        </td>
    </tr>
    </tbody>
</table>

<p><span style="font-size:18px"><span style="line-height:1"><strong>Kính gửi (ông/bà):</strong> {{$data['TEN_KHACH_HANG']}}</span></span></p>

<p><span style="font-size:18px"><span style="line-height:1"><strong>Tên đơn vị:</strong> {{$data['TEN_DON_VI']}}</span></span></p>

<p><span style="font-size:18px"><span style="line-height:1"><strong>Địa chỉ:</strong> {{$data['DIA_CHI']}}</span></span></p>

<p><span style="font-size:18px"><span style="line-height:1"><strong>Điện thoại/Email:</strong> {{$data['DIEN_THOAI_LIEN_HE']}}/{{$data['EMAIL_LIEN_HE']}}</span></span></p>

<div><span style="font-size:18px"><strong>Như thông tin đã trao đổi giữa hai bên, chúng tôi xin gửi tới quý khách hàng báo giá thiết bị - hàng hoá - vật tư và dịch vụ như sau::</strong></span></div>

<div><br />

{!! $data['CHI_TIET_BAO_GIA'] !!}
</body>
</html>
