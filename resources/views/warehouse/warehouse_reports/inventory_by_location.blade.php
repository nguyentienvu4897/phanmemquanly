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
    .sticky-thead tr th {
		position: sticky;
		top: 50px;
		z-index: 1;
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
                        <div class="col-md-2">
                            <div class="form-group custom-group">
                                <label>Model:</label>
                                <input class="form-control" ng-model="form.model" ng-keyup="$event.keyCode === 13 && filter(1)">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group custom-group">
                                <label>Tên hàng:</label>
                                <input class="form-control" ng-model="form.product_name" ng-keyup="$event.keyCode === 13 && filter(1)">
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
                        <div class="col-md-2">
                            <div class="form-group custom-group">
                                <label>Hãng sản xuất:</label>
                                <select class="form-control select2" ng-model="form.manufacture_ids" multiple>
                                    <option ng-repeat="e in manufactures" ng-value="e.id"><% e.name %></option>
                                </select>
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

                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Xem tồn kho theo:</label>
                                <select class="form-control select2" ng-model="user_company_id">
                                    <option ng-repeat="c in companies" ng-value="c.id" ng-selected="c.id == user_company_id"><% c.name %></option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="choose_all_warehouse"
                                           ng-model="choose_all_warehouse">
                                    <label class="border-checkbox-label m-0" for="choose_all_warehouse">Xem toàn bộ kho</label>
                                </div>
                            </div>
                        </div>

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
                        <button class="btn btn-primary" ng-click="filter(1)" ng-disabled="loading.search || form.warehouses.length == 0">
                            <i ng-if="!loading.search" class="fa fa-filter"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            Lọc
                        </button>

                        <button class="btn btn-primary export-button"  ng-disabled="loading.search || form.warehouses.length == 0"
                                data-href="{{route('warehouseReport.inventoryByLocationReport.export')}}">
                            <i class="fa fa-file-excel-o"></i>
                            Xuất excel
                        </button>

                        <button class="btn btn-primary print-button"  ng-disabled="loading.search || form.warehouses.length == 0"
                                data-href="{{route('warehouseReport.inventoryByLocationReport.print')}}">
                            <i class="fa fa-print"></i>
                            In
                        </button>

                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block collapse show" id="filter">
                    <table class="table table-bordered no-more-tables table-hover table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên hàng hóa</th>
                            <th>Model</th>
                            <th>Mã hàng hóa</th>
                            <th>Đơn vị tính</th>
                            <th>Kho</th>
                            <th>Vị trí</th>
                            <th>Lô</th>
                            <th>Số lượng tồn trên sổ</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-if="loading.search">
                                <td colspan="9" class="text-center"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                            </tr>
                            <tr ng-if="!loading.search && products && !products.length">
                                <td colspan="9" class="text-center"> Chưa có dữ liệu</td>
                            </tr>
                            <tr ng-if="!loading.search">
                                <td colspan="8" style="text-align: right; font-weight: bold">Tổng</td>
                                <td colspan="1" class="text-center"><% total_qty %></td>
                            </tr>
                            <tr ng-repeat-start="product in products" ng-if="!loading.search">
                                <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.product_name %></td>
                                <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.model_name %></td>
                                <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.code %></td>
                                <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.unit_name %></td>
                                <td colspan="4" class="p-0"></td>
                            </tr>
                            <tr ng-repeat-start="position in product.positions" ng-if="!loading.search">
                                <td rowspan="<% position.rowspan %>" class="text-center v-align-middle"><% position.position.warehouse.code || position.warehouse.code %></td>
                                <td rowspan="<% position.rowspan %>" class="text-center v-align-middle"><% position.position.code || position.position_code %></td>
                                <td colspan="2" class="p-0"></td>
                            </tr>
                            <tr ng-repeat="detail in position.details" ng-if="!loading.search">
                                <td ><% detail.lot.lot_number || detail.lot_number %></td>
                                <td class="text-center"><% detail.qty %></td>
                            </tr>
                            <tr ng-repeat-end ng-if="!loading.search"></tr>
                            <tr ng-repeat-end ng-if="!loading.search"></tr>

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
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.warehouse.WarehouseReport')
@include('partials.classes.warehouse.InventoryProductPositionDetail')
@include('partials.classes.warehouse.InventoryProductPosition')
@include('partials.classes.warehouse.InventoryProduct')
@include('partials.classes.warehouse.InventoryMember')
@include('partials.classes.warehouse.Inventory')
<script>
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('Warehouse', function ($scope) {
        let all_warehouses = @json(App\Model\Warehouse\Warehouse::getForSelect());
        $scope.companies = @json($companies);
        $scope.user_company_id = {{\Auth::user()->info->company_id}};
        $scope.form = new WarehouseReport({});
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
                url: "{{ route('warehouseReport.inventoryByLocationReportSearchData') }}",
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
                    if (response.success) {
                        let data = $scope.convertData(response.data.data);
						$scope.products = data.map(val => new InventoryProduct(val, null));
						$scope.total_items = response.data.total;
						$scope.total_qty = response.total_qty;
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

        $scope.convertData = function(data) {
            let result = [];
            for(let i = 0; i < data.length; i++) {
                let object = data[i];
                let item = {
                    'product_id': object.product.id,
                    'product_name': object.product.name,
                    'code': object.product.code,
                    'unit_name': object.product.unit_name,
                    'unit_id': object.product.unit_id,
                    'model_name': object.product.model_name,
                    'positions': [object]
                }
                let checkExist = false;

                for(let j = 0; j < result.length; j++) {
                    if(result[j].product_id == object.product.id) {
                        checkExist = true;
                        result[j].positions.push(object);
                        break;
                    }
                }
                if(!checkExist) {
                    result.push(item);
                }
            }
            return result;
        }

        $(document).on('click', '.export-button', function(event) {
            event.preventDefault();
            window.location.href = $(this).data('href') + "?" + $.param($scope.form.submit_data);
        })

        $(document).on('click', '.print-button', function(event) {
            event.preventDefault();
            window.open($(this).data('href') + "?" + $.param($scope.form.submit_data), "_blank");
        })
    })
</script>
@endsection
