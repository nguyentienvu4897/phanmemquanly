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
    Báo cáo hàng thúc đẩy bán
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

                        @if($show_select_company)
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Công ty:</label>
                                <select class="form-control select2" ng-model="form.company_id">
                                    <option ng-repeat="c in companies" ng-value="c.id" ng-selected="c.id == form.company_id"><% c.name %></option>
                                </select>
                            </div>
                        </div>
                        @endif

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Kho:</label>
                                <select class="select2 form-control" multiple ng-model="form.warehouses">
                                    <option ng-repeat="e in warehousesType3" value="<% e.id %>"><% e.code %> - <% e.name %></option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="text-right">
                        <!-- <a href="<% exportExcelURL() %>" target="_blank" class="btn btn-primary text-light" ng-disabled="loading.search">
                            <i ng-if="!loading.search" class="fa fa-file-excel-o"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            Xuất excel
                        </a> -->
                        <button class="btn btn-primary print-button"  ng-disabled="loading.search"
                                data-href="{{route('warehouseReport.liquidationReport.print')}}">
                            <i class ="fa fa-print"></i>
                            In
                        </button>

                        <button class="btn btn-primary export-button"  ng-disabled="loading.search"
                                data-href="{{route('warehouseReport.liquidationReport.export')}}">
                            <i class="fa fa-file-excel-o"></i>
                            Xuất excel
                        </button>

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
                                    <th>SL</th>
                                    <th>Đơn giá</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="product in products">
                                    <td class="v-align-middle"><% product.product_name %></td>
                                    <td class="v-align-middle"><% product.product_code %></td>
                                    <td class="v-align-middle"><% product.model %></td>
                                    <td class="v-align-middle"><% product.brand %></td>
                                    <td class="v-align-middle">
                                        <select class="form-control select2-dynamic" ng-model="product.unit_id">
                                            <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="u.unit_id == product.unit_id">
                                                <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                            </option>
                                        </select>
                                    </td>
                                    <td class="text-center v-align-middle">
                                        <% product.display_qty | my_number %>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% product.price | my_number %>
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
@include('partials.classes.warehouse.LiquidationReportProduct')
<script>
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('Warehouse', function ($scope) {
        $scope.form = new WarehouseReport({});
        $scope.companies = @json($companies);
        $scope.warehousesType3 = @json($warehouses);
        $scope.form.company_id = {{\Auth::user()->info->company_id}};

        @include('warehouse.warehouse_reports.js')

		$scope.filter = function(page = 1) {
			draw++;
			$scope.current.page = page;
			$scope.loading.search = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('warehouseReport.liquidationReportSearchData') }}",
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
                        $scope.products = response.data.data.map(val => new LiquidationReportProduct(val));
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

        $(document).on('click', '.export-button', function(event) {
            event.preventDefault();
            window.location.href = $(this).data('href') + "?" + $.param($scope.form.submit_data);
        })

        $(document).on('click', '.print-button', function(event) {
            event.preventDefault();
            window.open($(this).data('href') + "?" + $.param($scope.form.submit_data), "_blank");
        })

        // $scope.exportExcelURL = function() {
        //     const params = $scope.form.submit_data;
        //     return `/admin/warehouse/warehouse_reports/exportAccountingMultiWarehouseReportExcel?${$.param(params)}`;
        // }
    })
</script>
@endsection
