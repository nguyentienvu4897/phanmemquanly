
@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
    Báo cáo chi tiết công nợ khách hàng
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

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Số dư cuối kỳ</label>
                                <select class="form-control select2" ng-model="form.amount_left_to_pay">
                                    <option ng-repeat="s in amountLeftToPayOption" ng-value="s.id" ng-selected="s.id == form.amount_left_to_pay">
                                        <% s.name %>
                                    </option>
                                </select>
                            </div>
                        </div>

                        @include('partials.common.company-department-filter')

                        <div class="col-md-3">
                            <button class="btn btn-info" ng-click="getCustomerDebtDetailsData()">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>
                            <button class="btn btn-success refresh-button" ng-click="onClear()"><i
                                class="fa fa-refresh"></i></button>
                            <button class="btn btn-primary export-button" data-href="{{route('saleReports.customerDebtDetails.export')}}">
                                <i class="fa fa-file-excel-o"></i>
                                Xuất excel
                            </button>

                        </div>
                    </div>
                    <div class="basic-table">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th rowspan="2">STT</th>
                                <th rowspan="2">Đơn hàng/hợp đồng</th>
                                <th rowspan="2" style="white-space: normal;">Phòng ban</th>
                                <th rowspan="2" style="white-space: normal;">Bộ phận</th>
                                <th rowspan="2" style="white-space: normal;">NVKD</th>
                                <th rowspan="2" style="white-space: normal;">Số dư đầu kỳ</th>
                                <th colspan="3" style="white-space: normal;">Phát sinh tăng trong kì</th>
                                <th colspan="4" style="white-space: normal;">Phát sinh giảm trong kì</th>
                                <th rowspan="2" style="white-space: normal;">Trả lại tiền thừa</th>
                                <th rowspan="2" style="white-space: normal;">Số dư cuối kì</th>
                            </tr>
                            <tr>
                                <th style="white-space: normal;">Hàng hóa/Dịch vụ</th>
                                <th style="white-space: normal;">Điều chỉnh công nợ</th>
                                <th style="white-space: normal;">Cộng</th>
                                <th style="white-space: normal;">Nhập trả lại</th>
                                <th style="white-space: normal;">Đã thanh toán</th>
                                <th style="white-space: normal;">Điều chỉnh công nợ</th>
                                <th style="white-space: normal;">Cộng</th>
                            </tr>
                            <tr>
                                <th colspan="5" class="text-right">Tổng cộng</th>
                                <th class="text-right"><% dept_begin | number %></th>
                                <th class="text-right"><% summary.total_payable | number %></th>
                                <th class="text-right"><% summary.adjust_debt | number %></th>
                                <th class="text-right"><% (Number(summary.total_payable) + Number(summary.adjust_debt)) | number %></th>
                                <th class="text-right"><% summary.total_returned | number %></th>
                                <th class="text-right"><% summary.total_paid | number %></th>
                                <th class="text-right"><% summary.adjust_has | number %></th>
                                <th class="text-right"><% (Number(summary.total_returned) + Number(summary.total_paid) + Number(summary.adjust_has)) | number %></th>
                                <th class="text-right"><% summary.total_debt_1311 | number %></th>
                                <th class="text-right"><% (Number(summary.amount_left_to_pay) + Number(dept_begin)) | number %></th>
                            </tr>
                            </thead>
                            <tbody ng-cloak>
                            <tr ng-repeat="row in rows" ng-class="{'text-bold': row.fullname}">
                                <td><% row.number_order %></td>
                                <td colspan="4" ng-if="!row.fullname && !row.contractable">
                                    <span data-toggle="tooltip" title=""
                                          data-original-title="Phiếu báo có hoặc kế toán chưa được ghi nhận">-</span>
                                </td>
                                <td colspan="4" ng-if="row.fullname"><% row.code %> - <% row.fullname %></td>
                                <td ng-if="row.contractable">
                                    <span ng-bind-html="trustAsHtml(row.contractable.link)"></span>
                                </td>
                                <td ng-if="!row.fullname && row.contractable"><% row.contractable && row.contractable.employee_create.info.department ? row.contractable.employee_create.info.department.code : '' %></td>
                                <td ng-if="!row.fullname && row.contractable" style="white-space: normal;"><% row.contractable && row.contractable.employee_create.info.part ? row.contractable.employee_create.info.part.name : '' %></td>
                                <td ng-if="!row.fullname && row.contractable"><% row.contractable ? row.contractable.employee_create.info.fullname : '' %></td>
                                <td class="text-right"><% row.total_debt_1311_begin ? (row.total_debt_1311_begin | number) : '-' %></td>
                                <td class="text-right">
                                    <a href="#" ng-click="showInvoiceableDetail(row, 'total_payable')">
                                        <% isNumber(row.total_payable) ? (row.total_payable | number) : '-' %>
                                    </a>
                                </td>
                                <td class="text-right">
                                    <a href="#" ng-click="showInvoiceableDetail(row, 'adjust_debt')">
                                        <% isNumber(row.adjust_debt) ? (row.adjust_debt | number) : '-' %>
                                    </a>
                                </td>
                                <td class="text-right">
                                    <% (Number(row.adjust_debt) + Number(row.total_payable)) ? ((Number(row.adjust_debt) + Number(row.total_payable)) | number) : '-' %>
                                </td>
                                <td class="text-right">
                                    <a href="#" ng-click="showInvoiceableDetail(row, 'total_returned')">
                                        <% row.total_returned ? (row.total_returned | number) : '-' %>
                                    </a>
                                </td>
                                <td class="text-right">
                                    <a href="#" ng-click="showInvoiceableDetail(row, 'total_paid')">
                                        <% isNumber(row.total_paid) ? (row.total_paid | number) : '-' %>
                                    </a>
                                </td>
                                <td class="text-right">
                                    <a href="#" ng-click="showInvoiceableDetail(row, 'adjust_has')">
                                        <% row.adjust_has ? (row.adjust_has | number) : '-' %>
                                    </a>
                                </td>

                                <td class="text-right">
                                    <% (Number(row.total_returned) + Number(row.adjust_has) + Number(row.total_paid)) ? ((Number(row.total_returned) + Number(row.adjust_has) + Number(row.total_paid)) | number) : '-' %>
                                </td>
                                <td class="text-right">
                                    <a href="#" ng-click="showInvoiceableDetail(row, 'total_debt_1311')">
                                        <% isNumber(row.total_debt_1311) ? (row.total_debt_1311 | number) : '-' %>
                                    </a>
                                </td>
                                <td class="text-right"><% (row.amount_left_to_pay) | number %></td>
                            </tr>
                            <tr ng-if="!rows || !rows.length">
                                <td colspan="15">Chưa có dữ liệu</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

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
            $scope.summary = {};
            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 15;
            $scope.amountLeftToPayOption = [
                {id: 1, name: 'Tất cả'},
                {id: 2, name: 'Dư nợ'},
                {id: 3, name: 'Dư có'},
            ]
            $scope.form.amount_left_to_pay = 1;

            $scope.getCustomerDebtDetailsData = function(page) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                $scope.current.page = page;
                sendRequest({
                    type: 'GET',
                    url: "{{ route('saleReports.customerDebtDetailsData') }}",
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
                html = (""+html).replace(/<a\s+href=/gi, '<a target="_blank" href=')
                return $sce.trustAsHtml(html);
            };

            $scope.showInvoiceableDetail = function (row, type) {
                $scope.currentFilter = {
                    customer_id: row.customer_id ? row.customer_id : row.id,
                    contractable_id: row.contractable_id,
                    contractable_type: row.contractable_type,
                    contractable_is_null: !row.fullname && !row.contractable,
                    type: type,
                    ...$scope.form
                }
                $scope.billIncomesModal();
            }

            $scope.isNumber = function (val) {
                return Number(val) !== 0;
            }

            $scope.Number = function (val) {
                return Number(val);
            }

            $scope.billIncomesModal = function () {
                let columns = [
                        {data: 'DT_RowIndex', orderable: false, title: "STT"},
                        {data: 'code',orderable: false ,title: "Mã phiếu"},
                        {data: 'money_value_exchange',orderable: false ,title: "Số tiền", class: "text-right"},
                        {data: 'created_at',orderable: false ,title: "Ngày lập", class: "text-left"},
                        {data: 'created_by', orderable: false,title: "Người lập", class: "text-left"}
                    ];
                if ($scope.currentFilter.type == 'total_payable' || $scope.currentFilter.type == 'total_returned') {
                    columns = [
                        {data: 'DT_RowIndex', orderable: false, title: "STT"},
                        {data: 'code',orderable: false ,title: "Mã phiếu"},
                        {data: 'money_debt',orderable: false ,title: "Phát sinh nợ", class: "text-right"},
                        {data: 'money_has',orderable: false ,title: "Phát sinh có", class: "text-right"},
                        {data: 'created_at',orderable: false ,title: "Ngày lập", class: "text-left"},
                        {data: 'created_by', orderable: false,title: "Người lập", class: "text-left"}
                    ];
                }
                new BaseSearchModal({
                    title: "Chi tiết số tiền đã thanh toán",
                    ajax: {
                        url: "{!! route('account-detail.getInvoiceableDetail') !!}",
                        data: function (d, context) {
                            Object.keys($scope.currentFilter).forEach(key => {
                                d[key] = $scope.currentFilter[key];
                            })
                        }
                    },
                    language: i18nDataTable,
                    columns: columns,
                }).open();
            }

            $(document).on('click', '.export-button', function(event) {
                event.preventDefault();
                const startDate = new Date($scope.form.startDate);
                const endDate = new Date($scope.form.endDate);
                const threeMonthsLater = new Date(startDate);
                threeMonthsLater.setMonth(threeMonthsLater.getMonth() + 3);

                if (endDate < threeMonthsLater) {
                    window.open($(this).data('href') + "?" + $.param($scope.form) + '&per_page=9999999999', "_blank");
                } else {
                    toastr.warning('Khoảng thời gian không được quá 3 tháng');
                }
            })
        })
    </script>
@endsection
