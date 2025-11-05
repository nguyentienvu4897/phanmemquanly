@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Danh sách phiếu ủy nhiệm chi tiền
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
                url: '{!! route('bill_payment_authorization.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d._type = '{{$_type}}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code',orderable: false ,title: "Mã phiếu"},
                {data: 'code_bill_payment_request',orderable: false ,title: "Mã phiếu đề nghị chi"},
                {data: 'type',orderable: false ,title: "Loại chi"},
                {data: 'created_by_request',orderable: false ,title: "Người đề nghị"},
                {data: 'created_at',orderable: false ,title: "Ngày lập"},
                {data: 'created_by', orderable: false,title: "Người lập"},
                {data: 'status', orderable: false ,title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {data: 'code_bill_payment_request', search_type: "text", placeholder: "Mã phiếu đề nghị chi"},
                {
                    data: 'type', search_type: 'select', placeholder: "Loại chi",
                    column_data: @json(\App\Model\IncomeExpenditure\BillPaymentRequest::type_for_select([4]))
                },
                {
                    data: 'created_by', search_type: "select", placeholder: "Người lập",
                    column_data: EMPLOYEES
                },
                {
                    data: 'created_by_request', search_type: "select", placeholder: "Người đề nghị",
                    column_data: EMPLOYEES
                },
                {
                    data: 'status', search_type: 'select', placeholder: "Trạng thái",
                    column_data: @json(\App\Model\IncomeExpenditure\BillPaymentAuthorization::STATUSES)
                },
            ],
            search_by_info: '{{$_type}}' == 'all',
            search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem tất cả phiếu ủy nhiệm chi của tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem tất cả phiếu ủy nhiệm chi của công ty')),
            create_link: "{{ route('bill_payment_authorization.create') }}"
        }).datatable;

</script>
@include('partials.confirm')
@endsection
