@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Danh sách phiếu kế toán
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
                url: '{!! route('bill_adjust_dept.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d._type = '{{$_type}}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code',orderable: true ,title: "Mã phiếu"},
                {data: 'bill_adjust_dept_request_code', orderable: false ,title: "Mã phiếu YCDC" },
                {data: 'total_amount' ,orderable: true, title: "Tổng phát sinh"},
                {data: 'note', orderable: false ,title: "Diễn giải"},
                {data: 'date_accounting', orderable: false ,title: "Ngày hạch toán"},
                {data: 'created_at',orderable: false ,title: "Ngày lập"},
                {data: 'created_by', orderable: false,title: "Người lập"},
                {data: 'department_name', orderable: false ,title: "Phòng ban"},
                {data: 'status', orderable: false, title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {data: 'bill_adjust_dept_request_code', search_type: "text", placeholder: "Mã phiếu YCDC"},
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người lập", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {
                    data: 'status', search_type: 'select', placeholder: "Trạng thái",
                    column_data: @json(\App\Model\IncomeExpenditure\BillAdjustDept::STATUSES)
                },
                {data: 'account', search_type: "text", placeholder: "Tên hoặc số tài khoản"},
                {data: 'contract_code', search_type: "text", placeholder: "Mã đơn hàng/hợp đồng"},
                {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
                {data: 'total_amount_from', search_type: "currency", placeholder: "Số tiền từ"},
                {data: 'total_amount_to', search_type: "currency", placeholder: "Số tiền đến"},
                {data: 'bank_name', search_type: "text", placeholder: "Ngân hàng"},
                {data: 'account_number', search_type: "text", placeholder: "STK ngân hàng"},
                {data: 'contract_created_by', search_type: "select-ajax", placeholder: "NVKD", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            ],
            search_by_info: '{{$_type}}' == 'all',
            search_by_time: true,
            create_link: "{{ route('bill_adjust_dept.create') }}"
        }).datatable;

</script>
@include('partials.confirm')
@endsection
