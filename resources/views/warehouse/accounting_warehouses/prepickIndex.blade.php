@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<style>
	#search-header th {
		padding: 4px 6px!important;
	}
	.sticky-thead tr:nth-child(1) th {
		position: sticky;
		top: 50px;
		z-index: 1;
	}
	.details-row, .row-expanded {
		background-color: #dcf7d9;
	}
	.row-expanded {
		border-top:
	}
	.details-row.expanded {
		border-bottom: 1px solid blue
	}
</style>
@endsection
@section('title')
    Quản lý giữ hàng
@endsection

@section('breadcrumb')

@endsection
@section('content')
<div ng-controller="Warehouse">
	<div class="row">
		<div class="col-lg-12">
			<div class="card">
				<div class="card-block">
					<div class="row">
                        @if(Auth::user()->isRole('Tổng giám đốc'))
                        <div class="col-md-4 mb-1">
                            <select class="select2 form-control" ng-model="search.company" ng-change="changeCompany(search);filter(1)">
                                <option value="">Công ty</option>
                                <option ng-repeat="c in companies" value="<% c.id %>">
                                    <% c.name %>
                                </option>
                            </select>
                        </div>
                        @endif
						<div class="col-md-4 mb-1">
							<select class="select2 form-control" ng-model="search.department" ng-change="changeDepartment(search);filter(1)">
								<option value="">Phòng ban</option>
								<option ng-repeat="d in availableDepartment(search)" value="<% d.id %>">
									<% d.name %>
								</option>
							</select>
						</div>
						<div class="col-md-4 mb-1">
							<select class="select2 form-control" ng-model="search.employee" ng-change="filter(1)">
								<option value="">Nhân viên</option>
								<option ng-repeat="e in availableEmployees(search)" value="<% e.id %>">
									<% e.name %>
								</option>
							</select>
						</div>
                        <div class="col-md-4 mb-1">
                            <select class="select2 form-control" ng-model="search.warehouse" ng-change="filter(1)">
                                <option value="">Lọc theo kho</option>
                                <option ng-repeat="w in warehouses" value="<% w.id %>">
                                    <% w.code %> - <% w.name %>
                                </option>
                            </select>
                        </div>
						<div class="col-md-4 mb-1">
							<select class="select2 form-control" ng-model="search.brand" ng-change="filter(1)">
								<option value="">Thương hiệu</option>
								<option ng-repeat="b in brands" value="<% b.id %>">
									<% b.name %>
								</option>
							</select>
						</div>
						<div class="col-md-4 mb-1">
							<select class="select2 form-control" ng-model="search.model" ng-change="filter(1)">
								<option value="">Model</option>
								<option ng-repeat="m in models" value="<% m.id %>">
									<% m.name %>
								</option>
							</select>
						</div>
						<div class="col-md-4 mb-1">
							<input class="form-control" ng-model="search.name" placeholder="Tên hàng..." ng-keyup="$event.keyCode === 13 && filter(1)">
						</div>
						<div class="col-md-4 mb-1">
							<input class="form-control" ng-model="search.code" placeholder="Mã hàng..." ng-keyup="$event.keyCode === 13 && filter(1)">
						</div>
                            <div class="col-md-4 mb-1">
                                <select class="select2 form-control" ng-model="search.status" ng-change="filter(1)">
                                    <option value="">Trạng thái</option>
                                    <option ng-repeat="s in statuses" value="<% s.id %>">
                                        <% s.name %>
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-4 mb-1">
{{--                                <select class="form-control select2" ng-model="search.customer_id" ng-change="filter(1)">--}}
{{--                                    <option value="">Chọn khách hàng</option>--}}
{{--                                    <option ng-repeat="c in customers" value="<% c.id %>">--}}
{{--                                        <% c.name %>--}}
{{--                                    </option>--}}
{{--                                </select>--}}

                                <select class="form-control select2-customers" ng-model="search.customer_id" ng-change="filter(1)">
                                    <option value="">Chọn khách hàng</option>
                                </select>

                            </div>


                            <div class="col-md-4">
                                <div class="form-group">
                                    <button class="btn btn-primary print-button" data-href="{{route('warehouseInfo.prepickIndex.printPrepickIndex')}}">
                                        <i class ="fa fa-print"></i>
                                        In
                                    </button>
                                    <button class="btn btn-primary export-button" data-href="{{route('warehouseInfo.prepickIndex.exportPrepickIndex')}}">
                                        <i class="fa fa-file-excel-o"></i>
                                        Xuất excel
                                    </button>
                                </div>


                            </div>
					</div>
					<hr>
					<table class="table table-condensed table-bordered table-head-border">
						<thead class="sticky-thead">
							<tr>
								<th style="width: 200px">Tên hàng hóa</th>
								<th style="width: 150px">Đơn vị</th>
								<th>Kho</th>
								<th>Model</th>
								<th>Mã hàng hóa</th>
								<th>Thương hiệu</th>
								<th>Tổng SL trong kho</th>
								<th>SL giữ</th>
							</tr>
						</thead>
						<tbody>
							<tr ng-if="loading.search">
								<td colspan="8"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
							</tr>
							<tr ng-if="!loading.search && products && !products.length">
								<td colspan="8">Chưa có dữ liệu</td>
							</tr>
							<tr ng-if="!loading.search && products && products.length" ng-repeat-start="product in products" ng-class="{'row-expanded': product.expanded}">
								<td class="v-align-middle"><% product.product_name %></td>
								<td class="v-align-middle">
									<select class="form-control select2-dynamic" ng-model="product.unit">
										<option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="u.unit_id == product.unit">
											<% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
										</option>
									</select>
								</td>
								<td class="v-align-middle"><% product.warehouse_code %> - <% product.warehouse_name %></td>
								<td class="v-align-middle"><% product.model %></td>
								<td class="v-align-middle"><% product.product_code %></td>
								<td class="v-align-middle"><% product.brand %></td>
								<td class="text-center v-align-middle"><% product.display_total_qty %></td>
								<td class="text-center v-align-middle">
									<% product.display_qty %>
									<a data-toggle="collapse" href="#details-<% $index %>" role="button"
										aria-expanded="false" title="Xem chi tiết" class="ml-1" ng-click="getDetails(product)">
										<i class="fa fa-info-circle"></i>
									</a>
								</td>
							</tr>
							<tr ng-repeat-end ng-if="!loading.search && products && products.length">
								<td colspan="8" class="p-0 details-row" id="details-row<% $index %>" ng-class="{'expanded': product.expanded}">
									<div id="details-<% $index %>" data-index="<% $index %>" class="details collapse">
										<div ng-if="product.loading" class="text-center">
											<i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu
										</div>
										<div ng-if="!product.loading">
											<table class="table mb-0 table-condensed table-bordered table-head-border">
												<thead>
													<tr>
														<th rowspan="2">Nhân viên</th>
														<th rowspan="2">Phòng ban</th>
														<th rowspan="2">Đang giữ</th>
														<th colspan="3">Chi tiết</th>
													</tr>
													<tr>
														<th>Khách hàng</th>
														<th>SL giữ</th>
														<th>Thời hạn</th>
														<th>Trạng thái</th>
													</tr>
												</thead>
												<tbody>
													<tr ng-repeat-start="d in product.details">
														<td rowspan="<% d.rowspan %>"><% d.employee.info.fullname %></td>
														<td rowspan="<% d.rowspan %>"><% d.employee.info.department.name %></td>
														<td rowspan="<% d.rowspan %>"><% d.total_qty %></td>
														<td colspan="3" class="p-0"></td>
													</tr>
													<tr ng-repeat="item in d.items">
														<td><% item.customer.code %> - <% item.customer.fullname %></td>
														<td class="text-center"><% item.display_qty %></td>
														<td><% item.expire_date | date:'dd/MM/yyyy' %></td>
                                                        <td ng-bind-html="trustAsHtml(getStatus(item.status))"></td>
													</tr>
													<tr ng-repeat-end></tr>
													<tr ng-if="!product.details.length">
														<td colspan="6">Chưa có dữ liệu</td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>
								</td>
							</tr>
						</tbody>
					</table>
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
@include('partials.classes.warehouse.ProductInPrepickDetailItem')
@include('partials.classes.warehouse.ProductInPrepickDetail')
@include('partials.classes.warehouse.ProductInPrepick')
<script>
	angular.module("App").requires.push('ui.bootstrap');
	app.controller('Warehouse', function ($scope) {
	    @if(Auth::user()->isRole('Tổng giám đốc'))
            $scope.companies = @json(\App\Model\Common\Company::getForSelect());
        @endif
		$scope.brands = @json($brands);
		$scope.models = @json($models);
		$scope.departments = @json($departments);
		$scope.employees = EMPLOYEES;
        $scope.customers = @json(\App\Model\Sale\Customer::getForSelect());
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

		let draw = 0;

        $scope.availableDepartment = function(obj) {
            if (!obj.company) return $scope.departments;
            return $scope.departments.filter(val => val.company_id == obj.company);
        }

		$scope.availableEmployees = function(obj) {
			if (!obj.department) return $scope.employees;
			return $scope.employees.filter(val => val.department_id == obj.department);
		}

        $scope.changeCompany = function(obj) {
            obj.department = '';
            triggerSelect2();
        }

		$scope.changeDepartment = function(obj) {
			obj.employee = '';
			triggerSelect2();
		}

		$scope.search = {
			name: '',
			model: '',
			brand: '',
			warehouse: '',
            company: '',
			department: '',
			employee: ''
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
                url: "{{ route('warehouseInfo.prepickSearchData') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
					...$scope.search,
					product_id: getParam('product_id'),
					per_page: $scope.per_page,
					current_page: $scope.current.page,
					draw: draw
				},
                success: function(response) {
                    if (response.success && response.draw == draw) {
						$scope.products = response.data.data.map(val => new ProductInPrepick(val));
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

		$scope.getDetails = function(product) {
			product.expanded = !product.expanded;
			if (!product.expanded) return;
			product.loading = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('warehouseInfo.getPrepickDetails') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
					...current_search,
					stock_id: product.stock_id,
				},
                success: function(response) {
                    if (response.success) {
						product.details = response.data;
					}
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					product.loading = false;
					$scope.$applyAsync();
				}
            });
		}

		$scope.filter(1);

		$scope.pageChanged = function() {
			$scope.filter($scope.current.page);
		};

		$(document).on('show.bs.collapse', '.details', function () {
			let index = $(this).data('index');
			$("#details-row" + index).removeClass('p-0');
			$scope.$apply();
		})

		$(document).on('hidden.bs.collapse', '.details', function () {
			let index = $(this).data('index');
			$("#details-row" + index).addClass('p-0');
			$scope.$apply();
		})

        $(document).on('click', '.export-button', function (event) {
            window.location.href = $(this).data('href') + "?" + $.param($scope.search);
        })

        $(document).on('click', '.print-button', function(event) {
            window.open( $(this).data('href') + "?" + $.param($scope.search), "_blank");
        })
    });
</script>
@endsection
