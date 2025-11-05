@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<style>
    .table-responsive {
        max-height: 700px;
    }
    .sticky-thead {
        position: sticky;
        position: -webkit-sticky;
        z-index: 1;
        top: 0;
    }
    /* .clear-input {
        position: absolute;
        top: 50%;
        right: 65px;
        z-index: 9999;
        transform: translateY(-50%);
        cursor: pointer;
        color: black;
        font-weight: bold;
    } */
</style>
@endsection

@section('title')
    Báo cáo hàng có thể bán theo công ty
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
                                <label class="required-label">Tồn theo công ty:</label>
                                <select class="form-control select2 user_company_id" ng-model="user_company_id">
                                    <option ng-repeat="c in companies" ng-value="c.id" ng-selected="c.id == user_company_id"><% c.name %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="choose_all_warehouse"
                                            ng-model="choose_all_warehouse">
                                    <label class="border-checkbox-label m-0" for="choose_all_warehouse">Xem toàn bộ kho</label>
                                </div>
                            </div>
                            <br>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="required-label">Kho</label>
                                <select class="form-control select2" multiple ng-model="form.warehouses" id="select-warehouses">
                                    <option title="<% e.code %> - <% e.name %>" ng-repeat="e in warehouses" value="<% e.id %>" ng-selected="arrayInclude(form.warehouses, e.id)"><% e.code %></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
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
                                <label>Model:</label>
                                <input class="form-control" ng-model="form.model" ng-keyup="$event.keyCode === 13 && filter(1)">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label" style="left: 40px">Hàng hóa</label>
                                <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchProduct({type: 'include_deleted', price_type: 1})">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                    <input type="text" class="form-control" placeholder="Hàng hóa..."
                                        value="<% form.product.name %>" disabled>
                                    <span class="input-group-btn">
                                        <button class="btn btn-default clear-input" type="button" ng-disabled="!form.product.name">
                                            <i class="fa fa-remove"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="text-right">
                        <!-- <a href="<% printURL() %>" target="_blank" class="btn btn-primary text-light" ng-disabled="loading.search">
                            <i ng-if="!loading.search" class="fa fa-print"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            In
                        </a> -->
                        <button class="btn btn-primary" ng-click="filter(1)" ng-disabled="loading.search || !(user_company_id && form.warehouses.length)">
                            <i ng-if="!loading.search" class="fa fa-filter"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            Lọc
                        </button>
                        <button class="btn btn-success refresh-button" ng-click="clear()" ng-disabled="loading.search"><i class="fa fa-refresh"></i></button>
                        @can('Xuất excel báo cáo theo tồn kho công ty')
                            <a href="<% (!loading.search && products && products.length) ? exportExcelURL() : 'javascript:void(0)' %>" target="<% (!loading.search && products && products.length) ? '_blank' : '' %>" class="btn btn-primary text-light mr-1" ng-disabled="loading.search  || !(products && products.length)">
                                <i ng-if="!loading.search" class="fa fa-file-excel-o"></i>
                                <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                                Xuất excel
                            </a>
                        @endcan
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
                    <div ng-if="!(!loading.search && products && products.length)">
                        Chưa có dữ liệu
                    </div>
                    <div class="table-responsive" ng-if="!loading.search && products && products.length">
                        <table class="table table-condensed table-bordered table-head-border">
                            <thead class="sticky-thead">
                                <tr>
                                    <th rowspan="3">STT</th>
                                    <th rowspan="3" style="width: 300px">Tên hàng hóa</th>
                                    <th rowspan="3">Model</th>
                                    <th rowspan="3">Mã hàng</th>
                                    <th rowspan="3">Thương hiệu</th>
                                    <th rowspan="3" style="width: 150px">ĐVT</th>
                                    <th rowspan="3">SL tồn có thể bán</th>
                                    <th rowspan="3">SL KM có thể xuất</th>
                                    <th rowspan="3">Tổng tồn</th>
                                    <th colspan="2">Hàng đang về</th>
                                    <th rowspan="3">SL KM</th>
                                    <th rowspan="3">Tổng gửi</th>
                                    <th rowspan="3">Tổng giữ</th>
                                    <th colspan="2">Tổng đang xuất</th>
                                    <th ng-if="status && columns && columns.length && summary.getTotalSumStock(column)" ng-repeat="column in columns" data-toggle="tooltip" data-placement="top" title="<% getColumnName(column) %>" colspan="5"><% getColumnCode(column) %></th>
                                </tr>
                                <tr ng-if="status">
                                    <th rowspan="2">KD đặt</th>
                                    <th rowspan="2">Tồn kho</th>
                                    <th rowspan="2">Hàng bán</th>
                                    <th rowspan="2">Hàng KM</th>
                                    <th ng-if="columns && columns.length && summary.getTotalSumStock(column)" ng-repeat-start="column in columns" rowspan="2">SL tồn</th>
                                    <th rowspan="2" ng-if="columns && columns.length && summary.getTotalSumStock(column)">SL KM</th>
                                    <th rowspan="2" ng-if="columns && columns.length && summary.getTotalSumStock(column)">SL Gửi</th>
                                    <th ng-repeat-end colspan="2" ng-if="columns && columns.length && summary.getTotalSumStock(column)">Đang xuất</th>
                                </tr>
                                <tr ng-if="status">
                                    <th ng-if="columns && columns.length && summary.getTotalSumStock(column)" ng-repeat-start="column in columns">Hàng bán</th>
                                    <th ng-if="columns && columns.length && summary.getTotalSumStock(column)" ng-repeat-end>Hàng KM</th>
                                </tr>
                                <tr>
                                    <th colspan="6" class="v-align-middle text-center"><b>Tổng cộng<b></th>
                                    <th class="v-align-middle text-right"><b> <% (summary.summary_stock_sale > 0) ? (summary.summary_stock_sale | my_number) : '-'  %></b></th>
                                    <th class="v-align-middle text-right"><b><% (summary.summary_stock_km_export > 0) ? (summary.summary_stock_km_export | my_number) : '-' %></b></th>
                                    <th class="v-align-middle text-right"><b><% (summary.sum_stock_total > 0) ? (summary.sum_stock_total | my_number) : '-' %></b></th>
                                    <th class="v-align-middle text-right"><b><% (summary.summary_display_employee_order > 0) ? (summary.summary_display_employee_order | my_number) : '-' %></b></th>
                                    <th class="v-align-middle text-right"><b><% (summary.summary_display_stock_order > 0) ? (summary.summary_display_stock_order | my_number) : '-' %></b></th>
                                    <th class="v-align-middle text-right"><b><% (summary.sum_stock_total_km > 0) ? (summary.sum_stock_total_km | my_number) : '-' %></b></th>
                                    <th class="v-align-middle text-right"><b><% (summary.sum_stock_hold > 0) ? (summary.sum_stock_hold | my_number) : '-' %></b></th>
                                    <th class="v-align-middle text-right"><b><% (summary.sum_total_prepick > 0) ? (summary.sum_total_prepick | my_number) : '-' %></b></th>
                                    <th class="v-align-middle text-right"><b><% (summary.sum_wer_sale_total > 0) ? (summary.sum_wer_sale_total | my_number) : '-' %></b></th>
                                    <th class="v-align-middle text-right"><b><% (summary.sum_wer_km_total > 0) ? (summary.sum_wer_km_total | my_number) : '-' %></b></th>
                                    <th  ng-if="status && summary.getTotalSumStock(column)" ng-repeat-start="column in columns" class="text-right v-align-middle">
                                        <b><% summary.getSumStockQty(column) %></b>
                                    </th>
                                    <th class="text-right v-align-middle" ng-if="columns && summary.getTotalSumStock(column)">
                                        <b><% summary.getSumStockKmQty(column) %></b>
                                    </th>
                                    <th class="text-right v-align-middle" ng-if="columns && summary.getTotalSumStock(column)">
                                        <b><% summary.getSumStockHoldQty(column) %></b>
                                    </th>
                                    <th class="text-right v-align-middle" ng-if="columns && summary.getTotalSumStock(column)">
                                        <b><% summary.getSumStockSaleQty(column) %></b>
                                    </th>
                                    <th ng-repeat-end class="text-right v-align-middle" ng-if="columns && summary.getTotalSumStock(column)">
                                        <b><% summary.getSumStockWerKmQty(column) %></b>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat-start="product in products">
                                    <td class="v-align-middle text-center"><% ((current.page - 1) * 20 + 1) + $index %></td>
                                    <td class="v-align-middle" style="min-width: 350px"><% product.product_name %></td>
                                    <td class="v-align-middle"><% product.model %></td>
                                    <td class="v-align-middle"><% product.product_code %></td>
                                    <td class="v-align-middle"><% product.brand %></td>
                                    <td class="v-align-middle">
                                        <select class="form-control select2-dynamic" ng-model="product.unit">
                                            <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="u.unit_id == product.unit">
                                                <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                            </option>
                                        </select>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% product.stock_can_sale %>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% product.stock_can_export %>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% product.warehouse_stock_total %>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% product.display_employee_order %>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <span class="text-info cursor-pointer" ng-click="openWarningWarehouse(product.id, product.order_request2_ary, product.inland_order_request_new_ary, product.product_import_request_ary, product.warehouse_import_request_ary, product.warehouse_import_ary, product.order_summary2_ary, product.inland_order_summary_new_ary)"><b><% product.display_stock_order | numberOrHyphen %></b></span>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% product.warehouse_km_stock_total %>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% product.warehouse_hold_total %>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% product.total_prepick %>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% product.wer_sale_total %>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% product.wer_km_total %>
                                    </td>
                                    <td  ng-if="status && summary.getTotalSumStock(column)" ng-repeat-start="column in columns" class="text-right v-align-middle">
                                        <% product.getQty(column) %>
                                    </td>
                                    <td class="text-right v-align-middle" ng-if="columns && summary.getTotalSumStock(column)">
                                        <% product.getStockKmQty(column) %>
                                    </td>
                                    <td class="text-right v-align-middle" ng-if="columns && summary.getTotalSumStock(column)">
                                        <% product.getStockHoldQty(column) %>
                                    </td>
                                    <td class="text-right v-align-middle" ng-if="columns && summary.getTotalSumStock(column)">
                                        <% product.getStockSaleQty(column) %>
                                    </td>
                                    <td ng-repeat-end class="text-right v-align-middle" ng-if="columns && columns.length && summary.getTotalSumStock(column)">
                                        <% product.getStockWerKmQty(column) %>
                                    </td>
                                    <!-- <td ng-if="status" ng-repeat="column in columns" class="text-right v-align-middle">
                                        <% product.getQty(column) %>
                                    </td> -->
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

    <div class="modal fade" id="modal-warning-warehouse" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" style="min-width: 80%; min-height: 400px;">
                <div class="modal-content">
                    <div class="modal-header d-flex">
                        <h4 class="semi-bold">
                            Chi tiết
                        </h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="card-block">
                            <div class="text-right">
                                <a href="{{route('stock_transfer_report.print')}}" data-type="customer" class="btn btn-primary text-light print-button-detail" ng-disabled="loading.detail || !(details && details.length)">
                                    <i ng-if="!loading.detail" class="fa fa-print"></i>
                                    <i ng-if="loading.detail" class="fa fa-spinner fa-spin"></i>
                                    In
                                </a>
                                <a href="{{route('stock_transfer_report.export')}}" data-type="customer" class="btn btn-primary text-light export-button-detail" ng-disabled="loading.detail || !(details && details.length)">
                                    <i ng-if="!loading.detail" class="fa fa-file-excel-o"></i>
                                    <i ng-if="loading.detail" class="fa fa-spinner fa-spin"></i>
                                    Xuất excel
                                </a>
                            </div>
                        </div>
                        <div class="card-block">
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Số phiếu</th>
                                        <th>Số hợp đồng</th>
                                        <th>SL</th>
                                        <th>Ngày dự kiến về kho</th>
                                        <th>Người lập</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr ng-if="!loading.detail && details && details.length"
                                        ng-repeat-start="detail in details track by $index">
                                        <td class="text-left v-align-middle">
                                            <% (current.detail.page - 1) * 20 + $index + 1 %></td>
                                        <td>
                                            <span ng-bind-html="trustAsHtml(detail.link)"></span>
                                        </td>
                                        <td>
                                            <span ng-bind-html="trustAsHtml(detail.link_contract)"></span>
                                        </td>
                                        <td class="text-right v-align-middle"><% detail.qty | numberOrHyphenNotCommas %></td>
                                        <td class="text-center v-align-middle"><% detail.warehouse_date %></td>
                                        <td class="text-center v-align-middle"><% detail.name %></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="loading.detail">
                                        <td colspan="6"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                    </tr>
                                    <tr ng-if="!loading.detail && (!details || !details.length)">
                                        <td colspan="6">Chưa có dữ liệu</td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="text-right">
                                <ul uib-pagination ng-change="pageChangeWarningWarehouse()" total-items="total_items_detail"
                                    ng-model="current.detail.page" max-size="10" class="pagination-sm"
                                    boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›"
                                    first-text="«" last-text="»">
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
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
@include('partials.classes.warehouse.WarehouseReport')
@include('partials.classes.warehouse.WarehouseReportCompaniesProduct')
@include('partials.classes.warehouse.WarehouseReportCompaniesProductSummary')
<script>
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('Warehouse', function ($scope) {
        $scope.form = new WarehouseReport({});
        let all_warehouses = @json($all_warehouses);
        $scope.companies = @json($companies);
        $scope.user_company_id = {{\Auth::user()->info->company_id}};
        $scope.cates = cates;
        $scope.choose_all_warehouse = true;
        @include('warehouse.warehouse_reports.js')

        $scope.$watch('user_company_id', function () {
            $scope.warehouses = all_warehouses.filter(c => c.company_id == $scope.user_company_id);
            $scope.form.warehouses = all_warehouses.filter(w => w.company_id == $scope.user_company_id).map(w => w.id);
            $scope.choose_all_warehouse = true;
            setTimeout(function() {
                $("#select-warehouses").val($scope.form.warehouses).trigger('change');
            }, 0);
        })
        $scope.$watch('choose_all_warehouse', function () {
            $scope.warehouses =  null;
            $scope.$applyAsync();
            if(! $scope.choose_all_warehouse) {
                $scope.warehouses = all_warehouses.filter(c => c.company_id == $scope.user_company_id);
                $scope.form.warehouses = null;
                $scope.check_choose_warehouse = true;
                setTimeout(function() {
                    $("#select-warehouses").val('').trigger('change');
                }, 0);
            } else {
                $scope.warehouses = all_warehouses.filter(c => c.company_id == $scope.user_company_id);
                $scope.form.warehouses = all_warehouses.filter(w => w.company_id == $scope.user_company_id).map(w => w.id);
                setTimeout(function() {
                    $("#select-warehouses").val($scope.form.warehouses).trigger('change');
                }, 0);
            }
        })

		$scope.filter = function(page = 1) {
            if($scope.form.warehouses.length < 1) {
                toastr.warning('Kho bắt buộc chọn');
                return;
            }
			draw++;
			$scope.current.page = page;
			$scope.loading.search = true;
            let data = {
					...$scope.form.submit_data,
					per_page: $scope.per_page,
					current_page: $scope.current.page,
					draw: draw,
                    user_company_id: $scope.user_company_id
			};
			$.ajax({
                type: 'POST',
                dataType: 'json',
                contentType: 'application/json',
                url: "{{ route('warehouseReport.stockCompaniesSearchData') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: JSON.stringify(data),
                success: function(response) {
                    if (response.success && response.draw == draw) {
                        $scope.products = response.data.data.map(val => new WarehouseReportCompaniesProduct(val));
                        $scope.status = response.status;
                        if ($scope.products.length) $scope.columns = $scope.products[0].warehouse_columns;
						$scope.total_items = response.data.total;
						$scope.current.page = response.data.current_page;
                        $scope.summary = new WarehouseReportCompaniesProductSummary(response.summary);
                        // $scope.summary.qty_after = parseFloat($scope.summary.qty_before) + parseFloat($scope.summary.import_qty) + parseFloat($scope.summary.export_qty);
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
            $scope.form.warehouses = null;
            $scope.warehouses = null;
            $scope.form.group_ids = null;
            $scope.form.product_cates = null;
            $scope.form.product_types = null;
            $scope.form.brand_ids = null;
            $scope.form.manufacture_ids = null;
            $scope.form.product = null;
            $scope.form.model = null;
            $scope.user_company_id = {{\Auth::user()->info->company_id}};
            setTimeout(function() {
                $('.brand_ids').val(null).trigger('change');
                $('.product_types').val(null).trigger('change');
                $('.group_ids').val(null).trigger('change');
                $('.manufacture_ids').val(null).trigger('change');
                $('.product_cates').val(null).trigger('change');
                $('.user_company_id').trigger('change');
                $("#choose_all_warehouse").trigger('click');
            }, 0);
        }

        $(document).on('click', '.clear-input', function (event) {
            event.preventDefault();
            $scope.$apply();
            $scope.form.product = null;
            $scope.$applyAsync();
        });

        $scope.addProduct = function(product) {
            $scope.form.product = product;
            $('#searchProduct').modal('hide');
        }

		$scope.pageChanged = function() {
			$scope.filter($scope.current.page);
        };

        $scope.getColumnName = function(rent_column) {
            let id = rent_column.replace(/warehouse_/, '');
            return $scope.warehouses.find(val => val.id == id).name;
        }

        $scope.getColumnCode = function(rent_column) {
            let id = rent_column.replace(/warehouse_/, '');
            return $scope.warehouses.find(val => val.id == id).code;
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
                let template_id = $scope.template_id;
                params.template_id = template_id;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                window.open(`/admin/warehouse/warehouse_reports/stockWareshouseProductPrint?${$.param(params)}`, '_blank').focus();
                // return `/admin/warehouse/warehouse_reports/printMultiWarehouseReport?${$.param(params)}`;
            } else {
                toastr.warning('Vui lòng chọn mẫu in.');
            }
        }

        $scope.openWarningWarehouse = function(id,  order_request2, inland_order_request_new, product_import_request, warehouse_import_request, warehouse_import, order_summary2, inland_order_summary_new) {
                $('#modal-warning-warehouse').modal('show');
                $scope.warning = {};
                $scope.warning.product_id = id;
                $scope.warning.order_request2 = order_request2;
                $scope.warning.inland_order_request_new = inland_order_request_new;
                $scope.warning.product_import_request = product_import_request;
                $scope.warning.warehouse_import_request = warehouse_import_request;
                $scope.warning.warehouse_import = warehouse_import;
                $scope.warning.order_summary2 = order_summary2;
                $scope.warning.inland_order_summary_new = inland_order_summary_new;
                $scope.warning.from_date = $scope.form._from_date;
                $scope.warning.to_date = $scope.form._to_date;
                $scope.filterWarningWarehouse(1, true);
            }


            $scope.filterWarningWarehouse = function (page = 1) {
                $scope.loading.detail = true;
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    contentType: 'application/json',
                    url: "{{ route('stock_transfer_report.getStockTranfer') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: JSON.stringify({
                        ... $scope.warning,
                        per_page: $scope.per_page,
                        current_page: page,
                    }),
                    success: function(response) {
                        if (response.success) {
                            $scope.details = response.data.data;
                            $scope.total_items_detail = response.data.total;
                            $scope.current.detail.page = response.data.current_page;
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

            $scope.pageChangeWarningWarehouse = function() {
                $scope.filterWarningWarehouse($scope.current.detail.page);
            };

        $scope.handleExport = function () {
            if ($scope.export_id) {
                let params = $scope.form.submit_data;
                let template_id = $scope.export_id;
                params.template_id = template_id;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                window.open(`/admin/warehouse/warehouse_reports/stockWareshouseProductExport?${$.param(params)}`, '_blank').focus();
                // return `/admin/warehouse/warehouse_reports/printMultiWarehouseReport?${$.param(params)}`;
            } else {
                toastr.warning('Vui lòng chọn mẫu xuất excel.');
            }
        }

        $scope.exportExcelURL = function() {
            let params = $scope.form.submit_data;
            params.user_company_id = $scope.user_company_id;
            Object.keys(params).forEach(function (index) {
                if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
            })
            return `/admin/warehouse/warehouse_reports/stockCompaniesExport?${$.param(params)}`;
        }
        @include('partials.modals.js.searchProductQuotationJs')
    })
</script>
@endsection
