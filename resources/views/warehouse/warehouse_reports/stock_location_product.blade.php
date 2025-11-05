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
    .classify-section {
        height: 300px;
        max-height: 300px;
        overflow: auto;
        border: 1px solid #ccc;
        padding: 5px;
    }

    .clear-input {
        position: absolute;
        top: 50%;
        right: 65px;
        z-index: 9999;
        transform: translateY(-50%);
        cursor: pointer;
        color: black;
        font-weight: bold;
    }
</style>
@endsection

@section('title')
    BÁO CÁO TỒN KHO THEO VỊ TRÍ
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
                                <label class="required-label">Tính đến ngày:</label>
                                <input class="form-control" ng-model="form.to_date" my-datetimepicker>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Nhóm hàng hóa:</label>
                                <select class="form-control select2 group_ids" ng-model="form.group_ids" multiple>
                                    <option ng-repeat="e in groups" ng-value="e.id" ng-selected="arrayInclude(form.group_ids, e.id)"><% e.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Tính chất hàng hóa:</label>
                                <select class="form-control select2 product_types" ng-model="form.product_types" multiple>
                                    <option ng-repeat="e in product_types" ng-value="e.value"><% e.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Loại hàng hóa:</label>
                                <select class="form-control select2 product_cates" ng-model="form.product_cates" multiple>
                                    <option ng-repeat="cate in cates" ng-value="cate.id"><% cate.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Thương hiệu:</label>
                                <select class="form-control select2 brand_ids" ng-model="form.brand_ids" multiple>
                                    <option ng-repeat="e in brands" ng-value="e.id"><% e.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Hãng sản xuất:</label>
                                <select class="form-control select2 manufacture_ids" ng-model="form.manufacture_ids" multiple>
                                    <option ng-repeat="m in manufactures" ng-value="m.id"><% m.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Hàng hóa</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Hàng hóa..."
                                        value="<% form.product.name %>" disabled>
                                    <span ng-if="form.product.name" class="clear-input">x</span>
                                    <span class="input-group-btn">
                                        <button class="btn btn-default" type="button" ng-click="searchProduct({type: 'include_deleted', price_type: 1})">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Hợp đồng</label>
                                <input type="text" class="form-control" ng-model="form.contract_code">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="required-label">Tồn theo công ty:</label>
                                <select class="form-control select2 user_company_id" ng-model="user_company_id">
                                    <option ng-repeat="c in companies" ng-value="c.id" ng-selected="c.id == user_company_id"><% c.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="required-label">Kho</label>
                                <select class="form-control select2" ng-model="form.warehouses" ng-change="changeWareHouse();">
                                    <option ng-repeat="e in warehouses" value="<% e.id %>"><% e.code %> - <% e.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Công ty thuê kho</label>
                                <select class="form-control select2" ng-model="form.acc_com_warehouses" multiple>
                                    <option ng-repeat="e in acc_com_warehouses" value="<% e.id %>" ng-selected="arrayInclude(form.acc_com_warehouses, e.id)"><% e.code %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label>Nhà:</label>
                            <div class="classify-section">
                                {{-- <div ng-repeat="w in form.warehouses"> --}}
                                    <div class="border-bottom mb-1"><b><% findWarehouse(form.warehouses).code %></b></div>
                                    <div class="border-checkbox-section mb-1 ml-2" ng-repeat="h in warehouseHouses(form.warehouses)">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="house<% $parent.$index %><% $index %>"
                                                name="houses[]" ng-value="h.id" ng-click="toggleHouse($event)" ng-checked="arrayInclude(form.houses, h.id)">
                                            <label class="border-checkbox-label m-0" for="house<% $parent.$index %><% $index %>"><% h.code %> - <% h.name %></label>
                                        </div>
                                    </div>
                                {{-- </div> --}}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label>Dãy:</label>
                            <div class="classify-section">
                                <div ng-repeat="h in form.houses">
                                    <div class="border-bottom mb-1"><b><% findHouse(h).code %> - <% findHouse(h).name %></b></div>
                                    <div class="border-checkbox-section mb-1 ml-2" ng-repeat="r in houseRows(h)">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="row<% $parent.$index %><% $index %>"
                                                name="rows[]" ng-value="r.id" ng-click="toggleRow($event)" ng-checked="arrayInclude(form.rows, r.id)">
                                            <label class="border-checkbox-label m-0" for="row<% $parent.$index %><% $index %>"><% r.code %> - <% r.name %></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label>Khoang:</label>
                            <div class="classify-section">
                                <div ng-repeat="r in form.rows">
                                    <div class="border-bottom mb-1"><b><% findRow(r).code %> - <% findRow(r).name %></b></div>
                                    <div class="border-checkbox-section mb-1 ml-2" ng-repeat="s in rowSpaces(r)">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="space<% $parent.$index %><% $index %>"
                                                name="spaces[]" ng-value="s.id" ng-click="toggleSpace($event)" ng-checked="arrayInclude(form.spaces, s.id)">
                                            <label class="border-checkbox-label m-0" for="space<% $parent.$index %><% $index %>"><% s.code %> - <% s.name %></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label>Vị trí:</label>
                            <div class="classify-section">
                                <div class="border-bottom mb-1 text-success" ng-if="form.warehouses"><b>Vị trí tự do</b></div>
                                {{-- <div ng-repeat="w in form.warehouses track by $index"> --}}
                                    <div class="border-bottom mb-1 ml-2"><b><% findWarehouse(form.warehouses).code %> - <% findWarehouse(form.warehouses).name %></b></div>
                                    <div class="border-checkbox-section mb-1 ml-3" ng-repeat="p in warehousePositions(form.warehouses) track by $index">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="free-position<% $parent.$index %><% $index %>"
                                                name="positions[]" ng-value="p.id" ng-click="togglePosition($event)" ng-checked="arrayInclude(form.positions, p.id)">
                                            <label class="border-checkbox-label m-0" for="free-position<% $parent.$index %><% $index %>"><% p.code %> - <% p.name %></label>
                                        </div>
                                    </div>
                                {{-- </div> --}}
                                <div class="border-bottom mb-1 text-success" ng-if="form.spaces && form.spaces.length"><b>Vị trí thuộc khoang</b></div>
                                <div ng-repeat="s in form.spaces">
                                    <div class="border-bottom mb-1 ml-2"><b><% findSpace(s).code %> - <% findSpace(s).name %></b></div>
                                    <div class="border-checkbox-section mb-1 ml-3" ng-repeat="p in spacePositions(s)">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="position<% $parent.$index %><% $index %>"
                                                name="positions[]" ng-value="p.id" ng-click="togglePosition($event)" ng-checked="arrayInclude(form.positions, p.id)">
                                            <label class="border-checkbox-label m-0" for="position<% $parent.$index %><% $index %>"><% p.code %> - <% p.name %></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="text-right">
                        <a href="#" ng-class="{'export-stock-detail': !loading.search && form.products && form.products.length}" class="btn btn-primary text-light" ng-disabled="loading.search  || !(form.products && form.products.length)">
                            <i ng-if="!loading.search" class="fa fa-file-excel-o"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            Xuất excel
                        </a>
                        <!-- <a href="<% printURL() %>" target="_blank" class="btn btn-primary text-light" ng-disabled="loading.search">
                            <i ng-if="!loading.search" class="fa fa-print"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            In
                        </a> -->
                        <button class="btn btn-primary" ng-click="filter(1)" ng-disabled="loading.search || !(form.to_date && user_company_id && form.warehouses)">
                            <i ng-if="!loading.search" class="fa fa-filter"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            Lọc
                        </button>
                        <button class="btn btn-success refresh-button mr-1" ng-click="clear()" ng-disabled="loading.search"><i class="fa fa-refresh"></i></button>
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
                    <div ng-if="!(!loading.search && form.products && form.products.length)">
                        Chưa có dữ liệu
                    </div>
                    <div class="table-responsive" ng-if="!loading.search && form.products && form.products.length">
                        <table class="table table-condensed table-bordered table-head-border">
                            <thead class="sticky-thead">
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2">Nhà Kho</th>
                                    <th rowspan="2">Vị trí</th>
                                    <th rowspan="2">Tên hàng hóa</th>
                                    <th rowspan="2">Model</th>
                                    <th rowspan="2">Mã hàng</th>
                                    <th rowspan="2">Thương hiệu</th>
                                    <th rowspan="2" style="width: 150px">ĐVT</th>
                                    <th rowspan="2">SL tồn</th>
                                    <th colspan="4">Chi tiết tồn theo từng công ty</th>
                                </tr>
                                <tr>
                                    <th>Công ty</th>
                                    <th>Lô</th>
                                    <th>SL</th>
                                    <th>Cộng</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat-start="product in form.products track by $index">
                                    <td rowspan="<% product.rowspan %>" class="v-align-middle text-center"><% ((current.page - 1) * per_page + 1) + $index %></td>
                                    <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.house_name_code || '-' %></td>
                                    <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.code %></td>
                                    <td colspan="10" class="p-0 border-none"></td>
                                </tr>
                                <tr ng-if="!loading.search && form.products && form.products.length" ng-repeat="(key, c) in product.companies">
                                    <td ng-if="c.id" rowspan="<% c.rowpans_company %>" class="v-align-middle"><% c.product_name %></td>
                                    <td ng-if="c.id" rowspan="<% c.rowpans_company %>" class="v-align-middle"><% c.model %></td>
                                    <td ng-if="c.id" rowspan="<% c.rowpans_company %>" class="v-align-middle"><% c.product_code %></td>
                                    <td ng-if="c.id" rowspan="<% c.rowpans_company %>" class="v-align-middle"><% c.brand %></td>
                                    <td ng-if="c.id" rowspan="<% c.rowpans_company%>" class="v-align-middle">
                                        <select class="form-control select-dynamic" ng-model="c.unit">
                                            <option ng-repeat="u in c.units" value="<% u.unit_id %>" ng-selected="u.unit_id == c.unit">
                                                <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                            </option>
                                        </select>
                                    </td>
                                    <td ng-if="key == 0" rowspan="<% product.rowspan %>" class="v-align-middle text-right">
                                        <% product.qty_total_c |my_number %>
                                    </td>
                                    <td class="v-align-middle" ng-if="c.code" rowspan="<% c.rowpans_position %>"><% c.code %></td>
                                    <td class="v-align-middle text-left" rowspan="<% c.rowpans_detail || 1 %>"><% c.lot_code %><br>
                                        <span ng-if="c.contract_code"><b>Hợp đồng: </b><span ng-bind-html="trustAsHtml(c.contract_link)"></span></span><br>
                                        <span ng-if="c.patient" ng-bind-html="trustAsHtml(c.patient)"></span>
                                    </td>
                                    <td class="v-align-middle text-right" rowspan="<% c.rowpans_detail || 1 %>"><% c.qty_after %></td>
                                    <td class="v-align-middle text-right" ng-if="c.code" rowspan="<% c.rowpans_position %>"><% c.qty_after_c %></td>
                                </tr>
                                <tr ng-repeat-end></tr>
                                <tr>
                                    <td colspan="8" class="v-align-middle text-center"><b>Tổng cộng</b></td>
                                    <td class="v-align-middle text-right"><b><% summary | my_number %></b></td>
                                    <td></td>
                                    <td></td>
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
    @include('partials.modals.searchProductQuotation')
    <div class="modal fade" id="selectTemplatePrint" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">In báo cáo</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Biểu mẫu in</label>
                        <select class="form-control" id="select2-print-template" ng-model="template_id">
                            <option value="">Chọn mẫu in</option>
                            <option ng-value="1">In đầy đủ</option>
                            <option ng-value="2">In ngắn gọn</option>
                        </select>
                    </div>

                    <div class="form-group form-print">
                        <button type="button" class="btn btn-success btn-cons" ng-click="handlePrint()">
                            <i class="fa fa-print"></i> IN
                        </button>
                    </div>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" id="selectTemplateExport" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Xuất Excel</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Mẫu excel</label>
                        <select class="form-control" id="select2-export-template" ng-model="export_id">
                            <option value="">Chọn mẫu excel</option>
                            <option ng-value="1">Xuất excel đầy đủ</option>
                            <option ng-value="2">Xuất excel ngắn gọn</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <button type="button" class="btn btn-success btn-cons" ng-click="handleExport()">
                            <i class="fa fa-file-excel-o"></i> Xuất EXCEL
                        </button>
                    </div>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" id="columnSetting" tabindex="-1" role="dialog"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Điều chỉnh cột hiển thị</h4>
                </div>
                <div class="modal-body">
                    <button class="btn btn-default btn-sm btn-small" ng-click="resetDefault()" style="margin-bottom: 10px"><i class="icon-reload"></i>   Phục hồi mặc định</button>
                    <div ui-sortable="sortableOptions" ng-model="displayColumns">
                        <div class="d-flex align-items-center order-col-row"
                            ng-repeat="column in displayColumns track by $index">
                            <div class="border-checkbox-section" style="flex-grow: 1">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="column-<% $index %>" ng-model="column.visible">
                                    <label class="border-checkbox-label ml-2 m-0" for="column-<% $index %>"><% column.title %></label>
                                </div>
                            </div>
                            <div class="box-icon drag-handle">
                                <i class="fa fa-bars" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info" data-dismiss="modal" ng-click="applyColumnSetting('stock-card-detail-columns')"><i class="fa fa-save"></i>   Áp dụng</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="icon-close"></i>   Hủy</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.warehouse.WarehouseReportLocation')
