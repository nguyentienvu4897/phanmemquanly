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
    Báo cáo thưởng theo nhân viên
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
                            <button class="btn btn-info" ng-click="filter()" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>
                            <button class="btn btn-success refresh-button" ng-click="onClear()"><i
                                class="fa fa-refresh"></i></button>
                            <a href="<% printURL() %>" target="_blank" class="btn btn-primary text-light" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-print"></i>
                                <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                                In
                            </a>
                            <a href="<% exportExcelURL() %>" target="_blank" class="btn btn-primary text-light" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-file-excel-o"></i>
                                <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                                Xuất excel
                            </a>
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
                                    <th class="space-normal">Nhân viên</th>
                                    <th class="space-normal">Thưởng thực hiện hợp đồng</th>
                                    <th class="space-normal">Thưởng năng suất tháng</th>
                                    <th class="space-normal">Thưởng năng suất quý</th>
                                    <th class="space-normal">Tổng cộng</th>
                                </tr>
                                <tr class="text-bold-small">
                                    <th class="text-right v-align-middle"></th>
                                    <th class="text-right v-align-middle">Tổng cộng</th>
                                    <th class="text-right v-align-middle"><% total.diff_employee | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total.commission_month | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total.commission_quarter | number:0 %></th>
                                    <th class="text-right v-align-middle"><% (total.diff_employee + total.commission_month + total.commission_quarter) | number:0 %></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat-start="department in data track by $index">
                                    <td class="text-left v-align-middle"><b><% (current.page - 1) * per_page + $index + 1 %></b></td>
                                    <td class="text-left v-align-middle">
                                        <a href="{{ route('report.bonus_business_contract') }}?company_id=<% department.company_id %>&department_id=<% department.department_id %>&date_from=<% form.date_from %>&date_to=<% form.date_to %>" target="_blank">
                                            <% department.department_code %> - <% department.department_name %>
                                        </a>
                                    </td>
                                    <td class="text-right v-align-middle"><b><% department.sum_diff_employee != 0 ? (department.sum_diff_employee | number:0) : '-' %></b></td>
                                    <td class="text-right v-align-middle"><b><% department.sum_commission_month != 0 ? (department.sum_commission_month | number:0) : '-' %></b></td>
                                    <td class="text-right v-align-middle"><b><% department.sum_commission_quarter != 0 ? (department.sum_commission_quarter | number:0) : '-' %></b></td>
                                    <td class="text-right v-align-middle"><b><% (department.sum_diff_employee + department.sum_commission_month + department.sum_commission_quarter) != 0 ? ((department.sum_diff_employee + department.sum_commission_month + department.sum_commission_quarter) | number:0) : '-' %></b></td>
                                </tr>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat="employee in department.employees track by $index">
                                    <td class="text-left v-align-middle"><% (current.page - 1) * per_page + ($parent.$parent.$index + 1) +'.'+ ($index + 1) %></td>
                                    <td class="text-left v-align-middle">
{{--                                        <a  class="text-primary" href="{{ route('report.bonus_business_contract') }}?employee_id=<% employee.employee_id %>&date_from=<% form.date_from %>&date_to=<% form.date_to %>" target="_blank">--}}
{{--                                            <% employee.employee_code %> - <% employee.employee_name %>--}}
{{--                                        </a>--}}
                                        <a class="text-primary" href="javascript:void(0)" ng-click="showDetail(employee.employee_id, form)">
                                            <% employee.employee_code %> - <% employee.employee_name %>
                                        </a>
                                    </td>
                                    <td class="text-right v-align-middle"><% employee.diff_employee != 0 ? (employee.diff_employee | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% employee.commission_month != 0 ? (employee.commission_month | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% employee.commission_quarter != 0 ? (employee.commission_quarter | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% (+employee.diff_employee + +employee.commission_month + +employee.commission_quarter) != 0 ? ((+employee.diff_employee + +employee.commission_month + +employee.commission_quarter) | number:0) : '-' %></td>
                                </tr>
                                <tr ng-repeat-end></tr>


                                <tr ng-if="loading.search">
                                    <td colspan="13"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!data || !data.length)">
                                    <td colspan="13">Chưa có dữ liệu</td>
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

        <div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-large">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Chi tiết</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th style="width: 60px">STT</th>
                                <th style="min-width: 350px">Hợp đồng</th>
                                <th >Khách hàng</th>
                                <th >Thưởng thực hiện hợp đồng</th>
                                <th >Thưởng năng suất tháng</th>
                                <th >Thưởng năng suất quý</th>
                                <th >Tổng cộng</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr class="text-bold-small">
                                <th class="text-right v-align-middle"></th>
                                <th class="text-left v-align-middle">Tổng cộng</th>
                                <th class="text-left v-align-middle"></th>
                                <th class="text-right v-align-middle"><% total_.diff_employee != 0 ? (total_.diff_employee | number:0) : '-' %></th>
                                <th class="text-right v-align-middle"><% total_.commission_month != 0 ? (total_.commission_month | number:0) : '-' %></th>
                                <th class="text-right v-align-middle"><% total_.commission_month != 0 ? (total_.commission_quarter | number:0) : '-' %></th>
                                <th class="text-right v-align-middle"><% (total_.diff_employee + total_.commission_month + total_.commission_quarter) | number:0 %></th>
                            </tr>
                            <tr ng-repeat="d in details">
                                <td class="text-center">
                                    <% $index + 1 %>
                                </td>
                                <td><% d.contractable.code%></td>
                                <td><% d.contractable.customer.code %> - <% d.contractable.customer.fullname %></td>
                                <th class="text-right v-align-middle"><% d.diff_employee != 0 ? (d.diff_employee | number:0) : '-' %></th>
                                <th class="text-right v-align-middle"><% d.commission_month != 0 ? (d.commission_month | number:0) : '-' %></th>
                                <th class="text-right v-align-middle"><% d.commission_quarter != 0 ? (d.commission_quarter | number:0) : '-' %></th>
                                <td class="text-right v-align-middle"><% (parseNumber(d.diff_employee) + parseNumber(d.commission_month) + parseNumber(d.commission_quarter)) | number:0  %></td>
                            </tr>
                            </tbody>
                        </table>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i> Đóng</button>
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
    @include('partials.classes.reports.BonusBusinessDepartment')
    <script>
        let permissions = @json($permissions);
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Contract', function($scope) {
            $scope.loading = {};
            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 10;
            $scope.data = [];
            $scope.form = {
                company_id: '',
                department_id: '',
                part_id: '',
                employee_id: '',
                contract_code: '',
                date_from: '',
                date_to: '',
                money: ''
            };
            $scope.errors = {};

            @include('partials.common-js.company-department-filter-singer-js')


            $scope.paramsToQueryString = (obj) => {
                let str = [];
                for (let p in obj)
                    if (obj.hasOwnProperty(p)) {
                        str.push(encodeURIComponent(p) + "=" + encodeURIComponent(obj[p]));
                    }
                return str.join("&");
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

            $scope.onClear = function () {
                for (const item in $scope.form) {
                    $scope.form[item] = '';
                }
                $('.select2').trigger('change');
                $('.select2-customers').trigger('change');
                $scope.$applyAsync();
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
                    url: "{{ route('report.bonusBusinessEmployeeSearchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                    },
                    success: function(response) {
                        console.log(response);
                        if (response.success ) {
                            $scope.data = response.data.data.map(val => new BonusBusinessDepartment(val));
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

            $scope.sum_revenue_contract = () => {
                return $scope.data.reduce((acc, cur) => {
                    return acc + parseFloat(cur.revenue_contract || 0);
                }, 0);
            }
            $scope.sum_revenue_real_export = () => {
                return $scope.data.reduce((acc, cur) => {
                    return acc + parseFloat(cur.revenue_real_export || 0);
                }, 0);
            }
            $scope.sum_real_income = () => {
                return $scope.data.reduce((acc, cur) => {
                    return acc + parseFloat(cur.revenue_real_income || 0);
                }, 0);
            }
            $scope.sum_diff_employee = () => {
                return $scope.data.reduce((acc, cur) => {
                    return acc + parseFloat(cur.sum_diff_employee || 0);
                }, 0);
            }
            $scope.sum_commission_month = () => {
                return $scope.data.reduce((acc, cur) => {
                    return acc + parseFloat(cur.sum_commission_month || 0);
                }, 0);
            }
            $scope.sum_commission_quarter = () => {
                return $scope.data.reduce((acc, cur) => {
                    return acc + parseFloat(cur.sum_commission_quarter || 0);
                }, 0);
            }
            $scope.sum_rick_fund = () => {
                return $scope.data.reduce((acc, cur) => {
                    return acc + parseFloat(cur.rick_fund || 0);
                }, 0);
            }


            $scope.showDetail = function (employee_id, form) {
                let data = {
                    'employee_id': employee_id,
                    'date_from': form.date_from,
                    'date_to': form.date_to,
                }

                $.ajax({
                    type: 'GET',
                    url: "{{route('report.getDetailByEmployee')}}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function(response) {
                        $scope.details = response.data;
                        $scope.total_ = response.total;
                        $("#detailModal").modal('show');
                    },
                    error: function(e) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.parseNumber = function (number) {
                if (number != null) return Number(number);
                return null;
            }

            $scope.exportExcelURL = function() {
                let params = $scope.form;
                params.current_page =  $scope.current.page;
                params.per_page = $scope.per_page;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                return `/admin/reports/bonus-business-employee/export?${$.param(params)}`;
            }

            $scope.printURL = function() {
                let params = $scope.form;
                params.current_page = $scope.current.page;
                params.per_page = $scope.per_page;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                return `/admin/reports/bonus-business-employee/print?${$.param(params)}`;
            }

        })
    </script>
@endsection
