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
	.table-responsive tr:nth-child(1) th {
        height: 63px;
    }
	.table-responsive tr:nth-child(1) th[rowspan="2"] {
        height: 107px;
    }
    .table-responsive tr:nth-child(2) th {
        top: 63px;
    }
    .table-responsive tr:nth-child(3) th {
        top: 107px;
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
    BÁO CÁO TỒN HÀNG THEO KHO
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
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Loại báo cáo:</label>
                                <select class="form-control select2 type_warehouse" ng-model="form.type_warehouse">
                                    <option ng-repeat="(k, m) in typewarehouse" ng-value="k" ng-selected="k == form.type_warehouse"><% m %></option>
                                </select>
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
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="choose_all_warehouse"
                                           ng-model="choose_all_warehouse">
                                    <label class="border-checkbox-label m-0" for="choose_all_warehouse">Xem toàn bộ kho</label>
                                </div>
                            </div>
                            <br>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group custom-group">
                                <label class="required-label">Kho</label>
                                <select class="form-control select2" multiple ng-model="form.accounting_warehouses" id="select-warehouses">
                                    <option title="<% e.code %> - <% e.name %>" ng-repeat="e in accountingWarehouses" value="<% e.id %>" ng-selected="arrayInclude(form.accounting_warehouses, e.id)"><% e.code %></option>
                                </select>
                            </div>
                        </div>

                    </div>
                    <hr>
                    <div class="text-right">
                        <a href="#" ng-class="{'export-stock-detail': !loading.search && products && products.length}" class="btn btn-primary text-light" ng-disabled="loading.search  || !(products && products.length)">
                            <i ng-if="!loading.search" class="fa fa-file-excel-o"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            Xuất excel
                        </a>

                        <!-- <a href="<% printURL() %>" target="_blank" class="btn btn-primary text-light" ng-disabled="loading.search">
                            <i ng-if="!loading.search" class="fa fa-print"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            In
                        </a> -->

                        <button class="btn btn-primary" ng-click="filter(1)" ng-disabled="loading.search || !(form.to_date && user_company_id && form.accounting_warehouses.length)">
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
                    <div ng-if="!(!loading.search && products && products.length)">
                        Chưa có dữ liệu
                    </div>
                    <div class="table-responsive mb-2" ng-if="!loading.search && products && products.length">
                        <table class="table table-condensed table-bordered table-head-border">
                            <thead class="sticky-thead">
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2" style="min-width: 250px">Tên hàng hóa</th>
                                    <th rowspan="2">Model</th>
                                    <th rowspan="2">Mã hàng</th>
                                    <th rowspan="2">Thương hiệu</th>
                                    <th rowspan="2" style="min-width: 150px">Đơn vị</th>
                                    <th ng-if="form.type_warehouse == 1" colspan="2">Tổng cộng</th>
                                    <th ng-if="form.type_warehouse == 2" colspan="1">Tổng cộng</th>
                                    <th ng-if="form.type_warehouse == 2" colspan="1" ng-repeat="column in columns"  data-toggle="tooltip" data-placement="top" title="<% getColumnName(column) %>"><% getColumnCode(column) %></th>
                                    <th ng-if="form.type_warehouse == 1" colspan="2" ng-repeat="column in columns"  data-toggle="tooltip" data-placement="top" title="<% getColumnName(column) %>"><% getColumnCode(column) %></th>
                                </tr>
                                <tr ng-if="form.type_warehouse == 1">
                                    <th class="v-align-middle">Số lượng</th>
                                    <th class="v-align-middle">Giá trị</th>
                                    <th ng-repeat-start="column in columns" style="min-width: 100px">Số lượng</th>
                                    <th ng-repeat-end style="min-width: 100px">Giá trị</th>
                                </tr>
                                <tr ng-if="form.type_warehouse == 2">
                                    <th class="v-align-middle">Số lượng</th>
                                    <th class="v-align-middle" ng-repeat="column in columns" style="min-width: 100px">Số lượng</th>
                                </tr>
                                <tr ng-if="form.type_warehouse == 1">
                                    <th colspan="6">Tổng cộng</th>
                                    <th class="text-right v-align-middle"><% summary.sum_qty | my_number %></th>
                                    <th class="text-right v-align-middle"><% summary.sum_value | my_number %></th>
                                    <th class="v-align-middle text-right" ng-repeat-start="column in columns"><% summary.getQty(column) | my_number %></th>
                                    <th ng-repeat-end class="text-right v-align-middle"><% summary.getValue(column) | my_number %></th>
                                </tr>
                                <tr ng-if="form.type_warehouse == 2">
                                    <th colspan="6">Tổng cộng</th>
                                    <th><% summary.sum_qty | my_number %></th>
                                    <th class="text-right v-align-middle" ng-repeat="column in columns"><% summary.getQty(column) | my_number %></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-if="form.type_warehouse == 1" ng-repeat="product in products">
                                    <td class="v-align-middle text-center"><% ((current.page - 1) * 20 + 1) + $index %></td>
                                    <td class="v-align-middle"><a target="_blank" ng-click="redirect(product.id)" href="javascrip:void(0)"><% product.product_name %></a></td>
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
                                        <% product.sum_qty %>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% product.sum_value %>
                                    </td>
                                    <td ng-repeat-start="column in columns" class="text-right v-align-middle">
                                        <% product.getQty(column) %>
                                    </td>
                                    <td ng-repeat-end class="text-right v-align-middle">
                                        <% product.getValue(column) %>
                                    </td>
                                </tr>
                                <tr ng-if="form.type_warehouse == 2" ng-repeat="product in products">
                                    <td class="v-align-middle text-center"><% $index + 1 %></td>
                                    <td class="v-align-middle"><a target="_blank" href="/admin/warehouse/warehouse_reports/accountingStockCard?to_date=<% to_date %>&from_date=<% from_date %>&product_id=<% product.id %>"><% product.product_name %></a></td>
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
                                        <% product.sum_qty %>
                                    </td>
                                    <td ng-repeat="column in columns" class="text-right v-align-middle">
                                        <% product.getQty(column) %>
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
@include('partials.classes.warehouse.WarehouseReport')
@include('partials.classes.warehouse.AccountingMultiWarehouseReportSummary')
@include('partials.classes.warehouse.AccountingMultiWarehouseReportProduct')
<script>
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('Warehouse', function ($scope) {
        $scope.form = new WarehouseReport({});
        let all_warehouses = @json(\App\Model\Warehouse\Warehouse::getForAccounting());
        let all_accounting_warehouses = @json(\App\Model\Warehouse\AccountingWarehouse::getForSelect());
        $scope.companies = @json($companies);
        $scope.user_company_id = {{\Auth::user()->info->company_id}};
        $scope.choose_all_warehouse = true;
        $scope.check_choose_warehouse = false;
        $scope.all_accounting_warehouses = all_accounting_warehouses;
        $scope.cates = cates;
        $scope.typewarehouse = @json($typewarehouse);
        $scope.form.to_date = "{{ $to_date }}";
        @include('warehouse.warehouse_reports.js')

        $scope.$watch('user_company_id', function () {
            $scope.accountingWarehouses = all_accounting_warehouses.filter(c => c.company_id == $scope.user_company_id);
            $scope.form.accounting_warehouses = all_accounting_warehouses.filter(w => w.company_id == $scope.user_company_id).map(w => w.id);
            $scope.choose_all_warehouse = true;
            $scope.form.type_warehouse = 1;
            setTimeout(function() {
                    $("#select-warehouses").val($scope.form.accounting_warehouses).trigger('change');
            }, 0);
        })

        $scope.$watch('choose_all_warehouse', function () {
            $scope.warehouses =  null;
            $scope.$applyAsync();
            if(! $scope.choose_all_warehouse) {
                $scope.accountingWarehouses = all_accounting_warehouses.filter(c => c.company_id == $scope.user_company_id);
                $scope.form.accounting_warehouses = null;
                $scope.check_choose_warehouse = true;
                setTimeout(function() {
                    $("#select-warehouses").val('').trigger('change');
                }, 0);
            } else {
                $scope.accountingWarehouses = all_accounting_warehouses.filter(c => c.company_id == $scope.user_company_id);
                $scope.form.accounting_warehouses = all_accounting_warehouses.filter(w => w.company_id == $scope.user_company_id).map(w => w.id);
                setTimeout(function() {
                    $("#select-warehouses").val($scope.form.accounting_warehouses).trigger('change');
                }, 0);
            }
        })


        $scope.filter = function(page = 1) {
            if($scope.form.accounting_warehouses.length == 0 && $scope.check_choose_warehouse) {
                toastr.warning('Kho bắt buộc chọn');
                return;
            }
			draw++;
			$scope.current.page = page;
			$scope.loading.search = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('warehouseReport.accountingMultiWarehouseReportSearchData') }}",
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
                        $scope.products = response.data.data.map(val => new AccountingMultiWarehouseReportProduct(val));
                        if ($scope.products.length) $scope.columns = $scope.products[0].warehouse_columns;
						$scope.total_items = response.data.total;
						$scope.current.page = response.data.current_page;
                        $scope.summary = new AccountingMultiWarehouseReportSummary(response.summary);
                        $scope.to_date = response.to_date;
                        $scope.from_date = response.from_date;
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
            return $scope.all_accounting_warehouses.find(val => val.id == warehouse_column).name;
        }

        $scope.getColumnCode = function(warehouse_column) {
            return $scope.all_accounting_warehouses.find(val => val.id == warehouse_column).code;
        }

        $scope.addProduct = function(product) {
            $scope.form.product = product;
            $('#searchProduct').modal('hide');
        }

        $scope.redirect = function (id) {
            let params = $scope.form.submit_data;
            params.product_id = id;
            params.from_date = $scope.from_date;
            window.open(`/admin/warehouse/warehouse_reports/accountingStockCard?${$.param(params)}`, '_blank').focus();
        }

        $scope.clear = function () {
            $scope.acc_com_warehouses = null;
            $scope.form.acc_com_warehouses = null;
            $scope.form.accounting_warehouses = null;
            $scope.accounting_warehouses = null;
            $scope.form.group_ids = null;
            $scope.form.product_cates = null;
            $scope.form.product_types = null;
            $scope.form.brand_ids = null;
            $scope.form.manufacture_ids = null;
            $scope.form.product = null;
            $scope.form.to_date = "{{ $to_date }}";
            $scope.form.type_warehouse = 1;
            $scope.user_company_id = {{\Auth::user()->info->company_id}};
            setTimeout(function() {
                $('.brand_ids').val(null).trigger('change');
                $('.product_types').val(null).trigger('change');
                $('.group_ids').val(null).trigger('change');
                $('.manufacture_ids').val(null).trigger('change');
                $('.product_cates').val(null).trigger('change');
                $('.user_company_id').val($scope.user_company_id).trigger('change');
                $("#choose_all_warehouse").trigger('click');
                $(".type_warehouse").val(1).trigger('change');
            }, 0);
        }

        $(document).on('click', '.clear-input', function (event) {
            event.preventDefault();
            $scope.$apply();
            $scope.form.product = null;
            $scope.$applyAsync();
        })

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
                window.open(`/admin/warehouse/warehouse_reports/printAccountingMultiWarehouseReport?${$.param(params)}`, '_blank').focus();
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
                window.open(`/admin/warehouse/warehouse_reports/exportAccountingMultiWarehouseReportExcel?${$.param(params)}`, '_blank').focus();
                // return `/admin/warehouse/warehouse_reports/printMultiWarehouseReport?${$.param(params)}`;
            } else {
                toastr.warning('Vui lòng chọn mẫu xuất excel.');
            }
        }

        @include('partials.modals.js.searchProductQuotationJs')
    })
</script>
@endsection
