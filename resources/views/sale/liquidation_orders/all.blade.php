@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<style>
	#contract-list_filter {
		display: none;
	}
</style>
@endsection

@section('title')
  Danh sách đơn hàng thanh lý
@endsection

@section('content')
<div class="row" ng-controller="ContractAll">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div class="d-flex">
					<div style="width: calc(100% - 115px)">
						<div class="row">
							<div class="col-md-3">
								<input class="form-control mb-1" type="text" id="daterange" ng-keydown="$event.preventDefault()" autocomplete="off" placeholder="Chọn khoảng thời gian"/>
							</div>
							@if (Auth::user()->can('Xem tất cả hợp đồng'))
							<div class="col-md-3">
								<select class="form-control select2" ng-model="filter.company" ng-change="resetDepartment()">
									<option value=''>Công ty</option>
									<option ng-repeat="d in data.companies" ng-value="d.id"><% d.name %></option>
								</select>
							</div>
							@endIf
							@if (Auth::user()->can('Xem tất cả hợp đồng') || Auth::user()->can('Xem hợp đồng công ty'))
							<div class="col-md-3">
								<select class="form-control select2" ng-model="filter.department" ng-change="resetEmployee()">
									<option value=''>Phòng ban</option>
									<option ng-repeat="d in getDepartments()" ng-value="d.id"><% d.name %></option>
								</select>
							</div>
							@endIf
							<div class="col-md-3">
								<select class="form-control select2" ng-model="filter.created_by">
									<option value=''>Nhân viên</option>
									<option ng-repeat="e in getEmployees()" ng-value="e.id"><% e.name %></option>
								</select>
							</div>
							<div class="col-md-3">
								<select class="form-control select2 mb-1" ng-model="filter.customer">
									<option value=''>Khách hàng</option>
									<option ng-repeat="c in data.customers" ng-value="c.id"><% c.name %></option>
								</select>
							</div>
							<div class="col-md-3" ng-if="!status && !type">
								<select class="form-control select2 mb-1" ng-model="filter.status">
									<option value=''>Trạng thái</option>
									<option ng-repeat="s in data.status" ng-value="s.id"><% s.name %></option>
								</select>
							</div>
							<div class="col-md-3">
								<input type="text" class="form-control" ng-model="filter.code" ng-keyup="$event.keyCode === 13 && search()" placeholder="Số hợp đồng">
							</div>
						</div>
					</div>
					<div style="width: 100px; margin-left: 15px">
						<button class="btn btn-success mb-1 w-100" ng-click="refresh()"><i class="fa fa-refresh"></i> Tất cả</button>
						<button class="btn btn-info mb-1 w-100" ng-click="search()"><i class="fa fa-search"></i> Tìm kiếm</button>
					</div>
				</div>
				<hr>
				<table class="table table-bordered table-hover table-head-border" id="contract-list">
					<thead>
						<tr>
							<th>STT</th>
							<th>Ngày lập</th>
							<th>Số đơn hàng</th>
							<th>Khách hàng</th>
							<th>Tổng thanh toán</th>
							<th>Người lập</th>
							<th>Ngày duyệt</th>
							<th>Người duyệt</th>
							<th>Trạng thái</th>
							<!-- <th>Ngày hiệu lực</th> -->
							<th>Hành động</th>
						</tr>
					</thead>
					<tbody>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
@include('partials.contracts.chooseExtra')
@include('partials.contracts.validApproveRequest')
@endsection

@section('script')
<script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script>
var datatable;
app.controller('ContractAll', function ($scope) {

	$scope.data = {
		customers: @json($customers),
		employees: @json($created_by),
		status: [{id: 1, name: "Đã duyệt"}, {id: 2, name: "Chờ duyệt"}, {id: 8, name: "Đang xuất hàng"}, {id: 9, name: "Đã xuất hàng"}],
		departments: @json($departments),
		companies: @json($companies)
	}

	$scope.filter = {
		startDate: '',
		endDate: '',
		code: '',
		customer: '',
		company: '',
		department: '',
		created_by: '',
		status: ''
	}

	const urlParams = new URLSearchParams(window.location.search);

	if (urlParams.get('status')) $scope.status = urlParams.get('status');

	$scope.getDepartments = function() {
		if (!$scope.filter.company) return $scope.data.departments;
		return $scope.data.departments.filter(e => e.company_id == $scope.filter.company);
	}

	$scope.resetDepartment = function() {
		$scope.filter.department = '';
		$scope.filter.created_by = '';
		$('.select2').trigger('change');
	}

	$scope.getEmployees = function() {
		if (!$scope.filter.department) {
			if (!$scope.filter.company) return $scope.data.employees;
			return $scope.data.employees.filter(e => e.company_id == $scope.filter.company);
		}
		return $scope.data.employees.filter(e => e.department_id == $scope.filter.department);
	}

	$scope.resetEmployee = function() {
		$scope.filter.created_by = '';
		$('.select2').trigger('change');
	}

	var tableElement = $('#contract-list');
	datatable = tableElement.DataTable({
		responsive: true,
		processing: true,
		serverSide: true,
		order: [],
		ajax: {
			url: '{!! route('contract.searchData') !!}',
			data: function (d) {
				d.type = 'all';
				d.startDate = $scope.filter.startDate;
				d.endDate = $scope.filter.endDate;
				d.company = $scope.filter.company;
				d.department = $scope.filter.department;
				d.created_by = $scope.filter.created_by;
				d.code = $scope.filter.code;
				d.customer = $scope.filter.customer;
				if ($scope.status) {
					d.status = $scope.status;
				} else {
					d.status = $scope.filter.status;
				}
				d.contract_type = {{ \App\Model\Sale\LiquidationOrder::DON_HANG_THANH_LY }};
			}
		},
		language: i18nDataTable,
		columns: [
			{data: 'DT_RowIndex', orderable: false},
			{data: 'created_at'},
			{data: 'code'},
			{data: 'customer_id', orderable: false},
			{data: 'payed_cost'},
			{data: 'created_by'},
			{data: 'approved_date'},
			{data: 'approver', orderable: false},
			{data: 'status', visible: !$scope.status},
			// {data: 'valid_date'},
			{data: 'action', orderable: false}
		]
	});

	$scope.search = function() {
		datatable.draw();
	}

	$scope.refresh = function() {
		$('#daterange').val('');
		$scope.filter = {
			startDate: '',
			endDate: '',
			code: '',
			customer: '',
			company: '',
			department: '',
			created_by: '',
			status: ''
		}
		setTimeout(() => {
			$('.select2').trigger('change');
		})
		$scope.search();
	}

	$(document).ready(function() {
		$('#daterange').daterangepicker({
			autoUpdateInput: false,
			locale: {
				format: 'DD/MM/YYYY'
			},
			locale: { cancelLabel: 'Clear' }
		});
		$('#daterange').on('apply.daterangepicker', function(ev, picker) {
			$scope.filter.startDate = picker.startDate.format('YYYY-MM-DD');
			$scope.filter.endDate = picker.endDate.format('YYYY-MM-DD');
			$(this).val(picker.startDate.format('DD/MM/YYYY') + " đến " + picker.endDate.format('DD/MM/YYYY'));
		});
		$('#daterange').on('cancel.daterangepicker', function(ev, picker) {
			$scope.filter.startDate = '';
			$scope.filter.endDate = '';
			$(this).val('');
		});
	})
});
</script>
@include('partials.contracts.js.validApproveRequestJs')
@include('partials.confirm')
@endsection
