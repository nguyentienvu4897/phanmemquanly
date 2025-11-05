@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Danh sách định mức công đi lại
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
			url: "{!! route('MovingNorm.searchData') !!}",
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'company', title: "Công ty"},
			{data: 'updated_by', title: "Người sửa gần nhất"},
			{data: 'updated_at', title: "Ngày sửa"},
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{
				data: 'company_id', search_type: "select", placeholder: "Công ty",
				column_data: @json(\App\Model\Common\Company::getForSelect())
			},
			{
				data: 'updated_by', search_type: "select", placeholder: "Người sửa gần nhất",
				column_data: EMPLOYEES
			},
		],
		create_link: "{{ route('MovingNorm.create') }}"
	}).datatable;

</script>
@include('partials.confirm')
@endsection
