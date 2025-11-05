@extends('layouts.app')

@section('css')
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
  Danh sách xuất giữ
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<table class="table table-hover table-condensed table-bordered table-head-border" id="request-list">
					<thead>
						<tr>
							<th>STT</th>
							<th>Mã phiếu</th>
							<th>Người lập</th>
							<th>Ngày lập</th>
							<th>Trạng thái</th>
							<th>Người duyệt</th>
							<th>Ngày duyệt</th>
							<th>Hành động</th>
						</tr>
					</thead>
					<thead class="search-column">
						<tr>
							<th></th>
							<th class="text-search" data-column="code"></th>
							<th class="select-search" data-column="created_by"></th>
							<th></th>
							<th class="select-search" data-column="status"></th>
							<th class="select-search" data-column="approver"></th>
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
		created_by: @json($created_by),
		approver: @json($approver),
		status: [{id: 1, name: "Đã duyệt"}, {id: 2, name: "Chờ duyệt"}, {id: 3, name: "Đang tạo"}]
	}
	$('#request-list .search-column th').each(function () {
		if ($(this).hasClass("text-search"))
		$(this).html('<input class="form-control px-0 input-text-search" type="text" id="' + $(this).data('column') + '"/>');
		else if ($(this).hasClass("select-search"))
		$(this).html('<select class="form-control px-0 select2-dynamic" data-column="' + $(this).data('column') + '" id="' + $(this).data('column') + '" style="height: calc(1rem + 2px)"></select>');
	});
	var datatable;
	var tableElement = $('#request-list');
	datatable = tableElement.DataTable({
		responsive: true,
		processing: true,
		serverSide: true,
		order: [],
		ajax: {
			url: '{!! route('warehousePrepickRequest.searchData') !!}',
			data: function (d) {
				d.code = $('#code').val();
				d.created_by = $('#created_by').val();
				d.approver = $('#approver').val();
				d.status = $('#status').val();
				d.type = 'warehouse';
			}
		},
		language: i18nDataTable,
		columns: [
			{data: 'DT_RowIndex', orderable: false},
			{data: 'code'},
			{data: 'created_by', orderable: false},
			{data: 'created_at'},
			{data: 'status'},
			{data: 'approver', orderable: false},
			{data: 'approved_time'},
			{data: 'action', orderable: false}
		],
		initComplete: function () {
			this.api().columns().every(function () {
				var column = this;
				var select = $(`#request-list .search-column th:eq(${this.index()}) select`);
				select.on('change', function() {
					datatable.draw();
				})
				if (select.length && select.data('column')) {
					select.append('<option value="">Tất cả</option>');
					column_data[select.data('column')].forEach(function (el) {
						if (typeof el == 'string') select.append('<option value="' + el + '">' + el + '</option>');
						else select.append('<option value="' + el.id + '">' + el.name + '</option>');
					});
				}
			});
			$(`#request-list .search-column input`).on('keyup change clear', function () {
				datatable.draw();
			});
		}
	});

</script>
@include('partials.confirm')
@endsection
