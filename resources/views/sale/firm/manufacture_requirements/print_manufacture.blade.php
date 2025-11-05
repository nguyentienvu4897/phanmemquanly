<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ asset('lib/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('css/pdf.css') }}" rel="stylesheet" type="text/css" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@500&family=Roboto:wght@500&display=swap" rel="stylesheet">
        <style media="print">
            @page {
                size: landscape;
            }
            #content {
                padding: 15mm;
            }
        </style>
        <style>
            body {
                background-color: #eee;
                font-family: 'Times New Roman', sans-serif;
                margin:0;
                padding:0;
            }
            .result {
                font-family: 'Times New Roman', serif;
            }
            #print {
                position: fixed;
            }
            #content {
                width: 297mm;
                padding: 15mm;
                border: 1px #D3D3D3 solid;
                border-radius: 0px;
                background: white;
                box-shadow: 0 0 0px rgba(0, 0, 0, 0.1);
            }
            hr {
                border-top: 1px solid rgba(0,0,0);
            }

            .highlighted {
                background-color:#999;
             }

        </style>
        <script>
            function printPDF() {
                var printWindow = window.open('', 'Tân Phát', 'height=1600,width=920');
                printWindow.document.write('<!DOCTYPE html><html><head>');
                printWindow.document.write(`<title></title>`);
                printWindow.document.write(`<link href="{{ asset('lib/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" /><link href="{{ asset('css/pdf.css') }}" rel="stylesheet" type="text/css" />`);
                printWindow.document.write(`
                <style>
                    @page {
                        size: landscape;
                    }

                    body {
                        margin: 0px;
                        font-family: 'Roboto', sans-serif;
                    }

                    table, tr, td, th, tbody, thead, tfoot {
                        page-break-inside: auto !important;
                    }

                    .MsoBodyTextIndent {
                        margin-right: 0!important;
                    }

                    hr {
                        border-top: 1px solid rgba(0,0,0);
                    }

                    .result {
                        font-family: 'Roboto Slab', serif;
                    }

                </style>
                `);
                printWindow.document.write('</head><body >');
                printWindow.document.write(document.getElementById('content').outerHTML);
                printWindow.document.write('</body></html>');
                printWindow.document.close();
                printWindow.onload = function() {
                    printWindow.print();
                }
            }
        </script>
    </head>
    <body>
        <button onclick="printPDF()" style="padding: 0px 10px; margin-top: 10px; margin-left: 10px" class="d-print-none" id="print">In</button>
        <div style="display: flex; justify-content: center">
            <div id="content">
                <div style="width: 100%; padding: 10px; font-size: 12px;">
                    {!!$template!!}
                    </div>

                    <div style="display: flex;border: 2px solid #000;">
                        <div style="width: 50%; border-right: 2px solid #000;">
                            <div style="border-bottom: 2px solid #000;align-items: center;display: flex;flex-direction: column;">
                                <h4>PHIẾU ĐẶT HÀNG</h4>
                                <p style="font-size:12px; font-style: italic;">(Liên 1: Gửi về Lab Detec theo mẫu)</p>
                            </div>
                            <div style="align-items: center;display: flex;flex-direction: column;">
                                <h4>THÔNG TIN PHÒNG KHÁM/ BỆNH NHÂN</h4>
                                <p style="font-size:12px; font-style: italic;">(Cần đầy đủ và chính xác để lên thông tin thẻ bảo hành)</p>
                            </div>
                            <div style="padding: 0px 12px;font-size: 12px;display: flex;flex-wrap: wrap;">
                                <div style="width:50%;">Tên bác sĩ: {!! $data['docter_name'] ? $data['docter_name'] : '................................................'  !!}</div>
                                <div>SĐT: {{ $data['docter_phone'] ? $data['docter_phone'] : '.................................................'  }}</div>
                            </div>

                            <div style="padding: 0px 12px; font-size: 12px;">
                                <p>Tên phòng khám : {{ $data['clinic_name'] ? $data['clinic_name'] : '......................................'}}</p>
                            </div>
                            <div style="padding: 0px 12px; font-size: 12px;">
                                <p>Địa chỉ phòng khám : {{ $data['clinic_address'] ? $data['clinic_address'] : '......................................'}}</p>
                            </div>
                            <div style="padding: 0px 12px; font-size: 12px;">
                                    Tên bệnh nhân: {!! $data['patient_name'] ? $data['patient_name'] . '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' : '......................................'  !!} Giới tính: <input type="checkbox" value="1" disabled="disabled" {{ $data['patient_gender'] === 1 ? 'checked' : ''}}> 
                                    <label>Nam</label>  
                                    <input type="checkbox" value="0" disabled="disabled" {{ $data['patient_gender'] === 0 ? 'checked' : ''}}>
                                    <label>Nữ</label>  
                                    / Tuổi: {{ $data['patient_birthday'] ? Carbon\Carbon::parse($data['patient_birthday'])->age : ''}}
                            </div>
                            <div style="padding: 0px 12px;font-size: 12px;display: flex;flex-wrap: wrap;">
                                <div style="width:50%;"> Ngày đặt hàng: {{ $data['patient_order_date'] ? Carbon\Carbon::parse($data['patient_order_date'])->format('d/m/Y') : '......................................' }}</div>
                                <div> Ngày trả hàng:  {{ $data['patient_delivery_date'] ? Carbon\Carbon::parse($data['patient_delivery_date'])->format('d/m/Y') : '......................................' }}</div>
                            </div>
                            <div style="padding: 0px 12px; font-size: 12px;">
                                <p style="padding: 5px 0px;margin-bottom: 0px;">Tiểu sử bệnh:</p>
                                <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                                    @foreach ($medicalHistory as $s)
                                        <div>
                                            <input type="checkbox" id="medical0" name="medicals[]" disabled="disabled" {{ (in_array($s['id'], ($data['medicals'] ?? []))) ? 'checked' : '' }}>
                                            <label>{{ $s['name'] }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div style="padding: 10px 12px;">
                                <table cellspacing="1" class="block" style="width: 100%;max-width: 100%;margin-bottom: 1rem;background-color: transparent;font-size: 12px">
                                    <thead>
                                    <tr>
                                        <th width="10px">STT</th>
                                        <th style="min-width: 100px">Tên hàng hóa</th>
                                        <th>Mã hàng hoá</th>
                                        <th>Đơn vị tính</th>
                                        <th>Số lượng</th>
                                        <th style="min-width: 90px">Đơn giá mua </th>
                                        <th>Thành tiền </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($object->products as $k => $p)
                                            <tr>
                                                <td>{{ $k + 1 }}</td>
                                                <td>{{ $p->product_name }}</td>
                                                <td>{{ $p->code }}</td>
                                                <td>{{ $p->unit_name }}</td>
                                                <td class="text-right v-align-middle"><span style="word-break: break-all;">{{ $p->quantity }}</span></td>
                                                <td class="text-right v-align-middle"><span style="word-break: break-all;">{{ number_format($p->price)}}</span></td>
                                                <td class="text-right v-align-middle"><span style="word-break: break-all;">{{ number_format($p->total_amount) }}</span></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    
                                </table>
                            </div>
                            <div style="margin-top: 20px;">
                                <p style="padding: 0px 12px;font-size: 12px;">Chữ ký Bác Sĩ/ Phòng Khám: ................................................................................</p>
                            </div>
                        </div>
                        <div style="width: 50%;">
                            <div  style="border-bottom: 2px solid #000; padding: 0px 12px;font-weight: bold;font-size: 12px;background-color:#ccc">
                                <span>Phần dành cho Lab Detec </span>
                            </div>
                            <div style="display: flex;border-bottom: 2px solid #000; height:51px; background-color:#ccc">
                                <div style="width: 50%; border-right: 2px solid #000; padding: 0px 12px; font-weight: bold;font-size: 12px; word-wrap: break-word;">Mã số đơn hàng:
                                    {{ $data['code'] }}
                                </div>
                                <div style="width: 50%;padding: 0px 12px;font-weight: bold;font-size: 12px">Giờ đặt lịch:</div>
                            </div>
                            <div>
                                <h6 style="padding: 10px 24px;text-decoration: underline;"> Xin gửi ảnh màu răng về zalo Lab Detec: 0912530277</h6>
                                <h4 style="text-align: center;text-decoration: underline; margin-bottom: 10px;"> Vị trí răng cần làm</h4>
                                <p style="padding: 0px 24px;font-size:12px; font-style: italic;margin-bottom: 0px;">(Ghi chú: Làm cầu khoanh liền / Làm rời khoanh riêng từng chiếc)</p>
                                <div  style="padding: 10px 12px;">
                                    <table cellspacing="1" class="block no-border" style="width: 100%;max-width: 100%;margin-bottom: 1rem;background-color: transparent;font-size: 12px">
                                        <tbody>
                                        <tr style="padding-bottom: 20px;">
                                            <td colspan="8"><b>Cung I</b></td>
                                            <td colspan="8"><b>Cung II</b></td>
                                        </tr>
                                        <tr  style="padding-bottom: 20px;">
                                            @foreach ($archListI as $d)
                                                @php
                                                    $isSelected = $d['isSelected'] ?? '';
                                                @endphp
                                                @if ($d['id'] == 8)
                                                    <td style="border-right: 2px solid black !important; border-bottom: 2px dashed black !important; {{$isSelected}}">
                                                        @if ($d['product_id'] && !$isSelected)
                                                            <span style=" font-weight: bold;
                                                                border: 2px solid red; /* Viền màu đỏ với độ dày 2px */
                                                                border-radius: 50%; /* Bo tròn viền */
                                                                padding: 2px; /* Khoảng cách giữa nội dung và viền */
                                                                display: inline-block; /* Đảm bảo thẻ span xử lý được padding và border */">{{ $d['number'] }}</span>
                                                        @else
                                                            <span>{{ $d['number'] }}</span>
                                                        @endif
                                                    </td>
                                                @else
                                                    <td style="{{$isSelected ? $isSelected : 'border-bottom: 2px dashed black !important;'}}" >
                                                        @if ($d['product_id'] && !$isSelected)
                                                            <span style=" font-weight: bold;
                                                                border: 2px solid red; /* Viền màu đỏ với độ dày 2px */
                                                                border-radius: 50%; /* Bo tròn viền */
                                                                padding: 2px; /* Khoảng cách giữa nội dung và viền */
                                                                display: inline-block; /* Đảm bảo thẻ span xử lý được padding và border */">{{ $d['number'] }}</span>
                                                        @else
                                                            <span>{{ $d['number'] }}</span>
                                                        @endif
                                                    </td>
                                                @endif
                                            @endforeach
                                        </tr>
                                        <tr  style="padding-bottom: 20px;">
                                                @foreach ($archListII as $d)
                                                        @php
                                                            $isSelected = $d['isSelected'] ?? '';
                                                        @endphp
                                                        @if ($d['id'] == 24)
                                                            <td style="border-right: 2px solid black !important;{{$isSelected}} ">
                                                                @if ($d['product_id'] && !$isSelected)
                                                                    <span style=" font-weight: bold;
                                                                        border: 2px solid red; /* Viền màu đỏ với độ dày 2px */
                                                                        border-radius: 50%; /* Bo tròn viền */
                                                                        padding: 2px; /* Khoảng cách giữa nội dung và viền */
                                                                        display: inline-block; /* Đảm bảo thẻ span xử lý được padding và border */">{{ $d['number'] }}</span>
                                                                @else
                                                                    <span>{{ $d['number'] }}</span>
                                                                @endif
                                                            </td>
                                                        @else
                                                            <td style="{{$isSelected}}">
                                                                @if ($d['product_id'] && !$isSelected)
                                                                    <span style=" font-weight: bold;
                                                                        border: 2px solid red; /* Viền màu đỏ với độ dày 2px */
                                                                        border-radius: 50%; /* Bo tròn viền */
                                                                        padding: 2px; /* Khoảng cách giữa nội dung và viền */
                                                                        display: inline-block; /* Đảm bảo thẻ span xử lý được padding và border */">{{ $d['number'] }}</span>
                                                                @else
                                                                    <span>{{ $d['number'] }}</span>
                                                                @endif
                                                            </td>
                                                        @endif
                                                    @endforeach
                                        </tr>
                                        <!-- end ngIf: form.isShow -->
                                        <tr  style="padding-bottom: 20px;">
                                            <td colspan="8" style="padding: 12px 0px;"><b>Cung IV</b></td>
                                            <td colspan="8"><b>Cung III</b></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div style="padding: 0px 12px;font-size: 12px;display: flex; gap: 2rem; flex-wrap: wrap;">
                                    <div style="width:50%;">Màu răng: {{ $data['tooth_color_name'] ? $data['tooth_color_name'] : '......................................' }}</div>
                                    <div>Chỉ dẫn màu:  {{ $data['color_guide'] ? $data['color_guide'] : '......................................' }}</div>
                                </div>
                                <div style="padding: 0px 12px;font-size: 12px;display: flex; gap: 2rem; flex-wrap: wrap;">
                                    <div style="width:50%;">Màu cùi răng: {{ $data['tooth_pulp_color_name'] ? $data['tooth_pulp_color_name'] : '......................................' }}</div>
                                    <div>Màu lợi giả:  {{ $data['fake_gum_color_name'] ? $data['fake_gum_color_name'] : '......................................' }}</div>
                                </div>
                                <p style="padding: 0px 12px;font-size: 12px;font-style: italic;">(Ghi rõ thông số màu cùi cho sứ Emax Press)</p>
                                <div style="border-bottom: 2px solid #000;">
                                    <h4 style="text-align: center;text-decoration: underline; margin-bottom: 10px;"> Thiết kế gầm nhịp</h4>
                                    <div style="display: flex; gap: 2rem; flex-wrap: wrap; justify-content: center">
                                        @foreach ($roar as $s)
                                            @if(in_array($s['id'], ($data['roars'] ?? [])))
                                                <div style=" font-weight: bold;
                                                                        border: 2px solid red; /* Viền màu đỏ với độ dày 2px */
                                                                        border-radius: 50%; /* Bo tròn viền */
                                                                        padding: 2px; /* Khoảng cách giữa nội dung và viền */
                                                                        display: inline-block; /* Đảm bảo thẻ span xử lý được padding và border */">
                                                    <img src="/images/{{$s['img']}}" width="70px" height="70px"/>
                                                </div>
                                            @else
                                                <div>
                                                    <img src="/images/{{$s['img']}}" width="70px" height="70px"/>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                    <div style="margin-top: 20px;">
                                        <h4 style="text-align: center;text-decoration: underline;">Các chú ý khác</h4>
                                        <p style="padding: 0px 12px;font-size: 12px;word-wrap: break-word;">..........................................................................................................................................................................................................................................................................................................................................................................................................................................................................................
                                        </p>
                                    </div>
                                </div>
                                <div style="display: flex;">
                                    <div style="width: 30%; border-right: 2px solid #000; padding: 0px 12px; font-weight: bold;font-size: 12px">
                                        <img src="/images/tooth.jpg" width="130px" height="130px"/>
                                    </div>
                                    <div style="width: 70%;padding: 0px 12px;font-weight: bold;font-size: 12px">
                                        <p style="font-style: italic;">(Ghi chú chi tiết với răng thẩm mỹ)</p>
                                        <p>Dáng răng mong muốn: {{ $data['desired_dental'] ? $data['desired_dental'] : '......................................' }}</p>
                                        <p>Màu: {{ $data['color_name'] ? $data['color_name'] : '......................................' }}</p>
                                        <p>
                                            <input type="checkbox" value="1" disabled="disabled" {{ $data['open_biting'] === 1 ? 'checked' : ''}}> 
                                            <label>Rìa cắn trong mở</label> 
                                            &nbsp; &nbsp; &nbsp; 
                                            <input type="checkbox" value="0" disabled="disabled" {{ $data['open_biting'] === 0 ? 'checked' : ''}}>
                                            <label>Rìa cắn trong suốt</label>  
                                         </p>
                                    </div>
                                </div>
                                <div style="padding: 0px 12px;font-size: 12px; font-style: italic; border-top: 2px solid #000;">
                                    <p style="margin-top:10px">
                                        * Phiếu đặt hàng này coi như bản hợp đồng kinh tế đính kèm, có giá trị pháp lý trong thời gian giao dịch và thực hiện đến quý khách hàng nhận được hàng từ phía lab Detec
                                    </p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
