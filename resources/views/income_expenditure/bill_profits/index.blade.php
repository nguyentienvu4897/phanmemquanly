@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Danh sách phiếu tính lãi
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
                url: '{!! route('bill_profits.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d._type = '{{$_type}}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'created_at',orderable: false ,title: "Ngày lập"},
                {data: 'date_accounting',orderable: false ,title: "Ngày hạch toán"},
                {data: 'code',orderable: false ,title: "Mã phiếu"},
                {data: 'customer', orderable: false ,title: "Khách hàng"},
                {data: 'employee_name', orderable: false ,title: "NVKD"},
                {data: 'department_name', orderable: false ,title: "Phòng ban"},
                {data: 'to_date', orderable: false ,title: "Tính lãi đến"},
                {data: 'interest_rate', orderable: false ,title: "Lãi suất"},
                {data: 'sum_money_interest', orderable: false ,title: "Tổng tiền lãi"},
                {data: 'created_by', orderable: false,title: "Người lập"},
                {data: 'status', orderable: false ,title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
                {data: 'employee_id', search_type: "select-ajax", placeholder: "Nhân viên", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {data: 'to_date', search_type: "date", placeholder: "Tính lãi đến"},
                {data: 'interest_rate', search_type: "text", placeholder: "Lãi suất"},
                {
                    data: 'created_by', search_type: "select", placeholder: "Người lập",
                    column_data: EMPLOYEES
                },
                {data: 'money_interest_from', search_type: "currency", placeholder: "Tiền lãi từ"},
                {data: 'money_interest_to', search_type: "currency", placeholder: "Tiền lãi đến"},
                {
                    data: 'status', search_type: 'select', placeholder: "Trạng thái",
                    column_data: @json(\App\Model\IncomeExpenditure\BillProfit::STATUSES)
                },
            ],
            search_by_info: '{{$_type}}' == 'all',
            search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem tất cả phiếu tính lãi của tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem tất cả phiếu tính lãi của công ty')),
            is_manager: @json(Auth::user()->can('Xem tất cả phiếu tính lãi của phòng ban')),
            create_link: "{{ route('bill_profits.create') }}"
        }).datatable;

</script>
@include('partials.confirm')
@endsection
