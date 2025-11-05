
@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
    Báo cáo chi tiết công nợ khách hàng - Hợp đồng nguyên tắc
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
                                <label class="required-label">Đến ngày</label>
                                <input class="form-control" date-form ng-model="form.endDate" ng-change="filter(1)">
                                <span class="text-danger">
                                    <% errors.endDate %>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Khách hàng</label>
                                <select class="form-control select2-customers" ng-model="form.customers" multiple>
                                    <option value="">Chọn khách hàng</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Số hợp đồng</label>
                                <input class="form-control" ng-model="form.contract_code">
                            </div>
                        </div>
                        @include('partials.common.company-department-filter')
                        <div class="col-md-4">
                            <button class="btn btn-info" ng-click="getCustomerDebtDetailsData()">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>
                            <button class="btn btn-primary export-button" data-href="{{route('saleReports.customerDebtDetails.export')}}">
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
                            <th>Phiếu yêu cầu xuất hàng</th>
                            <th>Phòng ban</th>
                            <th>Bộ phận</th>
                            <th>NVKD</th>
                            <th>Ngày xuất</th>
                            <th>Số dư đầu kỳ</th>
                            <th>Tổng phải thanh toán</th>
                            <th>Tổng đã trả lại</th>
                            <th>Số tiền đã thanh toán</th>
                            <th>Số tiền đã chi</th>
                            <th>Số dư cuối kỳ</th>
                        </tr>
                        <tr class="text-bold">
                            <th colspan="6" class="text-right">Tổng cộng</th>
                            <th class="text-right"><% dept_begin | number %></th>
                            <th class="text-right"><% summary.total_payable | number %></th>
                            <th class="text-right"><% summary.total_returned | number %></th>
                            <th class="text-right"><% summary.total_paid | number %></th>
                            <th class="text-right"><% summary.total_debt_1311 | number %></th>
                            <th class="text-right"><% (summary.amount_left_to_pay + dept_begin) | number %></th>
                        </tr>
                        </thead>
                        <tbody ng-cloak>
                        <tr ng-repeat="row in rows" ng-class="{'text-bold': row.fullname, 'text-product-export': row.customClass}">
                            <td><% row.number_order %></td>
                            <td colspan="5" ng-if="row.fullname"><% row.code %> - <% row.fullname %></td>
                            <td ng-if="!row.fullname">
                                <span ng-bind-html="trustAsHtml(row.link)" ng-if="row.link" class="<% row.customClass %>"></span>
                                <span ng-bind-html="trustAsHtml(row.invoiceable.product_export_request_link)" ng-if="row.invoiceable.product_export_request_link"></span>
                            </td>
                            <td ng-if="!row.fullname"><% getDepartmentName(row) %></td>
                            <td ng-if="!row.fullname"><% getPartName(row) %></td>
                            <td ng-if="!row.fullname"><% getEmployeeName(row) %></td>
                            <td ng-if="!row.fullname"><% row.invoiceable.approved_time | toDate | date:'dd/MM/yyyy' %></td>
                            <td class="text-right"><% row.total_debt_1311_begin ? (row.total_debt_1311_begin | number) : '-' %></td>
                            <td class="text-right"><% isNumber(row.total_payable) ? (row.total_payable | number) : '-' %></td>
                            <td class="text-right"><% row.total_returned ? (row.total_returned | number) : '-' %></td>
                            <td class="text-right">
                                <a href="#" ng-click="showInvoiceableDetail(row)"><% isNumber(row.total_paid) ? (row.total_paid | number) : '-' %></a>
                            </td>
                            <td class="text-right"><a href="#" ng-click="showInvoiceableDetail(row, true)"><% isNumber(row.total_debt_1311) ? (row.total_debt_1311 | number) : '-' %></a></td>
                            <td class="text-right"><% (row.amount_left_to_pay) | number %></td>
                        </tr>
                        <tr ng-if="!rows || !rows.length">
                            <td colspan="9">Chưa có dữ liệu</td>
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
            @include('partials.common-js.company-department-filter-js')
            $scope.rows = [];
            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 15;

            $scope.getCustomerDebtDetailsData = function(page) {
                $scope.current.page = page;
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                sendRequest({
                    type: 'GET',
                    url: "{{ route('saleReports.customerDebtDetailsData', ['type' => $type]) }}",
                    data: {
                        ...$scope.form,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page
                    },
                    success: function(response) {
                        if (response.success) {
                            $scope.rows = response.data;
                            $scope.total_items = response.total;
                            $scope.current.page = response.current_page;
                            $scope.summary = response.summary;
                            $scope.dept_begin = response.dept_begin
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
                return $sce.trustAsHtml(html);
            };

            $scope.getEmployeeCreated = function (row) {
                let employee_create;
                if (row.employee_create) {
                    employee_create = row.employee_create.info;
                } else if (row.invoiceable) {
                    employee_create = row.invoiceable.employee_create.info;
                }
                return employee_create;
            }

            $scope.getDepartmentName = function (row) {
                let employee_create = $scope.getEmployeeCreated(row);
                return employee_create?.department?.name;
            }

            $scope.getPartName = function (row) {
                let employee_create = $scope.getEmployeeCreated(row);
                return employee_create?.part?.name;
            }

            $scope.getEmployeeName = function (row) {
                let employee_create = $scope.getEmployeeCreated(row);
                return employee_create?.fullname;
            }

            $scope.showInvoiceableDetail = function (row, debt_1311 = false) {
                $scope.currentFilter = {
                    customer_id: row.customer_id ? row.customer_id : row.id,
                    contractable_id: row.contractable_id,
                    contractable_type: row.contractable_type,
                    rule_contract: true,
                    invoiceable_type: row.invoiceable_type,
                    invoiceable_id: row.invoiceable_id,
                    debt_1311
                }
                if (row.total_paid > 0) {
                    $scope.billIncomesModal.open();
                }
            }

            $scope.billIncomesModal = new BaseSearchModal({
                title: "Chi tiết số tiền đã thanh toán",
                ajax: {
                    url: "{!! route('account-detail.getInvoiceableDetail') !!}",
                    data: function (d, context) {
                        Object.keys($scope.currentFilter).forEach(key => {
                            d[key] = $scope.currentFilter[key];
                        })
                        d._type = 'all';
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT", class: "text-center"},
                    {data: 'code',orderable: false ,title: "Mã phiếu", class: "text-center"},
                    {data: 'money_value_exchange',orderable: false ,title: "Số tiền", class: "text-right"},
                    {data: 'created_at',orderable: false ,title: "Ngày lập", class: "text-left"},
                    {data: 'created_by', orderable: false,title: "Người lập", class: "text-left"}
                ],
            });

            $scope.isNumber = function (val) {
                return Number(val) !== 0;
            }

            $(document).on('click', '.export-button', function(event) {
                event.preventDefault();
                window.location.href = $(this).data('href') + "?" + $.param($scope.form) + '&per_page=99999999999999999999&type=rule_contract';
            })
        })
    </script>
@endsection
