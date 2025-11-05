@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    #summary {
        background-color: #e0ffd9;
    }
</style>
@endsection

@section('title')
    Báo cáo hàng tồn theo vị trí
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
                                <label>Hàng hóa</label>
                                <span class="text-danger">(*)</span>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Hàng hóa..."
                                        value="<% form.product.name %>" disabled>
                                    <span class="input-group-btn">
                                        <button class="btn btn-default" type="button" ng-click="searchProduct()">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kho</label>
                                <span class="text-danger">(*)</span>
                                <select class="select2 form-control" ng-model="form.warehouse_id">
                                    <option value="">Chọn kho</option>
                                    <option ng-repeat="e in warehouses" value="<% e.id %>"><% e.code %> - <% e.name %></option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="text-right">
                        <button class="btn btn-primary" ng-click="filter()" ng-disabled="loading.search || !form.product || !form.warehouse_id">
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
                    <table class="table table-hover table-condensed table-bordered table-head-border">
						<thead class="sticky-thead">
                            <tr>
                                <th>STT</th>
								<th>Nhà</th>
                                <th>Dãy</th>
                                <th>Khoang</th>
                                <th>Vị trí</th>
                                <th>Số lượng</th>
							</tr>
						</thead>
                        <tbody ng-if="!loading.search && product" id="summary">
                            <tr>
								<td colspan="5" class="text-center v-align-middle">
                                    <b>Đơn vị tính</b>
                                </td>
                                <td style="min-width: 150px">
                                    <select class="form-control select2-dynamic" ng-model="product.unit">
										<option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="u.unit_id == product.unit">
											<% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
										</option>
									</select>
                                </td>
							</tr>
                            <tr>
								<td colspan="5" class="text-center v-align-middle">
                                    <b>Tổng cộng</b>
                                </td>
                                <td class="text-center"><b><% product.display_total_qty | number %></b></td>
							</tr>
                        </tbody>
						<tbody>
							<tr ng-if="loading.search">
								<td colspan="6"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
							</tr>
							<tr ng-if="!loading.search && !product">
								<td colspan="6">Chưa có dữ liệu</td>
							</tr>
							<tr ng-if="!loading.search && product" ng-repeat="d in product.details">
								<td class="v-align-middle text-center"><% $index + 1 %></td>
                                <td class="v-align-middle"><% d.house_name %></td>
                                <td class="v-align-middle"><% d.row_name %></td>
                                <td class="v-align-middle"><% d.space_name %></td>
                                <td class="v-align-middle"><% d.position_code %></td>
                                <td class="v-align-middle text-center"><% d.display_qty %></td>
							</tr>
						</tbody>
					</table>
                </div>
            </div>
        </div>
    </div>

    @include('partials.modals.searchProduct')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.warehouse.WarehouseReport')
@include('partials.classes.warehouse.StockOfProductDetail')
@include('partials.classes.warehouse.StockOfProduct')
<script>
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('Warehouse', function ($scope) {
        $scope.form = new WarehouseReport({});

        @include('warehouse.warehouse_reports.js')

		$scope.filter = function() {
			draw++;
			$scope.loading.search = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('warehouseReport.stockOfProductReportSearchData') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
					...$scope.form.submit_data,
					draw: draw
				},
                success: function(response) {
                    if (response.success && response.draw == draw) {
                        if (response.data) {
                            $scope.product = new StockOfProduct(response.data);
                            $scope.product.details = response.details;
                        } else {
                            $scope.product = null;
                        }
					} else {
                        toastr.warning(response.message);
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

        $scope.addProduct = function(product) {
            $scope.form.product = product;
            $('#searchProduct').modal('hide');
        }

        @include('partials.modals.js.searchProductJs')
    })
</script>
@endsection
