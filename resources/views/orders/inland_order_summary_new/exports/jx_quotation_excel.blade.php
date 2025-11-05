<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <table style="width:100%">
            <tr>
                <td colspan="8"><img alt="" width="640" src="{{safeImage($data['HEADER'])}}"/></td>
            </tr>
            <tr>
              <td colspan="8" style="text-align: left"><b>{{ $data['TEN_CONG_TY'] }}</b></td>
            </tr>
            <tr>
              <td colspan="8" style="text-align: left"><b>Địa chỉ: {{ excelSafe($data['DIA_CHI_CONG_TY']) }}</b></td>
            </tr>
            <tr>
              <td colspan="8" style="text-align: left"><b>Tel: {{ $data['DIEN_THOAI_CONG_TY'] }}</b></td>
            </tr>
            <tr>
                <td colspan="8" style="text-align: center"><b>PURCHASE ORDER</b></td>
            </tr>
            <tr>
              <td colspan="8" style="text-align: center"><b>ĐƠN HÀNG</b></td>
            </tr>
            <tr>
              <td colspan="8" style="text-align: center"></td>
            </tr>
            <tr>
                <td colspan="8" style="text-align: left">DATE/Ngày: {{ $data['DATE'] }}</td>
            </tr>
            <tr>
              <td colspan="8" style="text-align: left"><b>PURCHASE ORDER NO/ Số PO: {{ $data['SO_DON_HANG'] }}</b></td>
            </tr>
            <tr>
              <td colspan="8" style="text-align: left"><b>DELIVERY TO/ Địa điểm giao hàng: {{ excelSafe($data['DIA_CHI_CONG_TY']) }}</b></td>
            </tr>
            <tr>
                <td colspan="8"></td>
            </tr>
            <tr>
                <td colspan="4"><b>SUPPLIER/ NHÀ CUNG CẤP:</b></td>
                <td colspan="4"><b>DISTRIBUTOR/ NHÀ PHÂN PHỐI:</b></td>
            </tr>
            <tr>
              <td colspan="4"><b>{{excelSafe($data['TEN_NCC'])}}</b></td>
              <td colspan="4"><b>{{excelSafe($data['TEN_CONG_TY'])}}</b></td>
            </tr>
            <tr>
              <td colspan="4">{{excelSafe($data['DIA_CHI_NCC'])}}</td>
              <td colspan="4">{{excelSafe($data['DIA_CHI_CONG_TY'])}}</td>
            </tr>
            <tr>
              <td colspan="4">Attn/Người liên hệ:{{excelSafe($data['LIEN_HE'])}}</td>
              <td colspan="4">Attn/Người liên hệ: Ms.Hương - GĐ phòng KD (0938490123)</td>
            </tr>
            <tr>
              <td colspan="4">Tel: {{excelSafe($data['DIEN_THOAI_NCC'])}}</td>
              <td colspan="4">Tel: {{excelSafe($data['DIEN_THOAI_CONG_TY'])}}</td>
            </tr>
            <tr>
              <td colspan="4">Fax: {{excelSafe($data['FAX'])}}</td>
              <td colspan="4">Fax: {{excelSafe($data['COMPANY_FAX'])}}</td>
            </tr>
            <tr>
              <td colspan="4">Tax Code/ Mã số thuế: {{excelSafe($data['MST_NCC'])}}</td>
              <td colspan="4">Tax Code/ Mã số thuế: {{excelSafe($data['MST_CONG_TY'])}}</td>
            </tr>
            <tr>
              <td colspan="4">Bank account/ Tài khoản: {{excelSafe($data['STK_NCC'])}}</td>
              <td colspan="4">Bank account/ Tài khoản:</td>
            </tr>
            <tr>
              <td colspan="4">Account name/ Tên tài khoản: {{excelSafe($data['TEN_TK_NCC'])}}</td>
              <td colspan="4">Account name/ Tên tài khoản:</td>
            </tr>
            <tr>
              <td colspan="4">Bank name/ Tên ngân hàng: {{excelSafe($data['NGAN_HANG_NCC'])}}</td>
              <td colspan="4">Bank name/ Tên ngân hàng:</td>
            </tr>
            <tr>
              <td colspan="8"></td>
            </tr>
            <tr>
              <td colspan="8">Dear Supplier/ Kính gửi Quý Công ty,</td>
            </tr>
            <tr>
              <td colspan="8">We would like to order the following goods/ Chúng tôi xin đặt lô hàng như sau :</td>
            </tr>
            <tr>
              <td colspan="8"></td>
            </tr>
            <tr>
                <td style="text-align: center; border: 1px solid black"><b>No<br>STT</b></td>
                <td style="text-align: center; border: 1px solid black"><b>PRODUCT NAME<br>Tên sản phẩm</b></td>
                <td style="text-align: center; border: 1px solid black"><b>PRODUCT CODE<br>Mã sản phẩm</b></td>
                <td style="text-align: center; border: 1px solid black"><b>PACKAGE<br>Cung cách đóng gói</b></td>
                <td style="text-align: center; border: 1px solid black"><b>QUANTITY<br>Số lượng</b></td>
                <td style="text-align: center; border: 1px solid black"><b>PRICE/CTN<br>Đơn giá(VNĐ)</b></td>
                <td style="text-align: center; border: 1px solid black"><b>TOTAL AMOUNT<br>Thành tiền(VNĐ)</b></td>
                <td style="text-align: center; border: 1px solid black"><b>Remark/ Expected arrival<br>Ghi chú/ Ngày mong muốn nhận hàng</b></td>
            </tr>
            @php
              $total = 0;
              $qty_total = 0;
            @endphp

            @foreach($data['DS_HANG'] as $index => $product)
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 96px">{{ $index + 1 }}</td>
                    <td style="border: 1px solid black; width: 220px">{{ excelSafe($product->product_name) }}</td>
                    <td style="border: 1px solid black; width: 220px">{{ excelSafe($product->code) }}</td>
                    <td style="text-align: center; border: 1px solid black; width: 220px">{{ excelSafe($product->unit_name) }}</td>
                    <td style="text-align: center; border: 1px solid black; width: 220px">{{ formatCurrency($product->total_qty) }}</td>
                    <td style="text-align: right; border: 1px solid black; width: 220px">{{ formatCurrency($product->price) }}</td>
                    <td style="text-align: right; border: 1px solid black; width: 220px">{{ formatCurrency($product->total_qty * $product->price) }}</td>
                    <td style="border: 1px solid black; width: 220px"></td>
                </tr>
                @php
                  $total += $product->total_qty * $product->price;
                  $qty_total += $product->total_qty;
                @endphp
            @endforeach
            @php
              $vat_amount = $data['vat'] * $total / 100;
              $total_amount = $total + $vat_amount;
            @endphp
            <tr>
              <td style="text-align: center; border: 1px solid black;" colspan="4">TOTAL/ TỔNG</td>
              <td style="text-align: center; border: 1px solid black;">{{ formatCurrency($qty_total) }}</td>
              <td></td>
              <td style="text-align: right; border: 1px solid black;">{{ formatCurrency($total) }}</td>
              <td style="text-align: center; border: 1px solid black;"></td>
            </tr>
            <tr>
              <td style="text-align: center; border: 1px solid black;" colspan="4">VAT ({{ $data['vat'] }}%)</td>
              <td></td>
              <td></td>
              <td style="text-align: right; border: 1px solid black;">{{ formatCurrency($vat_amount) }}</td>
              <td style="text-align: center; border: 1px solid black;"></td>
            </tr>
            <tr>
              <td style="text-align: center; border: 1px solid black;" colspan="4">Tổng số tiền phải thanh toán (VAT)</td>
              <td></td>
              <td></td>
              <td style="text-align: right; border: 1px solid black;">{{ formatCurrency($total_amount) }}</td>
              <td style="text-align: center; border: 1px solid black;"></td>
            </tr>
            <tr>
              <td colspan="8"></td>
            </tr>
            <tr>
              <td colspan="8"><b>The above price is in VND,  included Environment tax and  excluded Value added tax/ Đơn giá trên tính theo VND, đã bao gồm thuế môi trường, chưa bao gồm thuế Giá trị gia tăng.</b></td>
            </tr>
            <tr>
              <td colspan="8">REMARK/ GHI CHÚ:</td>
            </tr>
            <tr>
              <td colspan="8"></td>
            </tr>
            <tr>
              <td colspan="4">Distributor/ Nhà phân phối</td>
              <td colspan="4"><b>{{ excelSafe('JX Nippon Oil & Energy Vietnam') }}</b></td>
            </tr>
            <tr>
              <td colspan="4">Confirmed by/ Xác nhận:</td>
              <td colspan="4">Confirmed by/ Xác nhận:</td>
            </tr>
            <tr>
              <td colspan="4"></td>
              <td colspan="2">Marketing PIC  </td>
              <td colspan="2">  Logistic PIC</td>
            </tr>
            <tr>
              <td colspan="4"></td>
              <td colspan="2"></td>
              <td colspan="2">Delivery date/</td>
            </tr>
            <tr>
              <td colspan="4">Distributor PIC</td>
              <td colspan="2"> </td>
              <td colspan="2"> Ngày giao hàng: </td>
            </tr>
            <tr>
              <td colspan="4"> Date/ Ngày ký: </td>
              <td colspan="2">  Date/ Ngày ký:  </td>
              <td colspan="2"> Date/ Ngày ký:    </td>
            </tr>
        </table>
    </body>
</html>
