
@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
    Báo cáo cẩu hàng - bốc xếp theo nhân viên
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
                                <select class="form-control select2" ng-model="form.accounting_obj_id">
                                    <option value="">Chọn nhân viên</option>
                                    <option ng-repeat="e in getEmployees()" value="<% e.id %>"><% e.name %></option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <button class="btn btn-info" ng-click="getCustomerDebtDetailsData()">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>

                            <button class="btn btn-primary print-button" data-href="{{route('arrangeGood.printReportArrangeGoodByEmployee')}}" >
                                <i class="fa fa-print"></i>
                                In
                            </button>

                            <button class="btn btn-primary export-button" data-href="{{route('arrangeGood.exportReportArrangeGoodByEmployee')}}">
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
                            <th>Số tiền</th>
                        </tr>
                        <tr class="text-bold">
                            <td></td>
                            <td class="text-center">Tổng cộng</td>
                            <td class="text-right"><% sum_total_money %></td>
                        </tr>
                        </thead>
                        <tbody ng-cloak>
                        <tr ng-repeat="row in rows track by $index">
                            <td class="text-center"><% $index + 1 %></td>
                            <td>
                                <a href="/admin/arrange_deliveries/reportArrangeGoodByEmployeeDetail?employee_id=<% row.employee_id %>&startDate=<% form.startDate %>&endDate=<% form.endDate %>" target="_blank"> <% row.employee_name %></a>
                            </td>
                            <td class="text-right"><% row.total_employee_price | number %></td>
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

            $scope.getCustomerDebtDetailsData = function(page) {
                if(!$scope.form.startDate && !$scope.form.endDate) {
                    toastr.warning('Vui lòng chọn ngày hạch toán');
                    return;
                }

                $scope.current.page = page;
                sendRequest({
                    type: 'GET',
                    url: "{{ route('arrangeGood.reportArrangeGoodByEmployeeSearchData') }}",
                    data: {
                        ...$scope.form,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page
                    },
                    success: function(response) {
                        if (response.success) {
                            $scope.rows = response.data.data;
                            $scope.total_items = response.total;
                            $scope.current.page = response.current_page;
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
