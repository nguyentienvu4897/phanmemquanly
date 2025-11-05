@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
  Danh sách phiếu phân bổ hàng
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
							<th>Ngày lập</th>
							<th>Mã phiếu</th>
							<th>Phiếu nhập hàng</th>
							<th>Trạng thái</th>
							<th>Người tạo</th>
							<th>Hành động</th>
						</tr>
					</thead>
					<thead class="search-column">
						<tr>
							<th></th>
							<th></th>
							<th class="text-search" data-column="code"></th>
							<th></th>
							<th class="select-search" data-column="status"></th>
							<th class="select-search" data-column="created_by"></th>
							<th>
								<div style="width: 75px" class="text-left">
                                    <!-- <button class='btn btn-info' id='search-button' title="Tìm kiếm"><i class='fa fa-search'></i></button> -->
                                    <button class='btn btn-success' id='refresh-button' title="Tất cả"><i class="fa fa-refresh"></i></button>
                                </div>
							</th>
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
		status: [{id: 1, name: "Đã duyệt"}, {id: 2, name: "Chờ duyệt"}, {id: 3, name: "Đang tạo"}]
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
			url: '{!! route('transferProductAllocation.searchData') !!}',
			data: function (d) {
				mergeSearch(d);
				d.type = 'index';
			}
		},
		language: i18nDataTable,
		columns: [
			{data: 'DT_RowIndex', orderable: false},
			{data: 'created_at'},
			{data: 'code'},
			{data: 'product_import', orderable: false},
			{data: 'status'},
			{data: 'created_by', orderable: false},
			{data: 'action', orderable: false}
		],
		initComplete: datatableInitComplete(),
		drawCallback: function() {
			saveSearch(datatable);
		}
	});

	$(document).on('click', '#search-button', function() {
		datatable.draw();
	})

	$(document).on('click', '#refresh-button', function() {
        resetSearch();
		datatable.draw();
	})

</script>
@include('partials.confirm')
@endsection
