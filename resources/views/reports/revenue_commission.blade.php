@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
        .basic-table {
            max-height: calc(100vh - 50px);
            min-height: 400px;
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
    </style>
@endsection

@section('title')
    Báo cáo doanh số tính thưởng năng suất
@endsection

@section('content')
    <div ng-controller="Contract">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin chung</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">

                            @include('partials.common.company-department-filter-singer')

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Khách hàng</label>
                                    <select class="form-control select2-customers" ng-model="search.customer_id">
                                        <option value="">Chọn khách hàng</option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.customer_id %>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hợp đồng</label>
                                    <input class="form-control" ng-model="form.contract_code">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Từ ngày</label>
                                    <input class="form-control date" ng-model="form.date_from">
                                    <span class="text-danger">
                                        <% errors.date_from %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Đến ngày</label>
                                    <input class="form-control date" ng-model="form.date_to">
                                    <span class="text-danger">
                                        <% errors.date_to %>
                                    </span>
                                </div>
                            </div>


                        </div>
                        <div class="text-right">
                            <button class="btn btn-info" ng-click="filter(1, true)" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>
                            <button class="btn btn-success refresh-button mr-1" ng-click="onClear()"><i
                                    class="fa fa-refresh"></i></button>
                            <button class="btn btn-primary print-button" data-href="{{route('report.revenue_commission.printRevenueCommission')}}">
                                <i class="fa fa-print"></i>
                                In
                            </button>
                            <button class="btn btn-primary export-button"
                                    data-href="{{route('report.revenue_commission.exportRevenueCommission')}}">
                                <i class="fa fa-file-excel-o"></i>
                                Xuất excel
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-block">
                        <div class="basic-table">
                            <table class="table table-condensed table-bordered table-head-border table-striped">
                                <thead class="sticky-thead">
                                <tr>
                                    <th>STT</th>
                                    <th>Hợp đồng</th>
                                    <th>Khách hàng</th>
                                    <th>DS tính thưởng năng suất tháng(<% total.qty_month | number:0 %>)</th>
                                    <th>DS tính thưởng năng suất quý(<% total.qty_quarter | number:0 %>)</th>
                                </tr>
                                <tr class="text-bold-small" >
                                    <th colspan="3" class="text-center v-align-middle">Tổng cộng</th>
                                    <th class="text-right v-align-middle"><% total.commission_month | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total.commission_quarter | number:0 %></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat-start="department in data track by $index" class="text-bold-small" style="font-size: 13px;">
                                    <td class="text-left v-align-middle"><b><% (current.page - 1) * per_page + $index + 1 %></b></td>
                                    <td class="text-left v-align-middle"><% department.department_name %>(<% department.qty | number:0 %>)</td>
                                    <td class="text-left v-align-middle"></td>
                                    <td class="text-right v-align-middle"><% department.commission_month != 0 ? (department.commission_month | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% department.commission_quarter != 0 ? (department.commission_quarter | number:0) : '-' %></td>
                                </tr>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat-start="employee in department.employees track by $index">
                                    <td class="text-left v-align-middle"><% (current.page - 1) * per_page + ($parent.$parent.$index + 1) +'.'+ ($index + 1) %></td>
                                    <td class="text-left v-align-middle text-primary">
                                        <% employee.employee_code %> - <% employee.employee_name %> (<% employee.qty | number:0 %>)
                                    </td>
                                    <td></td>
                                    <td class="text-right v-align-middle"><% employee.commission_month != 0 ? (employee.commission_month | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% employee.commission_quarter != 0 ? (employee.commission_quarter | number:0) : '-' %></td>
                                </tr>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat="contract in employee.contracts track by $index">
                                    <td class="text-left v-align-middle"><% (current.page - 1) * per_page + ($parent.$parent.$index + 1) +'.'+ ($parent.$index + 1) +'.'+ ($index + 1) %></td>
                                    <td class="text-left v-align-middle">
                                        <p class="mb-0" ng-bind-html="trustAsHtml(contract.contract_link)"></p>
                                        <p class="mb-0" ng-bind-html="trustAsHtml(contract.export_link)">
                                            (<span ng-bind-html="trustAsHtml(contract.export_requestable_link)"></span>)
                                        </p>
                                    </td>
                                    <td class="text-left v-align-middle"><% contract.customer_code %> - <% contract.customer_name %></td>
                                    <td class="text-right v-align-middle"><% contract.revenue_calculate_commission_month != 0 ? (contract.revenue_calculate_commission_month | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% contract.revenue_calculate_commission_quarter != 0 ? (contract.revenue_calculate_commission_quarter | number:0) : '-' %></td>
                                </tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-repeat-end></tr>

                                <tr ng-if="loading.search">
                                    <td colspan="5"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!data || !data.length)">
                                    <td colspan="5">Chưa có dữ liệu</td>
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
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script>
        let permissions = @json($permissions);
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Contract', function($scope) {
            $scope.loading = {};
            $scope.current = {page: 1,  detail: {page: 1}};
            $scope.total_items = 0;
            $scope.total_item_details = 0;
            $scope.per_page = 10;
            $scope.data = [];
            $scope.years = @json(\App\Model\Common\Company::getYears());
            $scope.months = @json(\App\Model\Common\Company::getMonths());
            $scope.form = {
                company_id: '',
                department_id: '',
                part_id: '',
                employee_id: '',
                contract_code: '',
                date_from: '',
                date_to: '',
                customer_id: '',
            };
            $scope.errors = {};

            @include('partials.common-js.company-department-filter-singer-js')

            $scope.checkConditionSearch = () => {
                $scope.errors = {};
                let status = true;
                if (!$scope.form.year && !$scope.form.month) {
                    let search_requires = ['date_from', 'date_to'];
                    search_requires.forEach(function (item) {
                        if (!$scope.form[item]) {
                            $scope.errors[item] = 'Bắt buộc chọn';
                            status = false;
                        }
                    })
                }
                return status;
            }

            $scope.filter = function(page = 1, reload = false) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                $scope.current.page = page;
                $scope.loading.search = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('report.revenue_commission.searchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                        reload: reload,
                    },
                    success: function(response) {
                        if (response.success ) {
                            $scope.data = response.data.data;
                            $scope.total_items = response.data.total;
                            $scope.total = response.total;
                            $scope.current.page = response.data.current_page;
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

            // $scope.filter(1);

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };

            $scope.onClear = () => {
                for (const item in $scope.form) {
                    $scope.form[item] = '';
                }
                $scope.errors = {};
                $('.select2').trigger('change');
                $('.select2-customers').trigger('change');
                $scope.$applyAsync();
            }

            $(document).on('click', '.print-button', function (event) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.open($(this).data('href') + "?" + $.param($scope.form), "_blank");
            })

            $(document).on('click', '.export-button', function (event) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.location.href = $(this).data('href') + "?" + $.param($scope.form);
            })
        })
    </script>
@endsection
