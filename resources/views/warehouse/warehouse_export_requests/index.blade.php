@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
	#request-list_filter {
		display: none;
	}
</style>
@endsection

@section('title')
  Danh sách đề nghị xuất kho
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
</div>

@endsection

@section('script')
<script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
    let type = '{{ $type }}';
    new DATATABLE('table-list', {
        ajax: {
            url: '{!! route('warehouseExportRequest.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
                d.type = type ? type : 'index';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: 'STT'},
            {data: 'code', title: 'Mã phiếu'},
            {
                data: 'type',
                render: function(data) {
                    return findType(ALL_EXPORT_TYPES, data)?.name;
                },
                title: 'Loại'
            },
            {data: 'product_export_request', orderable: false, title: 'Phiếu YCXH'},
            {data: 'customer', orderable: false, title: 'Khách hàng'},
            {data: 'requester', orderable: false, title: 'Người yêu cầu'},
            {data: 'created_by', orderable: false, title: 'Người lập'},
            {data: 'created_at', title: 'Ngày lập'},
            {data: 'status', title: 'Trạng thái'},
            {data: 'approver', orderable: false, title: 'Người duyệt'},
            {data: 'received_time', title: 'Ngày nhận'},
            {data: 'approved_time', title: 'Ngày duyệt'},
            {data: 'action', orderable: false, title: 'Hành động'}
        ],
        search_columns: [
            {data: 'product_name', search_type: "text", placeholder: "Tên, mã hàng hóa"},
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
            {data: 'export_type', search_type: "select", placeholder: "Loại", column_data: ALL_EXPORT_TYPES},
            {data: 'product_export_request', search_type: "text", placeholder: "Phiếu YCXH"},
            {data: 'requester', search_type: "select", placeholder: "Người yêu cầu", column_data: EMPLOYEES},
            {data: 'created_by', search_type: "select", placeholder: "Người lập", column_data: EMPLOYEES},
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
            {
                data: 'status',
                search_type: "select",
                placeholder: "Trạng thái",
                column_data: [
                    {id: 1, name: "Đang xuất kho"},
                    {id: 2, name: "Chờ duyệt"},
                    {id: 3, name: "Đang tạo"},
                    {id: 4, name: "Đã hạch toán"},
                    {id: 5, name: "Đã hủy"},
                    {id: 6, name: "Đã xuất kho"},
                    {id: 7, name: "Đang hạch toán"}
                ]
            },
            {data: 'approver', search_type: "select", placeholder: "Người duyệt", column_data: EMPLOYEES},
        ],
        search_by_time: true,
        search_by_info: type === 'all' ? true : false,
        is_big_boss: @json(Auth::user()->can('Xem đề nghị xuất kho theo tổng công ty')),
        is_boss: @json(Auth::user()->can('Xem đề nghị xuất kho theo công ty')),
        is_manager: @json(Auth::user()->can('Xem đề nghị xuất kho theo phòng ban')),
    })

</script>
@include('partials.confirm')
@endsection
