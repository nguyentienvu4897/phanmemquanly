@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
  Danh sách phiếu điều chuyển kho
@endsection

@section('content')
<div class="row" ng-controller="Warehouse">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div class="row search-column mb-1">
					<div class="col-md-3">
						<input class="form-control mb-1 date" type="text" placeholder="Từ ngày" ng-model="filter.startDate"/>
					</div>
					<div class="col-md-3">
						<input class="form-control mb-1 date" type="text" placeholder="Đến ngày" ng-model="filter.endDate"/>
					</div>
					<div class="col-md-3">
						<input type="text" class="form-control mb-1" data-column="product" id="product" placeholder="Tên, mã hàng hóa">
					</div>
					<div class="col-md-3">
						<button class="btn btn-info search-button"><i class="fa fa-search"></i> Tìm kiếm</button>
					</div>
				</div>
				<table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
					<thead>
						<tr>
							<th>STT</th>
							<th>Mã phiếu</th>
							<th>Người lập</th>
							<th>Ngày lập</th>
							<th>Phiếu ĐNXK</th>
							<th>Kho xuất</th>
							<th>Kho nhập</th>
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
							<th class="text-search" data-column="export_request"></th>
							<th class="select-search" data-column="from_warehouse"></th>
							<th class="select-search" data-column="to_warehouse"></th>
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
		created_by: @json($employees),
		approver: @json($employees),
		status: [{id: 1, name: "Đã duyệt"}, {id: 2, name: "Chờ duyệt"}],
		from_warehouse: @json(\App\Model\Warehouse\Warehouse::getForSelect()),
		to_warehouse: @json(\App\Model\Warehouse\Warehouse::getForSelect()),
	}

	var datatable;

	app.controller('Warehouse', function ($scope, $http) {
		$scope.filter = {};

		initSearchColumn('table-list');

		var tableElement = $('#table-list');
		datatable = tableElement.DataTable({
			responsive: true,
			processing: true,
			serverSide: true,
			order: [],
			ajax: {
				url: '{!! route('warehouseTransfer.searchData') !!}',
				data: function (d) {
					mergeSearch(d);
					d.startDate = $scope.filter.startDate ? moment($scope.filter.startDate, 'DD/MM/YYYY').format('YYYY-MM-DD') : '';
					d.endDate = $scope.filter.endDate ? moment($scope.filter.endDate, 'DD/MM/YYYY').format('YYYY-MM-DD') : '';
					d.type = "{{ $type }}";
				}
			},
			language: i18nDataTable,
			columns: [
				{data: 'DT_RowIndex', orderable: false},
				{data: 'code'},
				{data: 'created_by', orderable: false},
				{data: 'created_at'},
				{data: 'warehouse_export_request', orderable: false},
				{data: 'from_warehouse', orderable: false},
				{data: 'to_warehouse', orderable: false},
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

		$(document).on('click', '#refresh-button', function() {
			resetSearch();
			datatable.draw();
		})

		$(document).on('click', '.search-button', function() {
			datatable.draw();
		})
	})

</script>
@include('partials.confirm')
@endsection
