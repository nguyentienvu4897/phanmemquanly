@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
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
    </style>
@endsection

@section('title')
    Bảng tổng hợp thu nhập từ bán hàng
@endsection

@section('content')
    <div ng-controller="commissionQuarter">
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
                                    <label class="form-label">Năm</label>
                                    <select class="form-control" ng-select2 ng-model="form.year" ng-change="changeYear()">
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
                                    <label class="form-label">Kì quyết toán</label>
                                    <select class="form-control" ng-model="form.period" ng-change="changePeriod()">
                                        <option value="">Chọn kì</option>
                                        <option ng-repeat="p in periods" ng-selected="p.period == form.period" ng-value="p.period">Kì <% p.period %></option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.period %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Từ ngày</label>
                                    <input class="form-control date" ng-model="form.date_from" ng-disabled="form.period || form.year">
                                    <span class="text-danger">
                                        <% errors.date_from %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Đến ngày</label>
                                    <input class="form-control date" ng-model="form.date_to" ng-disabled="form.period || form.year">
                                    <span class="text-danger">
                                        <% errors.date_to %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label">Xuất hóa đơn</label>
                                    <select class="form-control" ng-model="form.has_invoice">
                                        <option value="">Tất cả</option>
                                        <option value="1">Xuất hóa đơn</option>
                                        <option value="0">Không xuất hóa đơn</option>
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
                            <button class="btn btn-success refresh-button" ng-click="onClear()" ng-disabled="loading.search"><i class="fa fa-refresh"></i></button>
                            <button class="btn btn-primary print-button" data-href="{{route('report.commission_settlement_quarter.print')}}">
                                <i class ="fa fa-print"></i>
                                In
                            </button>
                            <button class="btn btn-primary export-button"
                                    data-href="{{route('report.commission_settlement_quarter.export')}}">
                                <i class="fa fa-file-excel-o"></i>
                                Xuất excel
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
                                    <th  class="head-col-1 space-normal">STT</th>
                                    <th  class="head-col-2 space-normal">Nhân viên</th>
                                    <th  class="space-normal">DS tính thưởng năng suất tháng</th>
                                    <th  class="space-normal">DS tiêu chuẩn tính thưởng năng suất quý</th>
                                    <th  class="space-normal">Thưởng năng suất tháng</th>
                                    <th  class="space-normal">Thưởng năng suất quý</th>
                                    <th  class="space-normal">Tổng thưởng năng suất tính lũy tiến</th>
                                    <th  class="space-normal">% Lũy tiến</th>
                                    <th  class="space-normal">Thưởng thêm</th>
                                    <th  class="space-normal">Thưởng thực hiện hợp đồng</th>
                                    <th  class="space-normal">Tiền vận chuyển</th>
                                    <th  class="space-normal">Tổng thu nhập từ bán hàng</th>
                                    <th  class="space-normal">Lãi quá hạn</th>
                                    <th  class="space-normal">Thưởng năng suất bị trừ quá hạn</th>
                                </tr>
                                <tr class="text-bold-small" >
                                    <th class="head-col-1"></th>
                                    <th class="text-right v-align-middle head-col-2">Tổng cộng</th>
                                    <th class="text-right v-align-middle"><% total.standard_month | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total.standard_quarter | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total.commission_month | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total.commission_quarter | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% (number(total.commission_month) + number(total.commission_quarter)) | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"></th>
                                    <th class="text-right v-align-middle"><% total.commission_bonus_quarter | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total.diff_employee_amount | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total.delivery_money | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% (number(total.commission_month) + number(total.commission_quarter) + number(total.commission_bonus_quarter) + number(total.diff_employee_amount) + number(total.delivery_money)) | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total.amount_interest | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total.minus_overdue | numberOrHyphen %></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr class="text-bold-small" style="font-size: 13px" ng-if="!loading.search && data && data.length" ng-repeat-start="(dIndex, department) in data track by $index">
                                    <td class="text-left v-align-middle head-col-1"><b><% indexData[department.department_id].index %></b></td>
                                    <td class="text-left v-align-middle head-col-2"><% department.name %></td>
                                    <td class="text-right v-align-middle"><% department.standard_month | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% department.standard_quarter | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% department.commission_month | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% department.commission_quarter | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% department.sum_commission | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"></td>
                                    <td class="text-right v-align-middle"><% department.commission_bonus_quarter | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% department.diff_employee_amount | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% department.delivery_money | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% department.total_income | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% department.amount_interest | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% department.minus_overdue | numberOrHyphen %></td>
                                </tr>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat="(eIndex, employee) in department.employees">
                                    <td class="text-left v-align-middle head-col-1"><% indexData[department.department_id].index %>.<% indexData[department.department_id].employees[employee.employee_id].index %></td>
                                    <td class="text-left v-align-middle head-col-2">
                                        <a href="#" ng-click="openDetail(employee)"><% employee.code %> - <% employee.name %></a>
                                    </td>
                                    <td class="text-right v-align-middle"><% employee.standard_month | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% employee.standard_quarter | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% employee.commission_month | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% employee.commission_quarter | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% employee.sum_commission | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% employee.progressive_approval_percent | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% employee.commission_bonus_quarter | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% employee.diff_employee_amount | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% employee.delivery_money | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% employee.total_income | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% employee.amount_interest | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% employee.minus_overdue | numberOrHyphen %></td>
                                </tr>
                                <tr ng-repeat-end></tr>

                                <tr ng-if="loading.search">
                                    <td colspan="14"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!data || !data.length)">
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
        <div class="modal fade" id="modal-detail" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" style="min-width: 90%; min-height: 400px;">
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

                                <div class="col-md-4">
                                    <div class="form-group custom-group">
                                        <label>Khách hàng</label>
                                        <select class="form-control select2-customers-in-modal" ng-model="form_detail.customer_id">
                                            <option value="">Chọn khách hàng</option>
                                        </select>
                                    </div>
                                </div>

                            </div>
                            <div class="text-right">
                                <button class="btn btn-info" ng-click="filterDetail(1)" ng-disabled="loading.detail">
                                    <i ng-if="!loading.detail" class="fa fa-filter"></i>
                                    <i class="fa fa-spinner fa-spin" ng-if="loading.detail"></i>
                                    Lọc
                                </button>
                                <button class="btn btn-primary print-button-detail" data-href="{{route('report.commission_settlement_quarter.printDetail')}}">
                                    <i class ="fa fa-print"></i>
                                    In
                                </button>
                                <button class="btn btn-primary export-button-detail"
                                        data-href="{{route('report.commission_settlement_quarter.exportDetail')}}">
                                    <i class="fa fa-file-excel-o"></i>
                                    Xuất excel
                                </button>

                                <button class="btn btn-success" ng-click="clear()" ng-disabled="loading.detail">
                                    <i ng-if="!loading.detail" class="fa fa-refresh"></i>
                                    <i class="fa fa-spinner fa-spin" ng-if="loading.detail"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-block">
                        <div class="basic-table">
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead>
                                <tr>
                                    <th class="head-col-1 space-normal">STT</th>
                                    <th class="head-col-2 td-width-350">Hợp đồng</th>
                                    <th class="space-normal td-width-300">Khách hàng</th>
                                    <th class="space-normal">Số quyết toán</th>
                                    <th class="space-normal">Ngày bàn giao</th>
                                    <th class="space-normal">Ngày thanh toán</th>
                                    <th class="space-normal">DS tiêu chuẩn tính thưởng năng suất tháng</th>
                                    <th class="space-normal">DS tiêu chuẩn tính thưởng năng suất quý</th>
                                    <th class="space-normal">Thưởng năng suất tháng</th>
                                    <th class="space-normal">Thưởng năng suất quý</th>
                                    <th class="space-normal">Thưởng năng suất tính lũy tiến</th>
                                    <th class="space-normal">Thưởng thêm</th>
                                    <th class="space-normal">Thưởng thực hiện hợp đồng</th>
                                    <th class="space-normal">Tiền vận chuyển</th>
                                    <th class="space-normal">Tổng thu nhập từ bán hàng</th>
                                    <th class="space-normal">Lãi quá hạn</th>
                                    <th class="space-normal">Thưởng năng suất bị trừ quá hạn</th>
                                </tr>
                                <tr class="text-bold">
                                    <th class="head-col-1"></th>
                                    <th class="head-col-2 td-width-350">Tổng cộng</th>
                                    <th class="text-right v-align-middle" colspan="4"></th>
                                    <th class="text-right v-align-middle"><% total_detail.standard_month | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total_detail.standard_quarter | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total_detail.commission_month | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total_detail.commission_quarter | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% (total_detail.commission_month + total_detail.commission_quarter) | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total_detail.commission_bonus_quarter | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total_detail.diff_employee_amount | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total_detail.delivery_money | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% (total_detail.commission_month + total_detail.commission_quarter + total_detail.commission_bonus_quarter + total_detail.diff_employee_amount + total_detail.delivery_money) | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total_detail.amount_interest | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total_detail.minus_overdue | numberOrHyphen %></th>
                                </tr>
                                </thead>
                                <tbody>

                                <tr ng-if="!loading.search && details && details.length" ng-repeat="contract in details track by $index">
                                    <td class="text-left v-align-middle head-col-1"><% (current.detail.page - 1) * per_page + ($index + 1) %></td>
                                    <td class="text-left v-align-middle head-col-2 td-width-350">
                                        <div ng-bind-html="trustAsHtml(getContractLink(contract))"></div>
                                    </td>
                                    <td class="text-left v-align-middle td-width-300"><% contract.customer_code %> - <% contract.customer_name %></td>
                                    <td class="text-left v-align-middle">
                                        <span ng-bind-html="trustAsHtml(getSettlementLink(contract))"></span>
                                    </td>
                                    <td class="text-left v-align-middle"><% contract.handover_date | toDate | date:'dd/MM/yyyy' %></td>
                                    <td class="text-left v-align-middle"><% contract.latest_payment_date | toDate | date:'dd/MM/yyyy' %></td>
                                    <td class="text-right v-align-middle"><% contract.standard_month | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% contract.standard_quarter | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% contract.commission_month | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% contract.commission_quarter | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% (contract.total_commission) | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% contract.commission_bonus_quarter | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% contract.diff_employee_amount | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% contract.delivery_money | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% (number(contract.commission_month) + number(contract.commission_quarter) + number(contract.commission_bonus_quarter) + number(contract.diff_employee_amount) + number(contract.delivery_money))  | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% contract.amount_interest | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% contract.minus_overdue | numberOrHyphen %></td>
                                </tr>
                                <tr ng-if="loading.search">
                                    <td colspan="16"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!details || !details.length)">
                                    <td colspan="16">Chưa có dữ liệu</td>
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
    <script>
        let permissions = @json($permissions);
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('commissionQuarter', function($scope) {
            @include('partials.common-js.company-department-filter-singer-js')
            $scope.years = @json(\App\Model\Common\Company::getYears());
            $scope.loading = {};
            $scope.contracts = [];
            $scope.current = {page: 1, detail: {page: 1}};
            $scope.total_items = 0;
            $scope.total_item_details = 0;
            $scope.per_page = 10;

            $scope.number = function (x) {
                return Number(x);
            }

            $scope.form = {
                company_id: '',
                department_id: '',
                part_id: '',
                employee_id: '',
                date_from: '',
                date_to: '',
                period: '',
                year: '',
                has_invoice: ''
            };
            $scope.form_detail = {
                contract_code: '',
                customer_id: '',
            }
            $scope.configs = @json(\App\Model\Common\Company::getAllPeriods());
            $scope.changeYear = function () {
                $scope.form.date_from = '';
                $scope.form.date_to = '';
                if (!$scope.form.year) {
                    $scope.periods = [];
                    $scope.form.year = '';
                    $scope.form.period = '';
                }
                let config = $scope.configs.find(val => val.year == $scope.form.year);
                $scope.periods = config ? config.details : [];
            }

            $scope.changePeriod = function () {
                let objIndex = $scope.periods.findIndex(val => val.period == $scope.form.period);
                let period = $scope.periods[objIndex];
                $scope.form.date_from = period ? period.date_from  : '';
                $scope.form.date_to = period ? period.date_to : "";

            }

            const urlParams = new URLSearchParams(window.location.search);
            let arr = {...$scope.form};
            for (const item in arr) {
                if (urlParams.get(item)) {
                    $scope.form = {...$scope.form, [item]: urlParams.get(item)}
                    if (item == 'company_id') {
                        $scope.departments = @json(\App\Model\Common\Department::getForSelect()).filter(val => val.company_id == $scope.form.company_id);
                    }
                }
            }

            $scope.checkConditionSearch = () => {
                $scope.errors = {};
                let status = true;
                let search_requires = [];
                if ($scope.form.year || $scope.form.period) {
                    search_requires = ['year', 'period'];
                } else {
                    search_requires = ['date_from', 'date_to'];
                }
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
                $('.select2-customers-all').trigger('change');
                $scope.$applyAsync();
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
                    url: "{{ route('report.commission_settlement_quarter.searchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                        date_from: moment($scope.form.date_from, "DD/MM/YYYY").format("YYYY-MM-DD"),
                        date_to: moment($scope.form.date_to, "DD/MM/YYYY").format("YYYY-MM-DD"),
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                        reload: reload ? 1 : 0
                    },
                    success: function(response) {
                        if (response.success ) {
                            $scope.data = response.data.data;
                            $scope.total = response.total;
                            $scope.total_items = response.data.total;
                            $scope.current.page = response.data.current_page;
                            if (reload) {
                                $scope.indexData = response.indexData;
                                console.log($scope.indexData);
                            }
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

            $scope.getContractLink = function (contract) {
                if (contract.contractable_type == 'App\\Model\\Sale\\Firm\\Contract\\FirmContract') {
                    return `<a target="_blank" href="/admin/sale/firm-contracts/${contract.contractable_id}">${contract.contractable_code}</a>`;
                }
                if (contract.contractable_type == 'App\\Model\\Customers\\WrServiceContract') {
                    return `<a target="_blank" href="/admin/customer-care/warranty_repair_contracts/${contract.contractable_id}/show">${contract.contractable_code}</a>`;
                }
                return '';
            }

            $scope.getSettlementLink = function (contract) {
                if (contract.settlement_id) {
                    return `<a target="_blank" href="/admin/sale/settlement_contracts/${contract.settlement_id}/show">${contract.settlement_code}</a>`;
                }
                return '';
            }

            // $scope.filter(1);

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };

            // chi tiet
            $scope.openDetail = function (data) {
                $scope.employee_id = data.employee_id;
                $scope.employee_code = data.code;
                $scope.employee_name = data.name;
                $scope.employee_detail = data;
                $scope.details = [];
                $scope.total_detail = {};
                $scope.filterDetail(1, true);
                $('#modal-detail').modal('show');
            }

            $scope.filterDetail = function (page = 1) {
                $scope.loading.detail = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('report.commission_settlement_quarter.commissionSettlementQuarterGetDetail') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                        per_page: $scope.per_page,
                        current_page: page,
                        employee_id: $scope.employee_id,
                        date_from: moment($scope.form.date_from, "DD/MM/YYYY").format("YYYY-MM-DD"),
                        date_to: moment($scope.form.date_to, "DD/MM/YYYY").format("YYYY-MM-DD"),
                        ... $scope.form_detail,
                    },
                    success: function(response) {
                        if (response.success) {
                            $scope.details = response.data.data;
                            $scope.total_detail = response.total;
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


            $(document).on('click', '.print-button', function(event) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                let params = $scope.form;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                window.open($(this).data('href') + "?" + $.param(params) + '&per_page=999999999999999', '_blank');
            })

            $(document).on('click', '.export-button', function (event) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                let params = $scope.form;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                window.location.href = $(this).data('href') + "?" + $.param(params) + '&per_page=999999999999999';
            })

            $(document).on('click', '.print-button-detail', function(event) {
                let params = $scope.form;
                let detail_params = $scope.form_detail;
                detail_params.employee_id = $scope.employee_id;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                window.open($(this).data('href') + "?" + $.param(params) + '&' + $.param(detail_params) + '&per_page=999999999999999', '_blank');
            })

            $(document).on('click', '.export-button-detail', function(event) {
                let params = $scope.form;
                let detail_params = $scope.form_detail;
                detail_params.employee_id = $scope.employee_id;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                window.open($(this).data('href') + "?" + $.param(params) + '&' + $.param(detail_params) + '&per_page=999999999999999', '_blank');
            })

        })
    </script>
@endsection
