@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
@endsection

@section('title')
    Báo cáo bán hàng
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Bộ lọc</h4>
                    <div class="card-header-right">
                        <i class="fa fa-chevron-up" data-toggle="collapse" href="#filter" aria-expanded="true"></i>
                    </div>
                </div>
                <div class="card-block collapse show" id="filter">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Từ ngày:</label>
                                <input class="form-control date" ng-model="form.from_date">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Đến ngày:</label>
                                <input class="form-control date" ng-model="form.to_date">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tên hàng:</label>
                                <input class="form-control" ng-model="form.product_name" ng-keyup="$event.keyCode === 13 && filter(1)">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Công ty:</label>
                                <select class="form-control select2" ng-model="form.company_id" ng-change="resetDepartment()">
                                    <option value="">Chọn công ty</option>
                                    <option ng-repeat="c in companies" value="<% c.id %>"><% c.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Mã hàng:</label>
                                <input class="form-control" ng-model="form.product_code" ng-keyup="$event.keyCode === 13 && filter(1)">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Phòng ban:</label>
                                <select class="form-control select2" ng-model="form.department_id" ng-change="resetEmployee()">
                                    <option value="">Chọn phòng ban</option>
                                    <option ng-repeat="d in getDepartments()" value="<% d.id %>"><% d.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nhóm hàng:</label>
                                <select class="select2 form-control" ng-model="form.product_group">
                                    <option value="">Chọn nhóm hàng</option>
                                    <option ng-repeat="g in groups" value="<% g.id %>"><% g.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nhân viên:</label>
                                <select class="form-control select2" ng-model="form.employee_id">
                                    <option value="">Chọn nhân viên</option>
                                    <option ng-repeat="e in getEmployees()" value="<% e.id %>"><% e.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Khách hàng:</label>
                                <select class="form-control select2-customers" ng-model="form.customer_id"></select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Hãng sản xuất:</label>
                                <select class="form-control select2" ng-model="form.manufacture_id">
                                    <option value="">Hãng sản xuất</option>
                                    <option ng-repeat="m in manufactures" ng-value="m.id"><% m.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Kho:</label>
                                <select class="select2 form-control" multiple ng-model="form.warehouses">
                                    <option ng-repeat="e in warehouses" value="<% e.id %>"><% e.code %> - <% e.name %></option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="text-right">
                        <a href="<% exportExcelURL() %>" target="_blank" class="btn btn-info text-light" ng-disabled="loading.search">
                            <i ng-if="!loading.search" class="fa fa-file-excel-o"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            Xuất excel
                        </a>
                        <button class="btn btn-primary" ng-click="filter(1)" ng-disabled="loading.search">
                            <i ng-if="!loading.search" class="fa fa-filter"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            Lọc
                        </button>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block collapse show" id="filter">
                    <div ng-if="loading.search">
                        <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                    </div>
                    <div ng-if="!loading.search && products && !products.length">
                        Chưa có dữ liệu
                    </div>
                    <table class="table table-condensed table-bordered table-head-border" ng-if="!loading.search && products && products.length">
						<thead class="sticky-thead">
							<tr>
								<th>Tên hàng hóa</th>
                                <th>Mã hàng</th>
								<th style="width: 150px">Đơn vị</th>
                                <th>Số lượng</th>
                                <th>Đơn giá vốn</th>
                                <th>Tiền vốn</th>
                                <th>Đơn giá bán</th>
                                <th>Tiền bán</th>
                                <th>Thuế</th>
                                <th>Tổng thu</th>
                                <th>Lãi</th>
                            </tr>
                            <tr>
								<th></th>
                                <th></th>
								<th style="width: 150px"></th>
                                <th class="text-center v-align-middle"><% totalReport.export_qtys | number %></th>
                                <th></th>
                                <th class="text-right v-align-middle"><% totalReport.total_export_prices | number %></th>
                                <th></th>
                                <th class="text-right v-align-middle"><% totalReport.total_prices | number %></th>
                                <th class="text-right v-align-middle"><% totalReport.total_taxs | number %></th>
                                <th class="text-right v-align-middle"><% totalReport.total | number %></th>
                                <th class="text-right v-align-middle"><% totalReport.total_interest | number %></th>
							</tr>
						</thead>
						<tbody>
							<tr ng-repeat="product in products">
								<td class="v-align-middle">
                                    <a href="javascript:void(0)" ng-click="showDetails(product)">
                                        <% product.product_name %>
                                    </a>
                                </td>
                                <td class="v-align-middle"><% product.product_code %></td>
								<td class="v-align-middle">
									<select class="form-control select2-dynamic" ng-model="product.unit">
										<option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="u.unit_id == product.unit">
											<% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
										</option>
									</select>
								</td>
								<td class="text-center v-align-middle">
									<% product.display_qty %>
								</td>
                                <td class="text-right v-align-middle">
									<% product.display_export_price | number %>
								</td>
                                <td class="text-right v-align-middle">
									<% product.total_export_price | number %>
								</td>
                                <td class="text-right v-align-middle">
									<% product.display_price | number %>
								</td>
                                <td class="text-right v-align-middle">
									<% product.total_price | number %>
								</td>
                                <td class="text-right v-align-middle">
									<% product.total_tax | number %>
								</td>
                                <td class="text-right v-align-middle">
									<% product.total | number %>
								</td>
                                <td class="text-right v-align-middle">
									<% product.interest | number %>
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

    <div class="modal fade" id="details">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="import-excel-form">
                    <div class="modal-header">
                        <h4 class="modal-title">Chi tiết bán hàng</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <b>Hàng hóa: </b> <% detail.product.product_name %>
                        </div>
                        <div ng-if="loading.detail">
                            <i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu
                        </div>

                        <div ng-if="!loading.detail">
                            <div ng-if="!details || !details.length">Chưa có dữ liệu</div>
                            <table class="table table-condensed table-bordered table-head-border" ng-if="details && details.length">
                                <thead>
                                    <th>Phiếu xuất hàng</th>
                                    <th>Số hợp đồng</th>
                                    <th>Người lập</th>
                                    <th>Khách hàng</th>
                                    <th>Ngày xuất hàng</th>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="d in details">
                                        <td>
                                            <a href="/admin/warehouse/product_exports/<% d.product_export_id %>/show" target="_blank">
                                                <% d.product_export_code %>
                                            </a>
                                        </td>
                                        <td>
                                            <a href="/admin/contracts/<% d.contract_id %>/show" target="_blank" ng-if="d.contract_type == 1">
                                                <% d.contract_code %>
                                            </a>
                                            <a href="/admin/sale/sale_orders/<% d.contract_id %>/show" target="_blank" ng-if="d.contract_type == 2">
                                                <% d.contract_code %>
                                            </a>
                                            <a href="/admin/sale/rule_contracts/<% d.contract_id %>/show" target="_blank" ng-if="d.contract_type == 3">
                                                <% d.contract_code %>
                                            </a>
                                        </td>
                                        <td><% d.employee_name %></td>
                                        <td><% d.customer_name %></td>
                                        <td><% d.product_export_date | toDate | date:'dd/MM/yyyy' %></td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="text-right card-block p-0">
                                <ul uib-pagination ng-change="loadDetails(detail.current.page)" total-items="detail.total_items" ng-model="detail.current.page" max-size="10"
                                    class="pagination-sm" boundary-links="true" items-per-page="detail.per_page" previous-text="‹" next-text="›" first-text="«" last-text="»">
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <a data-dismiss="modal" href="javascript:void()" class="btn btn-danger btn-cons">
                            <i class="fa fa-remove"></i> Đóng
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.warehouse.WarehouseReport')
@include('partials.classes.warehouse.SaleReportProduct')
<script>
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('Warehouse', function ($scope) {
        $scope.form = new WarehouseReport({});

        $scope.companies = @json($companies);
        $scope.departments = @json($departments);
        $scope.employees = @json($employees);

        let current_filter = {};

        @include('warehouse.warehouse_reports.js')

		$scope.filter = function(page = 1) {
			draw++;
			$scope.current.page = page;
			$scope.loading.search = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('warehouseReport.saleReportSearchData') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
					...$scope.form.submit_data,
					per_page: $scope.per_page,
					current_page: $scope.current.page,
					draw: draw
				},
                success: function(response) {
                    if (response.success && response.draw == draw) {
                        current_filter = $scope.form.submit_data;
                        $scope.products = response.data.data.map(val => new SaleReportProduct(val));
                        $scope.totalReport = response.totalReport || {};
						$scope.total_items = response.data.total;
						$scope.current.page = response.data.current_page;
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

        $scope.getDepartments = function() {
            if (!$scope.form.company_id) return $scope.departments;
            return $scope.departments.filter(e => e.company_id == $scope.form.company_id);
        }

        $scope.resetDepartment = function() {
            $scope.form.department_id = '';
            $scope.form.employee_id = '';
            $('.select2').trigger('change');
        }

        $scope.getEmployees = function() {
            if (!$scope.form.department_id) {
                if (!$scope.form.company_id) return $scope.employees;
                return $scope.employees.filter(e => e.company_id == $scope.form.company_id);
            }
            return $scope.employees.filter(e => e.department_id == $scope.form.department_id);
        }

        $scope.resetEmployee = function() {
            $scope.form.employee_id = '';
            $('.select2').trigger('change');
        }

        $scope.detail = {
            current: {page: 1},
            total_items: 0,
            per_page: 20,
            draw: 0
        }

        $scope.showDetails = function(product) {
            $('#details').modal('show');
            $scope.detail.product = product;
            $scope.loadDetails(1);
        }

        $scope.loadDetails = function(page) {
            $scope.detail.draw ++;
            $scope.detail.current.page = page;
            $scope.loading.detail = true;
            $.ajax({
                type: 'GET',
                url: "{{ route('warehouseReport.saleReportSearchDetails') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
                    ...$scope.form.submit_data,
                    product_id: $scope.detail.product.id,
					per_page: $scope.detail.per_page,
					current_page: $scope.detail.current.page,
					draw: $scope.detail.draw
				},
                success: function(response) {
                    if (response.success && response.draw == $scope.detail.draw) {
                        $scope.details = response.data.data;
						$scope.detail.total_items = response.data.total;
						$scope.detail.current.page = response.data.current_page;
					}
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.loading.detail = false;
					$scope.$applyAsync();
				}
            });
        }

        $scope.exportExcelURL = function() {
            const params = $scope.form.submit_data;
            return `{{ route('warehouseReport.exportSaleReportExcel') }}?${$.param(params)}`;
        }

    })
</script>
@endsection
