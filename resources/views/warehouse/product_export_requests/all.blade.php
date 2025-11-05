@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}"/>
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
        #request-list_filter {
            display: none;
        }
    </style>
@endsection

@section('title')
    Danh sách yêu cầu xuất hàng
@endsection

@section('content')
    <div class="row">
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
                url: '{!! route('productExportRequest.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = 'all';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'created_at', title: 'Ngày lập'},
                {data: 'code', title: 'Mã phiếu'},
                {
                    data: 'type',
                    render: function (data) {
                        if(data == 13) {
                            return 'Xuất bán (hợp đồng dự án - cũ)';
                        }
                        return findType(ALL_EXPORT_TYPES, data)?.name;
                    },
                    title: 'Loại'
                },
                {data: 'contract', title: 'Số hợp đồng', orderable: false},
                {data: 'customer_name', title: 'Khách hàng'},
                {data: 'status', title: 'Trạng thái'},
                {data: 'created_by', orderable: false, title: 'Người lập'},
                {data: 'approver', orderable: false, title: 'Người duyệt'},
                {data: 'received_time', title: 'Ngày nhận'},
                {data: 'approved_time', title: 'Ngày duyệt'},
                {data: 'action', orderable: false, title: 'Hành động'}
            ],
            search_columns: [
                {
                    data: 'warehouse_id',
                    search_type: "select",
                    placeholder: "Kho hàng",
                    column_data: @json(\App\Model\Warehouse\Warehouse::getWarehousesByCurrentUser())
                },
                {data: 'product_name', search_type: "text", placeholder: "Tên, mã hàng hóa"},
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {data: 'export_type', search_type: "select", placeholder: "Loại", column_data: EXPORT_TYPES},
                {data: 'contract_code', search_type: "text", placeholder: "Số hợp đồng"},
                {data: 'customer_name', search_type: "text", placeholder: "Khách hàng"},
                {
                    data: 'status',
                    search_type: "select",
                    placeholder: "Trạng thái",
                    column_data: [
                        {id: 1, name: "Đã đề nghị"},
                        {id: 2, name: "Chờ duyệt"},
                        {id: 3, name: "Đang tạo"},
                        {id: 4, name: "Đang xuất kho"},
                        {id: 5, name: "Đã hạch toán"},
                        {id: 6, name: "Đã hủy"},
                        {id: 7, name: "Đang lập đề nghị"},
                        {id: 8, name: "Đã xuất kho"},
                        {id: 9, name: "Đang hạch toán"}
                    ]
                },
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {data: 'approver', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            ],
            search_by_time: true,
            search_by_info: true,
            create_link: '{{ route('productExportRequest.create') }}'
        })

    </script>
    @include('partials.confirm')
@endsection
