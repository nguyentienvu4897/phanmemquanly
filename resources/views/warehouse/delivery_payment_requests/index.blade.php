@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
	#table-list_filter {
		display: none;
	}
</style>
@endsection

@section('title')
Danh sách đề nghị thanh toán CPVC
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div class="button-tool text-right">
					<a href="{{ route('deliveryPaymentRequest.create') }}" class="btn btn-info"><i class="fa fa-plus"></i> Tạo mới</a>
				</div>
				<table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
					<thead>
						<tr>
							<th>STT</th>
							<th>Ngày lập</th>
							<th>Mã phiếu</th>
							<th>NCC</th>
							<th>Công ty</th>
							<th>Lái xe</th>
							<th>Trạng thái</th>
							<th>Người duyệt</th>
							<th>Ngày duyệt</th>
							<th>Hành động</th>
						</tr>
					</thead>
					<thead class="search-column">
						<tr>
							<th></th>
							<th></th>
							<th class="text-search" data-column="code"></th>
							<th class="select-search" data-column="supplier"></th>
							<th class="select-search" data-column="company"></th>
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

@endsection

@section('script')
<script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
	column_data = {
		created_by: @json(\App\Employee::getAll()),
		approver: @json(\App\Employee::getAll()),
		status: [{id: 1, name: "Đã duyệt"}, {id: 2, name: "Chờ duyệt"}],
		company: @json(\App\Model\Common\Company::getAll()),
        supplier: @json(\App\Model\Sale\Supplier::getForSelect()),
	}

	initSearchColumn('table-list');

	const param = new URLSearchParams(window.location.search);
	const type = param.get('type');

	var datatable;
	var tableElement = $('#table-list');
	datatable = tableElement.DataTable({
		responsive: true,
		processing: true,
		serverSide: true,
		order: [],
		ajax: {
			url: '{!! route('deliveryPaymentRequest.searchData') !!}',
			data: function (d) {
				mergeSearch(d);
				d.type = type;
			}
		},
		language: i18nDataTable,
		columns: [
			{data: 'DT_RowIndex', orderable: false},
			{data: 'created_at'},
			{data: 'code'},
			{data: 'supplier', orderable: false},
			{data: 'company', orderable: false},
			{data: 'driver', orderable: false},
			{data: 'status'},
			{data: 'approver', orderable: false},
			{data: 'approved_time'},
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
