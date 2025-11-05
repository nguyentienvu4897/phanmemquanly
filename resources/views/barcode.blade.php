@extends('layouts.barcode')
@section('content')
<?php $currentPage = 0 ?>
@foreach ($result as $key=>$info)

    @if(!in_array($info['barcode_template_type'], [2,6]))
        @for ($i = 1; $i <= $info['number']; $i++) <?php $currentPage++ ?>
            <section class="<?php if($currentPage == $totalPage) { echo 'sheet padding-2mm'; } else {echo 'sheet padding-2mm break-page';} ?>">
                <div class="barcode" style="height: 100mm; overflow: hidden;padding: 5px; border: 1px solid;">
                    <p class="custom-p product-name" style="text-align: center; margin-bottom: 10px; text-transform: uppercase">{!! $info['product_name'] !!}</p>
                    <p class="text-uppercase text-center" style="text-align: center; font-size: 12px; margin: 5px 0"><b>Model: {!! $info['model'] !!}</b></p>
                    <svg class="fullBarcode{!! $key !!}"></svg>
                    <div style="text-align: left">
                        <p class="custom-p small">
                            - Đơn vị sản xuất: {!! $info['supplier'] !!}
                        </p>
                        <p class="custom-p small">
                            - Địa chỉ: {!! $info['address'] !!}
                        </p>
                        <p class="custom-p small">
                            - Đơn vị nhập khẩu: {!! $info['importer'] !!}
                        </p>
                        <p class="custom-p small">
                            - Địa chỉ: {!! $info['address_2'] !!}
                        </p>
                        @if($info['barcode_template_type'] != 2)
                            <p class="custom-p small">
                                <span> - SĐT: {!! $info['tel'] !!} </span>
                                <span style="margin-left: 10px">- Fax: {!! $info['fax'] !!}</span>
                            </p>
                        @endIf
                        @if($info['barcode_template_type'] == 3)
                            <p class="custom-p small">
                                - Thành phần: {!! $info['ingredient'] !!}
                            </p>
                        @endIf
                        @if($info['barcode_template_type'] != 3)
                            <p class="custom-p small">
                                - Năm sản xuất: {!! $info['year'] !!}
                            </p>
                        @endIf
                        @if($info['barcode_template_type'] == 3)
                            <p class="custom-p small">
                                - NSX: {!! $info['nsx'] !!}
                            </p>
                            @if(!empty($info['hsd']))
                                <p class="custom-p small">
                                    - HSD: {!! $info['hsd'] !!}
                                </p>
                            @endIf
                        @endIf
                        @if($info['barcode_template_type'] == 4)
                            <p class="custom-p small">
                                - Nhãn hiệu: {!! $info['brand'] !!}
                            </p>
                            <p class="custom-p small">
                                - Mã phụ tùng: {!! $info['code'] !!}
                            </p>
                        @endIf
                        <p class="custom-p small">
                            <span> - Model: {!! $info['model'] !!} </span>
                            <span style="margin-left: 10px">- Xuất xứ: {!! $info['origin'] !!}</span>
                        </p>
                        @if($info['barcode_template_type'] != 4)
                            <p class="custom-p small">
                                - Định lượng: {!! $info['unit_name'] !!}
                            </p>
                        @endIf
                        <p class="custom-p small">
                            - Thông tin cảnh báo an toàn: {!! $info['warning'] !!}
                        </p>
                        @if($info['barcode_template_type'] != 4)
                            <p class="custom-p small">
                                - Hướng dẫn sử dụng: {!! $info['user_manual'] !!}
                            </p>
                        @endIf
                        <p class="custom-p small">
                            - Thông số kĩ thuật:
                        </p>
                        <p class="custom-p small" style="margin-left: 10px">
                            {!! html_entity_decode($info['attribute']) !!}
                        </p>
                    </div>
                    <svg class="barcode{!! $key !!}"></svg>
                </div>
            </section>
        @endfor
    @else
        <?php $numberRow = ceil($info['number']/2) ?>
        @for ($i = 1; $i <= $numberRow; $i++) <?php $currentPage++ ?>
            <div style="display: flex" class="<?php if($currentPage == $totalPage) { echo ''; } else {echo 'break-page';} ?>">
                <section class="sheet2 padding-1mm" style="height: 68mm">
                    <div class="barcode" style="height: 65mm; overflow: hidden;padding: 5px;  border: 1px solid;">
                        <p class="custom-p product-name-2" style="text-align: center; margin-bottom: 5px; text-transform: uppercase">{!! $info['product_name'] !!}</p>
                        <p class="text-uppercase text-center" style="text-align: center; font-size: 7px; margin: 2px 0"><b>Model: {!! $info['model'] !!}</b></p>
                        <svg class="fullBarcode{!! $key !!}"></svg>
                        <div style="text-align: left; margin-top: -5px;">
                            <p class="custom-p small2">
                                - Đơn vị sản xuất: {!! $info['supplier'] !!}
                            </p>
                            <p class="custom-p small2">
                                - Địa chỉ: {!! $info['address'] !!}
                            </p>
                            <p class="custom-p small2">
                                - Đơn vị nhập khẩu: {!! $info['importer'] !!}
                            </p>
                            <p class="custom-p small2">
                                - Địa chỉ: {!! $info['address_2'] !!}
                            </p>
                            @if($info['barcode_template_type'] != 2)
                                <p class="custom-p small2">
                                    <span> - SĐT: {!! $info['tel'] !!} </span>
                                    <span style="margin-left: 10px">- Fax: {!! $info['fax'] !!}</span>
                                </p>
                            @endIf
                            @if($info['barcode_template_type'] == 3)
                                <p class="custom-p small2">
                                    - Thành phần: {!! $info['ingredient'] !!}
                                </p>
                            @endIf
                            @if($info['barcode_template_type'] != 3)
                                <p class="custom-p small2">
                                    - Năm sản xuất: {!! $info['year'] !!}
                                </p>
                            @endIf
                            <p class="custom-p small2">
                                <span> - Model: {!! $info['model'] !!} </span>
                                <span style="margin-left: 10px">- Xuất xứ: {!! $info['origin'] !!}</span>
                            </p>
                            <p class="custom-p small2">
                                - Định lượng: {!! $info['unit_name'] !!}
                            </p>
                            @if($info['barcode_template_type'] != 2)
                                <p class="custom-p small2">
                                    - Thông tin cảnh báo an toàn: {!! $info['warning'] !!}
                                </p>
                            @endIf
                            <p class="custom-p small2">
                                - Hướng dẫn sử dụng: {!! $info['user_manual'] !!}
                            </p>
                            <p class="custom-p small2">
                                - Thông số kĩ thuật:
                            </p>
                            <p class="custom-p small2" style="margin-left: 10px">
                                {!! html_entity_decode($info['attribute']) !!}
                            </p>
                        </div>
                        <svg class="barcode{!! $key !!}"></svg>
                    </div>
                </section>
                @if(($i - 1)*2 + 1 < $info['number'])
                    <section class="<?php if($currentPage == $totalPage) { echo 'sheet2 padding-1mm'; } else {echo 'sheet2 padding-1mm break-page';} ?>">
                        <div class="barcode" style="height: 55mm; overflow: hidden;padding: 5px;  border: 1px solid;">
                            <p class="custom-p product-name-2" style="text-align: center; margin-bottom: 5px; text-transform: uppercase">{!! $info['product_name'] !!}</p>
                            <p class="text-uppercase text-center" style="text-align: center; font-size: 7px; margin: 2px 0"><b>Model: {!! $info['model'] !!}</b></p>
                            <svg class="fullBarcode{!! $key !!}"></svg>
                            <div style="text-align: left; margin-top: -5px;">
                                <p class="custom-p small2">
                                    - Đơn vị sản xuất: {!! $info['supplier'] !!}
                                </p>
                                <p class="custom-p small2">
                                    - Địa chỉ: {!! $info['address'] !!}
                                </p>
                                <p class="custom-p small2">
                                    - Đơn vị nhập khẩu: {!! $info['importer'] !!}
                                </p>
                                <p class="custom-p small2">
                                    - Địa chỉ: {!! $info['address_2'] !!}
                                </p>
                                @if($info['barcode_template_type'] != 2)
                                    <p class="custom-p small2">
                                        <span> - SĐT: {!! $info['tel'] !!} </span>
                                        <span style="margin-left: 10px">- Fax: {!! $info['fax'] !!}</span>
                                    </p>
                                @endIf
                                @if($info['barcode_template_type'] == 3)
                                    <p class="custom-p small2">
                                        - Thành phần: {!! $info['ingredient'] !!}
                                    </p>
                                @endIf
                                @if($info['barcode_template_type'] != 3)
                                    <p class="custom-p small2">
                                        - Năm sản xuất: {!! $info['year'] !!}
                                    </p>
                                @endIf
                                <p class="custom-p small2">
                                    <span> - Model: {!! $info['model'] !!} </span>
                                    <span style="margin-left: 10px">- Xuất xứ: {!! $info['origin'] !!}</span>
                                </p>
                                <p class="custom-p small2">
                                    - Định lượng: {!! $info['unit_name'] !!}
                                </p>
                                @if($info['barcode_template_type'] != 2)
                                    <p class="custom-p small2">
                                        - Thông tin cảnh báo an toàn: {!! $info['warning'] !!}
                                    </p>
                                @endIf
                                <p class="custom-p small2">
                                    - Hướng dẫn sử dụng: {!! $info['user_manual'] !!}
                                </p>
                                <p class="custom-p small2">
                                    - Thông số kĩ thuật:
                                </p>
                                <p class="custom-p small2" style="margin-left: 10px">
                                    {!! html_entity_decode($info['attribute']) !!}
                                </p>
                            </div>
                            <svg class="barcode{!! $key !!}"></svg>
                        </div>
                    </section>
                @endIf
            </div>

        @endfor
    @endIf
