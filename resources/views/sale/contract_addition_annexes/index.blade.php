@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
  Danh sách phụ lục bổ sung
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
{{--@include('sale.service_contracts.validApproveRequest', ['url' => route('ContractAdditionAnnex.validApproveRequest2', 'contractId')])--}}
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
				d.contract_type = "{{ \App\Contract::PL_BO_SUNG }}"
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'code', title: "Số phụ lục"},
			{data: 'parent_contract', orderable: false, title: "Hợp đồng"},
			{data: 'customer_id', orderable: false, title: "Khách hàng"},
			{data: 'payed_cost', orderable: false, title: "Tổng thanh toán"},
			{data: 'created_by', orderable: false, title: "Người lập"},
			{data: 'created_at', title: "Ngày lập"},
			{data: 'approver', orderable: false, title: "Người duyệt"},
			{data: 'approved_date', title: "Ngày duyệt"},
			{data: 'status', title: "Trạng thái"},
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{data: 'code', search_type: "text", placeholder: "Số phụ lục"},
			{data: 'parent_contract', search_type: "text", placeholder: "Hợp đồng"},
			{data: 'productName', search_type: "text", placeholder: "Tên hàng"},
			{data: 'productCode', search_type: "text", placeholder: "Mã hàng"},
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
			{
				data: 'status', search_type: "select", placeholder: "Trạng thái",
				column_data: @json(\App\Contract::STATUSES)
			},
            {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            {data: 'approver_id', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
		],
		search_by_info: "{{ $type }}" == 'all',
		search_by_time: true
	}).datatable;
</script>
@include('partials.contracts.js.validApproveRequestJs')
@include('partials.confirm')
@endsection
