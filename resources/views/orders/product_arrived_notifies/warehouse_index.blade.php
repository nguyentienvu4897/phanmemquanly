@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
        #table_list_filter {
            display: none;
        }
    </style>
@endsection
@section('title')
    Quản lý phiếu báo hàng về
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('product_arrived_notifies') }}
@endsection
@section('content')
    <div ng-cloak>
        <div class="row">
            <div class="col-lg-12">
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
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script>
        let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('productArrivedNotify.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
					d.type = 'warehouse';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Mã"},
                {data: 'created_at', title: "Ngày tạo"},
                {data: 'warehouse', orderable: false, title: "Kho"},
                {data: 'contracts', orderable: false, title: "Hợp đồng"},
                {data: 'supplier', orderable: false, title: "Nhà cung cấp"},
                {data: 'status', title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã"},
                {data: 'contract', search_type: "text", placeholder: "Hợp đồng"},
                {data: 'product', search_type: "text", placeholder: "Tên, mã hàng"},
                {
                    data: 'warehouse', search_type: "select", placeholder: "Kho",
                    column_data: @json(\App\Model\Warehouse\Warehouse::getForSelect())
                },
                {
                    data: 'supplier_id', search_type: "select", placeholder: "NCC",
                    column_data: @json(\App\Model\Sale\Supplier::getForSelect())
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: [{id: 1, name: 'Đã yêu cầu nhập hàng'}, {id: 2, name: 'Đã gửi'}]
                },
            ],
            search_by_time: true
	    })
    </script>
    @include('partials.confirm')
@endsection
