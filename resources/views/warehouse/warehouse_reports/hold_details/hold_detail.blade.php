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
    BÁO CÁO HÀNG GỬI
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
                        @include('partials.common.company-department-filter-singer', ['disable_part' => true])
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Khách hàng</label>
                                <select class="form-control select2-customers" id="select-customer" ng-model="form.customer_id">
                                    <option value="">Chọn khách hàng</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Hàng hóa</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Hàng hóa..."
                                        value="<% form.product_name %>" disabled>
                                    <span class="input-group-btn">
                                        <button class="btn btn-default" type="button" ng-click="searchProduct({type: 'include_deleted'})">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Kho</label>
                                <select class="form-control select2" id="select-warehouse" ng-model="form.warehouse_id">
                                    <option value="">Chọn kho</option>
                                    <option ng-repeat="w in warehouses" ng-value="w.id"><% w.full_name %></option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Từ ngày:</label>
                                <input class="form-control date" ng-model="form.date_from">
                                <span class="text-danger">
                                    <% errors.date_from %>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Đến ngày:</label>
                                <input class="form-control date" ng-model="form.date_to">
                                <span class="text-danger">
                                    <% errors.date_to %>
                                </span>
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
                        <button class="btn btn-success refresh-button" ng-click="clear()" ng-disabled="loading.search"><i class="fa fa-refresh"></i></button>
                        <a href="<% printURL() %>" target="_blank" class="btn btn-primary text-light" ng-disabled="loading.search">
                            <i ng-if="!loading.search" class="fa fa-print"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            In
                        </a>
                        <a href="<% exportExcelURL() %>" target="_blank" class="btn btn-primary text-light mr-1" ng-disabled="loading.search">
                            <i ng-if="!loading.search" class="fa fa-file-excel-o"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            Xuất excel
                        </a>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block collapse show" id="filter">
                    <div class="table-responsive">
                        <table class="table table-condensed table-bordered table-head-border table-hover">
                            <thead class="sticky-thead">
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2">Tên hàng hóa</th>
                                    <th rowspan="2">Mã hàng</th>
                                    <th rowspan="2">ĐVT</th>
                                    <th rowspan="2">SL còn đầu kì</th>
                                    <th rowspan="2">SL gửi</th>
                                    <th rowspan="2">SL đã xuất</th>
                                    <th rowspan="2">SL còn</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-if="!loading.search && (!results || !results.length)">
                                    <td colspan="12">Chưa có dữ liệu</td>
                                </tr>
                                <tr ng-if="loading.search">
                                    <td colspan="12"><i class="fa fa-spin fa-spinner"></i>Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-repeat-start="(indexD, dept) in results" class="text-bold-small">
                                    <td><% indexD + 1 %></td>
                                    <td class="v-align-middle"><% dept.department_name %></td>
                                    <td class="v-align-middle"></td>
                                    <td class="v-align-middle"></td>
                                    <td class="v-align-middle"></td>
                                    <td class="v-align-middle"></td>
                                    <td class="v-align-middle"></td>
                                    <td class="v-align-middle"></td>
                                </tr>
                                <tr ng-repeat-start="(indexE, employee) in dept.employees" class="text-primary">
                                    <td><% indexD + 1 %>.<% indexE + 1 %></td>
                                    <td class="v-align-middle"><% employee.employee_name %></td>
                                    <td class="v-align-middle"></td>
                                    <td class="v-align-middle"></td>
                                    <td class="v-align-middle"></td>
                                    <td class="v-align-middle"></td>
                                    <td class="v-align-middle"></td>
                                    <td class="v-align-middle"></td>
                                </tr>
                                <tr ng-repeat-start="(indexC, customer) in employee.customers" class="text-info">
                                    <td><% indexD + 1 %>.<% indexE + 1 %>.<% indexC + 1 %></td>
                                    <td class="v-align-middle"><% customer.customer_code %> - <% customer.customer_name %></td>
                                    <td class="v-align-middle"></td>
                                    <td class="v-align-middle"></td>
                                    <td class="v-align-middle"></td>
                                    <td class="v-align-middle"></td>
                                    <td class="v-align-middle"></td>
                                    <td class="v-align-middle"></td>
                                </tr>
                                <tr ng-repeat="(indexP, product) in customer.products">
                                    <td><% indexD + 1 %>.<% indexE + 1 %>.<% indexC + 1 %>.<% indexP + 1 %></td>
                                    <td class="v-align-middle"><% product.product_name %></td>
                                    <td class="v-align-middle"><% product.product_code %></td>
                                    <td class="v-align-middle">
                                        <select class="form-control" ng-model="product.unit_id" ng-change="changeUnit(indexD, indexE, indexC, indexP, product.unit_id)">
                                            <option ng-repeat="unit in product.units" ng-value="unit.unit_id"  ng-selected="unit.unit_id == product.unit_id" ><% unit.name %></option>
                                        </select>
                                    </td>
                                    <td class="v-align-middle"><% product.begin_remain_unit_qty %></td>
                                    <td class="v-align-middle">
                                        <span class="text-info cursor-pointer" ng-click="openHoldDetailLog(employee, customer, product)"><% product.hold_unit_qty %></span>
                                    </td>
                                    <td class="v-align-middle"><% product.export_unit_qty %></td>
                                    <td class="v-align-middle"><% (product.begin_remain_unit_qty + product.hold_unit_qty - product.export_unit_qty) %></td>
                                </tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-repeat-end></tr>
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
    @include('partials.modals.searchProduct')
    <div class="modal fade" id="modal-detail" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" style="min-width: 80%; min-height: 400px;">
            <div class="modal-content">
                <div class="modal-header d-flex">
                    <h4 class="semi-bold">
                        Chi tiết hàng gửi nhân viên <span class="text-primary"><% data_detail.employee.employee_code +' - '+ data_detail.employee.employee_name  %></span>
                    </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label>Hàng hóa</label>
                                    <input class="form-control" value="<% data_detail.product.product_name %> - <% data_detail.product.product_code %>" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label>Khách hàng</label>
                                    <input class="form-control" value="<% data_detail.customer.customer_code %> - <% data_detail.customer.customer_name %>" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Phiếu yêu cầu</label>
                                    <input class="form-control" ng-model="form_detail.request_code">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Phiếu hạch toán</label>
                                    <input class="form-control" ng-model="form_detail.bill_code">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Kho</label>
                                    <select class="form-control" ng-model="form_detail.warehouse_id">
                                        <option value="">Chọn kho</option>
                                        <option ng-repeat="w in warehouses" ng-value="w.id">
                                            <% w.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <button class="btn btn-info" ng-click="filterDetail(1)" ng-disabled="loading.detail">
                                <i ng-if="!loading.detail" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.detail"></i>
                                Lọc
                            </button>
                            {{-- <button class="btn btn-success" ng-click="clear()" ng-disabled="loading.detail">
                                <i ng-if="!loading.detail" class="fa fa-refresh"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.detail"></i>
                            </button> --}}
                            <button class="btn btn-primary print-button-detail" data-href="{{route('warehouseReport.holdDetailPrintLog')}}">
                                <i class ="fa fa-print"></i>
                                In
                            </button>
                        </div>
                    </div>
                    <div class="card-block">
                    <table class="table table-condensed table-bordered table-head-border table-hover">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th class="td-width-300">Phiếu yêu cầu</th>
                            <th class="td-width-300">Phiếu hạch toán</th>
                            <th>Ngày hạch toán</th>
                            <th>Kho vật lý</th>
                            <th>SL còn đầu kì</th>
                            <th>SL gửi</th>
                            <th>SL xuất</th>
                            <th>SL còn</th>
                        </tr>
                        <tr>
                            <th colspan="5">Tổng cộng</th>
                            <th class="text-right v-align-middle"><% data_detail.product.begin_remain_unit_qty %></th>
                            <th class="text-right v-align-middle"><% total_details.hold_qty %></th>
                            <th class="text-right v-align-middle"><% total_details.export_qty %></th>
                            <th class="text-right v-align-middle"><% data_detail.product.begin_remain_unit_qty + total_details.hold_unit_qty - total_details.export_unit_qty %></th>
                        </tr>
                        </thead>
                        <tbody>

                        <tr ng-if="!loading.search && details && details.length" ng-repeat="detail in details track by $index">
                            <td class="text-left v-align-middle head-col-1"><% (current.page - 1) * per_page + $index + 1 %></td>
                            <td class="text-left v-align-middle head-col-2 d-flex flex-column">
                                <div ng-bind-html="trustAsHtml(getLinkRequest(detail))"></div>
                            </td>
                            <td>
                                <div ng-bind-html="trustAsHtml(getLinkBill(detail))"></div>
                            </td>

                            <td class="v-align-middle"><% detail.date_accounting | toDate | date:'dd/MM/yyyy' %></td>
                            <td class="text-center v-align-middle"><% detail.w_code %></td>
                            <td class="text-right v-align-middle"></td>
                            <td class="text-right v-align-middle"><% detail.hold_unit_qty %></td>
                            <td class="text-right v-align-middle"><% detail.export_unit_qty %></td>
                            <td class="text-right v-align-middle"><% detail.qty_unit_after %></td>
                        </tr>
                        <tr ng-if="loading.detail">
                            <td colspan="8"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                        </tr>
                        <tr ng-if="!loading.detail && (!details || !details.length)">
                            <td colspan="8">Chưa có dữ liệu</td>
                        </tr>
                        </tbody>
                    </table>
                    <div class="text-right">
                        <ul uib-pagination ng-change="pageChangedDetail()" total-items="total_items_detail"
                            ng-model="current.detail.page" max-size="10"
                            class="pagination-sm" boundary-links="true" items-per-page="per_page"
                            previous-text="‹" next-text="›" first-text="«" last-text="»">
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
<script>
    let permissions = @json($permissions);
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('Warehouse', function ($scope) {

        @include('partials.common-js.company-department-filter-singer-js')

        $scope.warehouses = @json(App\Model\Warehouse\Warehouse::getForSelect());
        $scope.acc_warehouses = @json(App\Model\Warehouse\AccountingWarehouse::getForSelect());
        $scope.current = {page: 1,  detail: {page: 1}};
        $scope.total_items = 0;
        $scope.total_item_details = 0;
        $scope.per_page = 10;
        $scope.loading = {};
        $scope.form = {
            company_id: '',
            department_id: '',
            customer_id: '',
            employee_id: '',
            product_id: '',
            product_name: '',
            warehouse_id: '',
            date_from: '',
            date_to: ''
        }
        $scope.form_detail = {
            employee_id: '',
            product_id: '',
            customer_id: '',
            request_code: '',
            bill_code: '',
            warehouse_id: '',
        }

        $scope.checkConditionSearch = () => {
            $scope.errors = {};
            let status = true;
            let search_requires = ['date_from', 'date_to'];
            search_requires.forEach(function (item) {
                if (!$scope.form[item]) {
                    $scope.errors[item] = 'Bắt buộc chọn';
                    status = false;
                }
            })
            return status;
        }

		$scope.filter = function(page = 1) {
            let status = $scope.checkConditionSearch();
            if (!status) {
                toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                return;
            }
			$scope.current.page = page;
			$scope.loading.search = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('warehouseReport.holdDetailSearchData') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
                    ...$scope.form,
                    date_from: moment($scope.form.date_from, "DD/MM/YYYY").format("YYYY-MM-DD"),
                    date_to: moment($scope.form.date_to, "DD/MM/YYYY").format("YYYY-MM-DD"),
					per_page: $scope.per_page,
					current_page: $scope.current.page,
				},
                success: function(response) {
                    if (response.success) {
                        $scope.results = response.data.data;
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

        $scope.changeUnit = function (indexD, indexE, indexC, indexP, unit_id) {
            let product = $scope.results[indexD].employees[indexE].customers[indexC].products[indexP];
            let unit = product.units.find(val => val.unit_id == unit_id);
            product.begin_remain_unit_qty = product.begin_remain_qty / unit.unit_coefficient;
            product.hold_unit_qty = product.hold_qty / unit.unit_coefficient;
            product.export_unit_qty = product.export_qty / unit.unit_coefficient;
            product.unit_id = unit_id;
            product.unit_coefficient = unit.unit_coefficient
        }

        // $scope.filter(1);
        $scope.clear = function () {
            $scope.form.company_id = '';
            $scope.form.department_id = '';
            $scope.form.employee_id = '';
            $scope.form.customer_id = '';
            $scope.form.product_id = '';
            $scope.form.product_name = '';
            $scope.form.warehouse_id = '';
            $scope.form.date_from = '';
            $scope.form.date_to = '';
            setTimeout(function() {
                $('#select-company').val(null).trigger('change');
                $('#select-department').val(null).trigger('change');
                $('#select-employee').val(null).trigger('change');
                $('#select-customer').val(null).trigger('change');
                $('#select-warehouse').val(null).trigger('change');
            }, 0);
        }


		$scope.pageChanged = function() {
			$scope.filter($scope.current.page);
        };

        $scope.openHoldDetailLog = function (employee, customer, product) {
            $('#modal-detail').modal('show');
            $scope.data_detail = {
                employee: employee,
                customer: customer,
                product: product
            }
            $scope.form_detail.employee_id = employee.employee_id;
            $scope.form_detail.customer_id = customer.customer_id;
            $scope.form_detail.product_id = product.product_id;
            $scope.form_detail.unit_coefficient = product.unit_coefficient;
            $scope.filterDetail(1, true);
        }

        $scope.filterDetail = function (page = 1) {
            $scope.loading.detail = true;
            $.ajax({
                type: 'GET',
                url: "{{ route('warehouseReport.holdDetailLogSearchData') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
                    per_page: $scope.per_page,
                    current_page: page,
                    ... $scope.form_detail,
                    date_from: moment($scope.form.date_from, "DD/MM/YYYY").format("YYYY-MM-DD"),
                    date_to: moment($scope.form.date_to, "DD/MM/YYYY").format("YYYY-MM-DD"),
                },
                success: function(response) {
                    if (response.success) {
                        $scope.details = response.data.data.map(val => ({
                            ...val,
                            qty_unit_after: val.qty_after / $scope.form_detail.unit_coefficient,
                            hold_unit_qty: val.hold_qty / $scope.form_detail.unit_coefficient,
                            export_unit_qty: val.export_qty / $scope.form_detail.unit_coefficient,
                        }));

                        $scope.total_details = {
                            ...response.total,
                            hold_unit_qty: response.total.hold_qty / $scope.form_detail.unit_coefficient,
                            export_unit_qty: response.total.export_qty / $scope.form_detail.unit_coefficient,
                        }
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

        $scope.pageChangedDetail = function() {
            $scope.filterDetail($scope.current.detail.page);
        };


        $scope.addProduct = function(product) {
            $scope.form.product_id = product.id;
            $scope.form.product_name = product.name;
            $('#searchProduct').modal('hide');
        }

        $scope.getColumnName = function(warehouse_column) {
            let id = warehouse_column.replace(/warehouse_/, '');
            return $scope.warehouses.find(val => val.id == id).name;
        }

        $scope.getColumnCode = function(warehouse_column) {
            let id = warehouse_column.replace(/warehouse_/, '');
            return $scope.warehouses.find(val => val.id == id).code;
        }

        $scope.exportExcelURL = function() {
            let params = $scope.form;
            Object.keys(params).forEach(function (index) {
                if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
            })
            return `/admin/warehouse/warehouse_reports/holdDetailExport?${$.param(params)}`;
        }

        $scope.printURL = function() {
            let params = $scope.form;
            Object.keys(params).forEach(function (index) {
                if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
            })
            return `/admin/warehouse/warehouse_reports/holdDetailPrint?${$.param(params)}`;
        }

        $('.print-button-detail').on('click', function() {
            let params = $scope.form_detail;
            params.date_from = moment($scope.form.date_from, "DD/MM/YYYY").format("YYYY-MM-DD");
            params.date_to = moment($scope.form.date_to, "DD/MM/YYYY").format("YYYY-MM-DD");
            params.begin_remain_unit_qty = $scope.data_detail.product.begin_remain_unit_qty;
            params.employee = $scope.data_detail.employee.employee_code + ' - ' + $scope.data_detail.employee.employee_name;
            let url = $(this).data('href');
            Object.keys(params).forEach(function (index) {
                if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
            })
            window.open(url + `?${$.param(params)}`, '_blank');
        })

        $scope.getLinkRequest = function (detail) {
            let link = '';
            if (detail.objectable_type == "App\\Model\\Warehouse\\ProductImportDetail") {
                link = '/admin/warehouse/product_import_requests/'+ detail.request_id + '/show';
            } else if (detail.objectable_type == "App\\Model\\Warehouse\\ProductExportDetailAccounting") {
                link = '/admin/warehouse/product_export_requests/'+ detail.request_id + '/show';
            }
            return '<a target="_blank" href="'+link+'">'+detail.request_code+'</a>';
        }

        $scope.getLinkBill = function (detail) {
            let link = '';
            if (detail.objectable_type == "App\\Model\\Warehouse\\ProductImportDetail") {
                link = '/admin/warehouse/product_imports/'+ detail.bill_id + '/show';
            } else if (detail.objectable_type == "App\\Model\\Warehouse\\ProductExportDetailAccounting") {
                link = '/admin/warehouse/product_exports/'+ detail.bill_id + '/show';
            }
            return '<a target="_blank" href="'+link+'">'+detail.bill_code+'</a>';
        }

        $scope.onChangeCompany = function () {
            let acc_warehouses = $scope.acc_warehouses.filter(val => val.company_id == $scope.form.company_id);
            let warehouse_ids = acc_warehouses.map(val => val.warehouse_id);
            $scope.warehouses = @json(App\Model\Warehouse\Warehouse::getForSelect()).filter(val => arrayInclude(warehouse_ids, val.id));
            setTimeout(() => {
                $('#select-warehouse').trigger('change');
            })
        }

        @include('partials.modals.js.searchProductJs')
    })
</script>
@endsection
