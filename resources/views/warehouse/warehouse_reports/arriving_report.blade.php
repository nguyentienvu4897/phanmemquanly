@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<style>
    .classify-section {
        height: 300px;
        max-height: 300px;
        overflow: auto;
        border: 1px solid #ccc;
        padding: 5px;
    }
	.sticky-thead tr:nth-child(1) th {
		position: sticky;
		top: 0px;
		z-index: 1;
	}
    .sticky-thead tr:nth-child(2) th {
		position: sticky;
		top: 64px;
		z-index: 1;
	}
</style>
@endsection

@section('title')
    Báo cáo hàng đang về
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
						<div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Tên hàng</label>
                                <input class="form-control" ng-model="form.product_name" ng-keyup="$event.keyCode === 13 && filter(1)">
                            </div>
                        </div>
						<div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Mã hàng</label>
                                <input class="form-control" ng-model="form.product_code" ng-keyup="$event.keyCode === 13 && filter(1)">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Model</label>
                                <input class="form-control" ng-model="form.model" ng-keyup="$event.keyCode === 13 && filter(1)">
                            </div>
                        </div>

						<div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Loại hàng hóa</label>
                                <select class="form-control select2" ng-model="form.product_types" multiple>
                                    <option ng-repeat="e in product_types" ng-value="e.value"><% e.name %></option>
                                </select>
                            </div>
                        </div>


						<div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Thương hiệu</label>
                                <select class="form-control select2" ng-model="form.brand_ids" multiple>
                                    <option ng-repeat="e in brands" ng-value="e.id"><% e.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Hãng sản xuất</label>
                                <select class="form-control select2" ng-model="form.manufacture_ids" multiple>
                                    <option ng-repeat="e in manufactures" ng-value="e.id"><% e.name %></option>
                                </select>
                            </div>
                        </div>
						<div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Nhà cung cấp</label>
                                <select class="form-control select2" ng-model="form.supplier_ids" multiple>
                                    <option ng-repeat="s in suppliers" ng-value="s.id"><% s.name %></option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group  custom-group">
                                <label>Nhóm hàng hóa</label>
                                <select class="form-control select2" ng-model="form.group_ids" multiple>
                                    <option ng-repeat="e in groups" ng-value="e.id"><% e.name %></option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Xem tồn kho theo</label>
                                <select class="form-control select2" ng-model="user_company_id">
                                    <option ng-repeat="c in companies" ng-value="c.id" ng-selected="c.id == user_company_id"><% c.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-9 ">
                            <div class="form-group custom-group">
                                <label>Kho</label>
                                <select class="select2 form-control" multiple ng-model="form.warehouses">
                                    <option ng-repeat="e in warehouses" value="<% e.id %>" ng-selected="arrayInclude(form.warehouses, e.id)"><% e.name %></option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="text-right">
                        <button class="btn btn-primary" ng-click="filter(1)" ng-disabled="loading.search">
                            <i ng-if="!loading.search" class="fa fa-filter"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            Lọc
                        </button>

                        <button class="btn btn-primary export-button" data-href="{{route('warehouseReport.arrivingReport.export')}}">
                            <i class="fa fa-file-excel-o"></i>
                            Xuất excel
                        </button>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block collapse show">
                    <table class="table table-condensed table-bordered table-head-border">
						<thead class="sticky-thead">
							<tr>
								<th rowspan="2">STT</th>
								<th rowspan="2">Tên hàng hóa</th>
                                <th rowspan="2">Mã hàng</th>
                                <th rowspan="2">Model</th>
                                <th rowspan="2">Thương hiệu</th>
								<th rowspan="2" style="width: 150px">Đơn vị</th>
                                <th rowspan="2">Tồn được bán</th>
								<th rowspan="2">Tồn đang giữ</th>
								<th colspan="2">Hàng đang về (nhập khẩu)</th>
								<th colspan="2">Hàng đang về (trong nước)</th>
								<th rowspan="2">Hàng đang về (mua ngoài)</th>
							</tr>
							<tr>
								<th>KD đặt</th>
								<th>Tồn kho</th>
								<th>KD đặt</th>
								<th>Tồn kho</th>
							</tr>
						</thead>
						<tbody>
							<tr ng-if="products && !products.length">
								<td colspan="13">Chưa có dữ liệu</td>
							</tr>
							<tr ng-if="products && products.length" ng-repeat="product in products">
								<td class="text-center"><% getIndex($index) %></td>
								<td><% product.name %></td>
                                <td><% product.code %></td>
                                <td><% product.model %></td>
                                <td><% product.brand %></td>
								<td>
									<select class="form-control select2-dynamic" ng-model="product.unit">
										<option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="u.unit_id == product.unit">
											<% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
										</option>
									</select>
								</td>
								<td class="text-center"><% product.display_in_stock || '-' %></td>
								<td class="text-center">
									<a href="{{ route('warehouseInfo.prepickIndex') }}?product_id=<% product.product_id %>" target="_blank">
										<% product.display_prepick_qty || '-' %>
									</a>
								</td>
								<td class="text-center">
									<a href="javascript:void(0)" ng-click="showEmployeeOrderDetail(product.product_id)">
										<% product.display_employee_order || '-' %>
									</a>
								</td>
								<td class="text-center">
									<a href="javascript:void(0)" ng-click="showStockOrderDetail(product.product_id)">
										<% product.display_stock_order || '-' %>
									</a>
								</td>
								<td class="text-center">
									<a href="javascript:void(0)" ng-click="showInlandEmployeeOrderDetail(product.product_id)">
										<% product.display_inland_employee_order || '-' %>
									</a>
								</td>
								<td class="text-center">
									<a href="javascript:void(0)" ng-click="showInlandStockOrderDetail(product.product_id)">
										<% product.display_inland_stock_order || '-' %>
									</a>
								</td>
								<td class="text-center">
									<a href="javascript:void(0)" ng-click="showOtherEmployeeOrderDetail(product.product_id)">
										<% product.display_other_employee_order || '-' %>
									</a>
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

	<div class="modal fade" id="employeeOrder" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Chi tiết KD đặt</h4>
                </div>
                <div class="modal-body">
					<table class="table table-bordered no-more-tables table-head-border">
						<thead>
							<tr>
								<th>STT</th>
								<th>NVKD</th>
								<th>SL đặt</th>
								<th>ĐVT</th>
								<th>Phiếu yêu cầu</th>
								<th>Khách hàng</th>
							</tr>
						</thead>
						<tbody>
							<tr ng-if="loading.employeeOrder">
								<td colspan="6">
									<i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu
								</td>
							</tr>
							<tr ng-if="!loading.employeeOrder && detail.employeeOrder && !detail.employeeOrder.length">
								<td colspan="6">
									Chưa có dữ liệu
								</td>
							</tr>
							<tr ng-if="!loading.employeeOrder" ng-repeat="d in detail.employeeOrder">
								<td class="text-center"><% $index + 1 %></td>
								<td><% d.department %> - <% d.employee %></td>
								<td class="text-center"><% d.qty | number %></td>
								<td><% d.unit_name %></td>
								<td>
									<a href="/admin/orders/order_request2/<% d.request_id %>/show" target="_blank">
										<% d.request_code %>
									</a>
								</td>
								<td><% d.customer_name %></td>
							</tr>
						</tbody>
					</table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>   Hủy</button>
                </div>
            </div>
        </div>
    </div>

	<div class="modal fade" id="stockOrder" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Chi tiết đặt tồn kho</h4>
                </div>
                <div class="modal-body">
					<table class="table table-bordered no-more-tables table-head-border">
						<thead>
							<tr>
								<th>STT</th>
								<th>Số đơn hàng</th>
								<th>SL đặt</th>
								<th>ĐVT</th>
							</tr>
						</thead>
						<tbody>
							<tr ng-if="loading.stockOrder">
								<td colspan="4">
									<i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu
								</td>
							</tr>
							<tr ng-if="!loading.stockOrder && detail.stockOrder && !detail.stockOrder.length">
								<td colspan="4">
									Chưa có dữ liệu
								</td>
							</tr>
							<tr ng-if="!loading.stockOrder" ng-repeat="d in detail.stockOrder">
								<td class="text-center"><% $index + 1 %></td>
								<td>
									<a href="/admin/orders/order_summary2/<% d.summary_id %>/show" target="_blank">
										<% d.summary_code %>
									</a>
								</td>
								<td class="text-center"><% d.qty | number %></td>
								<td><% d.unit_name %></td>
							</tr>
						</tbody>
					</table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>   Hủy</button>
                </div>
            </div>
        </div>
    </div>

	<div class="modal fade" id="inlandEmployeeOrder" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Chi tiết KD đặt</h4>
                </div>
                <div class="modal-body">
					<table class="table table-bordered no-more-tables table-head-border">
						<thead>
							<tr>
								<th>STT</th>
								<th>NVKD</th>
								<th>SL đặt</th>
								<th>ĐVT</th>
								<th>Phiếu yêu cầu</th>
								<th>Khách hàng</th>
							</tr>
						</thead>
						<tbody>
							<tr ng-if="loading.inlandEmployeeOrder">
								<td colspan="6">
									<i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu
								</td>
							</tr>
							<tr ng-if="!loading.inlandEmployeeOrder && detail.inlandEmployeeOrder && !detail.inlandEmployeeOrder.length">
								<td colspan="6">
									Chưa có dữ liệu
								</td>
							</tr>
							<tr ng-if="!loading.inlandEmployeeOrder" ng-repeat="d in detail.inlandEmployeeOrder">
								<td class="text-center"><% $index + 1 %></td>
								<td><% d.department %> - <% d.employee %></td>
								<td class="text-center"><% d.qty | number %></td>
								<td><% d.unit_name %></td>
								<td>
									<a href="/admin/orders/inland_order_request2/<% d.request_id %>/show" target="_blank">
										<% d.request_code %>
									</a>
								</td>
								<td><% d.customer_name %></td>
							</tr>
						</tbody>
					</table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>   Hủy</button>
                </div>
            </div>
        </div>
    </div>

	<div class="modal fade" id="inlandStockOrder" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Chi tiết đặt tồn kho</h4>
                </div>
                <div class="modal-body">
					<table class="table table-bordered no-more-tables table-head-border">
						<thead>
							<tr>
								<th>STT</th>
								<th>Số đơn hàng</th>
								<th>SL đặt</th>
								<th>ĐVT</th>
							</tr>
						</thead>
						<tbody>
							<tr ng-if="loading.inlandStockOrder">
								<td colspan="4">
									<i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu
								</td>
							</tr>
							<tr ng-if="!loading.inlandStockOrder && detail.inlandStockOrder && !detail.inlandStockOrder.length">
								<td colspan="4">
									Chưa có dữ liệu
								</td>
							</tr>
							<tr ng-if="!loading.inlandStockOrder" ng-repeat="d in detail.inlandStockOrder">
								<td class="text-center"><% $index + 1 %></td>
								<td>
									<a href="/admin/orders/inland_order_summary2/<% d.summary_id %>/show" target="_blank">
										<% d.summary_code %>
									</a>
								</td>
								<td class="text-center"><% d.qty | number %></td>
								<td><% d.unit_name %></td>
							</tr>
						</tbody>
					</table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>   Hủy</button>
                </div>
            </div>
        </div>
    </div>

	<div class="modal fade" id="otherEmployeeOrder" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Chi tiết KD đặt</h4>
                </div>
                <div class="modal-body">
					<table class="table table-bordered no-more-tables table-head-border">
						<thead>
							<tr>
								<th>STT</th>
								<th>NVKD</th>
								<th>SL đặt</th>
								<th>ĐVT</th>
								<th>Phiếu yêu cầu</th>
								<th>Khách hàng</th>
							</tr>
						</thead>
						<tbody>
							<tr ng-if="loading.otherEmployeeOrder">
								<td colspan="6">
									<i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu
								</td>
							</tr>
							<tr ng-if="!loading.otherEmployeeOrder && detail.otherEmployeeOrder && !detail.otherEmployeeOrder.length">
								<td colspan="6">
									Chưa có dữ liệu
								</td>
							</tr>
							<tr ng-if="!loading.otherEmployeeOrder" ng-repeat="d in detail.otherEmployeeOrder">
								<td class="text-center"><% $index + 1 %></td>
								<td><% d.department %> - <% d.employee %></td>
								<td class="text-center"><% d.qty | number %></td>
								<td><% d.unit_name %></td>
								<td>
									<a href="/admin/orders/inland_order_requests/<% d.request_id %>/show" target="_blank">
										<% d.request_code %>
									</a>
								</td>
								<td><% d.customer_name %></td>
							</tr>
						</tbody>
					</table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>   Hủy</button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@section('script')
