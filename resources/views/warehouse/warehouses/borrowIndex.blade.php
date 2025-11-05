@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<style>
</style>
@endsection
@section('title')
    Quản lý hàng mượn
@endsection

@section('breadcrumb')

@endsection
@section('content')
<div ng-controller="Warehouse">
	<div class="row">
		<div class="col-lg-12">
			<div class="card">
				<div class="card-block">
					<div class="row mb-1">
						<div class="col-md-4">
							<select class="select2 form-control" ng-model="search.warehouse" ng-change="filter(1)">
								<option value="">Lọc theo kho</option>
								<option ng-repeat="w in warehouses" value="<% w.id %>">
									<% w.code %> - <% w.name %>
								</option>
							</select>
						</div>
						<div class="col-md-4">
							<select class="select2 form-control" ng-model="search.department" ng-change="changeDepartment(search);filter(1)">
								<option value="">Phòng ban</option>
								<option ng-repeat="d in departments" value="<% d.id %>">
									<% d.name %>
								</option>
							</select>
						</div>
						<div class="col-md-4">
							<select class="select2 form-control" ng-model="search.employee" ng-change="filter(1)">
								<option value="">Nhân viên</option>
								<option ng-repeat="e in availableEmployees(search)" value="<% e.id %>">
									<% e.name %>
								</option>
							</select>
						</div>
					</div>
					<div class="row mb-1">
						<div class="col-md-4">
							<select class="form-control select2-model" ng-model="search.model" ng-change="filter(1)">
								<option value="">Model</option>
							</select>
						</div>
						<div class="col-md-4">
							<select class="select2 form-control" ng-model="search.brand" ng-change="filter(1)">
								<option value="">Thương hiệu</option>
								<option ng-repeat="b in brands" value="<% b.id %>">
									<% b.name %>
								</option>
							</select>
						</div>
						<div class="col-md-4">
							<input class="form-control" ng-model="search.product_name"
								placeholder="Tên hàng" ng-keyup="$event.keyCode === 13 && filter(1)">
						</div>
					</div>
					<div class="row mb-1">
						<div class="col-md-4">
							<input class="form-control" ng-model="search.product_code"
								placeholder="Mã hàng" ng-keyup="$event.keyCode === 13 && filter(1)">
						</div>
                        <div class="col-md-4">
                            <select class="select2 form-control" ng-model="search.status" ng-change="filter(1)">
                                <option value="">Trạng thái</option>
                                <option ng-repeat="s in statuses" value="<% s.id %>">
                                    <% s.name %>
                                </option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <button class="btn btn-primary print-button" data-href="{{route('warehouseInfo.borrowIndex.printBorrowIndex')}}">
                                    <i class ="fa fa-print"></i>
                                    In
                                </button>
                                <button class="btn btn-primary export-button" data-href="{{route('warehouseInfo.borrowIndex.exportBorrowIndex')}}">
                                    <i class="fa fa-file-excel-o"></i>
                                    Xuất excel
                                </button>
                            </div>
                        </div>

					</div>
					<hr>
					<div class="table-responsive">
						<table class="table table-condensed table-bordered table-head-border">
							<thead>
								<tr>
									<th rowspan="2">Người mượn</th>
									<th rowspan="2">Phòng ban</th>
									<th rowspan="2">Yêu cầu</th>
									<th rowspan="2">Kho</th>
									<th rowspan="2">Ngày mượn</th>
									<th rowspan="2">Ngày hẹn trả</th>
									<th rowspan="2">Trạng thái</th>
									<th colspan="6">Chi tiết</th>
								</tr>
								<tr>
									<th>Tên hàng</th>
									<th>Mã hàng</th>
									<th>SL mượn</th>
									<th>Đã trả</th>
									<th>Còn lại</th>
									<th>Đơn vị</th>
								</tr>
							</thead>
							<tbody>
								<tr ng-if="loading.search">
									<td colspan="12"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
								</tr>
								<tr ng-if="!loading.search && data && !data.length">
									<td colspan="12">Chưa có dữ liệu</td>
								</tr>
								<tr ng-if="!loading.search && data && data.length" ng-repeat-start="item in data">
									<td rowspan="<% item.products.length + 1 %>" class="v-align-middle"><% item.employee_create.info.fullname %></td>
									<td rowspan="<% item.products.length + 1 %>" class="v-align-middle"><% item.employee_create.info.department.name %></td>
									<td rowspan="<% item.products.length + 1 %>" class="v-align-middle">
										<a href="/admin/warehouse/product_export_requests/<% item.id %>/show" target="_blank"><% item.code %></a>
									</td>
									<td rowspan="<% item.products.length + 1 %>" class="v-align-middle"><% item.warehouse_name %></td>
									<td rowspan="<% item.products.length + 1 %>" class="v-align-middle"><% item.borrow_date | date:'dd/MM/yyyy' %></td>
									<td rowspan="<% item.products.length + 1 %>" class="v-align-middle"><% item.return_date | date:'dd/MM/yyyy' %></td>
									<td rowspan="<% item.products.length + 1 %>" class="v-align-middle" ng-bind-html="trustAsHtml(getStatus(item.status))"><% getStatus(item.status) %></td>
                                    <td colspan="6" class="p-0"></td>
								</tr>
								<tr ng-if="!loading.search && data && data.length" ng-repeat="p in item.products">
									<td><% p.product_name %></td>
									<td><% p.code %></td>
									<td><% p.base_exported_qty | number %></td>
									<td><% p.borrow_returned_qty | number %></td>
									<td><% p.remain_qty | number %></td>
									<td><% p.base_unit_name %></td>
								</tr>
								<tr ng-repeat-end ng-if="!loading.search && data && data.length"></tr>
							</tbody>
						</table>
					</div>
					<div class="text-right">
						<ul uib-pagination ng-change="pageChanged()" total-items="total_items" ng-model="current.page" max-size="10"
							class="pagination-sm" boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›" first-text="«" last-text="»">
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

