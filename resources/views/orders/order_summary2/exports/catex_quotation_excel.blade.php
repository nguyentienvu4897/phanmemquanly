<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <table style="width:100%">
            <tr>
                <td colspan="11"><img alt="" width="640" src="{{safeImage($data['HEADER'])}}"/></td>
            </tr>
            <tr>
                <td colspan="11" style="text-align: center"><b>No: {{ $data['SO_DON_HANG'] }}</b></td>
            </tr>
            <tr>
                <td colspan="11" style="text-align: center">{{ $data['NGAY'] }}</td>
            </tr>
            <tr>
                <td colspan="11"></td>
            </tr>
            <tr>
                <td colspan="2"><b>Tên khách hàng (Customer's name):</b></td><td colspan="9"> {{$data['TEN_CONG_TY']}}</td>
            </tr>
            <tr>
                <td colspan="2"><b>Địa chỉ (Address):</b></td><td colspan="9"> {{$data['DIA_CHI_CONG_TY']}}</td>
            </tr>
            <tr>
              <td colspan="2"><b>Mã khách hàng (Customer's code):</b></td><td colspan="9"></td>
            </tr>
            <tr>
              <td colspan="2"><b>Ngày dự định lấy hàng (ETA):</b></td><td colspan="9"></td>
            </tr>
            <tr>
              <td colspan="2"><b>Địa điểm giao hàng:</b></td><td colspan="9"> {{excelSafe($data['DIA_DIEM_GIAO_HANG'] ?? '')}}</td>
            </tr>
            <tr>
                <td colspan="2"><b>Số đơn hàng (PO No):</b></td>
                <td> {{excelSafe($data['SO_DON_HANG'])}}</td>
                <td colspan="2"><b>Loại đơn hàng:</b></td>
                <td colspan="6">{{excelSafe($data['LOAI_DON_HANG'] ?? '')}}</td>
            </tr>
            <tr>
              <td colspan="11"><b>ĐƠN HÀNG XIN DUYỆT CHO: Khách hàng XXX </b></td>
            </tr>
            <tr>
              <td colspan="11"><b>Chú ý (Note): {{excelSafe($data['NOTE'] ?? '')}} (Ưu tiên hàng khuyến mại xuất trước)</b></td>
            </tr>
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>STT</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>TÊN HÀNG HÓA</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>LOẠI BAO BÌ</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>ĐƠN VỊ TÍNH</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black" colspan="2"><b>SỐ LƯỢNG</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>GIÁ BÁN</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>THÀNH TIỀN</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black" colspan="2"><b>KHUYẾN MẠI THƯỜNG
                  Free oil</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>Code Sp</b></td>
            </tr>
            <tr>
              <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black;"><b></b></td>
              <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>COMMODITY</b></td>
              <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>PACKAGING</b></td>
              <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>UOM</b></td>
              <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>QTY/pack</b></td>
              <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>QTY/Litre or KG</b></td>
              <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>SELLING PRICE</b></td>
              <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>AMOUNT</b></td>
              <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>Lít Litre</b></td>
              <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>Thùng Carton</b></td>
              <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>(SAP)</b></td>
            </tr>
            @php
              $total = 0;
              $qty_total = 0;
              $qty_base_total = 0;
            @endphp
            @foreach($data['DS_HANG'] as $index => $product)
                @php
                  $unit_coefficient = App\Product::getUnitCoefficient($product->product_id, $product->unit_id);
                @endphp
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 93px">{{ $index + 1 }}</td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width: 220px">{{ excelSafe($product->product_name) }}</td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">{{ excelSafe($product->unit_name) }}</td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">{{ excelSafe($product->product->base_unit->name) }}</td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black;">{{ formatCurrency($product->total_qty) }}</td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black;">{{ formatCurrency($product->total_qty * $unit_coefficient) }}</td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">{{ formatCurrency($product->price) }}</td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">{{ formatCurrency($product->total_qty * $product->price) }}</td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;"></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;"></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width: 220px">{{ excelSafe($product->code) }}</td>
                </tr>
                @php
                  $total += $product->total_qty * $product->price;
                  $qty_total += $product->total_qty;
                  $qty_base_total += $product->total_qty * $unit_coefficient;
                @endphp
            @endforeach
            @php
              $vat_amount = ($data['vat'] ?? 0) * $total / 100;
              $total_amount = $total + $vat_amount;
            @endphp
            <tr>
              <td style="text-align: center; border: 1px solid black;" colspan="4">TỔNG CỘNG (TOTAL)</td>
              <td style="text-align: center; border: 1px solid black;">{{ formatCurrency($qty_total) }}</td>
              <td style="text-align: center; border: 1px solid black;">{{ formatCurrency($qty_base_total) }}</td>
              <td style="text-align: right; border: 1px solid black;"></td>
              <td style="text-align: right; border: 1px solid black;">{{ formatCurrency($total) }}</td>
              <td style="text-align: center; border: 1px solid black;"></td>
              <td style="text-align: center; border: 1px solid black;"></td>
              <td style="text-align: center; border: 1px solid black;"></td>
            </tr>
            <tr>
              <td style="text-align: center; border: 1px solid black;" colspan="4">VAT ({{ $data['vat'] ?? 0 }}%)</td>
              <td style="text-align: right; border: 1px solid black;"></td>
              <td style="text-align: right; border: 1px solid black;"></td>
              <td style="text-align: right; border: 1px solid black;"></td>
              <td style="text-align: right; border: 1px solid black;">{{ formatCurrency($vat_amount) }}</td>
              <td style="text-align: center; border: 1px solid black;"></td>
              <td style="text-align: center; border: 1px solid black;"></td>
              <td style="text-align: center; border: 1px solid black;"></td>
            </tr>
            <tr>
              <td style="text-align: center; border: 1px solid black;" colspan="4">Tổng số tiền phải thanh toán (VAT)</td>
              <td style="text-align: right; border: 1px solid black;"></td>
              <td style="text-align: right; border: 1px solid black;"></td>
              <td style="text-align: right; border: 1px solid black;"></td>
              <td style="text-align: right; border: 1px solid black;">{{ formatCurrency($total_amount) }}</td>
              <td style="text-align: center; border: 1px solid black;"></td>
              <td style="text-align: center; border: 1px solid black;"></td>
              <td style="text-align: center; border: 1px solid black;"></td>
            </tr>
            <tr>
                <td colspan="11">ỦY QUYỀN NHẬN HÀNG</td>
            </tr>
            <tr>
              <td colspan="11">Chúng tôi theo đây ủy quyền cho Ông/Bà: XXX số CMT 123456789 cấp ngày DD/MM/YYYY CA …..</td>
            </tr>
            <tr>
              <td colspan="11">Ông/Bà XYZ  số CMT 987654321 Cấp ngày: DD/MM/YYYY Tại: ………….,đến kho của Cty TNHH Dầu nhờn Chevron tại: ………………..(Hưng Yên/Hải Phòng/Đà Nẵng/Bình Dương)</td>
            </tr>
            <tr>
              <td colspan="11">Để nhận số hàng chi tiết theo đơn đặt hàng trên, thay mặt chúng tôi ký và nhận bản chính Hóa đơn mua hàng.</td>
            </tr>
            <tr>
              <td colspan="11">Chúng tôi xác nhận rằng số lượng hàng nêu trên sau khi được giao cho Ông/Bà : ... sẽ thuộc phạm vi trách nhiệm của Công ty/Doanh nghiệp chúng tôi.</td>
            </tr>
        </table>
    </body>
</html>