@include('partials.classes.warehouse.WarehouseReportProductLocationDetail')
@include('partials.classes.warehouse.WarehouseReportProductLocation')
@include('partials.classes.warehouse.WarehouseReportProductDetail')
<script>
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('Warehouse', function ($scope) {
        let all_warehouses = @json($all_warehouses);
        $scope.form = new WarehouseReportLocation({}, all_warehouses);
        $scope.companies = @json($companies);
        $scope.user_company_id = {{\Auth::user()->info->company_id}};
        let acc_com_warehouses = @json($acc_warehouses);
        $scope.form.to_date = "{{ $to_date }}";
        $scope.cates = cates;
        @include('warehouse.warehouse_reports.js')

        $scope.$watch('user_company_id', function () {
            $scope.warehouses = all_warehouses.filter(c => c.company_id == $scope.user_company_id);
            $scope.acc_com_warehouses = [];
            $scope.form.acc_com_warehouses = null;
            $scope.form.warehouses = null;
        })

		$scope.filter = function(page = 1) {
            if(!$scope.form.warehouses) {
                toastr.warning('Kho bắt buộc chọn');
                return;
            }
			draw++;
			$scope.current.page = page;
			$scope.loading.search = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('warehouseReport.warehouseReportLocationSearchData') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
					...$scope.form.submit_data,
					per_page: $scope.per_page,
					current_page: $scope.current.page,
					draw: draw,
                    user_company_id: $scope.user_company_id
				},
                success: function(response) {
                    if (response.success && response.draw == draw) {
                        $scope.form.products =  response.data.data.map(val => new WarehouseReportProductLocation(val));
						$scope.total_items = response.data.total;
                        console.log($scope.total_items)
						$scope.current.page = response.data.current_page;
                        $scope.summary = response.summary;
					} else {
                        $scope.form.products =  [];
                        $scope.total_items = 1;
						$scope.current.page = 1;
                        $scope.summary = 1;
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

        $scope.clear = function () {
            $scope.acc_com_warehouses = null;
            $scope.form.acc_com_warehouses = null;
            $scope.form.warehouses = null;
            $scope.warehouses = null;
            $scope.form.group_ids = null;
            $scope.form.product_cates = null;
            $scope.form.product_types = null;
            $scope.form.brand_ids = null;
            $scope.form.manufacture_ids = null;
            $scope.form.product = null;
            $scope.form.to_date = "{{ $to_date }}";
            $scope.user_company_id = {{\Auth::user()->info->company_id}};
            setTimeout(function() {
                $('.brand_ids').val(null).trigger('change');
                $('.product_types').val(null).trigger('change');
                $('.group_ids').val(null).trigger('change');
                $('.manufacture_ids').val(null).trigger('change');
                $('.product_cates').val(null).trigger('change');
                $('.user_company_id').trigger('change');
            }, 0);
        }

        $scope.addProduct = function(product) {
            $scope.form.product = product;
            $('#searchProduct').modal('hide');
        }

        $scope.changeWareHouse = function() {
            if ($scope.form.warehouses) {
                console.log($scope.form.warehouses);
                $scope.acc_com_warehouses = acc_com_warehouses.filter(c => c.warehouse_id == $scope.form.warehouses);
                $scope.form.acc_com_warehouses = acc_com_warehouses.filter(w => w.warehouse_id == $scope.form.warehouses).map(w => w.id);
            }
        }

		$scope.pageChanged = function() {
			$scope.filter($scope.current.page);
        };

        $('#select2-print-template').select2({
            dropdownParent: $('#selectTemplatePrint')
        });
        $('#select2-export-template').select2({
            dropdownParent: $('#selectTemplateExport')
        });

        $(document).on('click', '.print-stock-detail', function (event) {
            event.preventDefault();
            $scope.$apply();
            $('#selectTemplatePrint').modal('show');
            $scope.$applyAsync();
        })

        $(document).on('click', '.clear-input', function (event) {
            event.preventDefault();
            $scope.$apply();
            $scope.form.product = null;
            $scope.$applyAsync();
        })

        $(document).on('click', '.export-stock-detail', function (event) {
            event.preventDefault();
            $scope.$apply();
            $('#selectTemplateExport').modal('show');
            $scope.$applyAsync();
        })

        $scope.handlePrint = function () {
            if ($scope.template_id) {
                let params = $scope.form.submit_data;
                let template_id = $scope.template_id;
                params.template_id = template_id;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                window.open(`/admin/warehouse/warehouse_reports/stockLocationProductPrint?${$.param(params)}`, '_blank').focus();
                // return `/admin/warehouse/warehouse_reports/printMultiWarehouseReport?${$.param(params)}`;
            } else {
                toastr.warning('Vui lòng chọn mẫu in.');
            }
        }

        $scope.handleExport = function () {
            if ($scope.export_id) {
                let params = $scope.form.submit_data;
                let template_id = $scope.export_id;
                params.template_id = template_id;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                window.open(`/admin/warehouse/warehouse_reports/stockLocationProductExport?${$.param(params)}`, '_blank').focus();
                // return `/admin/warehouse/warehouse_reports/printMultiWarehouseReport?${$.param(params)}`;
            } else {
                toastr.warning('Vui lòng chọn mẫu xuất excel.');
            }
        }

        @include('partials.modals.js.searchProductQuotationJs')
    })
</script>
@endsection
