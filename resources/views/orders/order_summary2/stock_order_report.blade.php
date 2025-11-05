@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Theo dõi đặt tồn kho
@endsection

@section('content')
<div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-block">
                    <table id="table-list">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
    let datatable = new DATATABLE('table-list', {
        ajax: {
            url: "{!! route('orderSummary2.stockOrderReportSearchData') !!}",
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT", className: "text-center"},
            {data: 'product_name', title: "Tên hàng"},
            {data: 'product_code', title: "Mã hàng"},
            {data: 'model', title: "Model"},
            {data: 'brand', title: "Thương hiệu"},
            {data: 'po_code', title: "PO"},
            {data: 'supplier_name', title: "NCC"},
            {data: 'unit_name', title: "Đơn vị"},
            {
                data: 'addition', title: "SL đặt", className: "text-center",
                render: function(data) {
                    return Number(data);
                }
            },
            {
                data: 'contract_qty', title: "SL đã lập hợp đồng", className: "text-center",
                render: function(data) {
                    return Number(data);
                }
            },
            {
                data: 'allocated_qty', title: "SL đã về", className: "text-center",
                render: function(data) {
                    return Number(data);
                }
            },

        ],
        search_columns: [
            {data: 'product_name', search_type: "text", placeholder: "Tên hàng"},
            {data: 'product_code', search_type: "text", placeholder: "Mã hàng"},
            {data: 'model', search_type: "text", placeholder: "Model"},
            {data: 'po_code', search_type: "text", placeholder: "Số PO"},
            {
                data: 'product_type', search_type: "select", placeholder: "Loại hàng hóa",
                column_data: PRODUCT_TYPES
            },
            {
                data: 'brand_id', search_type: "select", placeholder: "Thương hiệu",
                column_data: @json(\App\Model\Product\Brand::getForSelect())
            },
            {
                data: 'manufacture_id', search_type: "select", placeholder: "Hãng sản xuất",
                column_data: @json(\App\Model\Product\Manufacture::getForSelect()),
            },
            {
                data: 'group_id', search_type: "select", placeholder: "Nhóm",
                column_data: @json(\App\Model\Product\Group::getForSelect()),
            },
            {
                data: 'supplier_id', search_type: "select", placeholder: "Nhà cung cấp",
                column_data: @json(\App\Model\Sale\Supplier::getForSelect()),
            },
        ]
    })
</script>
@endsection
