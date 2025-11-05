@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
  Danh sách hợp đồng dịch vụ bảo dưỡng - sửa chữa
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div class="button-tool pb-2 text-right">
					<a href="{{ route('serviceContract.create') }}" class="btn btn-info"><i class="fa fa-plus"></i> Thêm mới</a>
				</div>
				<table id="table-list">

				</table>
			</div>
		</div>
	</div>
</div>
@include('partials.contracts.chooseExtra')
@include('sale.service_contracts.validApproveRequest')
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script>

	let datatable = new DATATABLE('table-list', {
		ajax: {
			url: '{!! route('serviceContract.searchData') !!}',
			data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
				d.type = "{{ $type }}";
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'code', title: "Số hợp đồng"},
			{data: 'customer_id', orderable: false, title: "Khách hàng"},
			{data: 'payed_cost', title: "Tổng thanh toán"},
			{data: 'created_by', orderable: false, title: "Người lập"},
			{data: 'created_at', title: "Ngày lập"},
			{data: 'approver', orderable: false, title: "Người duyệt"},
			{data: 'approved_date', title: "Ngày duyệt"},
			{data: 'valid_approver', orderable: false, title: "Người duyệt hiệu lực"},
			{data: 'valid_date', title: "Ngày hiệu lực"},
			{data: 'status', title: "Trạng thái"},
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
			{data: 'productName', search_type: "text", placeholder: "Tên hàng"},
			{data: 'productCode', search_type: "text", placeholder: "Mã hàng"},
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
			{
				data: 'status', search_type: "select", placeholder: "Trạng thái",
				column_data: [{id: 1, name: "Đã duyệt"}, {id: 2, name: "Chờ duyệt"}, {id: 3, name: "Đang tạo"}, {id: 6, name: "Có hiệu lực"}, {id: 7, name: "Chờ hiệu lực"}]
			},
            {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            {data: 'approver_id', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
		],
		search_by_info: "{{ $type }}" == 'all',
		search_by_time: true
	}).datatable;
</script>
@include('partials.confirm')
@endsection