<script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.warehouse.WarehouseReport')
@include('partials.classes.warehouse.ProductArriving')
<script>
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('Warehouse', function ($scope) {
        $scope.form = new WarehouseReport({});
		$scope.detail = {};
		$scope.companies = @json(App\Model\Common\Company::getForSelect());
        let all_warehouses = @json(App\Model\Warehouse\Warehouse::getForSelect());
        $scope.user_company_id = {{\Auth::user()->info->company_id}};

		$scope.$watch('user_company_id', function () {
            $scope.warehouses = all_warehouses.filter(c => c.company_id == $scope.user_company_id);
            $scope.form.warehouses = all_warehouses.filter(w => w.company_id == $scope.user_company_id).map(w => w.id);
            $scope.form.available_warehouses = all_warehouses.filter(w => w.company_id == $scope.user_company_id);
            $scope.getStock();
        })

        $scope.checkCanExport = "{{auth()->user()->can('Xuất báo cáo hàng đang về')}}";

        @include('warehouse.warehouse_reports.js')

		$scope.filter = function(page = 1) {
			draw++;
			$scope.current.page = page;
			sendRequest({
                type: 'GET',
                url: "{{ route('product.getListForReport') }}",
                data: {
					...$scope.form.submit_data,
					per_page: $scope.per_page,
					current_page: $scope.current.page,
					draw: draw
				},
                success: function(response) {
                    if (response.success && response.draw == draw) {
						$scope.products = response.data.data.map(val => new ProductArriving(val));
						$scope.total_items = response.data.total;
						$scope.current.page = response.data.current_page;

                        $scope.getStock();
						$scope.getEmployeeOrder();
						$scope.getStockOrder();
						$scope.getInlandEmployeeOrder();
						$scope.getInlandStockOrder();
						$scope.getOtherEmployeeOrder();

                        // $scope.products = $scope.products.filter(function (item)  {
                        //     // console.log(item);
                        //     // console.log(item.check);
                        //     return true;
                        //     if(item.display_in_stock > 0
                        //         || item.display_prepick_qty > 0
                        //         || item.display_employee_order > 0
                        //         || item.display_stock_order > 0
                        //         || item.display_inland_employee_order > 0
                        //         || item.display_inland_stock_order > 0
                        //         || item.display_other_employee_order > 0
                        //
                        //     ){
                        //         return true;
                        //     }
                        //
                        // });
					}
				},
            }, $scope);
        }

        $scope.filterProducts = function () {

        };

        $(document).on('click', '.export-button', function(event) {
            // if (!$scope.checkCanExport) {
            //     toastr.warning('Không thể thực hiện hành động này');
            //     return;
            // }

            window.location.href = $(this).data('href') + "?" + $.param($scope.form.submit_data);
        })

		$scope.getStock = function(page = 1) {
			if (!$scope.products) return;
			$scope.products.forEach(p => {
				p.in_stock = 0;
				p.prepick_qty = 0;
			})
			sendRequest({
				type: 'POST',
				url: "{{ route('warehouseInfo.stockOfProducts') }}",
				data: {
					warehouses: $scope.form.warehouses,
					products: $scope.products.map(val => ({
						product_id: val.product_id
					}))
				},
				success: function(response) {
					if (response.success) {
						$scope.products.forEach(p => {
							let exist = response.data.find(val => val.product_id == p.product_id);
							if (exist) {
								p.in_stock = exist.in_stock;
								p.prepick_qty = exist.in_warehouse - exist.in_stock;
							}

						})

					} else {
						toastr.warning(response.message);
					}
				},
			}, $scope);
        }

		$scope.getEmployeeOrder = function() {
			sendRequest({
				type: 'POST',
				url: "{{ route('warehouseReport.getEmployeeOrder') }}",
				data: {
					products: $scope.getProducts()
				},
				success: function(response) {
					if (response.success) {
						$scope.products.forEach(p => {
							let exist = response.data.find(val => val.product_id == p.product_id);
							if (exist) {
								p.employee_order = exist.employee_order;
							}
						})

					} else {
						toastr.warning(response.message);
					}
				},
			}, $scope);
        }

		$scope.getStockOrder = function() {
			sendRequest({
				type: 'POST',
				url: "{{ route('warehouseReport.getStockOrder') }}",
				data: {
					products: $scope.getProducts()
				},
				success: function(response) {
					if (response.success) {
						$scope.products.forEach(p => {
							let exist = response.data.find(val => val.product_id == p.product_id);
							if (exist) {
								p.stock_order = exist.stock_order;
							}
						})

					} else {
						toastr.warning(response.message);
					}
				},
			}, $scope);
        }

		$scope.getInlandEmployeeOrder = function() {
			sendRequest({
				type: 'POST',
				url: "{{ route('warehouseReport.getInlandEmployeeOrder') }}",
				data: {
					products: $scope.getProducts()
				},
				success: function(response) {
					if (response.success) {
						$scope.products.forEach(p => {
							let exist = response.data.find(val => val.product_id == p.product_id);
							if (exist) {
								p.inland_employee_order = exist.inland_employee_order;
							}
						})

					} else {
						toastr.warning(response.message);
					}
				},
			}, $scope);
        }

		$scope.getInlandStockOrder = function() {
			sendRequest({
				type: 'POST',
				url: "{{ route('warehouseReport.getInlandStockOrder') }}",
				data: {
					products: $scope.getProducts()
				},
				success: function(response) {
					if (response.success) {
						$scope.products.forEach(p => {
							let exist = response.data.find(val => val.product_id == p.product_id);
							if (exist) {
								p.inland_stock_order = exist.inland_stock_order;
							}
						})

					} else {
						toastr.warning(response.message);
					}
				},
			}, $scope);
        }


		$scope.getOtherEmployeeOrder = function() {
			sendRequest({
				type: 'POST',
				url: "{{ route('warehouseReport.getOtherEmployeeOrder') }}",
				data: {
					products: $scope.getProducts()
				},
				success: function(response) {
					if (response.success) {
						$scope.products.forEach(p => {
							let exist = response.data.find(val => val.product_id == p.product_id);
							if (exist) {
								p.other_employee_order = exist.other_employee_order;
                            }
						})

                    } else {
						toastr.warning(response.message);
					}
				},
			}, $scope);
        }

		$scope.showEmployeeOrderDetail = function(product_id) {
			$('#employeeOrder').modal('show');
			$scope.loading.employeeOrder = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('warehouseReport.getEmployeeOrderDetails') }}",
                data: {
					product_id: product_id
				},
                success: function(response) {
                    if (response.success) {
						$scope.detail.employeeOrder = response.data;
					}
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.loading.employeeOrder = false;
					$scope.$applyAsync();
				}
            });
		}

		$scope.showStockOrderDetail = function(product_id) {
			$('#stockOrder').modal('show');
			$scope.loading.stockOrder = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('warehouseReport.getStockOrderDetails') }}",
                data: {
					product_id: product_id
				},
                success: function(response) {
                    if (response.success) {
						$scope.detail.stockOrder = response.data;
					}
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.loading.stockOrder = false;
					$scope.$applyAsync();
				}
            });
		}

		$scope.showInlandEmployeeOrderDetail = function(product_id) {
			$('#inlandEmployeeOrder').modal('show');
			$scope.loading.inlandEmployeeOrder = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('warehouseReport.getInlandEmployeeOrderDetails') }}",
                data: {
					product_id: product_id
				},
                success: function(response) {
                    if (response.success) {
						$scope.detail.inlandEmployeeOrder = response.data;
					}
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.loading.inlandEmployeeOrder = false;
					$scope.$applyAsync();
				}
            });
		}

		$scope.showInlandStockOrderDetail = function(product_id) {
			$('#inlandStockOrder').modal('show');
			$scope.loading.inlandStockOrder = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('warehouseReport.getInlandStockOrderDetails') }}",
                data: {
					product_id: product_id
				},
                success: function(response) {
                    if (response.success) {
						$scope.detail.inlandStockOrder = response.data;
					}
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.loading.inlandStockOrder = false;
					$scope.$applyAsync();
				}
            });
		}

		$scope.showOtherEmployeeOrderDetail = function(product_id) {
			$('#otherEmployeeOrder').modal('show');
			$scope.loading.otherEmployeeOrder = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('warehouseReport.getOtherEmployeeOrderDetails') }}",
                data: {
					product_id: product_id
				},
                success: function(response) {
                    if (response.success) {
						$scope.detail.otherEmployeeOrder = response.data;
					}
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.loading.otherEmployeeOrder = false;
					$scope.$applyAsync();
				}
            });
		}

		$scope.getProducts = function() {
			return ($scope.products || []).map(val => val.product_id)
		}

		$scope.filter(1);

		$scope.pageChanged = function() {
			$scope.filter($scope.current.page);
		};
    })
</script>
@endsection
