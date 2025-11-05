@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Danh sách yêu cầu hạch toán hoa hồng tháng
@endsection

@section('content')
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
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('monthlyCommissionAccountingRequest.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = "{{ $type }}";
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Mã phiếu", orderable: false},
                {data: 'customer', title: "Khách hàng", orderable: false, class: 'p-0 w-250'},
                {data: 'contract', title: "Hợp đồng", orderable: false, class: 'p-0 w-200'},
                {data: 'monthly_commission_balance', title: "Số dư HH tháng", orderable: false, class: 'p-0 w-125 text-right'},
                {data: 'amount', title: "Tổng tiền", class: "text-right w-125"},
                {data: 'created_at', title: "Ngày lập"},
                {data: 'created_by', title: "Người lập"},
                {data: 'department', title: "Phòng ban"},
                {data: 'approved_time', title: "Ngày duyệt"},
                {data: 'approver_id', title: "Người duyệt"},
                {data: 'status', title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã"},
                {data: 'contractable_code', search_type: "text", placeholder: "Số hợp đồng"},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Sale\MonthlyCommissionAccountingRequest::STATUSES)
                },
                {
                    data: 'employee_create', search_type: "select-ajax", placeholder: "Người tạo",
                    url: '{{ route("employee.searchEmployeeByKeyword") }}'
                },
                {
                    data: 'approver', search_type: "select-ajax", placeholder: "Người duyệt",
                    url: '{{ route("employee.searchEmployeeByKeyword") }}'
                },
                {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
            ],
            search_by_info: "{{ in_array($type, ['all', 'waiting']) }}",
            search_by_time: true,
            @if($type == 'index')
            create_link: "{{ route('monthlyCommissionAccountingRequest.create') }}"
            @endif
        }).datatable;

    </script>
    @include('partials.confirm')
@endsection
