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
    Báo cáo thưởng năng suất tháng theo nhân viên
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
                                    <label class="form-label required-label">Năm</label>
                                    <select class="form-control select2 select2-year" ng-model="form.year" ng-change="removeRangeTime()">
                                        <option value="">Chọn năm</option>
                                        <option ng-repeat="year in years" ng-selected="form.year == year.id" ng-value="year.id"><% year.name %></option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.year %>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Tháng</label>
                                    <select class="form-control select2 select2-year" ng-model="form.month" ng-change="removeRangeTime()" ng-disabled="form.date_to || form.date_from">
                                        <option value="">Chọn tháng</option>
                                        <option ng-repeat="month in months" ng-selected="form.month == month.id" ng-value="month.id"><% month.name %></option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.month %>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Từ ngày</label>
                                    <input class="form-control date" ng-model="form.date_from" ng-change="removeYearTime()" ng-disabled="form.month">
                                    <span class="text-danger">
                                        <% errors.date_from %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Đến ngày</label>
                                    <input class="form-control date" ng-model="form.date_to" ng-change="removeYearTime()" ng-disabled="form.month">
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
                            <button class="btn btn-primary print-button" data-href="{{route('report.commission_month_employee.printCommissionMonthEmployee')}}">
                                <i class="fa fa-print"></i>
                                In
                            </button>
                            <button class="btn btn-primary export-button"
                                    data-href="{{route('report.commission_month_employee.exportCommissionMonthEmployee')}}">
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
                                    <th>Nhân viên</th>
                                    <th>DS xuất hàng</th>
                                    <th>Thưởng năng suất</th>
                                </tr>
                                <tr class="text-bold-small" >
                                    <th colspan="2" class="text-center v-align-middle">Tổng cộng</th>
                                    <th class="text-right v-align-middle"><% total.revenue_contract | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total.commission_month | number:0 %></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat-start="department in data track by $index" class="text-bold-small" style="font-size: 13px;">
                                    <td class="text-center v-align-middle"><b><% department.index %></b></td>
                                    <td class="text-left v-align-middle"><% department.department_name %></td>
                                    <td class="text-right v-align-middle"><% department.revenue_contract != 0 ? (department.revenue_contract | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% department.commission_month != 0 ? (department.commission_month | number:0) : '-' %></td>
                                </tr>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat="employee in department.employees track by $index">
                                    <td class="text-center v-align-middle"><% department.index +'.'+ employee.index %></td>
                                    <td class="text-left v-align-middle">
                                        <a href="#" ng-click="openDetail(employee)"><% employee.employee_code %> - <% employee.employee_name %></a>
                                    </td>
                                    <td class="text-right v-align-middle"><% employee.revenue_contract != 0 ? (employee.revenue_contract | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% employee.commission_month != 0 ? (employee.commission_month | number:0) : '-' %></td>
                                </tr>
                                <tr ng-repeat-end></tr>

                                <tr ng-if="loading.search">
                                    <td colspan="4"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!data || !data.length)">
                                    <td colspan="4">Chưa có dữ liệu</td>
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
        <div class="modal fade" id="modal-detail" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" style="min-width: 1024px; min-height: 400px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">
                            Chi tiết hợp đồng của <span class="text-primary"><% employee_code +' - '+ employee_name  %></span>
                        </h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="card-block">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Hợp đồng</label>
                                        <input class="form-control" ng-model="form_detail.contract_code">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <label>Khách hàng</label>
                                        <select class="form-control select2-customers-in-modal" ng-model="form_detail.customer_id">
                                            <option value="">Chọn khách hàng</option>
                                        </select>
                                    </div>
                                </div>

                            </div>
                            <div class="text-right">
                                <button class="btn btn-info" ng-click="filterDetail(1, true)" ng-disabled="loading.detail">
                                    <i ng-if="!loading.detail" class="fa fa-filter"></i>
                                    <i class="fa fa-spinner fa-spin" ng-if="loading.detail"></i>
                                    Lọc
                                </button>
                                <button class="btn btn-success" ng-click="clear()" ng-disabled="loading.detail">
                                    <i ng-if="!loading.detail" class="fa fa-refresh"></i>
                                    <i class="fa fa-spinner fa-spin" ng-if="loading.detail"></i>
                                </button>
                                <button class="btn btn-primary print-button-detail" data-href="{{route('report.commission_month_employee.printCommissionMonthEmployeeDetail')}}">
                                    <i class ="fa fa-print"></i>
                                    In
                                </button>
                            </div>
                        </div>
                        <div class="card-block">
                        <div class="basic-table">
                            <table class="table table-condensed table-bordered table-head-border table-striped">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th class="td-width-300">Hợp đồng</th>
                                    <th class="td-width-300">Khách hàng</th>
                                    <th>DS xuất hàng</th>
                                    <th>Hoa hồng tháng</th>
                                </tr>
                                <tr>
                                    <th colspan="3">Tổng cộng</th>
                                    <th class="text-right v-align-middle"><% total_details.revenue_contract != 0 ? (total_details.revenue_contract | number:0) : '-' %></th>
                                    <th class="text-right v-align-middle"><% total_details.commission_month != 0 ? (total_details.commission_month | number:0) : '-' %></th>
                                </tr>
                                </thead>
                                <tbody>

                                <tr ng-if="!loading.search && details && details.length" ng-repeat="contract in details track by $index">
                                    <td class="text-left v-align-middle head-col-1"><% (current.page - 1) * per_page + $index + 1 %></td>
                                    <td class="text-left v-align-middle head-col-2 d-flex flex-column">
                                        <div ng-bind-html="trustAsHtml(contract.contract_link)"></div>
                                        <div ng-if="contract.export_link">
                                            <span ng-bind-html="trustAsHtml(contract.export_link)"></span>
                                            (<span ng-bind-html="trustAsHtml(contract.export_requestable_link)"></span>)
                                            <span ng-if="contract.date_accounting"><% contract.date_accounting | toDate | date:'dd/MM/yyyy' %></span>
                                        </div>
                                    </td>
                                    <td><% contract.customer_code %> - <% contract.customer_name %></td>

                                    <td class="text-right v-align-middle"><% contract.revenue_contract != 0 ? (contract.revenue_contract | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% contract.commission_month != 0 ? (contract.commission_month | number:0) : '-' %></td>
                                </tr>
                                <tr ng-if="loading.search">
                                    <td colspan="5"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!details || !details.length)">
                                    <td colspan="5">Chưa có dữ liệu</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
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
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    @include('partials.classes.reports.BonusBusinessDepartment')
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
                year: '',
                month: ''
            };
            $scope.form_detail = {
                contract_code: '',
                customer_id: '',
            }
            $scope.errors = {};

            @include('partials.common-js.company-department-filter-singer-js')

            $scope.removeRangeTime = () => {
                $scope.form.date_from = '';
                $scope.form.date_to = '';
            }

            $scope.removeYearTime = () => {
                $scope.form.year = '';
                $scope.form.month = '';
                $('.select2-year').val('').select2();
            }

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
                    url: "{{ route('report.commission_month_employee.searchData') }}",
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

            // chi tiet
            $scope.openDetail = function (data) {
                $('#modal-detail').modal('show');
                $scope.employee_id = data.employee_id;
                $scope.employee_code = data.employee_code;
                $scope.employee_name = data.employee_name;
                $scope.employee_detail = data;
                $scope.filterDetail(1, true);
            }

            $scope.filterDetail = function (page = 1, reload = false) {
                $scope.loading.detail = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('report.commission_month_employee.commissionMonthEmployeeDetail') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        per_page: $scope.per_page,
                        current_page: page,
                        ...$scope.form,
                        employee_id: $scope.employee_id,
                        reload: reload,
                        ... $scope.form_detail,
                    },
                    success: function(response) {
                        if (response.success) {
                            $scope.details = response.data.data;
                            $scope.total_details = response.total;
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

            $scope.clear = function () {
                for (const item in $scope.form_detail) {
                    $scope.form_detail[item] = '';
                }
                $scope.errors = {};
                $scope.$applyAsync();
                $('.select2-customers-in-modal').trigger('change');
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


            $(document).on('click', '.print-button-detail', function (event) {
                $scope.form.employee_id = $scope.employee_id;
                window.open($(this).data('href') + "?" + $.param($scope.form) + '&' + $.param($scope.form_detail), "_blank");
            })
        })
    </script>
@endsection
