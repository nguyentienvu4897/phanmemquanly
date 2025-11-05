@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Danh sách phiếu yêu cầu điều chỉnh công nợ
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
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script>
        let table = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('bill_adjust_dept_request.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d._type = '{{$_type}}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', orderable: false, title: "Mã phiếu"},
                {data: 'bill_income_report_code', orderable: false, title: "Số phiếu báo có"},
                {data: 'customer', orderable: false, title: "Khách hàng"},
                {data: 'total_amount', orderable: true, title: "Số tiền"},
                {data: 'created_at', orderable: false, title: "Ngày lập"},
                {data: 'created_by', orderable: false, title: "Người lập"},
                {data: 'department_name', orderable: false, title: "Phòng ban"},
                {data: 'send_approve_date', orderable: false, title: "Ngày nhận"},
                {data: 'approved_by', orderable: false, title: "Người duyệt"},
                {data: 'status', orderable: false, title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {data: 'bill_income_report_code', search_type: "text", placeholder: "Số phiếu báo có"},
                {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
                {data: 'contract', search_type: "text", placeholder: "Hợp đồng"},
                {data: 'money_from', search_type: "currency", placeholder: "Số tiền từ"},
                {data: 'money_to', search_type: "currency", placeholder: "Số tiền đến"},
                {
                    data: 'created_by', search_type: "select", placeholder: "Người lập",
                    column_data: EMPLOYEES
                },
                {
                    data: 'status', search_type: 'select', placeholder: "Trạng thái",
                    column_data: @json(\App\Model\IncomeExpenditure\BillAdjustDeptRequest::STATUSES)
                },
            ],
            search_by_info: '{{$_type}}' === 'all',
            search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem tất cả phiếu yêu cầu điều chỉnh của tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem tất cả phiếu yêu cầu điều chỉnh của công ty')),
            is_manager: @json(Auth::user()->can('Xem tất cả phiếu yêu cầu điều chỉnh của phòng ban')),
            create_link: "{{ route('bill_adjust_dept_request.create') }}"
        }).datatable;

    </script>
    @include('partials.confirm')
@endsection
