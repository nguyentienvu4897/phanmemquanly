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
                font-family: 'Roboto', sans-serif;
            }
            .result {
                font-family: 'Roboto Slab', serif;
            }
            #print {
                position: fixed;
            }
            #content {
                width: 297mm;
                padding: 15mm;
                border: 1px #D3D3D3 solid;
                border-radius: 5px;
                background: white;
                box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            }
            hr {
                border-top: 1px solid rgba(0,0,0);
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
        <button onclick="printPDF()" style="padding: 5px 10px; margin-top: 10px; margin-left: 10px" class="d-print-none" id="print">In</button>
        <div style="display: flex; justify-content: center">
            <div id="content">
                <div style="width: 100%; padding: 10px; font-size: 12px;">
                    <span><IMP></span>
                    <div class="row">
                        <div class="col-md-10">
                            <h5 class="text-center" style="font-weight: 700">Tờ khai hàng hóa nhập khẩu (thông báo kết quả phân luồng)</h5>
                        </div>
                        <div class="col-md-2"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="row">
                                        <div class="col-md-5"><span>Số tờ khai</span></div>
                                        <div class="col-md-7"><h6 class="result">{{$data['numbers']}}</h6></div>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="row">
                                        <div class="col-md-5"><span>Số tờ khai đầu tiên</span></div>
                                        <div class="col-md-7"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-5"><span>Số tờ khai tạm nhập tái xuất tương ứng</span></div>
                                <div class="col-md-7"></div>
                            </div>
                        </div>
                        <div class="col-md-3"><h4 style="font-weight: 700">*{{$data['numbers']}}*</h4></div>
                    </div>
                    <div class="row">
                        <div class="col-md-10">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-9"><span>Mã phân loại kiểm tra</span></div>
                                        <div class="col-md-3"><span>2</span></div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <div class="row">
                                                <div class="col-md-6"><span>Mã loại hình</span></div>
                                                <div class="col-md-6"><span class="result">{{$data['import_export_type_code']}} - {{$data['import_export_type_name']}}</span></div>
                                            </div>
                                        </div>
                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-9"><span>Mã số hàng hóa đại diện của tờ khai</span></div>
                                                <div class="col-md-3"><span>8414</span></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="row">
                                        <div class="col-md-6"><span>Tên cơ quan Hải quan tiếp nhận tờ khai</span></div>
                                        <div class="col-md-6"><span>DNVBHNHN</span></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-9"><span>Mã bộ phận xử lý tờ khai</span></div>
                                        <div class="col-md-3"><span>00</span></div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-5"><span>Ngày đăng ký</span></div>
                                        <div class="col-md-7"><span>10/05/2022 13:42:35</span></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-7"><span>Ngày thay đổi đăng ký</span></div>
                                        <div class="col-md-5"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-8"><span>Thời hạn tái nhập/tái xuất</span></div>
                                        <div class="col-md-4"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2"></div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-10">
                            <span>
                                Người nhập khẩu
                            </span>
                            <div class="row pl-5">
                                <div class="col-md-3"><span>Mã<br>Tên</span></div>
                                <div class="col-md-9"><span class="result">{{$company->tax_code}}<br>{{$company->name}}</span></div>
                                <div class="col-md-3"><span>Mã bưu chính<br>Địa chỉ</span></div>
                                <div class="col-md-9"><span class="result">(+84) 43<br>{{$company->address}}</span></div>
                                <div class="col-md-3"><span>Số điện thoại</span></div>
                                <div class="col-md-9"><span class="result">{{$company->phone}}</span></div>
                            </div>
                            <span>
                                Người ủy thác nhập khẩu
                            </span>
                            <div class="row pl-5">
                                <div class="col-md-3"><span>Mã<br>Tên</span></div>
                                <div class="col-md-9"><span></span></div>
                            </div>
                        </div>
                        <div class="col-md-2"></div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-10">
                            <span>
                                Người xuất khẩu
                            </span>
                            <div class="row pl-5">
                                <div class="col-md-3"><span>Mã<br>Tên</span></div>
                                <div class="col-md-9"><span class="result">{{$data->invoice2->supplier->tax_code}}<br>{{$data->invoice2->supplier->fullname}}</span></div>
                                <div class="col-md-3"><span>Mã bưu chính<br>Địa chỉ</span></div>
                                <div class="col-md-9"><span class="result">+86<br>{{$data->invoice2->supplier->address_text}}</span></div>
                                <div class="col-md-3"><span>Mã nước</span></div>
                                <div class="col-md-9"><span class="result">CN</span></div>
                            </div>
                            <span>
                                Người ủy thác xuất khẩu
                            </span>
                            <div class="row pl-5">
                                <div class="col-md-3"><span>Mã<br>Tên</span></div>
                                <div class="col-md-9"><span></span></div>
                            </div>
                        </div>
                        <div class="col-md-2"></div>
                    </div>
                    <table style="width: 100%;">
                        <tbody>
                            <tr>
                                <td style="width: 35%; border-right: none; border-left: none"><span>Đại lý Hải quan</span></td>
                                <td style="width: 65%; border-left: none; border-right: none;" class="text-center"><span>Mã nhân viên Hải quan</span></td>
                            </tr>
                            <tr>
                                <td style="border-left: none">
                                    <span>Số vận đơn</span>
                                    <div class="row pl-2">
                                        <div class="col-md-1">1</div>
                                        <div class="col-md-10">040522S00152643</div>
                                    </div>
                                    <div class="row pl-2">
                                        <div class="col-md-1"></div>
                                        <div class="col-md-10"></div>
                                    </div>
                                    <div class="row pl-2">
                                        <div class="col-md-1"></div>
                                        <div class="col-md-10"></div>
                                    </div>
                                    <div class="row pl-2">
                                        <div class="col-md-1"></div>
                                        <div class="col-md-10"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-7">
                                            <span>Số lượng</span>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="row">
                                                <div class="col-md-7">48</div>
                                                <div class="col-md-4">PK</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-7">
                                            <span>Tổng trọng lượng hàng (Gross)</span>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="row">
                                                <div class="col-md-7">13.594</div>
                                                <div class="col-md-4">KGM</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-7">
                                            <span>Số lượng container</span>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="row">
                                                <div class="col-md-8">1</div>
                                                <div class="col-md-4"></div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td style="border-right: none">
                                    <div class="row">
                                        <div class="col-md-3"><span>Địa điểm lưu kho</span></div>
                                        <div class="col-md-2"><span>03ccs03</span></div>
                                        <div class="col-md-7"><span>KHo BAI TAN VU</span></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3"><span>Địa điểm dỡ hàng</span></div>
                                        <div class="col-md-2"><span>03ccs03</span></div>
                                        <div class="col-md-7"><span>KHo BAI TAN VU</span></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3"><span>Địa điểm xếp hàng</span></div>
                                        <div class="col-md-2"><span>03ccs03</span></div>
                                        <div class="col-md-7"><span>KHo BAI TAN VU</span></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4"><span>Phương tiện vận chuyển</span></div>
                                        <div class="col-md-8"><span>KHo BAI TAN VU</span></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3"><span>Ngày hàng đến</span></div>
                                        <div class="col-md-2"><span>03ccs03</span></div>
                                        <div class="col-md-7"><span>KHo BAI TAN VU</span></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3"><span>Ký hiệu và số hiệu</span></div>
                                        <div class="col-md-2"><span>03ccs03</span></div>
                                        <div class="col-md-7"><span>KHo BAI TAN VU</span></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-5"><span>Ngày được phép nhập kho đầu tiên</span></div>
                                        <div class="col-md-7"><span>KHo BAI TAN VU</span></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4"><span>Mã văn bản pháp quy khác</span></div>
                                        <div class="col-md-8"><span>MO</span></div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="page-break active"></div>
                    <div class="row">
                        <div class="col-md-4"><span>Số hóa đơn</span></div>
                        <div class="col-md-8"><span>A - HK220427</span></div>
                        <div class="col-md-4"><span>Số tiếp nhận hóa đơn điện tử</span></div>
                        <div class="col-md-8"><span></span></div>
                        <div class="col-md-4"><span>Ngày phát hành</span></div>
                        <div class="col-md-8"><span>27/04/2023</span></div>
                        <div class="col-md-4"><span>Phương thức thanh toán</span></div>
                        <div class="col-md-8"><span>KC</span></div>
                        <div class="col-md-4"><span>Tổng trị giá hóa đơn</span></div>
                        <div class="col-md-3"><span>A - FOB - USD - </span></div>
                        <div class="col-md-3"><span class="result">{{formatCurrency($total_amount, 2)}}</span></div>
                        <div class="col-md-2"><span></span></div>
                        <div class="col-md-4"><span>Tổng trị giá tính thuế</span></div>
                        <div class="col-md-3"><span></span></div>
                        <div class="col-md-3"><span class="result">{{formatCurrency($total_amount_for_tax, 2)}}</span></div>
                        <div class="col-md-2"><span></span></div>
                        <div class="col-md-4"><span>Tổng hệ số phân bố trị giá</span></div>
                        <div class="col-md-3"><span></span></div>
                        <div class="col-md-3"><span>30.512 - </span></div>
                        <div class="col-md-2"><span></span></div>
                        <div class="col-md-4"><span>Mã kết quả kiểm tra nội dung</span></div>
                        <div class="col-md-3"><span></span></div>
                        <div class="col-md-3"><span></span></div>
                        <div class="col-md-2"><span></span></div>
                    </div>
                    <hr>
                    <span>Giấy phép nhập khẩu</span>
                    <div class="row">
                        <div class="col-md-10">
                            <div class="row ml-2">
                                <div class="col-md-4">1   -    </div>
                                <div class="col-md-4">2   -    </div>
                                <div class="col-md-4">3   -    </div>
                                <div class="col-md-4">4   -    </div>
                                <div class="col-md-4">5   -    </div>
                            </div>
                        </div>
                        <div class="col-md-2"></div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-4"><span>Mã phân loại khai trị giá</span></div>
                        <div class="col-md-8"><span>6</span></div>
                        <div class="col-md-4"><span>Khai trị giá tổng hợp</span></div>
                        <div class="col-md-8"><span></span></div>
                        <div class="col-md-4"><span>Các khoản điều chỉnh</span></div>
                        <div class="col-md-8"><span></span></div>
                        <div class="col-md-4"><span>Phí vận chuyển</span></div>
                        <div class="col-md-2"><span>A - VND - </span></div>
                        <div class="col-md-2"><span>41.908.350</span></div>
                        <div class="col-md-4"><span></span></div>
                        <div class="col-md-4"><span>Phí bảo hiểm</span></div>
                        <div class="col-md-2"><span>A - VND - </span></div>
                        <div class="col-md-2"><span>317.104</span></div>
                        <div class="col-md-4"><span></span></div>
                    </div>
                    <div class="row">
                        <div class="col-md-10">
                            <table>
                                <thead>
                                    <tr>
                                        <td style="border: none"></td>
                                        <td class="text-center" style="border: none">Mã tên</td>
                                        <td class="text-center" style="border: none">Mã phân loại</td>
                                        <td class="text-center" style="border: none">Trị giá khoản điều chỉnh</td>
                                        <td class="text-center" style="border: none">Tổng hệ số phân bố</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: none">1</td>
                                        <td style="border: none">-</td>
                                        <td style="border: none">-</td>
                                        <td style="border: none">-</td>
                                        <td style="border: none">-</td>
                                    </tr>
                                    <tr>
                                        <td style="border: none">2</td>
                                        <td style="border: none">-</td>
                                        <td style="border: none">-</td>
                                        <td style="border: none">-</td>
                                        <td style="border: none">-</td>
                                    </tr>
                                    <tr>
                                        <td style="border: none">3</td>
                                        <td style="border: none">-</td>
                                        <td style="border: none">-</td>
                                        <td style="border: none">-</td>
                                        <td style="border: none">-</td>
                                    </tr>
                                    <tr>
                                        <td style="border: none">4</td>
                                        <td style="border: none">-</td>
                                        <td style="border: none">-</td>
                                        <td style="border: none">-</td>
                                        <td style="border: none">-</td>
                                    </tr>
                                    <tr>
                                        <td style="border: none">5</td>
                                        <td style="border: none">-</td>
                                        <td style="border: none">-</td>
                                        <td style="border: none">-</td>
                                        <td style="border: none">-</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-2"></div>
                    </div>
                    <span>Chi tiết khai trị giá</span>
                    <span class="pl-3" style="line-height: 20px">04052022#& .Phương thức thanh toán T/T. C/O Form E số :E220568760790009 ngày 06/05/2022</span>
                    <hr>
                    <table>
                        <thead>
                            <tr>
                                <td style="border: none"></td>
                                <td class="text-center" style="border: none; width: 10%;">Tên sắc thuế</td>
                                <td class="text-center" style="border: none; width: 10%;">Tổng tiền thuế</td>
                                <td class="text-center" style="border: none"></td>
                                <td class="text-center" style="border: none">Số dòng tổng</td>
                                <td class="text-center" style="border: none"></td>
                                <td class="text-center" style="border: none"></td>
                                <td class="text-center" style="border: none"></td>
                                <td class="text-center" style="border: none"></td>
                                <td class="text-center" style="border: none"></td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="border: none">1</td>
                                <td style="border: none" class="result">{{$total_vat_cost != 0 ? 'Thuế GTGT' : ''}}</td>
                                <td style="border: none; text-align: right;" class="result">{{$total_vat_cost != 0 ? formatCurrency($total_vat_cost, 4) : ''}}</td>
                                <td style="border: none; text-align: right;">VND</td>
                                <td style="border: none; text-align: center;" class="result">{{$count_products}}</td>
                                <td style="border: none" colspan="2">Tổng tiền thuế phải nộp</td>
                                <td style="border: none; text-align: right;" class="result">{{$total_vat !=0 ? formatCurrency($total_vat, 4) : ''}}</td>
                                <td style="border: none; text-align: right;">VND</td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none">2</td>
                                <td style="border: none">{{$total_amount_import_tax != 0 ? 'Thuế NK' : ''}}</td>
                                <td style="border: none; text-align: right;">{{$total_amount_import_tax != 0 ? formatCurrency($total_amount_import_tax, 4) : ''}}</td>
                                <td style="border: none; text-align: right;">VND</td>
                                <td style="border: none"></td>
                                <td style="border: none" colspan="2">Số tiền bảo lãnh</td>
                                <td style="border: none"></td>
                                <td style="border: none; text-align: right;">VND</td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none">3</td>
                                <td style="border: none">{{$total_amount_environment_tax != 0 ? 'Thuế BVMT' : ''}}</td>
                                <td style="border: none; text-align: right;">{{$total_amount_environment_tax != 0 ? formatCurrency($total_amount_environment_tax, 4) : ''}}</td>
                                <td style="border: none; text-align: right;">VND</td>
                                <td style="border: none"></td>
                                <td style="border: none">Tỷ giá tính thuế</td>
                                <td style="border: none; text-align: right;">USD</td>
                                <td style="border: none; text-align: right;">-</td>
                                <td style="border: none; text-align: right;">22.810</td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none">4</td>
                                <td style="border: none">{{$total_amount_anti_dumping_duty != 0 ? 'Thuế chống bán phá giá' : ''}}</td>
                                <td style="border: none; text-align: right;">{{$total_amount_anti_dumping_duty != 0 ? formatCurrency($total_amount_anti_dumping_duty, 4) : ''}}</td>
                                <td style="border: none; text-align: right;">VND</td>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                                <td style="border: none; text-align: right;">-</td>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none">5</td>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                                <td style="border: none; text-align: right;">VND</td>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                                <td style="border: none; text-align: right;">-</td>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none">6</td>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                                <td style="border: none; text-align: right;">VND</td>
                                <td style="border: none"></td>
                                <td style="border: none" colspan="2">Mã xác định thời hạn nộp thuế</td>
                                <td style="border: none; text-align: right;">D</td>
                                <td style="border: none; text-align: right;">Người nộp thuế</td>
                                <td style="border: none">1</td>
                            </tr>
                            <tr>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                                <td style="border: none;" colspan="2">Mã lý do đề nghị BP</td>
                                <td style="border: none"></td>
                                <td style="border: none; text-align: right;">Phân loại nộp thuế</td>
                                <td style="border: none">A</td>
                            </tr>
                        </tbody>
                    </table>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-9 text-right">
                                    <span>Tổng số trang của tờ khai</span>
                                </div>
                                <div class="col-md-3">
                                    <span>7</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-9 text-right">
                                    <span>Tổng số dòng hàng của từ khai</span>
                                </div>
                                <div class="col-md-3">
                                    <span>{{$count_products}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="page-break active"></div>
                    <span><IMP></span>
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="text-center" style="font-weight: 700">Tờ khai hàng hóa nhập khẩu (thông báo kết quả phân luồng)</h5>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-10">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="row">
                                        <div class="col-md-5"><span>Số tờ khai</span></div>
                                        <div class="col-md-7"><h6 class="result">{{$data['numbers']}}</h6></div>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="row">
                                        <div class="col-md-5"><span>Số tờ khai đầu tiên</span></div>
                                        <div class="col-md-7"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-5"><span>Số tờ khai tạm nhập tái xuất tương ứng</span></div>
                                <div class="col-md-7"></div>
                            </div>
                        </div>
                        <div class="col-md-2"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-10">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-9"><span>Mã phân loại kiểm tra</span></div>
                                        <div class="col-md-3"><span>2</span></div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <div class="row">
                                                <div class="col-md-6"><span>Mã loại hình</span></div>
                                                <div class="col-md-6"><span class="result">{{$data['import_export_type_code']}} - {{$data['import_export_type_name']}}</span></div>
                                            </div>
                                        </div>
                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-9"><span>Mã số hàng hóa đại diện của tờ khai</span></div>
                                                <div class="col-md-3"><span>8414</span></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="row">
                                        <div class="col-md-6"><span>Tên cơ quan Hải quan tiếp nhận tờ khai</span></div>
                                        <div class="col-md-6"><span>DNVBHNHN</span></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-9"><span>Mã bộ phận xử lý tờ khai</span></div>
                                        <div class="col-md-3"><span>00</span></div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-5"><span>Ngày đăng ký</span></div>
                                        <div class="col-md-7"><span>10/05/2022 13:42:35</span></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-7"><span>Ngày thay đổi đăng ký</span></div>
                                        <div class="col-md-5"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-8"><span>Thời hạn tái nhập/tái xuất</span></div>
                                        <div class="col-md-4"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2"></div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-3"><span>Số đính kèm khai báo điện tử</span></div>
                        <div class="col-md-3"><span>1</span><span style="margin-left: 20px;">ETC - 721729912760</span></div>
                        <div class="col-md-3"><span>2</span><span style="margin-left: 20px;">-</span></div>
                        <div class="col-md-3"><span>3</span><span style="margin-left: 20px;">-</span></div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-3"><span>Phần ghi chú</span></div>
                        <div class="col-md-9"><span>.Đích vận chuyển bảo thuế: 01E1L01.Hàng chung container với TK số 104701422230 ngày 10/05/2022</span></div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-7"><span>Số quản lý của nội bộ doanh nghiệp</span></div>
                                <div class="col-md-5"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-7"><span>Số quản lý người sử dụng</span></div>
                                <div class="col-md-5 text-center"><span>00087</span></div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <span>Phân loại chỉ thị của Hải quan</span>
                    <table>
                        <thead>
                            <tr>
                                <td style="border: none; width: 50px"></td>
                                <td class="text-center" style="border: none; width: 15%">Ngày</td>
                                <td class="text-center" style="border: none; width: 40%">Tên</td>
                                <td class="text-center" style="border: none; width: 45%">Nội dung</td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="border: none">1</td>
                                <td style="border: none"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></td>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none">2</td>
                                <td style="border: none"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></td>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none">3</td>
                                <td style="border: none"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></td>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none">4</td>
                                <td style="border: none"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></td>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none">5</td>
                                <td style="border: none"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></td>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none">6</td>
                                <td style="border: none"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></td>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none">7</td>
                                <td style="border: none"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></td>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none">8</td>
                                <td style="border: none"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></td>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none">9</td>
                                <td style="border: none"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></td>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none">10</td>
                                <td style="border: none"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></td>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                            </tr>
                        </tbody>
                    </table>
                    <hr>
                    <span>Mục thông báo của Hải quan</span>
                    <div class="row pl-4">
                        <div class="col-md-3"><span>Ngày khai báo nộp thuế</span></div>
                        <div class="col-md-9"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></div>
                        <div class="col-md-4"><span>Tổng số tiền thuế chậm nộp</span></div>
                        <div class="col-md-8" style="height: 30px;"><span></span></div>
                        <div class="col-md-5"><span>Thời gian cho phép vận chuyển bảo thuế (khời hành)</span></div>
                        <div class="col-md-7"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></div>
                        <div class="col-md-4"><span>Thông tin trung chuyển</span></div>
                        <div class="col-md-8">
                            <table>
                                <thead>
                                    <tr>
                                        <td style="border: none; width: 50px"></td>
                                        <td class="text-center" style="border: none; width: 45%">Địa điểm</td>
                                        <td class="text-center" style="border: none; width: 15%">Ngày đến</td>
                                        <td class="text-center" style="border: none;"></td>
                                        <td class="text-center" style="border: none; width: 15%">Ngày khởi hành</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: none">1</td>
                                        <td style="border: none"></td>
                                        <td style="border: none"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></td>
                                        <td style="border: none">~</td>
                                        <td style="border: none"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></td>
                                    </tr>
                                    <tr>
                                        <td style="border: none">2</td>
                                        <td style="border: none"></td>
                                        <td style="border: none"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></td>
                                        <td style="border: none">~</td>
                                        <td style="border: none"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></td>
                                    </tr>
                                    <tr>
                                        <td style="border: none">3</td>
                                        <td style="border: none"></td>
                                        <td style="border: none"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></td>
                                        <td style="border: none">~</td>
                                        <td style="border: none"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-5"><span>Địa điểm đích cho vận chuyển bảo thuế</span></div>
                        <div class="col-md-7"></div>
                    </div>
                    <hr>
                    <div class="page-break active"></div>
                    <span><IMP></span>
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="text-center" style="font-weight: 700">Tờ khai hàng hóa nhập khẩu (thông báo kết quả phân luồng)</h5>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-10">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="row">
                                        <div class="col-md-5"><span>Số tờ khai</span></div>
                                        <div class="col-md-7"><h6 class="result">{{$data['numbers']}}</h6></div>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="row">
                                        <div class="col-md-5"><span>Số tờ khai đầu tiên</span></div>
                                        <div class="col-md-7"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-5"><span>Số tờ khai tạm nhập tái xuất tương ứng</span></div>
                                <div class="col-md-7"></div>
                            </div>
                        </div>
                        <div class="col-md-2"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-10">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-9"><span>Mã phân loại kiểm tra</span></div>
                                        <div class="col-md-3"><span>2</span></div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <div class="row">
                                                <div class="col-md-6"><span>Mã loại hình</span></div>
                                                <div class="col-md-6"><span class="result">{{$data['import_export_type_code']}} - {{$data['import_export_type_name']}}</span></div>
                                            </div>
                                        </div>
                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-9"><span>Mã số hàng hóa đại diện của tờ khai</span></div>
                                                <div class="col-md-3"><span>8414</span></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="row">
                                        <div class="col-md-6"><span>Tên cơ quan Hải quan tiếp nhận tờ khai</span></div>
                                        <div class="col-md-6"><span>DNVBHNHN</span></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-9"><span>Mã bộ phận xử lý tờ khai</span></div>
                                        <div class="col-md-3"><span>00</span></div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-5"><span>Ngày đăng ký</span></div>
                                        <div class="col-md-7"><span>10/05/2022 13:42:35</span></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-7"><span>Ngày thay đổi đăng ký</span></div>
                                        <div class="col-md-5"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-8"><span>Thời hạn tái nhập/tái xuất</span></div>
                                        <div class="col-md-4"><span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span>/<span style="padding-left: 20px; padding-right: 20px"></span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2"></div>
                    </div>
                    <hr>
                    @foreach ($data->products as $index => $product)
                        <span><{{str_pad($index + 1, 2, '0', STR_PAD_LEFT)}}></span>
                        <div class="row">
                            <div class="col-md-7">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-5"><span>Mã số hàng hóa</span></div>
                                            <div class="col-md-7"><span class="result">{{$product->product->code}}</span></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-6"><span>Mã quản lý riêng</span></div>
                                            <div class="col-md-6"><span></span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="row">
                                    <div class="col-md-7"><span>Mã phân loại tái xác nhận giá</span></div>
                                    <div class="col-md-5">[<span style="padding-left: 20px; padding-right: 20px"></span>]</div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3"><span>Mô tả hàng hóa</span></div>
                            <div class="col-md-9"><span class="result">{{$product->product->customs_name ?? $product->product_name}}</span></div>
                        </div>
                        <div class="row">
                            <div class="col-md-5"></div>
                            <div class="col-md-7">
                                <div class="row">
                                    <div class="col-md-3"><span>Số lượng (1)</span></div>
                                    <div class="col-md-3"><span class="result">{{formatCurrency($product->qty)}}</span></div>
                                    <div class="col-md-2"><span></span></div>
                                    <div class="col-md-4"><span class="result">{{$product->unit_name}}</span></div>
                                </div>
                            </div>
                            <div class="col-md-5"><span>Số của mục khai khoản điều chỉnh</span></div>
                            <div class="col-md-7">
                                <div class="row">
                                    <div class="col-md-3"><span>Số lượng (2)</span></div>
                                    <div class="col-md-3"><span class="result">{{formatCurrency($product->qty)}}</span></div>
                                    <div class="col-md-2"><span></span></div>
                                    <div class="col-md-4"><span class="result">{{$product->unit_name}}</span></div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="row">
                                    <div class="col-md-6"><span>Trị giá hóa đơn</span></div>
                                    <div class="col-md-5"><span class="result">{{formatCurrency($product->amount, 2)}}</span></div>
                                    <div class="col-md-1"><span></span></div>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="row">
                                    <div class="col-md-3"><span>Đơn giá hóa đơn</span></div>
                                    <div class="col-md-3"><span class="result">{{formatCurrency($product->price, 2)}}</span></div>
                                    <div class="col-md-2"><span>- USD</span></div>
                                    <div class="col-md-4"><span class="result">{{$product->unit_name}}</span></div>
                                </div>
                            </div>
                            <div class="col-md-12"><span>Thuế nhập khẩu</span></div>
                            <div class="col-md-5">
                                <div class="row">
                                    <div class="col-md-1"><span></span></div>
                                    <div class="col-md-5"><span>Trị giá tính thuế (S)</span></div>
                                    <div class="col-md-5"><span class="result">{{formatCurrency($product->amount_for_tax, 4)}}</span></div>
                                    <div class="col-md-1"><span>VND</span></div>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="row">
                                    <div class="col-md-3"><span>Trị giá tính thuế (M)</span></div>
                                    <div class="col-md-3"><span>-</span></div>
                                    <div class="col-md-1"><span></span></div>
                                    <div class="col-md-5"><span></span></div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="row">
                                    <div class="col-md-1"><span></span></div>
                                    <div class="col-md-5"><span>Số lượng tính thuế</span></div>
                                    <div class="col-md-5"><span></span></div>
                                    <div class="col-md-1"><span></span></div>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="row">
                                    <div class="col-md-3"><span>Đơn giá tính thuế</span></div>
                                    <div class="col-md-3"><span class="result">{{formatCurrency(($product->amount_for_tax_tmp / $product->qty), 4)}}</span></div>
                                    <div class="col-md-2"><span>- VND  -</span></div>
                                    <div class="col-md-4"><span class="result">{{$product->unit_name}}</span></div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="row">
                                    <div class="col-md-1"><span></span></div>
                                    <div class="col-md-5"><span>Thuế suất   C</span></div>
                                    <div class="col-md-5"><span>0%</span></div>
                                    <div class="col-md-1"><span></span></div>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <span>Mã áp dụng thuế tuyệt đối</span>
                            </div>
                            <div class="col-md-5">
                                <div class="row">
                                    <div class="col-md-1"><span></span></div>
                                    <div class="col-md-5"><span>Số tiền thuế</span></div>
                                    <div class="col-md-5"><span></span></div>
                                    <div class="col-md-1"><span>VND</span></div>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="row">
                                    <div class="col-md-3"><span>Nước xuất xứ</span></div>
                                    <div class="col-md-5"><span></span></div>
                                    <div class="col-md-3"><span></span></div>
                                    <div class="col-md-1"><span></span></div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="row">
                                    <div class="col-md-1"><span></span></div>
                                    <div class="col-md-5"><span>Số tiền miễn giảm</span></div>
                                    <div class="col-md-5"><span></span></div>
                                    <div class="col-md-1"><span>VND</span></div>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="row">
                                    <div class="col-md-3"><span>Mã ngoài hạn ngạch</span></div>
                                    <div class="col-md-5"><span></span></div>
                                    <div class="col-md-3"><span></span></div>
                                    <div class="col-md-1"><span></span></div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-1"></div>
                                    <div class="col-md-11"><span>Số thứ tự của dòng hàng trên tờ khai tạm nhập tái xuất tương ứng</span></div>
                                </div></div>
                            <div class="col-md-5">
                                <div class="row">
                                    <div class="col-md-1"><span></span></div>
                                    <div class="col-md-5"><span>Danh mục miễn thuế nhập khẩu</span></div>
                                    <div class="col-md-5"><span>-</span></div>
                                    <div class="col-md-1"><span></span></div>
                                </div>
                            </div>
                            <div class="col-md-7"></div>
                            <div class="col-md-12"><span>Miễn / Giảm / Không chịu thuế nhập khẩu</span></div>
                        </div>
                        <span>Thuế và thu khác</span>
                        <hr>
                        <div class="row">
                            <div class="col-md-1 text-center">1</div>
                            <div class="col-md-2">
                                <span>Tên</span><br>
                                <span>Trị giá tính thuế</span><br>
                                <span>Thuế suất</span><br>
                                <span>Số tiền thế</span><br>
                                <span>Số tiền miễn giảm</span><br>
                            </div>
                            <div class="col-md-3">
                                @if ($product->vat_percent != 0 || $product->vat_cost)
                                <div class="result">Thuế GTGT</div>
                                <div class="result">{{formatCurrency($product->vat_cost, 4)}}</div>
                                <div class="result">{{formatCurrency($product->vat_percent)}}%</div>
                                <div class="result">{{formatCurrency(($product->vat_cost - ($product->vat_cost * $product->vat_percent / 100)), 4)}}</div>
                                <div></div>
                                @endif
                            </div>
                            <div class="col-md-1">
                                <div></div><br>
                                <div>VND</div>
                                <div></div><br>
                                <div>VND</div>
                                <div>VND</div>
                            </div>
                            <div class="col-md-5">
                                <div>Mã áp dụng thuế suất  <span></span></div>
                                <div>Số lượng tính thuế</div>
                                <div>Miễn / Giảm / Không chịu thuế và thu khác</div>
                                <div></div>
                                <div></div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-1 text-center">2</div>
                            <div class="col-md-2">
                                <span>Tên</span><br>
                                <span>Trị giá tính thuế</span><br>
                                <span>Thuế suất</span><br>
                                <span>Số tiền thế</span><br>
                                <span>Số tiền miễn giảm</span><br>
                            </div>
                            <div class="col-md-3">
                                @if ($product->import_tax != 0 || $product->amount_import_tax)
                                <div class="result">Thuế NK</div>
                                <div class="result">{{formatCurrency($product->amount_import_tax, 4)}}</div>
                                <div class="result">{{formatCurrency($product->import_tax)}}%</div>
                                <div class="result">{{formatCurrency(($product->amount_import_tax - ($product->amount_import_tax * $product->import_tax / 100)), 4)}}</div>
                                <div></div>
                                @endif
                            </div>
                            <div class="col-md-1">
                                <div></div><br>
                                <div>VND</div>
                                <div></div><br>
                                <div>VND</div>
                                <div>VND</div>
                            </div>
                            <div class="col-md-5">
                                <div>Mã áp dụng thuế suất  <span></span></div>
                                <div>Số lượng tính thuế</div>
                                <div>Miễn / Giảm / Không chịu thuế và thu khác</div>
                                <div></div>
                                <div></div>
                            </div>
                        </div>
                        <hr>

                        <div class="row">
                            <div class="col-md-1 text-center">3</div>
                            <div class="col-md-2">
                                <span>Tên</span><br>
                                <span>Trị giá tính thuế</span><br>
                                <span>Hệ số</span><br>
                                <span>Số tiền thế</span><br>
                                <span>Số tiền miễn giảm</span><br>
                            </div>
                            <div class="col-md-3">
                                @if ($product->amount_environment_tax != 0)
                                <div class="result">Thuế BVMT</div>
                                <div class="result">{{formatCurrency($product->amount_environment_tax, 4)}}</div>
                                <div class="result">{{formatCurrency($product->environment_tax_coefficient)}}</div>
                                <div class="result">{{formatCurrency($product->amount_environment_tax * $product->environment_tax_coefficient, 4)}}</div>
                                <div></div>
                                @endif
                            </div>
                            <div class="col-md-1">
                                <div></div><br>
                                <div>VND</div>
                                <div></div><br>
                                <div>VND</div>
                                <div>VND</div>
                            </div>
                            <div class="col-md-5">
                                <div>Mã áp dụng thuế suất  <span></span></div>
                                <div>Số lượng tính thuế</div>
                                <div>Miễn / Giảm / Không chịu thuế và thu khác</div>
                                <div></div>
                                <div></div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-1 text-center">4</div>
                            <div class="col-md-2">
                                <span>Tên</span><br>
                                <span>Trị giá tính thuế</span><br>
                                <span>Thuế suất</span><br>
                                <span>Số tiền thế</span><br>
                                <span>Số tiền miễn giảm</span><br>
                            </div>
                            <div class="col-md-3">
                                @if ($product->anti_dumping_duty != 0 || $product->amount_anti_dumping_duty != 0)
                                <div class="result">Thuế chống bán phá giá</div>
                                <div class="result">{{formatCurrency($product->amount_anti_dumping_duty, 4)}}</div>
                                <div class="result">{{formatCurrency($product->anti_dumping_duty)}}%</div>
                                <div class="result">{{formatCurrency(($product->amount_anti_dumping_duty - ($product->amount_anti_dumping_duty * $product->anti_dumping_duty / 100)), 4)}}</div>
                                <div></div>
                                @endif
                            </div>
                            <div class="col-md-1">
                                <div></div><br>
                                <div>VND</div>
                                <div></div><br>
                                <div>VND</div>
                                <div>VND</div>
                            </div>
                            <div class="col-md-5">
                                <div>Mã áp dụng thuế suất  <span></span></div>
                                <div>Số lượng tính thuế</div>
                                <div>Miễn / Giảm / Không chịu thuế và thu khác</div>
                                <div></div>
                                <div></div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-1 text-center">5</div>
                            <div class="col-md-2">
                                <span>Tên</span><br>
                                <span>Trị giá tính thuế</span><br>
                                <span>Thuế suất</span><br>
                                <span>Số tiền thế</span><br>
                                <span>Số tiền miễn giảm</span><br>
                            </div>
                            <div class="col-md-3">
                                <div class="result"></div>
                                <div class="result"></div>
                                <div class="result"></div>
                                <div class="result"></div>
                                <div></div>
                            </div>
                            <div class="col-md-1">
                                <div></div><br>
                                <div>VND</div>
                                <div></div><br>
                                <div>VND</div>
                                <div>VND</div>
                            </div>
                            <div class="col-md-5">
                                <div>Mã áp dụng thuế suất  <span></span></div>
                                <div>Số lượng tính thuế</div>
                                <div>Miễn / Giảm / Không chịu thuế và thu khác</div>
                                <div></div>
                                <div></div>
                            </div>
                        </div>
                        <hr>
                        <div class="page-break active"></div>
                    @endforeach
                </div>
            </div>
        </div>
    </body>
</html>
