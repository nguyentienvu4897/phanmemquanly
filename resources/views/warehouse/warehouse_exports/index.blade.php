@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh sách phiếu xuất kho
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
        @include('partials.modals.selectEmployeeForPrintAcceptanceReport')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        const urlPrint = '{{ route('warehouseExport.printAcceptanceDeliveryReport', 'objectId') }}'
        new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('warehouseExport.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = '{{$type}}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'code', title: 'Mã phiếu'},
                {
                    data: 'type',
                    render: function(data) {
                        if(data == 13) {
                            return 'Xuất bán (hợp đồng dự án - cũ)';
                        }
                        return findType(ALL_EXPORT_TYPES, data)?.name;
                    },
                    title: 'Loại'
                },
                {data: 'created_at', title: 'Ngày lập'},
                {data: 'warehouse_export_request', orderable: false, title: 'Phiếu ĐNXK'},
                {data: 'requester', orderable: false, title: 'Người đề nghị'},
                {data: 'product_export_requester', orderable: false, title: 'Người yêu cầu'},
                {data: 'creater', orderable: false, title: 'Người lập'},
                {data: 'status', title: 'Trạng thái'},
                {data: 'step', orderable: false, title: 'Tiến trình'},
                {data: 'approver', orderable: false, title: 'Người duyệt'},
                {data: 'received_time', title: 'Ngày nhận'},
                {data: 'approved_time', title: 'Ngày duyệt'},
                {data: 'action', orderable: false, title: 'Hành động'}
            ],
            search_columns: [
                {data: 'product_name', search_type: "text", placeholder: "Tên, mã hàng hóa"},
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {data: 'export_type', search_type: "select", placeholder: "Loại", column_data: ALL_EXPORT_TYPES},
                {data: 'warehouse_export_request', search_type: "text", placeholder: "Phiếu ĐNXK"},
                {data: 'requester', search_type: "select", placeholder: "Người đề nghị", column_data: EMPLOYEES},
                {data: 'product_export_requester', search_type: "select", placeholder: "Người yêu cầu", column_data: EMPLOYEES},
                {data: 'creater', search_type: "select", placeholder: "Người lập", column_data: EMPLOYEES},
                {
                    data: 'status',
                    search_type: "select",
                    placeholder: "Trạng thái",
                    column_data: [{id: 1, name: "Đã hạch toán"}, {id: 2, name: "Chờ duyệt"}, {id: 3, name: "Đang tạo"}, {id: 4, name: "Không duyệt"}, {id: 5, name: "Đã nhập lại"}, {id: 6, name: "Đã xuất lại"}, {id: 7, name: "Đang hạch toán"}],
                },
                {data: 'approver', search_type: "select", placeholder: "Người duyệt", column_data: EMPLOYEES},
            ],
            search_by_time: true,
            search_by_info: '{{$type == 'all'}}',
            is_big_boss: @json(Auth::user()->can('Xem phiếu xuất kho theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem phiếu xuất kho theo công ty')),
            is_manager: @json(Auth::user()->can('Xem phiếu xuất kho theo phòng ban')),
            create_link: '{!! route('warehouseExport.create') !!}'
        })
    </script>
    @include('partials.confirm')
@endsection
