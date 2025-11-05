@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh sách phiếu duyệt kết quả
@endsection

@section('content')
    <div class="row" >
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <table id="table-list">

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
                url: '{!! route('WrApproveResults.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = '{{ $type }}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'code', title: 'Số phiếu duyệt kết quả'},
                {data: 'wr_assign_task_code', title: 'Số phiếu giao việc'},
                {data: 'wr_contract_code', title: 'Số hợp đồng'},
                {data: 'request_code', title: 'Số phiếu y/c'},
                {data: 'customer', orderable: false, title: 'Khách hàng'},
                {data: 'requester', orderable: false, title: 'Người yêu cầu'},
                {data: 'executor', orderable: false, title: 'Người thực hiện'},
                {data: 'expected_time', title: 'Thời gian dự kiến'},
                {data: 'sum_amount_rate_effort', title: 'Tổng công định mức'},
                {data: 'created_by', title: 'Người lập'},
                {data: 'created_at', title: 'Ngày lập'},
                {data: 'status', title: 'Trạng thái'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Số phiếu duyệt kết quả"},
                {data: 'wr_assign_task_code', search_type: "text", placeholder: "Số phiếu giao việc"},
                {data: 'wr_service_contract_code', search_type: "text", placeholder: "Số hợp đồng"},
                {
                    data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng",
                    url: '{{ route("customers.searchCustomerByKeywords") }}'
                },
                {
                    data: 'requester_id', search_type: "select", placeholder: "Người yêu cầu",
                    column_data: EMPLOYEES
                },
                {
                    data: 'created_by', search_type: "select", placeholder: "Người lập",
                    column_data: EMPLOYEES
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Customers\WrAssignTask::APPROVE_STATUSES)
                },
            ],
            search_by_time: true,
            search_by_info: "{{ $type }}" == 'all',
            is_big_boss: @json(Auth::user()->can('Xem phiếu duyệt kết quả theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem phiếu duyệt kết quả theo công ty')),
            is_manager: @json(Auth::user()->can('Xem phiếu duyệt kết quả theo phòng ban')),
            // create_link: '{{ route('warrantyRepairRequest.create') }}'
        })

    </script>
    @include('partials.confirm')
@endsection
