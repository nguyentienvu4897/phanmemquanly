@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Danh sách điều chuyển hàng giữ
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div class="button-tool text-right">
					<a href="{{ route('prepickTransfer.create') }}" class="btn btn-info"><i class="fa fa-plus"></i> Tạo mới</a>
				</div>
				<div class="table-responsive">
					<table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
						<thead>
							<tr>
								<th>STT</th>
								<th>Hàng hóa</th>
								<th>Kho</th>
								<th>Ngày lập</th>
								<th>Chuyển từ</th>
								<th>Số lượng</th>
								<th>Đơn vị</th>
								<th>Đến</th>
								<th>Khách hàng</th>
								<th>Thời hạn giữ</th>
								<th>Trạng thái</th>
								<th>Người duyệt</th>
								<th>Ngày duyệt</th>
								<th>Hành động</th>
							</tr>
						</thead>
						<thead class="search-column" id="search-header">
							<tr>
								<th></th>
								<th class="text-search" data-column="product_name"></th>
								<th class="select-search" data-column="warehouse"></th>
								<th></th>
								<th class="select-search" data-column="from_employee"></th>
								<th></th>
								<th></th>
								<th class="select-search" data-column="to_employee"></th>
								<th class="select-search" data-column="to_customer"></th>
								<th></th>
								<th class="select-search" data-column="status"></th>
								<th class="select-search" data-column="approver"></th>
								<th></th>
								<th>
									<div style="width: 75px" class="text-left">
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
</div>

@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
	column_data = {
		warehouse: @json($warehouses),
		from_employee: EMPLOYEES,
		to_employee: EMPLOYEES,
		to_customer: @json($customers),
		approver: EMPLOYEES,
		status: [{id: 2, name: "Chờ duyệt"}, {id: 1, name: "Đã duyệt"}, {id: 3, name: "Không duyệt"}]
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
			url: '{!! route('prepickTransfer.searchData') !!}',
			data: function (d) {
				mergeSearch(d);
				d.type = 'accounting';
			}
		},
		language: i18nDataTable,
		columns: [
			{data: 'DT_RowIndex', orderable: false},
			{data: 'product', orderable: false},
			{data: 'warehouse', orderable: false},
			{data: 'created_at', orderable: false},
			{data: 'from_employee', orderable: false},
			{data: 'qty'},
			{data: 'unit', orderable: false},
			{data: 'to_employee', orderable: false},
			{data: 'to_customer', orderable: false},
			{data: 'expire_date'},
			{data: 'status', orderable: false},
			{data: 'approver', orderable: false},
			{data: 'approved_time'},
			{data: 'action', orderable: false},
		],
		initComplete: datatableInitComplete(),
		drawCallback: function() {
			saveSearch(datatable);
		}
	});

	$(document).on('click', '#refresh-button', function() {
		resetSearch();
		datatable.draw();
	})

</script>
@include('partials.confirm')
@endsection