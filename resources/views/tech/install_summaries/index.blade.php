@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Danh sách tổng hợp lắp đặt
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
			url: "{!! route('InstallSummary.searchData') !!}",
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'code', title: "Mã"},
			{data: 'install_plans', orderable: false, title: "Lịch"},
			{data: 'contract_code', orderable: false, title: "Hợp đồng"},
			{data: 'customer', orderable: false, title: "Khách hàng"},
			{data: 'created_by', title: "Người lập"},
			{data: 'created_at', title: "Ngày lập"},
			{data: 'status', title: "Trạng thái"},
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{
				data: 'code', search_type: "text", placeholder: "Mã"
			},
			{
				data: 'plan', search_type: "text", placeholder: "Lịch"
			},
			{
				data: 'contract', search_type: "text", placeholder: "Hợp đồng"
			},

            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
            {data: 'created_by', search_type: "select-ajax", placeholder: "Người lập", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
		],
		create_link: "{{ route('InstallSummary.create') }}",
		search_by_time: true
	}).datatable;

</script>
@include('partials.confirm')
@endsection
