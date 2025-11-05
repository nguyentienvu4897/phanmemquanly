@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}"/>
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh sách phiếu nhập hàng
@endsection

@section('content')
    <div class="row" ng-controller="Warehouse">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">

                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('productImport.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = 'all';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'code', title: 'Mã phiếu'},
                {
                    data: 'type',
                    render: function (data) {
                        return findType(ALL_IMPORT_TYPES, data).name;
                    },
                    title: 'Loại'
                },
                {data: 'contract_code', title: 'Số hợp đồng'},
                {data: 'supplier', title: 'Đối tác'},
                {data: 'warehouse_import', orderable: false, title: 'Phiếu nhập kho'},
                {data: 'status', title: 'Trạng thái'},
                {data: 'requester', title: 'Người yêu cầu'},
                {data: 'created_at', title: 'Ngày lập'},
                {data: 'created_by', orderable: false, title: 'Người lập'},
                {data: 'action', orderable: false, title: 'Hành động'}
            ],
            search_columns: [
                {
                    data: 'warehouse_id',
                    search_type: "select",
                    placeholder: "Kho hàng",
                    column_data: @json(\App\Model\Warehouse\AccountingWarehouse::getWarehousesByCurrentUser())
                },
                {data: 'import_type', search_type: "select", placeholder: "Loại yêu cầu", column_data: ALL_IMPORT_TYPES},
                {data: 'product_name', search_type: "text", placeholder: "Tên, mã hàng hóa"},
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {data: 'customer', search_type: "select-ajax", placeholder: "Đối tác", url: '{{ route("customers.searchCustomerByKeywords").'?all=true' }}'},
                {data: 'requester', search_type: "select-ajax", placeholder: "Người yêu cầu", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người lập", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {
                    data: 'status',
                    search_type: "select",
                    placeholder: "Trạng thái",
                    column_data: [{id: 1, name: 'Đã hoàn thành'}, {id: 3, name: 'Đang tạo'}]
                },
                {data: 'contract_code', search_type: "text", placeholder: "Số hợp đồng"},
                {data: 'code_warehouse_import', search_type: "text", placeholder: "Mã phiếu nhập kho"},
            ],
            search_by_time: true,
            search_by_info: true,
            is_big_boss: @json(Auth::user()->can('Xem phiếu nhập hàng theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem phiếu nhập hàng theo công ty')),
            is_manager: @json(Auth::user()->can('Xem phiếu nhập hàng theo phòng ban')),
            create_link: '{{ route('productImport.create') }}'
        })
    </script>
    @include('partials.confirm')
@endsection
