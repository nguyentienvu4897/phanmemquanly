@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Danh sách báo giá dịch vụ của phòng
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
							<th>Số báo giá</th>
							<th>Khách hàng</th>
							<th>Số điện thoại</th>
							<th>Tổng thanh toán</th>
							<th>Kinh doanh</th>
							<th>Trạng thái</th>
							<th>Hành động</th>
						</tr>
					</thead>
					<thead class="search-column">
						<tr>
							<th></th>
							<th></th>
							<th class="text-search" data-column="code"></th>
							<th class="select-search" data-column="customer"></th>
							<th class="text-search" data-column="customer_phone"></th>
							<th></th>
							<th class="select-search" data-column="created_by"></th>
							<th class="select-search" data-column="status"></th>
							<th>
								<div style="width: 75px">
									<button class='btn btn-info' id='search-button' title="Tìm kiếm"><i class='fa fa-search'></i></button>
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
		customer: @json(\App\Model\Sale\Customer::getForSelect()),
		created_by: EMPLOYEES,
		status: @json(\App\Model\Sale\ServiceQuotation::STATUSES),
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
			url: '{!! route('serviceQuotation.searchData') !!}',
			data: function (d) {
				d.type = 'department';
				mergeSearch(d);
			}
		},
		language: i18nDataTable,
		columns: [
			{data: 'DT_RowIndex', orderable: false},
			{data: 'created_at'},
			{data: 'code'},
			{data: 'customer_id', orderable: false},
			{data: 'customer_phone', orderable: false},
			{data: 'payed_cost'},
			{data: 'created_by', orderable: false},
			{data: 'status'},
			{data: 'action', orderable: false}
		],
		initComplete: datatableInitComplete()
	});

	$(document).on('keyup', '.input-text-search', function(event) {
		if (event.keyCode == 13) datatable.draw();
	})

	$(document).on('click', '#search-button', function() {
		datatable.draw();
	})

	$(document).on('click', '#refresh-button', function() {
		resetSearch();
		datatable.draw();
	})
</script>
@endsection
