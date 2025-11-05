@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Danh sách yêu cầu điều chuyển hàng giữ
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
            url: '{!! route('PrepickTransfer2.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
                d.type = '{{ $type }}';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Mã phiếu"},
            {data: 'created_at', title: "Ngày lập"},
            {data: 'to_employee', orderable: false, title: "Người nhận"},
            {data: 'to_customer', orderable: false, title: "Khách nhận"},
            {data: 'created_by', orderable: false, title: "Người lập"},
            {data: 'status', title: "Trạng thái"},
            {data: 'approver', orderable: false, title: "Người duyệt"},
            {data: 'approved_time', title: "Ngày duyệt"},
            {data: 'action', orderable: false, title: "Hành động"}
        ],
        search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {data: 'product', search_type: "text", placeholder: "Tên, mã hàng"},
                {
                    data: 'to_employee', search_type: "select", placeholder: "Người nhận",
                    column_data: EMPLOYEES
                },
                {
                    data: 'to_customer', search_type: "select", placeholder: "Khách nhận",
                    column_data: @json(App\Model\Sale\Customer::getForSelect())
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(App\Model\Warehouse\PrepickTransfer2::STATUSES)
                },
                {
                    data: 'created_by', search_type: "select", placeholder: "Người lập",
                    column_data: EMPLOYEES
                },
                {
                    data: 'approver', search_type: "select", placeholder: "Người duyệt",
                    column_data: EMPLOYEES
                },
        ],
        create_link: "{{ route('PrepickTransfer2.create') }}",
        search_by_time: true,
        search_by_info: '{{$type}}' == 'all',
        is_big_boss: @json(Auth::user()->can('Xem phiếu hàng giữ theo tổng công ty')),
        is_boss: @json(Auth::user()->can('Xem phiếu hàng giữ theo công ty')),
        is_manager: @json(Auth::user()->can('Xem phiếu hàng giữ theo phòng ban')),
    })

</script>
@include('partials.confirm')
@endsection
