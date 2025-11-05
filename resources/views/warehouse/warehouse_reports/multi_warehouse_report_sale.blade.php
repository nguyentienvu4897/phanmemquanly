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
    Tra cứu báo cáo tồn kho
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
                            <div class="form-group custom-group">
                                <label>Model:</label>
                                <input class="form-control" ng-model="form.model" ng-keyup="$event.keyCode === 13 && filter(1)">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Mã hàng:</label>
                                <input class="form-control" ng-model="form.product_code" ng-keyup="$event.keyCode === 13 && filter(1)">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Tên hàng:</label>
                                <input class="form-control" ng-model="form.product_name" ng-keyup="$event.keyCode === 13 && filter(1)">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Loại hàng hóa:</label>
                                <select class="form-control select2" ng-model="form.product_types" multiple>
                                    <option value="">Loại hàng hóa</option>
                                    <option ng-repeat="e in product_types" ng-value="e.value"><% e.name %></option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Loại hàng hóa:</label>
                                <select class="form-control select2" ng-model="form.product_cates" multiple>
                                    <option value="">Loại hàng hóa</option>
                                    <option ng-repeat="cate in cates" ng-value="cate.id"><% cate.name %></option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Thương hiệu:</label>
                                <select class="form-control select2" ng-model="form.brand_ids" multiple>
                                    <option ng-repeat="e in brands" ng-value="e.id"><% e.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Nhóm:</label>
                                <select class="form-control select2" ng-model="form.group_ids" multiple>
                                    <option value="">Nhóm</option>
                                    <option ng-repeat="e in groups" ng-value="e.id"><% e.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Nhà cung cấp:</label>
                                <select class="form-control select2" ng-model="form.supplier_ids" multiple>
                                    <option value="">Nhà cung cấp</option>
                                    <option ng-repeat="s in suppliers" ng-value="s.id"><% s.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Hãng sản xuất:</label>
                                <select class="form-control select2" ng-model="form.manufacture_ids" multiple>
                                    <option value="">Hãng sản xuất</option>
                                    <option ng-repeat="m in manufactures" ng-value="m.id"><% m.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Xem tồn kho theo:</label>
                                <select class="form-control select2" ng-model="user_company_id">
                                    <option ng-repeat="c in companies" ng-value="c.id" ng-selected="c.id == user_company_id"><% c.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group custom-group">
                                <label>Kho:</label>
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
                    <div class="table-responsive" ng-if="!loading.search && products && products.length">
                        <table class="table table-condensed table-bordered table-head-border">
                            <thead class="sticky-thead">
                                <tr>
                                    <th>Tên hàng hóa</th>
                                    <th>Mã hàng</th>
                                    <th>Model</th>
                                    <th>Thương hiệu</th>
                                    <th style="width: 150px">Đơn vị</th>
                                    <th ng-repeat="column in columns" ng-if="warehouses.length"><% getColumnName(column) %></th>
                                    <th>Tổng cộng</th>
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
                                    <td ng-repeat="column in columns" class="text-center v-align-middle" ng-if="warehouses.length">
                                        <% product.getQty(column) || '-' %>
                                    </td>
                                    <td class="text-center v-align-middle">
                                        <% product.sum_qty %>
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
@include('partials.classes.warehouse.MultiWarehouseReportProduct')
<script>
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('Warehouse', function ($scope) {
        $scope.companies = @json($companies);
        let all_warehouses = @json(App\Model\Warehouse\Warehouse::getForSelect());
        $scope.user_company_id = {{\Auth::user()->info->company_id}};
        $scope.form = new WarehouseReport({});

        @include('warehouse.warehouse_reports.js')

        $scope.$watch('user_company_id', function () {
            $scope.warehouses = all_warehouses.filter(c => c.company_id == $scope.user_company_id);
            $scope.form.warehouses = all_warehouses.filter(w => w.company_id == $scope.user_company_id).map(w => w.id);

            $scope.form.available_warehouses = all_warehouses.filter(c => c.company_id == $scope.user_company_id);

            $scope.filter(1);
        })

		$scope.filter = function(page = 1) {
			draw++;
			$scope.current.page = page;
			$scope.loading.search = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('warehouseReport.multiWarehouseReportSearchData') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
					...$scope.form.submit_data,
					per_page: $scope.per_page,
					current_page: $scope.current.page,
					draw: draw,
                    type: 'sale'
				},
                success: function(response) {
                    if (response.success && response.draw == draw && response.data) {
                        $scope.products = response.data.data.map(val => new MultiWarehouseReportProduct(val));
                        if ($scope.products.length) $scope.columns = $scope.products[0].warehouse_columns;
						$scope.total_items = response.data.total;
						$scope.current.page = response.data.current_page;
					} else {
                        $scope.products = [];
                        $scope.total_items = 0;
                        $scope.current.page = 1;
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

		$scope.pageChanged = function() {
			$scope.filter($scope.current.page);
        };

        $scope.getColumnName = function(warehouse_column) {
            let id = warehouse_column.replace(/warehouse_/, '');
            const w = $scope.warehouses.find(val => val.id == id);
            return w ? w.name : ''
        }
    })
</script>
@endsection
