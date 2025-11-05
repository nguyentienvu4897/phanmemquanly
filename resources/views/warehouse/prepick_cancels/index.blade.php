@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
  Danh sách hủy hàng giữ
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
					<thead>
						<tr>
							<th>STT</th>
							<th>Mã phiếu</th>
							<th>Phiếu yêu cầu</th>
							<th>Người yêu cầu</th>
							<th>Người lập</th>
							<th>Ngày lập</th>
							<th>Hành động</th>
						</tr>
					</thead>
					<thead class="search-column">
						<tr>
							<th></th>
							<th class="text-search" data-column="code"></th>
							<th></th>
							<th class="select-search" data-column="requester"></th>
							<th class="select-search" data-column="created_by"></th>
							<th></th>
							<th></th>
						</tr>
					</thead>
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
	column_data = {
		created_by: @json(\App\Employee::getAll()),
		requester: @json(\App\Employee::getAll()),
	}

	initSearchColumn('table-list');

	var datatable;
	var tableElement = $('#table-list');
	datatable = tableElement.DataTable({
		responsive: true,
		processing: true,
		serverSide: true,
		order: [],
		ajax: {
			url: '{!! route('prepickCancel.searchData') !!}',
			data: function (d) {
				mergeSearch(d);
			}
		},
		language: i18nDataTable,
		columns: [
			{data: 'DT_RowIndex', orderable: false},
			{data: 'code'},
			{data: 'prepick_cancel_request', orderable: false},
			{data: 'requester', orderable: false},
			{data: 'created_by', orderable: false},
			{data: 'created_at'},
			{data: 'action', orderable: false}
		],
		initComplete: datatableInitComplete(),
		drawCallback: function() {
			saveSearch(datatable);
		}
	});

</script>
@include('partials.confirm')
@endsection
