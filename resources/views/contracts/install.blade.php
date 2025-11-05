@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
	@if ($type == 'need_supervision')
		Danh sách hợp đồng chờ giám sát thi công
	@elseif ($type == 'need_design')
  		Danh sách hợp đồng chờ khảo sát, thiết kế
	@else
		Danh sách hợp đồng cần lắp đặt
	@endIf

@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('contracts') }}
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
@include('partials.contracts.chooseExtra')
@include('partials.contracts.validApproveRequest')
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
			url: '{!! route('contract.searchData') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
				d.type = "{{ $type }}";
				d.contract_type = "{{ \App\Contract::HOP_DONG }}";
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'code', title: "Số hợp đồng"},
			{data: 'customer_id', orderable: false, title: "Khách hàng"},
			{data: 'created_by', orderable: false, title: "NVKD"},
			{
				data: 'ground_design_date', title: "Khảo sát thiết kế",
				render: function(data) {
					return dateGetter(data);
				}
			},
			{
				data: 'construction_supervision_date', title: "Giám sát thi công",
				render: function(data) {
					return dateGetter(data);
				}
			},
			{
				data: 'expect_install_date', title: "Lắp đặt",
				render: function(data) {
					return dateGetter(data);
				}
			},
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
			{data: 'productName', search_type: "text", placeholder: "Tên hàng"},
			{data: 'productCode', search_type: "text", placeholder: "Mã hàng"},
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
            {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            {data: 'approver_id', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
		],
		search_by_time: true
	}).datatable;
</script>
@include('partials.contracts.js.validApproveRequestJs')
@include('partials.confirm')
@endsection
