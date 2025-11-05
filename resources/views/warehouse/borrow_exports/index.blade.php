@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Danh sách phiếu xuất hàng mượn
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div class="row search-column mb-1">
					<div class="col-md-3">
						<input class="form-control mb-1 date" type="text" placeholder="Từ ngày" id="startDate"/>
					</div>
					<div class="col-md-3">
						<input class="form-control mb-1 date" type="text" placeholder="Đến ngày" id="endDate"/>
					</div>
					<div class="col-md-3">
						<input type="text" class="form-control mb-1" data-column="product" id="product" placeholder="Tên, mã hàng hóa">
					</div>
					<div class="col-md-3">
						<button class="btn btn-info search-button"><i class="fa fa-search"></i> Tìm kiếm</button>
						<a href="{{ route('borrowExport.create') }}" class="btn btn-info"><i class="fa fa-plus"></i> Tạo mới</a>
					</div>
				</div>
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
							<th class="text-search" data-column="request_code"></th>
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
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
	column_data = {
		requester: @json(\App\Employee::getAll()),
		created_by: @json(\App\Employee::getAll()),
		status: [{id: 1, name: "Đã duyệt"}, {id: 2, name: "Chờ duyệt"}, {id: 3, name: "Đang tạo"}, {id: 4, name: "Không duyệt"}],
		export_type: BORROW_SELL_TYPES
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
			url: '{!! route('borrowExport.searchData') !!}',
			data: function (d) {
				mergeSearch(d);
			}
		},
		language: i18nDataTable,
		columns: [
			{data: 'DT_RowIndex', orderable: false},
			{data: 'code'},
			{data: 'parent', orderable: false},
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

	$(document).on('click', '.search-button', function() {
		datatable.draw();
	})

	$(document).on('click', '#refresh-button', function() {
		resetSearch();
		datatable.draw();
	})

</script>
@include('partials.confirm')
@endsection
