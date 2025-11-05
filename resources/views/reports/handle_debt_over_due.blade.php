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
    Báo cáo công nợ quá hạn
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
                                    <label>Từ ngày</label>
                                    <input class="form-control date" ng-model="form.date_from" ng-disabled="form.period || form.year">
                                    <span class="text-danger">
                                        <% errors.date_from %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Đến ngày</label>
                                    <input class="form-control date" ng-model="form.date_to" ng-disabled="form.period || form.year">
                                    <span class="text-danger">
                                        <% errors.date_to %>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Báo cáo theo</label>
                                    <select class="form-control" ng-model="form.type" ng-change="changeType()">
                                        <option value="1">Khách hàng</option>
                                        <option value="2">Nhân viên</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label>Khách hàng</label>
                                    <select class="form-control select2-customers" ng-model="form.customer_id">
                                        <option value="">Chọn khách hàng</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label">Hợp đồng</label>
                                    <input class="form-control" ng-model="form.contract_code">
                                </div>
                            </div>

                        </div>
                        <div class="text-right">
                            <button class="btn btn-info" ng-click="filter(1)" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>
                            <button class="btn btn-success refresh-button" ng-click="onClear()" ng-disabled="loading.search"><i class="fa fa-refresh"></i></button>
                            <button class="btn btn-primary print-button" data-href="{{route('report.handleDebtOverDue.print')}}">
                                <i class ="fa fa-print"></i>
                                In
                            </button>
                            <button class="btn btn-primary export-button"
                                    data-href="{{route('report.handleDebtOverDue.export')}}">
                                <i class="fa fa-file-excel-o"></i>
                                Xuất excel
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-block">
                        <div class="basic-table">
                            <table ng-if="form.type == 1" class="table table-condensed table-bordered table-head-border table-hover">
                                <thead>
                                <tr>
                                    <th  class="head-col-1 space-normal">STT</th>
                                    <th  class="head-col-2 space-normal">Nhân viên</th>
                                    <th  class="space-normal">Giá trị hợp đồng thực tế</th>
                                    <th  class="space-normal">Số dư quá hạn đầu kì</th>
                                    <th  class="space-normal">Phát sinh tăng trong kì</th>
                                    <th  class="space-normal">Phát sinh giảm trong kì</th>
                                    <th  class="space-normal">Số dư quá hạn cuối kì</th>
                                    <th  class="space-normal">Số ngày quá hạn (Ngày)</th>
                                </tr>
                                <tr class="text-bold-small" >
                                    <th class="head-col-1"></th>
                                    <th class="text-right v-align-middle head-col-2">Tổng cộng</th>
                                    <th class="text-right v-align-middle"><% total.total_after_vat | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total.begin | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total.debt | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% -total.has | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% (number(total.begin) + number(total.debt) - number(total.has)) | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total.number_overdue | numberOrHyphen %></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr class="text-bold" ng-if="!loading.search && data && data.length" ng-repeat-start="department in data track by $index">
                                    <td class="text-left v-align-middle head-col-1"><b><% department.index %></b></td>
                                    <td class="text-left v-align-middle head-col-2"><% department.name %></td>
                                    <td class="text-right v-align-middle"><% department.total_after_vat | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% department.begin | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% department.debt | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% -department.has | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% (number(department.begin) + number(department.debt) - number(department.has)) | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% department.number_overdue | numberOrHyphen %></td>
                                </tr>
                                <tr class="text-bold-small text-primary" ng-if="!loading.search && data && data.length" ng-repeat-start="employee in department.employees">
                                    <td class="text-left v-align-middle head-col-1"><% department.index+'.'+employee.index %></td>
                                    <td class="text-left v-align-middle head-col-2"><% employee.code %> - <% employee.name %></td>
                                    <td class="text-right v-align-middle"><% employee.total_after_vat | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% employee.begin | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% employee.debt | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% -employee.has | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% (number(employee.begin) + number(employee.debt) - number(employee.has)) | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% employee.number_overdue | numberOrHyphen %></td>
                                </tr>
                                <tr class="text-bold-small" ng-if="!loading.search && data && data.length" ng-repeat-start="customer in employee.customers">
                                    <td class="text-left v-align-middle head-col-1"><% department.index+'.'+employee.index+'.'+customer.index %></td>
                                    <td class="text-left v-align-middle head-col-2"><% customer.code %> - <% customer.name %></td>
                                    <td class="text-right v-align-middle"><% customer.total_after_vat | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% customer.begin | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% customer.debt | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% -customer.has | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% (number(customer.begin) + number(customer.debt) - number(customer.has)) | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% customer.number_overdue | numberOrHyphen %></td>
                                </tr>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat="contract in customer.contracts">
                                    <td class="text-left v-align-middle head-col-1"><% department.index+'.'+employee.index+'.'+customer.index+'.'+contract.index %></td>
                                    <td class="text-left v-align-middle head-col-2">
                                        <div ng-bind-html="trustAsHtml(getContractLink(contract))"></div>
                                    </td>
                                    <td class="text-right v-align-middle"><% contract.total_after_vat | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% contract.begin | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% contract.debt | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% -contract.has | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% (number(contract.begin) + number(contract.debt) - number(contract.has)) | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% contract.number_overdue | numberOrHyphen %></td>
                                </tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-repeat-end></tr>

                                <tr ng-if="loading.search">
                                    <td colspan="8"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!data || !data.length)">
                                    <td colspan="8">Chưa có dữ liệu</td>
                                </tr>
                                </tbody>
                            </table>
                            <table ng-if="form.type == 2" class="table table-condensed table-bordered table-head-border table-hover">
                                <thead>
                                <tr>
                                    <th  class="head-col-1 space-normal">STT</th>
                                    <th  class="head-col-2 space-normal">Hợp đồng</th>
                                    <th  class="space-normal">Nhân viên</th>
                                    <th  class="space-normal">Giá trị hợp đồng thực tế</th>
                                    <th  class="space-normal">Số dư quá hạn đầu kì</th>
                                    <th  class="space-normal">Phát sinh tăng trong kì</th>
                                    <th  class="space-normal">Phát sinh giảm trong kì</th>
                                    <th  class="space-normal">Số dư quá hạn cuối kì</th>
                                    <th  class="space-normal">Số ngày quá hạn (Ngày)</th>
                                </tr>
                                <tr class="text-bold-small">
                                    <th class="head-col-1"></th>
                                    <th class="text-right v-align-middle head-col-2">Tổng cộng</th>
                                    <th></th>
                                    <th class="text-right v-align-middle"><% total.total_after_vat | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total.begin | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total.debt | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% -total.has | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% (number(total.begin) + number(total.debt) - number(total.has)) | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total.number_overdue | numberOrHyphen %></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr class="text-bold-small" style="font-size: 13px" ng-if="!loading.search && data && data.length" ng-repeat-start="customer in data track by $index">
                                    <td class="text-left v-align-middle head-col-1"><b><% customer.index %></b></td>
                                    <td class="text-left v-align-middle head-col-2"><% customer.code %> - <% customer.name %></td>
                                    <td></td>
                                    <td class="text-right v-align-middle"><% customer.total_after_vat | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% customer.begin | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% customer.debt | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% -customer.has | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% (number(customer.begin) + number(customer.debt) - number(customer.has)) | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% customer.number_overdue | numberOrHyphen %></td>
                                </tr>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat="contract in customer.contracts">
                                    <td class="text-left v-align-middle head-col-1"><% customer.index+'.'+contract.index %></td>
                                    <td class="text-left v-align-middle head-col-2">
                                        <div ng-bind-html="trustAsHtml(getContractLink(contract))"></div>
                                    </td>
                                    <td class="text-left v-align-middle"><% contract.employee_code %> - <% contract.employee_name %></td>
                                    <td class="text-right v-align-middle"><% contract.total_after_vat | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% contract.begin | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% contract.debt | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% -contract.has | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% (number(contract.begin) + number(contract.debt) - number(contract.has)) | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% contract.number_overdue | numberOrHyphen %></td>
                                </tr>
                                <tr ng-repeat-end></tr>

                                <tr ng-if="loading.search">
                                    <td colspan="9"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!data || !data.length)">
                                    <td colspan="9">Chưa có dữ liệu</td>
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
                type: 1,
                company_id: '',
                department_id: '',
                part_id: '',
                employee_id: '',
                customer_id: '',
                contract_code: '',
                date_from: '',
                date_to: '',
                period: '',
                year: ''
            };


            $scope.checkConditionSearch = () => {
                $scope.errors = {};
                let status = true;
                search_requires = ['date_from', 'date_to'];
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
                $scope.form.type = 1;
                setTimeout(() => {
                    $('.select2').trigger('change');
                    $('.select2-customers').trigger('change');
                }, 0);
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
                    url: "{{ route('report.handleDebtOverDue.searchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                        date_from: moment($scope.form.date_from, "DD/MM/YYYY").format("YYYY-MM-DD"),
                        date_to: moment($scope.form.date_to, "DD/MM/YYYY").format("YYYY-MM-DD"),
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                    },
                    success: function(response) {
                        if (response.success ) {
                            $scope.data = response.data.data;
                            $scope.total = response.total;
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

            $scope.getContractLink = function (contract) {
                if (contract.contractable_type == 'App\\Model\\Sale\\Firm\\Contract\\FirmContract') {
                    return `<a target="_blank" href="/admin/sale/firm-contracts/${contract.contractable_id}">${contract.contractable_code}</a>`;
                }
                if (contract.contractable_type == 'App\\Model\\Customers\\WrServiceContract') {
                    return `<a target="_blank" href="/admin/customer-care/warranty_repair_contracts/${contract.contractable_id}/show">${contract.contractable_code}</a>`;
                }
                return '';
            }

            $scope.changeType = function () {
                $scope.data = [];
                $scope.total = [];
            }

            // $scope.filter(1);

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };




            $(document).on('click', '.print-button', function(event) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.open($(this).data('href') + "?" + $.param($scope.form) + "&per_page=999999999999999999", '_blank');
            })

            $(document).on('click', '.export-button', function (event) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.location.href = $(this).data('href') + "?" + $.param($scope.form) + "&per_page=999999999999999999";
            })

            $(document).on('click', '.print-button-detail', function(event) {
                $scope.form.employee_id = $scope.employee_id;
                window.open($(this).data('href') + "?" + $.param($scope.form) + '&' + $.param($scope.form_detail), '_blank');
            })

            $(document).on('click', '.export-button-detail', function(event) {
                $scope.form.employee_id = $scope.employee_id;
                window.open($(this).data('href') + "?" + $.param($scope.form) + '&' + $.param($scope.form_detail), '_blank');
            })

        })
    </script>
@endsection
