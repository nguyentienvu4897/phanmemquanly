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
    TỔNG HỢP TÌNH TRẠNG TRẢ HÀNG THIẾU NHẬP KHO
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
                                <label class="required-label">Từ ngày</label>
                                <input class="form-control date" ng-model="form.from_date">
                                <span class="text-danger">
                                    <% errors.from_date %>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Đến ngày</label>
                                <input class="form-control date" ng-model="form.to_date">
                                <span class="text-danger">
                                    <% errors.to_date %>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Trạng thái</label>
                                <select class="form-control select2 status" ng-model="form.status">
                                    <option value="1">Tất cả</option>
                                    <option value="2">Đã lập HĐ</option>
                                    <option value="3">Chưa lập HĐ</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Thương hiệu</label>
                                <select class="form-control select2 brand_id" ng-model="form.brand_id">
                                    <option value="">Chọn thương hiệu</option>
                                    <option ng-repeat="b in brands" ng-value="b.id">
                                        <% b.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Hãng sản xuất</label>
                                <select class="form-control select2 manufacture_id" ng-model="form.manufacture_id">
                                    <option value="">Chọn hãng sản xuất</option>
                                    <option ng-repeat="b in manufactures" ng-value="b.id">
                                        <% b.name %>
                                    </option>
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
                                <label>Model</label>
                                <input class="form-control" ng-model="form.model_name" placeholder="Model ...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Nhà cung cấp</label>
                                <select class="form-control select2 supplier_id" ng-model="form.supplier_id">
                                    <option value="">Chọn nhà cung cấp</option>
                                    <option ng-repeat="b in suppliers" ng-value="b.id">
                                        <% b.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Hợp đồng</label>
                                <input class="form-control" ng-model="form.inland_buy_contract_new_code" placeholder="Hợp đồng ...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Invoice</label>
                                <input class="form-control" ng-model="form.invoice2_code" placeholder="Invoice...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Phiếu xử lý</label>
                                <input class="form-control" ng-model="form.code" placeholder="Phiếu xử lý...">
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
                        <button class="btn btn-primary" ng-click="filter(1)" ng-disabled="loading.search">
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
                                    <th>STT</th>
                                    <th>Phiếu xử lý</th>
                                    <th>Model</th>
                                    <th>Code đặt hàng</th>
                                    <th style="width: 300px">Hàng hóa</th>
                                    <th style="width: 150px">ĐVT</th>
                                    <th>SL</th>
                                    <th>Đã lập HĐ</th>
                                    <th>Chưa lập HĐ</th>
                                    <th>Cần lập HĐ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-if="!loading.search && !(products && products.length)">
                                    <td colspan="12">Chưa có dữ liệu</td>
                                </tr>
                                <tr ng-if="loading.search">
                                    <td colspan="12">Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && products && products.length" ng-repeat-start="product in products">
                                    <td class="v-align-middle text-center"><% ((current.page - 1) * 20 + 1) + $index %></td>
                                    <td class="v-align-middle text-left"><a target="_blank" href="/admin/inventory/discrepancy/<% product.id %>/show"><% product.code %></a></td>
                                    <td class="v-align-middle text-left"><% product.model_name %></td>
                                    <td class="v-align-middle text-left"><% product.barcode_name %></td>
                                    <td class="td-width-300 v-align-middle">
                                        <div><b><% product.english_name %></b></div>
                                        <div><b>Tên TV:</b> <% product.product_name %></div>
                                        <div><b>Mã hàng:</b> <% product.product_code %></div>
                                    </td>
                                    <td class="v-align-middle text-left"><% product.unit_name %></td>
                                    <td class="v-align-middle text-right"><% product.shrtg_qty %></td>
                                    <td class="v-align-middle text-right">1</td>
                                    <td class="v-align-middle text-right">1</td>
                                    <td class="v-align-middle text-right">1</td>
                                </tr>
                                <tr ng-repeat-end></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-right" ng-if="!loading.search && products && products.length">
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
@include('partials.classes.warehouse.SummaryReturnProduct')
@include('partials.classes.warehouse.SummaryReturnProductDetail')
<script>
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('Warehouse', function ($scope) {
        $scope.form = new SummaryReturnProduct({status: 1});
        $scope.form.to_date = "{{ $to_date }}";
        $scope.form.from_date = "{{ $from_date }}";
        @include('warehouse.warehouse_reports.js_detail')
        $scope.filter = function(page = 1) {
            draw++;
            $scope.current.page = page;
            $scope.loading.search = true;
            $.ajax({
                type: 'GET',
                url: "{{ route('inventory.discrepancy.summaryReturnProductSearchData') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
                    ...$scope.form.submit_data,
                    per_page: $scope.per_page,
                    current_page: $scope.current.page,
                    draw: draw,
                },
                success: function(response) {
                    if (response.success && response.draw == draw) {
                            $scope.products = response.data.data.map(val => new SummaryReturnProductDetail(val));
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
            $scope.form.product = null;
            $scope.form.status = 1;
            $scope.form.to_date = "{{ $to_date }}";
            $scope.form.from_date = "{{ $from_date }}";
            $scope.form.supplier_id = null;
            $scope.form.brand_id = null;
            $scope.form.manufacture_id = null;
            $scope.form.model_name = null;
            $scope.form.inland_buy_contract_new_code = null;
            $scope.form.invoice2_code = null;
            $scope.form.code = null;
            setTimeout(function() {
                $('.status').trigger('change');
                $('.supplier_id').val(null).trigger('change');
                $('.brand_id').val(null).trigger('change');
                $('.manufacture_id').val(null).trigger('change');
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