@endforeach
@endsection
    @section('script')
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.3/dist/JsBarcode.all.min.js">
    </script>
    <script>
        var result = @json($result);
    const fontSize = 10;
    var config = {
        width: 1, height: 15, fontSize: fontSize
    }
    for(let i = 0; i < result.length; i++) {
        let fullBarcode = result[i].fullBarcode;
        let barcode_template_type = result[i].barcode_template_type;
        if(barcode_template_type == 2) {
            config.height = 15;
        } else {
            config.height = 40;
        }
        let barcode = result[i].barcode;
        if(result[i].showFull == 'all') {
            if(result[i].fullBarcode) {
                JsBarcode(`.fullBarcode${i}`, fullBarcode, config);
            } else {
                $(`.fullBarcode${i}`).css("display", "none");
            }

            if(result[i].barcode) {
                JsBarcode(`.barcode${i}`, barcode, config);
            } else {
                $(`.barcode${i}`).css("display", "none");
            }

        }

        if(result[i].showFull == 'barcode') {
            $(`.fullBarcode${i}`).css("display", "none");

            if(result[i].barcode) {
                JsBarcode(`.barcode${i}`, barcode, config);
            } else {
                $(`.barcode${i}`).css("display", "none");
            }

        }

        if(result[i].showFull == 'fullBarcode') {
            $(`.barcode${i}`).css("display", "none");

            if(result[i].fullBarcode) {
                JsBarcode(`.fullBarcode${i}`, fullBarcode, config);
            } else {
                $(`.fullBarcode${i}`).css("display", "none");
            }

        }
    }
    // JsBarcode("#barcode", fullBarcode, { width: 1.5 });
    </script>
    @endsection
