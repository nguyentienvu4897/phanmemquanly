@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Danh sách yêu cầu xuất tách
@endsection

@section('content')
<div ng-controller="Warehouse" class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div class="row search-column">
					<div class="col-md-3">
						<input class="form-control mb-1 date" type="text" placeholder="Từ ngày" ng-model="startDate"/>
					</div>
					<div class="col-md-3">
						<input class="form-control mb-1 date" type="text" placeholder="Đến ngày" ng-model="endDate"/>
					</div>
					<div class="col-md-3">
						<input class="form-control mb-1" type="text" placeholder="Tên hàng" data-column="productName" id="productName"/>
					</div>
					<div class="col-md-3">
						<input class="form-control mb-1" type="text" placeholder="Mã hàng" data-column="productCode" id="productCode"/>
					</div>
					<div class="col-md-3 mb-1">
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
							<th>Kho</th>
							<th>Trạng thái</th>
							<th>Người duyệt</th>
							<th>Ngày duyệt</th>
							<th>Hành động</th>
						</tr>
					</thead>
					<thead class="search-column" id="search-header">
						<tr>
							<th></th>
							<th class="text-search" data-column="code"></th>
							<th class="select-search" data-column="created_by"></th>
							<th></th>
							<th class="select-search" data-column="warehouse"></th>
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
		warehouse: @json(\App\Model\Warehouse\Warehouse::getByCompany()),
		status: [{id: 1, name: "Đang đề nghị"}, {id: 2, name: "Chờ duyệt"}, {id: 3, name: "Đang tạo"}, {id: 4, name: "Đang xuất kho"}, {id: 5, name: "Đã xuất kho"}, {id: 6, name: "Đã hủy"}],
	}


	var datatable;

	app.controller('Warehouse', function ($scope, $http) {
		initSearchColumn('table-list');
		var tableElement = $('#table-list');

		datatable = tableElement.DataTable({
			responsive: true,
			processing: true,
			serverSide: true,
			order: [],
			ajax: {
				url: '{!! route('splitExportRequest.searchData') !!}',
				data: function (d) {
					mergeSearch(d);
					d.type = 'accounting';
					d.startDate = $scope.startDate ? moment($scope.startDate, 'DD/MM/YYYY').format('YYYY-MM-DD') : '';
					d.endDate = $scope.endDate ? moment($scope.endDate, 'DD/MM/YYYY').format('YYYY-MM-DD') : '';
				}
			},
			language: i18nDataTable,
			columns: [
				{data: 'DT_RowIndex', orderable: false},
				{data: 'code'},
				{data: 'created_by', orderable: false},
				{data: 'created_at'},
				{data: 'warehouse', orderable: false},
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

		$(document).on('click', '.search-button', function() {
			datatable.draw();
		})

		$(document).on('click', '#refresh-button', function() {
			resetSearch();
			datatable.draw();
		})

		var search = function() {
			datatable.draw();
		}
	})

</script>
@include('partials.confirm')
@endsection
