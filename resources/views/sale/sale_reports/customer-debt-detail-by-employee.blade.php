
@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <style>
        .basic-table {
        max-height: calc(100vh - 100px);
        width: 100%;
        overflow: scroll;
    }
    .basic-table .table {
        border-collapse: collapse;
        border-radius: 0.25em;
    }
    .basic-table th, .basic-table td {
        white-space: nowrap;
        padding: 0.25rem 0.5rem;
    }
    .basic-table thead{
        position: sticky;
        top: 0; /* Don't forget this, required for the stickiness */
        box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.4);
        z-index: 3;
    }

    .basic-table .head-col-1 {
        min-width: 50px;
        position: sticky;
        left: 0;
        z-index: 1;
        box-shadow: 0 0 0 0;
        background-color: #fafafa;
    }
    .basic-table .head-col-2 {
        position: sticky;
        left: 50px;
        z-index: 1;
        box-shadow: 0 0 0 0;
        background-color: #fafafa;
    }
    .basic-table .head-col-3 {
        position: sticky;
        left: 350px;
        z-index: 1;
        box-shadow: 0 0 0 0;
        background-color: #fafafa;
    }
    </style>
@endsection

@section('title')
    Báo cáo tổng hợp công nợ khách hàng theo nhân viên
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
                                    <option ng-repeat="s in amountLeftToPayOption" ng-value="s.id">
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
                            <button class="btn btn-primary export-button" data-href="{{route('saleReports.customerDebtDetailByEmployee.export')}}">
                                <i class="fa fa-file-excel-o"></i>
                                Xuất excel
                            </button>

                        </div>
                    </div>
                    <div class="table-responsive basic-table">
                        <table class="table table-bordered no-more-tables table-head-border table-hover table-condensed">
                            <thead>
                            <tr>
                                <th class="head-col-1 space-normal" rowspan="2">STT</th>
                                <th class="head-col-2 space-normal" style="min-width:300px" rowspan="2">Đơn hàng/hợp đồng</th>
                                <th class="head-col-3 space-normal" style="min-width:300px" rowspan="2">Khách hàng</th>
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
                                <th class="head-col-1"></th>
                                <th class="head-col-2"></th>
                                <th class="head-col-3">Tổng cộng</th>
                                <th class="text-right"><% dept_begin | numberOrHyphen %></th>
                                <th class="text-right"><% summary.total_payable | numberOrHyphen %></th>
                                <th class="text-right"><% summary.adjust_debt | numberOrHyphen %></th>
                                <th class="text-right"><% (Number(summary.total_payable) + Number(summary.adjust_debt)) | numberOrHyphen %></th>
                                <th class="text-right"><% summary.total_returned | numberOrHyphen %></th>
                                <th class="text-right"><% summary.total_paid | numberOrHyphen %></th>
                                <th class="text-right"><% summary.adjust_has | numberOrHyphen %></th>
                                <th class="text-right"><% (Number(summary.total_returned) + Number(summary.total_paid) + Number(summary.adjust_has)) | numberOrHyphen %></th>
                                <th class="text-right"><% summary.total_debt_1311 | numberOrHyphen %></th>
                                <th class="text-right"><% (Number(summary.amount_left_to_pay) + Number(dept_begin)) | numberOrHyphen %></th>
                            </tr>
                            </thead>
                            <tbody ng-cloak>
                            <tr ng-repeat="row in rows" ng-class="{'text-bold': row.fullname}">
                                <td class="text-left v-align-middle head-col-1"><% row.number_order %></td>
                                <td  class="text-left v-align-middle head-col-2" style="white-space: normal; max-width: 50%" ng-if="!row.fullname && !row.contractable">
                                    <span data-toggle="tooltip" title=""
                                          data-original-title="Phiếu báo có hoặc kế toán chưa được ghi nhận">-</span>
                                </td>
                                <td class="text-left v-align-middle head-col-2" style="white-space: normal; max-width: 50%" ng-if="row.fullname"><% row.code %> - <% row.fullname %></td>
                                <td class="text-left v-align-middle head-col-2" ng-if="row.contractable">
                                    <span ng-bind-html="trustAsHtml(row.contractable.link)"></span>
                                </td>
                                <td class="text-left v-align-middle head-col-3"  style="white-space: normal; max-width: 70%"><% row.customer.code %> - <% row.customer.fullname %></td>
                                <td class="text-right"><% row.total_debt_1311_begin | numberOrHyphen %></td>
                                <td class="text-right"><% row.total_payable | numberOrHyphen %></td>
                                <td class="text-right"><% row.adjust_debt | numberOrHyphen %></td>
                                <td class="text-right"><% (Number(row.adjust_debt) + Number(row.total_payable)) | numberOrHyphen %></td>
                                <td class="text-right"><% row.total_returned | numberOrHyphen %></td>
                                <td class="text-right">
                                    {{-- <a href="#" ng-click="showInvoiceableDetail(row)"> --}}
                                        <% row.total_paid | numberOrHyphen %>
                                    {{-- </a> --}}
                                </td>
                                <td class="text-right"><% row.adjust_has | numberOrHyphen %></td>

                                <td class="text-right"><% (Number(row.total_returned) + Number(row.adjust_has) + Number(row.total_paid)) | numberOrHyphen %></td>
                                <td class="text-right">
                                    {{-- <a href="#" ng-click="showInvoiceableDetail(row, true)"> --}}
                                        <% row.total_debt_1311 | numberOrHyphen %>
                                    {{-- </a> --}}
                                </td>
                                <td class="text-right"><% row.amount_left_to_pay | numberOrHyphen %></td>
                            </tr>
                            <tr ng-if="!rows || !rows.length">
                                <td colspan="12">Chưa có dữ liệu</td>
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

            $scope.getCustomerDebtDetailsData = function(page) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                $scope.current.page = page;
                sendRequest({
                    type: 'GET',
                    url: "{{ route('saleReports.customerDebtDetailByEmployeeData') }}",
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

            $scope.showInvoiceableDetail = function (row, debt_1311 = false) {
                $scope.currentFilter = {
                    customer_id: row.customer_id ? row.customer_id : row.id,
                    contractable_id: row.contractable_id,
                    contractable_type: row.contractable_type,
                    contractable_is_null: !row.fullname && !row.contractable,
                    debt_1311
                }
                if (row.total_paid > 0) {
                    $scope.billIncomesModal.open();
                }
            }

            $scope.isNumber = function (val) {
                return Number(val) !== 0;
            }

            $scope.Number = function (val) {
                return Number(val);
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

            $(document).on('click', '.export-button', function(event) {
                event.preventDefault();
                window.location.href = $(this).data('href') + "?" + $.param($scope.form) + '&per_page=99999999999999999999';
            })
        })
    </script>
@endsection
