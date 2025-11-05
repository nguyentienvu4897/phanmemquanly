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
            position: relative;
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
        .text-primary-row {
            color: #1abc9c!important;
        }
        .text-primary-row a {
            color: #1abc9c!important;
        }
    </style>
@endsection

@section('title')
    @if ($request_type == 'rule_contract')
        Báo cáo chi phí bán hàng - HDNT
    @else
        Báo cáo chi phí bán hàng - HD
    @endif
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

                            <div class="col-md-3 mb-1">
                                <div class="form-group custom-group">
                                    <label>Khách hàng</label>
                                    <select class="form-control select2-customers-all" ng-model="form.customer_id">
                                        <option value="">Chọn khách hàng</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <button class="btn btn-info" ng-click="filter(1, true)" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-block">
                        <div class="basic-table">
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead>
                                <tr>
                                    <th class="head-col-1" rowspan="2">STT</th>
                                    <th class="head-col-2" rowspan="2">Đơn hàng/Hợp đồng</th>
                                    <th class="space-normal td-width-300" rowspan="2">Khách hàng</th>
                                    <th class="space-normal" rowspan="2">Ngày xuất</th>
                                    <th class="space-normal" rowspan="2">Phòng ban</th>
                                    <th class="space-normal" colspan="4">Chi phí trả KH</th>
                                    <th class="space-normal" colspan="4">Chi phí trả NV</th>
                                    <th class="space-normal" rowspan="2">DT hợp đồng</th>
                                    <th class="space-normal" rowspan="2">DT thực xuất</th>
                                    <th class="space-normal" rowspan="2">DT thực thu</th>
                                </tr>
                                <tr>
                                    <th class="space-normal">Thưởng NVKD</th>
                                    <th class="space-normal">Thưởng NVKD phát sinh thêm</th>
                                    <th class="space-normal">Doanh số vượt trội</th>
                                    <th class="space-normal">Tổng</th>
                                    <th class="space-normal">Chênh lệch NVKD</th>
                                    <th class="space-normal">Hoa hồng tháng</th>
                                    <th class="space-normal">Hoa hồng quý</th>
                                    <th class="space-normal">Tổng</th>
                                </tr>
                                <tr class="text-bold-small">
                                    <td class="head-col-1"></td>
                                    <td class="head-col-2"></td>
                                    <th class="text-right v-align-middle" colspan="3">Tổng cộng</th>
                                    <th class="text-right v-align-middle"><% total.commission_cost | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total.cost_sale | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total.extra | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total_cost_customer != 0 ? (total_cost_customer | number:0) : '-' %></th>
                                    <th class="text-right v-align-middle"><% total.diff_employee | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total.commission_month | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total.commission_quarter | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total_cost_employee != 0 ? (total_cost_employee | number:0) : '-' %></th>
                                    <th class="text-right v-align-middle"><% total_revenue_contract | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total_revenue.revenue_real_export | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total_revenue.revenue_real_income | number:0 %></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr class="text-bold-small" style="font-size: 13px" ng-if="!loading.search && contracts && contracts.length" ng-repeat-start="contract in contracts track by $index">
                                    <td class="text-left v-align-middle head-col-1"><b><% (current.page - 1) * per_page + $index + 1 %></b></td>
                                    <td class="text-left v-align-middle head-col-2">
                                        <span ng-bind-html="trustAsHtml(contract.contract_link)"></span>
                                    </td>
                                    <td class="text-left v-align-middle td-width-300"><% contract.customer_code %> - <% contract.customer_name %></td>
                                    <td class="text-left v-align-middle"><% contract.date_accounting %></td>
                                    <td class="text-left v-align-middle"></td>
                                    <td class="text-right v-align-middle"><% contract.commission_cost != 0 ? (contract.commission_cost | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% contract.cost_sale != 0 ? (contract.cost_sale | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% contract.extra != 0 ?  (contract.extra | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% (contract.commission_cost + contract.cost_sale + contract.extra) != 0 ? ((contract.commission_cost + contract.cost_sale + contract.extra) | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% contract.diff_employee != 0 ? (contract.diff_employee | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% contract.commission_month != 0 ? (contract.commission_month | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% contract.commission_quarter != 0 ? (contract.commission_quarter | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% (contract.diff_employee + contract.commission_month + contract.commission_quarter) != 0 ? ((contract.diff_employee + contract.commission_month + contract.commission_quarter) | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% contract.revenue_contract != 0 ? (contract.revenue_contract | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% contract.revenue_real_export != 0 ? (contract.revenue_real_export | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% contract.revenue_real_income != 0 ? (contract.revenue_real_income | number:0) : '-' %></td>
                                </tr>
                                <tr ng-if="!loading.search && contracts && contracts.length && !contract.is_rule_contract" ng-repeat="employee in contract.employees">
                                    <td class="text-left v-align-middle head-col-1"><% (current.page - 1) * per_page + ($parent.$parent.$index + 1) +'.'+ ($index + 1) %></td>
                                    <td class="text-left v-align-middle head-col-2"><% employee.employee_code %> - <% employee.employee_name %></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-left v-align-middle"><% employee.department_name %></td>
                                    <td class="text-left v-align-middle"></td>
                                    <td class="text-left v-align-middle"></td>
                                    <td class="text-left v-align-middle"></td>
                                    <td class="text-left v-align-middle"></td>
                                    <td class="text-right v-align-middle"><% employee.diff_employee != 0 ? (employee.diff_employee | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% employee.commission_month != 0 ? (employee.commission_month | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% employee.commission_quarter != 0 ? (employee.commission_quarter | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% (employee.diff_employee + employee.commission_month + employee.commission_quarter) != 0 ? ((employee.diff_employee + employee.commission_month + employee.commission_quarter) | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"></td>
                                    <td class="text-right v-align-middle"><% employee.revenue_real_export != 0 ? (employee.revenue_real_export | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% employee.revenue_real_income != 0 ? (employee.revenue_real_income | number:0) : '-' %></td>
                                </tr>

                                <tr class="text-primary-row" ng-if="!loading.search && contracts && contracts.length && contract.is_rule_contract" ng-repeat-start="export in contract.exports">
                                    <td class="text-left v-align-middle head-col-1"><% (current.page - 1) * per_page + ($parent.$parent.$index + 1) +'.'+ ($index + 1) %></td>
                                    <td class="text-left v-align-middle head-col-2">
                                        <span class="mb-0" ng-if="export.exportable_id">
                                            <span ng-bind-html="trustAsHtml(export.exportable_link)"></span>
                                            (<span ng-bind-html="trustAsHtml(export.exportable_request_link)"></span>)
                                        </span>
                                    </td>
                                    <td></td>
                                    <td class="text-left v-align-middle"><% export.date_accounting %></td>
                                    <td></td>
                                    <td class="text-right v-align-middle"><% export.commission_cost != 0 ? (export.commission_cost | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% export.cost_sale != 0 ? (export.cost_sale | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% export.extra != 0 ?  (export.extra | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% (export.commission_cost + export.cost_sale + export.extra) != 0 ? ((export.commission_cost + export.cost_sale + export.extra) | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% export.sum_diff_employee != 0 ? (export.sum_diff_employee | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% export.sum_commission_month != 0 ? (export.sum_commission_month | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% export.sum_commission_quarter != 0 ? (export.sum_commission_quarter | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% (export.sum_diff_employee + export.sum_commission_month + export.sum_commission_quarter) != 0 ? ((export.sum_diff_employee + export.sum_commission_month + export.sum_commission_quarter) | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% export.revenue_contract != 0 ? (export.revenue_contract | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% export.revenue_real_export != 0 ? (export.revenue_real_export | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% export.revenue_real_income != 0 ? (export.revenue_real_income | number:0) : '-' %></td>
                                </tr>
                                <tr  ng-if="!loading.search && contracts && contracts.length && contract.is_rule_contract" ng-repeat="employee in export.employees">
                                    <td class="text-left v-align-middle head-col-1"><% (current.page - 1) * per_page + ($parent.$parent.$parent.$index + 1) +'.'+ ($parent.$parent.$index + 1)+'.'+($parent.$index + 1) %></td>
                                    <td class="text-left v-align-middle head-col-2"><% employee.employee_code %> - <% employee.employee_name %></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-left v-align-middle"><% employee.department_name %></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-right v-align-middle"><% employee.diff_employee != 0 ? (employee.diff_employee | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% employee.commission_month != 0 ? (employee.commission_month | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% employee.commission_quarter != 0 ? (employee.commission_quarter | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% (employee.diff_employee + employee.commission_month + employee.commission_quarter) != 0 ? ((employee.diff_employee + employee.commission_month + employee.commission_quarter) | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"></td>
                                    <td class="text-right v-align-middle"><% employee.revenue_real_export != 0 ? (employee.revenue_real_export | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% employee.revenue_real_income != 0 ? (employee.revenue_real_income | number:0) : '-' %></td>
                                </tr>
                                <tr ng-repeat-end></tr>

                                <tr ng-repeat-end></tr>

                                <tr ng-if="loading.search">
                                    <td colspan="14"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!contracts || !contracts.length)">
                                    <td colspan="14">Chưa có dữ liệu</td>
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
    @include('partials.classes.reports.BonusBusinessContract')
    <script>
        let permissions = @json($permissions);
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Contract', function($scope) {
            @include('partials.common-js.company-department-filter-singer-js')
            $scope.contracts = [];
            $scope.loading = {};
            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 10;
            $scope.form = {
                company_id: '',
                department_id: '',
                part_id: '',
                employee_id: '',
                contract_code: '',
                date_from: '',
                date_to: '',
                money: '',
                customer_id: '',
            };
            $scope.errors = {};
            $scope.onload = false;
            const urlParams = new URLSearchParams(window.location.search);
            $scope.request_type  = urlParams.get('request_type');

            let arr = {...$scope.form};
            for (const item in arr) {
                if (urlParams.get(item)) {
                    $scope.onload = true;
                    $scope.form = {...$scope.form, [item]: urlParams.get(item)}
                    if (item == 'company_id') {
                        $scope.departments = @json(\App\Model\Common\Department::getForSelect()).filter(val => val.company_id == $scope.form.company_id);
                    }
                }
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
                    url: "{{ route('report.bonus_business_contract.searchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                        reload: reload,
                        request_type: $scope.request_type,
                    },
                    success: function(response) {
                        if (response.success ) {
                            $scope.contracts = response.data.data.map(val => new BonusBusinessContract(val, {scope: $scope}));
                            $scope.total = response.total;
                            $scope.total_revenue = response.total_revenue;
                            $scope.total_revenue_contract = response.total_revenue_contract;
                            $scope.total_cost_customer = parseFloat($scope.total.commission_cost) + parseFloat($scope.total.cost_sale) + parseFloat($scope.total.extra);
                            $scope.total_cost_employee = parseFloat($scope.total.diff_employee) + parseFloat($scope.total.commission_month) + parseFloat($scope.total.commission_quarter);
                            $scope.total_items = response.data.total;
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

            if ($scope.onload) {
                $scope.filter(1, true);
            }


            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };
        })
    </script>
@endsection
