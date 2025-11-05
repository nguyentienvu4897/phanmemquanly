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
    BÁO CÁO TỒN KHO CHI TIẾT THEO MẶT HÀNG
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
                                <label class="required-label">Tồn theo công ty:</label>
                                <select class="form-control select2 user_company_id" ng-model="user_company_id">
                                    <option ng-repeat="c in companies" ng-value="c.id" ng-selected="c.id == user_company_id"><% c.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Kho</label>
                                <select class="form-control select2" ng-model="form.warehouses" ng-change="changeWareHouse();">
                                    <option ng-repeat="e in warehouses" value="<% e.id %>" ng-selected="form.warehouses == e.id"><% e.code %> - <% e.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Công ty thuê kho</label>
                                <select class="form-control select2" ng-model="form.acc_warehouses" multiple>
                                    <option ng-repeat="e in acc_warehouses" value="<% e.id %>" ng-selected="arrayInclude(form.acc_warehouses, e.id)"><% e.code %></option>
                                </select>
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
                    </div>
                    <hr>
                    <div class="text-right">
                        <!-- <a href="javascript:void(0)" class="btn btn-inverse" ng-click="columnSetting()"><i class="icon-settings"></i> Tùy chỉnh cột</a> -->
                        <a href="#" ng-class="{'export-stock-detail': !loading.search && products && products.length}" class="btn btn-primary text-light" ng-disabled="loading.search  || !(products && products.length)">
                            <i ng-if="!loading.search" class="fa fa-file-excel-o"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            Xuất excel
                        </a>
                        <!-- <a href="#" ng-class="{'print-stock-detail': !loading.search && products && products.length}" class="btn btn-primary text-light" ng-disabled="loading.search  || !(products && products.length)">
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
                    <div class="table-responsive">
                        <table class="table table-condensed table-bordered table-head-border">
                            <thead class="sticky-thead">
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2">Tên hàng hóa</th>
                                    <th rowspan="2">Model</th>
                                    <th rowspan="2">Mã hàng</th>
                                    <th rowspan="2">Thương hiệu</th>
                                    <th rowspan="2" style="width: 150px">ĐVT</th>
                                    <th rowspan="2">SL tồn</th>
                                    <th colspan="5">Chi tiết</th>
                                </tr>
                                <tr>
                                    <th>Công ty</th>
                                    <th>Lô</th>
                                    <th>Vị trí</th>
                                    <th>SL</th>
                                    <th>Cộng</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-if="!(!loading.search && products && products.length)">
                                    <td colspan="12">Chưa có dữ liệu</td>
                                </tr>
                                <tr ng-if="loading.search">
                                    <td colspan="12">Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && products && products.length" ng-repeat-start="product in products">
                                    <td rowspan="<% product.rowspan %>" class="v-align-middle text-center "><% ((current.page - 1) * 20 + 1) + $index %></td>
                                    <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.product_name %></td>
                                    <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.model %></td>
                                    <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.product_code %></td>
                                    <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.brand %></td>
                                    <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                        <select class="form-control select2-dynamic" ng-model="product.unit">
                                            <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="u.unit_id == product.unit">
                                                <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                            </option>
                                        </select>
                                    </td>
                                    <td rowspan="<% product.rowspan %>" class="text-right v-align-middle">
                                        <%  product.total_stock_qty | number:0 %>
                                    </td>
                                    <td colspan="5" class="p-0 border-none"></td>
                                </tr>
                                <tr ng-if="!loading.search && products && products.length" ng-repeat="c in product.companies">
                                    <td ng-if="c.code" rowspan="<% c.rowpans_company %>" class="v-align-middle"><% c.code %></td>
                                    <td ng-if="c.position_code" rowspan="<% c.rowpans_position %>" class="v-align-middle"><% c.position_code %><br>
                                        <span ng-if="c.contract_code"><b>Hợp đồng: </b><span ng-bind-html="trustAsHtml(c.contract_link)"></span></span><br>
                                        <span ng-if="c.patient" ng-bind-html="trustAsHtml(c.patient)"></span>
                                    </td>
                                    <td rowspan="<% c.rowpans_detail || 1 %>" class="v-align-middle"><% c.lot_code || '-' %></td>
                                    <td rowspan="<% c.rowpans_detail || 1 %>" class="text-right v-align-middle"><% c.qty_after | number:0 %></td>
                                    <td ng-if="c.code" rowspan="<% c.rowpans_company %>" class="text-right v-align-middle"><% c.qty_companies | number:0 %></td>
                                </tr>
                                <tr ng-repeat-end></tr>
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
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('partials.classes.warehouse.WarehouseReportDetail')
@include('partials.classes.warehouse.WarehouseReportProductDetail')
<script>
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('Warehouse', function ($scope) {
        $scope.form = new WarehouseReportDetail({});
        let all_warehouses = @json($all_warehouses);
        let acc_warehouses = @json($acc_warehouses);
        $scope.form.to_date = "{{ $to_date }}";
        $scope.companies = @json($companies);
        $scope.user_company_id = {{\Auth::user()->info->company_id}};
        $scope.cates = cates;
        let savedSetting = localStorage.getItem('stock-card-detail-columns');
        let defaultColumns = [
            { data: 'product_name', visible: true, title: "Tên Hàng" },
            { data: 'model', visible: true, title: "Model" },
            { data: 'product_code', visible: true, title: "Mã hàng" },
            { data: 'brand', visible: true, title: "Thương hiệu" },
            { data: 'unit', visible: true, title: "ĐVT" },
            { data: 'total_stock_qty', visible: true, title: "SL Tồn" }
        ];
        @include('warehouse.warehouse_reports.js_detail')
        @include('warehouse.warehouse_reports.change_column')

        $scope.$watch('user_company_id', function () {
            $scope.warehouses = all_warehouses.filter(c => c.company_id == $scope.user_company_id);
            $scope.acc_warehouses = [];
            $scope.form.acc_warehouses = [];
            $scope.form.warehouses = '';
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
                url: "{{ route('warehouseReport.warehouseReportDetailSearchData') }}",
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
                            $scope.products = response.data.data.map(val => new WarehouseReportProductDetail(val));
                            $scope.total_items = response.data.total;
                            $scope.current.page = response.data.current_page;
                    } else {
                        $scope.products = null;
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
            $scope.acc_warehouses = [];
            $scope.form.acc_warehouses = [];
            $scope.form.warehouses = '';
            $scope.warehouses = [];
            $scope.form.group_ids = [];
            $scope.form.product_cates = [];
            $scope.form.product_types = [];
            $scope.form.brand_ids = [];
            $scope.form.manufacture_ids = [];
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

        $(document).on('click', '.clear-input', function (event) {
            event.preventDefault();
            $scope.$apply();
            $scope.form.product = null;
            $scope.$applyAsync();
        })

        $scope.addProduct = function(product) {
            $scope.form.product = product;
            $('#searchProduct').modal('hide');
        }

        $scope.pageChanged = function() {
            $scope.filter($scope.current.page);
        };

        $scope.getColumnName = function(warehouse_column) {
            let id = warehouse_column.replace(/warehouse_/, '');
            return $scope.warehouses.find(val => val.id == id).name;
        }

        $scope.getColumnCode = function(warehouse_column) {
            let id = warehouse_column.replace(/warehouse_/, '');
            return $scope.warehouses.find(val => val.id == id).code;
        }

        $scope.exportExcelURL = function() {
            let params = $scope.form.submit_data;
            Object.keys(params).forEach(function (index) {
                if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
            })
            return `/admin/warehouse/warehouse_reports/exportStockCardDetailReport?${$.param(params)}`;
        }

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

        $(document).on('click', '.export-stock-detail', function (event) {
            event.preventDefault();
            $scope.$apply();
            $('#selectTemplateExport').modal('show');
            $scope.$applyAsync();
        })

        $scope.handlePrint = function () {
            if ($scope.template_id) {
                let params = $scope.form.submit_data;
                let columns = $scope.getColumns();
                let template_id = $scope.template_id;
                let column_arr = [];
                columns.forEach(function(item) {
                    column_arr.push(item.data);
                });

                params.columns = column_arr;
                params.template_id = template_id;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                window.open(`/admin/warehouse/warehouse_reports/printStockCardDetailReport?${$.param(params)}`, '_blank').focus();
                // return `/admin/warehouse/warehouse_reports/printMultiWarehouseReport?${$.param(params)}`;
            } else {
                toastr.warning('Vui lòng chọn mẫu in.');
            }
        }

        $scope.handleExport = function () {
            if ($scope.export_id) {
                let params = $scope.form.submit_data;
                let columns = $scope.getColumns();
                let template_id = $scope.export_id;
                let column_arr = [];
                columns.forEach(function(item) {
                    column_arr.push(item.data);
                });
                params.columns = column_arr;
                params.template_id = template_id;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                window.open(`/admin/warehouse/warehouse_reports/exportStockCardDetailReport?${$.param(params)}`, '_blank').focus();
                // return `/admin/warehouse/warehouse_reports/printMultiWarehouseReport?${$.param(params)}`;
            } else {
                toastr.warning('Vui lòng chọn mẫu xuất excel.');
            }
        }

        @include('partials.modals.js.searchProductQuotationJs')
    })
</script>
@endsection
