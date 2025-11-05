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
    Báo cáo tồn theo kho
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
                        <div class="col-md-2">
                            <div class="form-group custom-group">
                                <label>Tính đến ngày:</label>
                                <input class="form-control date" ng-model="form.to_date">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group custom-group">
                                <label>Model:</label>
                                <input class="form-control" ng-model="form.model" ng-keyup="$event.keyCode === 13 && filter(1)">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group custom-group">
                                <label>Mã hàng:</label>
                                <input class="form-control" ng-model="form.product_code" ng-keyup="$event.keyCode === 13 && filter(1)">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group custom-group">
                                <label>Tính chất hàng hóa:</label>
                                <select class="form-control select2" ng-model="form.product_types" multiple>
                                    <option ng-repeat="e in product_types" ng-value="e.value"><% e.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group custom-group">
                                <label>Loại hàng hóa:</label>
                                <select class="form-control select2" ng-model="form.product_cates" multiple>
                                    <option ng-repeat="cate in cates" ng-value="cate.id"><% cate.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Tên hàng:</label>
                                <input class="form-control" ng-model="form.product_name" ng-keyup="$event.keyCode === 13 && filter(1)">
                            </div>
                        </div>


                        <div class="col-md-2">
                            <div class="form-group custom-group">
                                <label>Thương hiệu:</label>
                                <select class="form-control select2" ng-model="form.brand_ids" multiple>
                                    <option ng-repeat="e in brands" ng-value="e.id"><% e.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group custom-group">
                                <label>Nhóm:</label>
                                <select class="form-control select2" ng-model="form.group_ids" multiple>
                                    <option ng-repeat="e in groups" ng-value="e.id"><% e.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group custom-group">
                                <label>Nhà cung cấp:</label>
                                <select class="form-control select2" ng-model="form.supplier_ids" multiple>
                                    <option ng-repeat="s in suppliers" ng-value="s.id"><% s.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group custom-group">
                                <label>Hãng sản xuất:</label>
                                <select class="form-control select2" ng-model="form.manufacture_ids" multiple>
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
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="choose_all_warehouse"
                                           ng-model="choose_all_warehouse">
                                    <label class="border-checkbox-label m-0" for="choose_all_warehouse">Xem toàn bộ kho</label>
                                </div>
                            </div>
                            <br>
                        </div>

{{--                        <div class="col-md-12">--}}
{{--                            <div class="form-group custom-group">--}}
{{--                                <label>Kho:</label>--}}
{{--                                <select class="select2 form-control" multiple ng-model="form.warehouses">--}}
{{--                                    <option ng-repeat="e in warehouses" value="<% e.id %>" data-toggle="tooltip" ng-selected="arrayInclude(form.warehouses, e.id)" data-placement="top" title="<% e.name %>"><% e.code %></option>--}}
{{--                                </select>--}}
{{--                            </div>--}}
{{--                        </div>--}}
                        <div class="col-md-12">
                            <div class="form-group custom-group">
                                <label class="required-label">Kho</label>
                                <select class="form-control select2" multiple ng-model="form.warehouses">
                                    <option ng-repeat="e in warehouses" value="<% e.id %>" ng-selected="arrayInclude(form.warehouses, e.id)"><% e.code %> - <% e.name %></option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="text-right">
                        <a href="<% exportExcelURL() %>" target="_blank" class="btn btn-primary text-light" ng-disabled="loading.search">
                            <i ng-if="!loading.search" class="fa fa-file-excel-o"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            Xuất excel
                        </a>
                        <a href="<% printURL() %>" target="_blank" class="btn btn-primary text-light" ng-disabled="loading.search">
                            <i ng-if="!loading.search" class="fa fa-print"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            In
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
                    <div class="table-responsive" ng-if="!loading.search && products && products.length">
                        <table class="table table-condensed table-bordered table-head-border">
                            <thead class="sticky-thead">
                                <tr>
                                    <th>Tên hàng hóa</th>
                                    <th>Mã hàng</th>
                                    <th>Model</th>
                                    <th>Thương hiệu</th>
                                    <th style="width: 150px">Đơn vị</th>
                                    <th ng-repeat="column in columns" data-toggle="tooltip" data-placement="top" title="<% getColumnName(column) %>"><% getColumnCode(column) %></th>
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
                                    <td ng-repeat="column in columns" class="text-center v-align-middle">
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
        $scope.form = new WarehouseReport({});
        let all_warehouses = @json(App\Model\Warehouse\Warehouse::getForSelect());
        $scope.companies = @json($companies);
        $scope.user_company_id = {{\Auth::user()->info->company_id}};
        $scope.choose_all_warehouse = true;
        $scope.check_choose_warehouse = false;

        $scope.cates = cates;
        @include('warehouse.warehouse_reports.js')

        $scope.$watch('user_company_id', function () {
            $scope.warehouses = all_warehouses.filter(c => c.company_id == $scope.user_company_id);
            $scope.form.warehouses = all_warehouses.filter(w => w.company_id == $scope.user_company_id).map(w => w.id);
            $scope.form.available_warehouses = all_warehouses.filter(w => w.company_id == $scope.user_company_id);

            $scope.choose_all_warehouse = true;

            $scope.filter(1);
        })

        $scope.$watch('choose_all_warehouse', function () {
            $scope.warehouses =  null;
            $scope.$applyAsync();
            if(! $scope.choose_all_warehouse) {
                $scope.warehouses = all_warehouses.filter(c => c.company_id == $scope.user_company_id);
                $scope.form.warehouses = null;
                $scope.check_choose_warehouse = true;

            } else {
                $scope.warehouses = all_warehouses.filter(c => c.company_id == $scope.user_company_id);
                $scope.form.warehouses = all_warehouses.filter(w => w.company_id == $scope.user_company_id).map(w => w.id);
            }
        })

		$scope.filter = function(page = 1) {
            if($scope.form.warehouses.length == 0 && $scope.check_choose_warehouse) {
                toastr.warning('Kho bắt buộc chọn');
                return;
            }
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
					draw: draw
				},
                success: function(response) {
                    if (response.success && response.draw == draw) {
                        $scope.products = response.data.data.map(val => new MultiWarehouseReportProduct(val));
                        if ($scope.products.length) $scope.columns = $scope.products[0].warehouse_columns;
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

        $scope.getColumnName = function(warehouse_column) {
            let id = warehouse_column.replace(/warehouse_/, '');
            return $scope.warehouses.find(val => val.id == id).name;
        }

        $scope.getColumnCode = function(warehouse_column) {
            let id = warehouse_column.replace(/warehouse_/, '');
            return $scope.warehouses.find(val => val.id     == id).code;
        }

        $scope.exportExcelURL = function() {
            let params = $scope.form.submit_data;
            Object.keys(params).forEach(function (index) {
                if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
            })
            return `/admin/warehouse/warehouse_reports/exportMultiWarehouseReport?${$.param(params)}`;
        }

        $scope.printURL = function() {
            let params = $scope.form.submit_data;
            Object.keys(params).forEach(function (index) {
                if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
            })
            return `/admin/warehouse/warehouse_reports/printMultiWarehouseReport?${$.param(params)}`;
        }

    })
</script>
@endsection
