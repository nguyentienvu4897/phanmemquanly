@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
Danh sách yêu cầu xuất giữ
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
        url: '{!! route('productPrepickRequest.searchData') !!}',
        data: function (d, context) {
            DATATABLE.mergeSearch(d, context);
            d.type = 'all';
        }
    },
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Mã phiếu"},
        {data: 'request_type', title: "Loại yêu cầu"},
        {data: 'created_by', orderable: false, title: "Người lập"},
        {data: 'created_at', title: "Ngày lập"},
        {data: 'contract', orderable: false, title: "Hợp đồng"},
        {data: 'status', title: "Trạng thái"},
        {data: 'approver', orderable: false, title: "Người duyệt"},
        {data: 'approved_time', title: "Ngày duyệt"},
        {data: 'action', orderable: false, title: "Hành động"}
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
        {data: 'created_by', search_type: "select", placeholder: "Người lập", column_data: EMPLOYEES},
        {data: 'contract', search_type: "text", placeholder: "Hợp đồng"},
        {
            data: 'status', search_type: "select", placeholder: "Trạng thái",
            column_data: @json(App\Model\Warehouse\ProductPrepickRequest::STATUSES)
        },
        {
            data: 'kind', search_type: "select", placeholder: "Loại yêu cầu",
            column_data: @json(App\Model\Warehouse\ProductPrepickRequest::TYPES)
        },
        {data: 'approver', search_type: "select", placeholder: "Người duyệt", column_data: EMPLOYEES},
        {data: 'product_name', search_type: "text", placeholder: "Tên, mã hàng hóa"},
    ],
    search_by_time: true,
    search_by_info: true,
    is_big_boss: @json(Auth::user()->can('Xem phiếu hàng giữ theo tổng công ty')),
    is_boss: @json(Auth::user()->can('Xem phiếu hàng giữ theo công ty')),
    is_manager: @json(Auth::user()->can('Xem phiếu hàng giữ theo phòng ban')),
    create_link: "{{ route('productPrepickRequest.create') }}",
    print_link: "{{ route('productPrepickRequest.printList') }}",
    export_link: "{{ route('productPrepickRequest.exportList') }}"
})

$(document).on('click', '.export-button', function(event) {
    event.preventDefault();
    let data = {};
    data.type = 'all';
    mergeSearchV2(data);
    window.location.href = $(this).attr('href') + "?" + $.param(data);
})

$(document).on('click', '.print-button', function(event) {
    event.preventDefault();
    let data = {};
    data.type = 'all';
    mergeSearchV2(data);
    window.open($(this).attr('href') + "?" +  $.param(data), '_blank');
})
</script>
@include('partials.confirm')
@endsection
