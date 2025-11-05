@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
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
            margin-bottom: 0;
        }
        .basic-table th, .basic-table td {
            white-space: nowrap;
            padding: 0.25rem 0.5rem;
        }
        .basic-table thead{
            position: sticky;
            top: 0; /* Don't forget this, required for the stickiness */
            box-shadow: 0 -2px 2px -1px rgba(0, 0, 0, 0.4);
            z-index: 3;
        }
        .text-primary a {
            color: #1abc9c !important;
        }
    </style>
@endsection

@section('title')
    Tạo phiếu yêu cầu điều chỉnh công nợ
@endsection

@section('content')
    <div ng-controller="Bill">
        @include('income_expenditure.bill_adjust_dept_requests.form')
        <hr>
        <div class="text-right">
            <button type="button" class="btn btn-success btn-cons" ng-click="submitSave()" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>
            <button type="button" class="btn btn-success btn-cons" ng-click="submitAndSendApprove()"
                    ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Lưu và gửi duyệt
            </button>
            <a href="{{ route('bill_adjust_dept_request.index') }}?_type=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
        </div>
        <div class="modal fade" id="chooseFastContract" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" style="min-width: 1024px">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Hợp đồng</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Khách hàng</label>
                                    <select class="form-control select2-customers-in-modal"
                                            ng-model="search.customer_id">
                                        <option value="">Chọn khách hàng</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hợp đồng</label>
                                    <input class="form-control" ng-model="search.contract_code">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <button class="btn btn-info" ng-click="filter()" ng-disabled="loading.search">
                                    <i ng-if="!loading.search" class="fa fa-filter"></i>
                                    <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                    Lọc
                                </button>
                            </div>
                        </div>
                        <div class="card-block">
                                <p>Tổng số tiền điều chỉnh từ: <b><% form.details[detailIndex].money_old %></b></p>
                                <div class="basic-table">
                                    <table class="table table-condensed table-bordered table-head-border table-hover">
                                        <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Đơn hàng/Hợp đồng</th>
                                            <th>Giá trị hợp đồng</th>
                                            <th>Còn nợ</th>
                                            <th>Số tiền điều chỉnh đến</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat-start="contract in contracts track by $index">
                                            <td class="text-left v-align-middle"><% $index + 1 %></td>
                                            <td class="text-left v-align-middle">
                                                <span ng-bind-html="trustAsHtml(contract.contract_link)"></span>
                                                <div class="border-checkbox-section" ng-if="contract.is_rule_contract">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="contract<% $index %>" ng-model="contract.is_begin" ng-change="contract.money_adjusted = null">
                                                        <label class="border-checkbox-label m-0" for="contract<% $index %>">Số dư đầu kì</label>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-right v-align-middle">
                                                <% contract.payed_cost | number:0 %>
                                            </td>
                                            <td class="text-right v-align-middle">
                                                <% !contract.is_begin ? (contract.remain_debt | number:0) : (contract.debt_begin | number:0) %>
                                            </td>
                                            <td class="text-right v-align-middle" >
                                                <input class="form-control text-right" type="text" data-type="currency" ng-if="!contract.is_rule_contract || (contract.is_rule_contract && contract.is_begin)"
                                                       ng-model="contract.money_adjusted"/>
                                                <span class="invalid-feedback d-block" role="alert" ng-if="contract.error">
                                                    <strong><% contract.error %></strong>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr ng-repeat="exportable in contract.product_exports track by $index">
                                            <td class="text-left v-align-middle"><% ($parent.$index + 1) + '.' + ( $index + 1 ) %></td>
                                            <td class="text-left v-align-middle" ng-if="!exportable.is_begin">
                                                <span class="text-primary" ng-bind-html="trustAsHtml(exportable.exportable_link)"></span>
                                                &nbsp;
                                                (<span class="text-primary" ng-bind-html="trustAsHtml(exportable.bill_exportable_link)"></span>)
                                            </td>
                                            <td class="text-left v-align-middle" ng-if="exportable.is_begin">
                                                <span class="text-primary">Số dư đầu kì</span>
                                            </td>
                                            <td class="text-right v-align-middle">
                                                <% exportable.sum_amount_after_extra_after_vat | number:0 %>
                                            </td>
                                            <td class="text-right v-align-middle">
                                                <% exportable.remain_debt | number:0 %>
                                            </td>
                                            <td class="text-right v-align-middle" >
                                                <input class="form-control text-right" type="text" data-type="currency"
                                                       ng-model="exportable.money_adjusted"/>

                                            </td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-if="loading.search">
                                            <td colspan="13"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ
                                                liệu
                                            </td>
                                        </tr>
                                        <tr ng-if="!loading.search && (!contracts || !contracts.length)">
                                            <td colspan="13">Chưa có dữ liệu</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success" ng-click="apply()"><i
                                    class="fa fa-save"></i> Áp dụng
                            </button>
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
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>

    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>

    @include('partials.classes.IncomeExpenditure.BillAdjustDeptRequest')
    <script>
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Bill', function ($scope) {
            $scope.loading = {};
            $scope.form = new BillAdjustDeptRequest({}, {scope: $scope});
            $scope.arrayInclude = arrayInclude;
            @include('income_expenditure.bill_adjust_dept_requests.formJs');

            $scope.submit = function () {
                let [message, status] = $scope.form.validateBeginMoney;
                if (!status) {
                    toastr.warning(message);
                    return;
                }
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                if (!$scope.form.is_valid) {
                    toastr.warning('Tổng số tiền điều chỉnh đến không được lớn hơn số tiền điều chỉnh từ');
                    return false;
                }
                $.ajax({
                    type: 'POST',
                    url: "{{ route('bill_adjust_dept_request.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },

                    data: data,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('bill_adjust_dept_request.index') }}?_type=all";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;
                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.submit = false;
                    },
                    complete: function () {
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.submitSave = function () {
                $scope.form.status = 1;
                $scope.submit();
            }

            $scope.submitAndSendApprove = function () {
                $scope.form.status = 2;
                $scope.submit();
            }


            const urlParams = new URLSearchParams(window.location.search);

            if (urlParams.get('bill_income_report_detail_ids')) {
                let billIncomeReportDetail = {
                    ids: urlParams.get('bill_income_report_detail_ids')
                }
                $scope.addBillIncomeReportDetail(billIncomeReportDetail);
            }


        })
    </script>
@endsection
