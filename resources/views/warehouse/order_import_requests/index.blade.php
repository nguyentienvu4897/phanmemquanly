@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Danh sách Phiếu tổng hợp chi phí nhập khẩu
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
<script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
	let datatable = new DATATABLE('table-list', {
		ajax: {
			url: '{!! route('orderImportRequest.searchData') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
				d.type = "{{ $type }}";
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'code', title: "Mã"},
			{data: 'customs_declarations', orderable: false, title: "Số tờ khai"},
			{data: 'invoice2', orderable: false, title: "Invoice"},
			{data: 'contract', orderable: false, title: "Hợp đồng"},
			{data: 'created_by', title: "Người tạo"},
			{data: 'created_at', title: "Ngày tạo"},
			{data: 'status', title: "Trạng thái"},
			{data: 'received_time', title: "Ngày nhận"},
			{data: 'approver_id', title: "Người duyệt"},
			{data: 'approved_time', title: "Ngày duyệt"},
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{data: 'code', search_type: "text", placeholder: "Mã"},
			{data: 'declaration_number', search_type: "text", placeholder: "Số tờ khai"},
			{data: 'contract', search_type: "text", placeholder: "Hợp đồng"},
			{data: 'productName', search_type: "text", placeholder: "Tên hàng"},
			{data: 'productCode', search_type: "text", placeholder: "Mã hàng"},
            {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            {data: 'approver', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
			{
				data: 'status', search_type: "select", placeholder: "Trạng thái",
				column_data: [{id: 1, name: "Đã duyệt"}, {id: 2, name: "Chờ duyệt"}, {id: 3, name: "Đang tạo"}]
			},
		],
		search_by_time: true,
        search_by_info: '{{$type}}' == 'all',
        is_big_boss: @json(Auth::user()->can('Xem tổng hợp chi phí nhập khẩu theo tổng công ty')),
        is_boss: @json(Auth::user()->can('Xem tổng hợp chi phí nhập khẩu theo công ty')),
        is_manager: @json(Auth::user()->can('Xem tổng hợp chi phí nhập khẩu theo phòng ban')),
		create_link: "{{ route('orderImportRequest.create') }}",
	}).datatable;

</script>
@include('partials.confirm')
@endsection