@endsection

@section('script')
<script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
<script>
	angular.module("App").requires.push('ui.bootstrap');
	app.controller('Warehouse', function ($scope) {
		$scope.warehouses = @json($warehouses);
		$scope.departments = @json($departments);
		$scope.employees = EMPLOYEES;
		$scope.brands = @json(\App\Model\Product\Brand::getForSelect());
		$scope.current = {page: 1};
		$scope.total_items = 0;
		$scope.per_page = 20;

        $scope.statuses = [
            {id: 1, html: '<span class="bg-success status-span">Trong hạn</span>', name: 'Trong hạn'},
            {id: 2, html: '<span class="bg-danger status-span">Hết hạn</span>', name: 'Hết hạn'},
            {id: 3, html: '<span class="bg-warning status-span">Đến hạn</span>',  name: 'Đến hạn'},
        ];

        $scope.getStatus = function (status) {
            let s = $scope.statuses.find(s => s.id == status);
            return s.html;
        }

        $scope.arrayInclude = arrayInclude;

        let draw = 0;

		$scope.availableEmployees = function(obj) {
			if (!obj.department) return $scope.employees;
			return $scope.employees.filter(val => val.department_id == obj.department);
		}

		$scope.changeDepartment = function(obj) {
			obj.employee = '';
			triggerSelect2();
		}

		$scope.search = {
			warehouse: '',
			department: '',
			employee: '',
			product_name: '',
			product_code: '',
			model: '',
			brand: '',
			status: ''
        }

		$scope.loading = {};
		$scope.errors = {};

		let current_search = $scope.search;

		$scope.filter = function(page = 1) {
			draw++;
			$scope.current.page = page;
			$scope.loading.search = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('warehouseInfo.borrowSearchData') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
					...$scope.search,
					per_page: $scope.per_page,
					current_page: $scope.current.page,
					draw: draw
				},
                success: function(response) {
                    if (response.success && response.draw == draw) {
						$scope.data = response.data.data;
						$scope.total_items = response.data.total;
						$scope.current.page = response.data.current_page;
						current_search = $scope.search;
					}
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.loading.search = false;
					$scope.$applyAsync();
				}
            });
		}

		$scope.filter(1);

		$scope.pageChanged = function() {
			$scope.filter($scope.current.page);
		};

        $(document).on('click', '.export-button', function (event) {
            window.location.href = $(this).data('href') + "?" + $.param($scope.search);
        })

        $(document).on('click', '.print-button', function(event) {
            window.open( $(this).data('href') + "?" + $.param($scope.search), "_blank");
        })
    });
</script>
@endsection
