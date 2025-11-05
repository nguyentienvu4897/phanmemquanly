@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Danh sách phiếu đề nghị thanh toán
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
                url: '{!! route('bill_payment_request.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d._type = '{{$_type}}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code',orderable: false ,title: "Mã phiếu"},
                {data: 'type',orderable: false ,title: "Loại chi"},
                {data: 'type_payment',orderable: false ,title: "Hình thức thanh toán"},
                {data: 'customer',orderable: false ,title: "Khách hàng"},
                {data: 'total_payment_money_request' , title: "Số tiền"},
                {data: 'created_at',orderable: false ,title: "Ngày lập"},
                {data: 'manage_approved_time',orderable: false ,title: "Ngày nhận"},
                {data: 'created_by', orderable: false,title: "Người lập"},
                {data: 'department_name', orderable: false ,title: "Phòng ban"},
                {data: 'status', orderable: false ,title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {data: 'reason', search_type: "text", placeholder: "Lý do chi"},
                {data: 'payment_money_request_from', search_type: "currency", placeholder: "Số tiền đề nghị thanh toán từ"},
                {data: 'payment_money_request_to', search_type: "currency", placeholder: "Số tiền đề nghị thanh toán đến"},
                {
                    data: 'type', search_type: 'select', placeholder: "Loại chi",
                    column_data: @json(\App\Model\IncomeExpenditure\BillPaymentRequest::type_for_select([4]))
                },
                {
                    data: 'type_payment', search_type: 'select', placeholder: "Hình thức thanh toán",
                    column_data: @json(\App\Model\IncomeExpenditure\BillPaymentRequest::type_payment_for_select())
                },
                {
                    data: 'created_by', search_type: "select", placeholder: "Người lập",
                    column_data: EMPLOYEES
                },
                {
                    data: 'status', search_type: 'select', placeholder: "Trạng thái",
                    column_data: @json(\App\Model\IncomeExpenditure\BillPaymentRequest::STATUSES)
                },
                {data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
                {data: 'supplier_id', search_type: "select", placeholder: "Nhà cung cấp", column_data: @json(\App\Model\Sale\Supplier::getForSelect())},
            ],
            search_by_info: '{{$_type}}' == 'all',
            search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem tất cả phiếu đề nghị thanh toán của tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem tất cả phiếu đề nghị thanh toán của công ty')),
            is_manager: @json(Auth::user()->can('Xem tất cả phiếu đề nghị thanh toán của phòng ban')),
            create_link: "{{ route('bill_payment_request.create') }}"
        }).datatable;

</script>
@include('partials.confirm')
@endsection
