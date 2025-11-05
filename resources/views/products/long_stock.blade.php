@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<style>
    .table-responsive {
        max-height: 700px;
    }
    .table-responsive th {
        position: sticky;
        position: -webkit-sticky;
        top: 0;
    }
</style>
@endsection

@section('title')
    Hàng tồn lâu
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
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Model:</label>
                                <input class="form-control" ng-model="form.model" ng-keyup="$event.keyCode === 13 && filter(1)">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tên hàng:</label>
                                <input class="form-control" ng-model="form.product_name" ng-keyup="$event.keyCode === 13 && filter(1)">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Mã hàng:</label>
                                <input class="form-control" ng-model="form.product_code" ng-keyup="$event.keyCode === 13 && filter(1)">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Loại hàng hóa:</label>
                                <select class="form-control select2" ng-model="form.product_type">
                                    <option value="">Loại hàng hóa</option>
                                    <option ng-repeat="e in product_types" ng-value="e.value"><% e.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Thương hiệu:</label>
                                <select class="form-control select2" ng-model="form.brand_id">
                                    <option value="">Thương hiệu</option>
                                    <option ng-repeat="e in brands" ng-value="e.id"><% e.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Hãng sản xuất:</label>
                                <select class="form-control select2" ng-model="form.manufacture_id">
                                    <option value="">Hãng sản xuất</option>
                                    <option ng-repeat="e in manufactures" ng-value="e.id"><% e.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Nhóm:</label>
                                <select class="form-control select2" ng-model="form.group_id">
                                    <option value="">Nhóm</option>
                                    <option ng-repeat="e in groups" ng-value="e.id"><% e.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Nhà cung cấp:</label>
                                <select class="form-control select2" ng-model="form.supplier_id">
                                    <option value="">Nhà cung cấp</option>
                                    <option ng-repeat="s in suppliers" ng-value="s.id"><% s.name %></option>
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
                    <div class="table-responsive mb-2" ng-if="!loading.search && products && products.length">
                        <table class="table table-condensed table-bordered table-head-border">
                            <thead class="sticky-thead">
                                <tr>
                                    <th style="min-width: 250px">Tên hàng hóa</th>
                                    <th>Mã hàng</th>
                                    <th>Model</th>
                                    <th>Thương hiệu</th>
                                    <th style="min-width: 150px">Đơn vị</th>
                                    <th>Ngày nhập</th>
                                    <th>SL tồn</th>
                                </tr>
                                <tr>
                                    <th colspan="6">Tổng cộng</th>
                                    <th><% summary.total_qty | my_number %></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="product in products">
                                    <td class="v-align-middle"><% product.product_name %></td>
                                    <td class="v-align-middle"><% product.product_code %></td>
                                    <td class="v-align-middle"><% product.model %></td>
                                    <td class="v-align-middle"><% product.brand %></td>
                                    <td class="v-align-middle">
                                        <select class="form-control select2-dynamic" ng-model="product.unit">
                                            <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="u.unit_id == product.unit">
                                                <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                            </option>
                                        </select>
                                    </td>
                                    <td class="v-align-middle"><% product.received_time | toDate | date:'dd/MM/yyyy' %></td>
                                    <td class="text-center v-align-middle">
                                        <% product.display_qty | my_number %>
                                    </td>
                                </tr>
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
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.warehouse.WarehouseReport')
@include('partials.classes.warehouse.LongStockReportProduct')
<script>
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('Warehouse', function ($scope) {
        $scope.form = new WarehouseReport({});

        @include('warehouse.warehouse_reports.js')

		$scope.filter = function(page = 1) {
			draw++;
			$scope.current.page = page;
			$scope.loading.search = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('warehouseReport.longStockReportSearchData') }}",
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
                        $scope.products = response.data.data.map(val => new LongStockReportProduct(val));
						$scope.total_items = response.data.total;
						$scope.current.page = response.data.current_page;
                        $scope.summary = response.summary;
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
    })
</script>
@endsection
