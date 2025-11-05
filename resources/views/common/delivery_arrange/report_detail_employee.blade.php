
@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
    Báo cáo chi tiết cẩu hàng - bốc xếp theo nhân viên
@endsection

@section('content')
    <div class="row" ng-controller="saleReport">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="row mb-2">
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Từ ngày</label>
                                <input class="form-control" date-form ng-model="form.startDate" ng-change="filter(1)">
                                <span class="text-danger">
                                    <% errors.startDate %>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label  class="required-label">Đến ngày</label>
                                <input class="form-control" date-form ng-model="form.endDate" ng-change="filter(1)">
                                <span class="text-danger">
                                    <% errors.endDate %>
                                </span>
                            </div>
                        </div>

                        @if(auth()->user()->can('Xem báo cáo bốc xếp theo tổng công ty'))
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Công ty</label>
                                <select class="form-control select2" ng-model="form.company_id" ng-change="resetEmployee()">
                                    <option value="">Chọn công ty</option>
                                    <option ng-repeat="c in companies" value="<% c.id %>"><% c.name %></option>
                                </select>
                            </div>
                        </div>
                        @endif

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Nhân viên</label>
                                <select class="form-control select2 search-employee" ng-model="form.employee_id">
                                    <option value="">Chọn nhân viên</option>
                                    <option ng-repeat="e in getEmployees()" value="<% e.id %>" ng-selected="e.id == form.employee_id"><% e.name %></option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Loại bốc xếp</label>
                                <select class="form-control select2" ng-model="form.arrange_types" multiple>
                                    <option ng-repeat="a in arrangeDeliveries" value="<% a.id %>" >
                                        <% a.type_name %>
                                    </option>
                                </select>
                            </div>
                        </div>


                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Phiếu xuất/nhập kho</label>
                                <div class="input-group mb-0">
                                        <span class="input-group-btn">
                                            <button class="btn btn-info" type="button" ng-click="searchWarehouseExport()" >
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    <input type="text" class="form-control" placeholder="Chọn phiếu"
                                           value="<% warehouse_export.code || warehouse_import.code %>" disabled>

                                    <span class="input-group-btn">
                                            <button class="btn btn-default" type="button" ng-click="clearParent()" ng-disabled="form.id">
                                                <i class="fa fa-remove"></i>
                                            </button>
                                        </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Phiếu xuất/nhập hàng</label>
                                <div class="input-group mb-0">
                                        <span class="input-group-btn">
                                            <button class="btn btn-info" type="button" ng-click="searchProductExport()" >
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    <input type="text" class="form-control" placeholder="Chọn phiếu"
                                           value="<% product_export.code || product_import.code %>" disabled>

                                    <span class="input-group-btn">
                                            <button class="btn btn-default" type="button" ng-click="clearParent()" ng-disabled="form.id">
                                                <i class="fa fa-remove"></i>
                                            </button>
                                        </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <button class="btn btn-info" ng-click="getCustomerDebtDetailsData()">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>

                            <button class="btn btn-primary print-button" data-href="{{route('arrangeGood.printReportArrangeGoodDetailByEmployee')}}" >
                                <i class="fa fa-print"></i>
                                In
                            </button>

                            <button class="btn btn-primary export-button" data-href="{{route('arrangeGood.exportReportArrangeGoodDetailByEmployee')}}">
                                <i class="fa fa-file-excel-o"></i>
                                Xuất excel
                            </button>

                            <button class="btn btn-success refresh-button mr-1" ng-click="onClear()"><i
                                    class="fa fa-refresh"></i></button>
                        </div>
                    </div>

                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Nhân viên</th>
                            <th>Ngày hạch toán</th>
                            <th>Phiếu hạch toán</th>
                            <th>Ngày bốc xếp</th>
                            <th>Phiếu nhập/xuất</th>
                            <th>Khối lượng hàng</th>
                            <th>Loại bốc xếp</th>
                            <th>Số tiền</th>
                        </tr>
                        </thead>
                        <tbody ng-cloak>
                        <tr ng-repeat="row in rows track by $index">
                            <td class="text-left v-align-middle"><% (current.page - 1) * per_page + $index + 1 %></td>
                            <td><% row.employee_name %></td>
                            <td>
                                <span ng-if="row.type_name == 'export'"><% row.invoiceable_date_accounting_p_export | toDate | date:'dd/MM/yyyy' %></span>
                                <span ng-if="row.type_name == 'import'"><% row.invoiceable_date_accounting_p_import | toDate | date:'dd/MM/yyyy' %></span>

                            </td>
                            <td>
                                <a href="/admin/warehouse/product_exports/<% row.code_id %>/show" ng-if="row.type_name == 'export'" target="_blank"><% row.code %></a>
                                <a href="/admin/warehouse/product_imports/<% row.code_id %>/show" ng-if="row.type_name == 'import'" target="_blank"><% row.code %></a>
                            </td>
                            <td><% row.date_arrange | toDate | date:'dd/MM/yyyy' %></td>
                            <td>
                                <a href="/admin/warehouse/warehouse_exports/<% row.parent_code_id %>/show" ng-if="row.type_name == 'export'" target="_blank"><% row.parent_code %></a>
                                <a href="/admin/warehouse/warehouse_imports/<% row.parent_code_id %>/show" ng-if="row.type_name == 'import'" target="_blank"><% row.parent_code %></a>
                            </td>
                            <td><% row.weight | number %></td>
                            <td><% row.arrange_type_name %></td>
                            <td><% row.employee_price | number %></td>
                        </tr>
                        <tr ng-if="!rows || !rows.length">
                            <td colspan="3">Chưa có dữ liệu</td>
                        </tr>
                        </tbody>
                    </table>
                    <div class="text-right" ng-if="rows.length">
                        <ul uib-pagination ng-change="pageChanged()" total-items="total_items" ng-model="current.page"
                            max-size="10"
                            class="pagination-sm" boundary-links="true" items-per-page="per_page" previous-text="‹"
                            next-text="›" first-text="«" last-text="»">
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('saleReport', function ($scope, $http, $sce, $rootScope) {
            $scope.searchRequired = ['startDate', 'endDate'];
            $scope.rows = [];
            $scope.summary = {};
            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 15;
            $scope.form = {};
            $scope.companies = @json($companies);
            $scope.employees = @json($employees);
            $scope.arrangeDeliveries = @json($arrangeDeliveries);

            $scope.getCustomerDebtDetailsData = function(page) {
                if(!$scope.form.startDate && !$scope.form.endDate) {
                    toastr.warning('Vui lòng chọn ngày hạch toán');
                    return;
                }

                $scope.current.page = page;
                sendRequest({
                    type: 'GET',
                    url: "{{ route('arrangeGood.reportArrangeGoodByEmployeeDetailSearchData') }}",
                    data: {
                        ...$scope.form,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page
                    },
                    success: function(response) {
                        if (response.success) {
                            $scope.rows = response.data.data;
                            $scope.total_items = response.data.total;
                            $scope.current.page = response.data.current_page;
                            $scope.sum_total_money = response.sum_total_money;
                            console.log($scope.rows);

                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
            };

            $scope.pageChanged = function () {
                $scope.getCustomerDebtDetailsData($scope.current.page);
            };

            $scope.trustAsHtml = function(html) {
                html = (""+html).replace(/<a\s+href=/gi, '<a target="_blank" href=')
                return $sce.trustAsHtml(html);
            };


            $scope.resetEmployee = function() {
                $scope.form.employee_id = '';
                $('.select2').trigger('change');
            }


            if (getParam('employee_id')) {
                $scope.form.employee_id = getParam('employee_id');
                setTimeout(() => {
                    $('.search-employee').val($scope.form.employee_id).trigger('change');
                })
            }

            if (getParam('startDate')) {
                $scope.form.startDate = getParam('startDate');
            }

            if (getParam('endDate')) {
                $scope.form.endDate = getParam('endDate');
            }

            if(getParam('startDate') && getParam('endDate')) {
                $scope.getCustomerDebtDetailsData(1);
            }

            $scope.onClear = () => {
                $scope.form = {
                };
                $scope.errors = {};
                $('.select2').trigger('change');
                $('.select2-customers').trigger('change');
                $scope.rows = [];
                $scope.total_debt = 0;
                $scope.total_debt_have = 0;
                $scope.$applyAsync();
            }

            $scope.getEmployees = function() {
                if (!$scope.form.company_id) return $scope.employees;
                return $scope.employees.filter(e => e.company_id == $scope.form.company_id);
            }

            $scope.searchWarehouseExport = function () {
                new BaseSearchModal({
                    title: "Phiếu nhập/ xuất kho",
                    ajax: {
                        url: "{!! route('searchWarehouseExportAndImport') !!}",
                        data: function (d, context) {
                            d.type = 'all';
                            d.type2 = 2;
                            DATATABLE.mergeSearch(d, context);
                        }
                    },
                    language: i18nDataTable,
                    columns: [
                        {data: 'DT_RowIndex', orderable: false, title: "STT"},
                        {data: 'code', title: "Mã phiếu"},
                        {data: 'created_by', title: "Người tạo"},
                        {data: 'created_at', title: "Ngày tạo"},
                    ],
                    search_columns: [
                        {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                        {
                            data: 'created_by', search_type: "select", placeholder: "Người tạo",
                            column_data: EMPLOYEES
                        },
                        {
                            data: 'type2', search_type: "select", placeholder: "Loại phiếu",
                            column_data: [{id: 1, name: "Phiếu nhập kho"}, {id: 2, name: "Phiếu xuất kho"}]
                        },
                    ]
                }, function(obj) {
                    $scope.chooseRequest(obj);
                }).open()
            }

            $scope.chooseRequest = function(obj) {
                $scope.form.warehouse_export_id = null;
                $scope.form.warehouse_import_id = null;
                $scope.warehouse_export = null;
                $scope.warehouse_import = null;
                if(obj.warehouse_export_request_id) {
                    sendRequest({
                        type: 'GET',
                        url: `/admin/warehouse/warehouse_exports/${obj.id}/getDataForShow`,
                        success: function(response) {
                            if (response.success) {
                                $scope.warehouse_export = response.data;
                                $scope.form.warehouse_export_id = response.data.id;

                                $scope.$applyAsync();
                            } else {
                                toastr.error(response.message);
                            }
                        }
                    }, $scope);
                } else if(obj.warehouse_import_request_id) {
                    sendRequest({
                        type: 'GET',
                        url: `/admin/warehouse/warehouse_imports/${obj.id}/getDataForShow`,
                        success: function(response) {
                            if (response.success) {
                                $scope.warehouse_import = response.data;
                                $scope.form.warehouse_import_id = response.data.id;

                                $scope.$applyAsync();
                            } else {
                                toastr.error(response.message);
                            }
                        }
                    }, $scope);
                }


            };

            $scope.searchProductExport = function () {
                new BaseSearchModal({
                    title: "Phiếu nhập/ xuất hàng",
                    ajax: {
                        url: "{!! route('searchProductExportAndImport') !!}",
                        data: function (d, context) {
                            d.type = 'all';
                            d.type2 = 2;
                            DATATABLE.mergeSearch(d, context);
                        }
                    },
                    language: i18nDataTable,
                    columns: [
                        {data: 'DT_RowIndex', orderable: false, title: "STT"},
                        {data: 'code', title: "Mã phiếu"},
                        {data: 'created_by', title: "Người tạo"},
                        {data: 'created_at', title: "Ngày tạo"},
                    ],
                    search_columns: [
                        {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                        {
                            data: 'created_by', search_type: "select", placeholder: "Người tạo",
                            column_data: EMPLOYEES
                        },
                        {
                            data: 'type2', search_type: "select", placeholder: "Loại phiếu",
                            column_data: [{id: 1, name: "Phiếu nhập hàng"}, {id: 2, name: "Phiếu xuất hàng"}]
                        },
                    ]
                }, function(obj) {
                    $scope.chooseRequest2(obj);
                }).open()
            }
            $scope.chooseRequest2 = function(obj) {
                $scope.form.product_export_id = null;
                $scope.form.product_import_id = null;
                $scope.product_export = null;
                $scope.product_import = null;
                if(obj.warehouse_export_id) {
                    sendRequest({
                        type: 'GET',
                        url: `/admin/warehouse/product_exports/${obj.id}/getDataForShow`,
                        success: function(response) {
                            if (response.success) {
                                $scope.product_export = response.data;
                                $scope.form.product_export_id = response.data.id;

                                $scope.$applyAsync();
                            } else {
                                toastr.error(response.message);
                            }
                        }
                    }, $scope);
                } else if(obj.warehouse_import_id) {
                    sendRequest({
                        type: 'GET',
                        url: `/admin/warehouse/product_imports/${obj.id}/getDataForShow`,
                        success: function(response) {
                            if (response.success) {
                                $scope.product_import = response.data;
                                $scope.form.product_import_id = response.data.id;

                                $scope.$applyAsync();
                            } else {
                                toastr.error(response.message);
                            }
                        }
                    }, $scope);
                }


            };


            $(document).on('click', '.export-button', function(event) {
                event.preventDefault();
                if(!$scope.form.startDate && !$scope.form.endDate) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.location.href = $(this).data('href') + "?" + $.param($scope.form);
            })

            $(document).on('click', '.print-button', function(event) {
                event.preventDefault();
                if(!$scope.form.startDate && !$scope.form.endDate) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.open($(this).data('href') + "?" + $.param($scope.form), "_blank");
            })

        })
    </script>
@endsection
