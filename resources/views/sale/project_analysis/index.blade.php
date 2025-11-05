@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Danh sách phân tích giá dự án
@endsection

@section('content')
<div class="row" ng-controller="Sale">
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
			url: '{!! route('ProjectAnalysis.searchData') !!}',
			data: function (d) {
				mergeSearch(d);
                d.type = "{{ $type }}";
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'created_at', title: "Ngày lập"},
			{data: 'code', title: "Số phân tích giá"},
            {data: 'project_quotation_id', title: "Số báo giá"},
			{data: 'approver_id', title: "Người duyệt"},
			{data: 'approved_time', title: "Ngày duyệt"},
			{data: 'status', title: "Trạng thái"},
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{data: 'code', search_type: "text", placeholder: "Số phân tích giá"},
			{data: 'project_quotation', search_type: "text", placeholder: "Số báo giá"},
			{
				data: 'status', search_type: "select", placeholder: "Trạng thái",
				column_data: @json(\App\Model\Sale\ProjectQuotation::STATUSES)
			},
            {data: 'approver_id', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
		],
		search_by_time: true,
		create_link: "{{ route('ProjectAnalysis.create') }}"
	}).datatable;

	app.controller('Sale', function ($scope) {

    });
</script>
@include('partials.confirm')
@endsection
