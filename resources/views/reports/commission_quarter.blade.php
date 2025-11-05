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
    Báo cáo thưởng theo quý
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
                                    <label class="">Số hợp đồng</label>
                                    <input class="form-control" ng-model="form.contract_code">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="">Khách hàng</label>
                                    <select class="form-control select2-customers-all" ng-model="form.customer_id">
                                        <option value="">Chọn khách hàng</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label">Năm</label>
                                    <select class="form-control" ng-select2 ng-model="form.year"  ng-change="changeYear()">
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
                                    <label class="form-label">Tháng</label>
                                    <select class="form-control select2 select2-year" ng-model="form.month" ng-change="removeRangeTime()" ng-disabled="form.date_to || form.date_from">
                                        <option value="">Chọn tháng</option>
                                        <option ng-repeat="month in months" ng-value="month.id"><% month.name %></option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.month %>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label">Kì quyết toán</label>
                                    <select class="form-control select2" ng-model="form.period" ng-change="changePeriod()">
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
                                    <input class="form-control date" ng-model="form.date_from" ng-change="removeYearTime()" ng-disabled="form.month || form.year">
                                    <span class="text-danger">
                                        <% errors.date_from %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Đến ngày</label>
                                    <input class="form-control date" ng-model="form.date_to" ng-change="removeYearTime()" ng-disabled="form.month || form.year">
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
                            <button class="btn btn-success refresh-button" ng-click="onClear()" ng-disabled="loading.search"><i class="fa fa-refresh"></i></button>
                            <a href="<% (!loading.search && data && data.length) ? printURL() : '#' %>" target="_blank" class="btn btn-primary text-light" ng-disabled="loading.search  || !(data && data.length)">
                                <i ng-if="!loading.search" class="fa fa-print"></i>
                                <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                                In
                            </a>
                            <a href="<% (!loading.search && data && data.length) ? exportExcelURL() : 'javascript:void(0)' %>" target="<% (!loading.search && data && data.length) ? '_blank' : '' %>" class="btn btn-primary text-light" ng-disabled="loading.search  || !(data && data.length)">
                                <i ng-if="!loading.search" class="fa fa-file-excel-o"></i>
                                <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                                Xuất excel
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-block">
                        <div class="card-header">
                            <div class="border-checkbox-section my-auto mr-3 float-right" title="Xem chi tiết">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="expand" ng-model="expand" >
                                    <label class="border-checkbox-label m-0" for="expand">Show chi tiết</label>
                                </div>
                            </div>
                        </div>
                        <div class="">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Nhân viên</th>
                                    <th >Khách hàng</th>
                                    <th >DS tiêu chuẩn tính thưởng NS quý</th>
                                    <th >Thưởng thực hiện hợp đồng</th>
                                    <th >Thưởng năng suất quý theo dự toán</th>
                                    <th >Thưởng năng suất quý thực tế</th>
                                    <th >Tổng thưởng theo quý</th>
                                    <th >Thưởng năng suất quý bị trừ quá hạn</th>
                                </tr>
                                <tr class="text-bold-small">
                                    <th class="text-right v-align-middle"></th>
                                    <th class="text-right v-align-middle">Tổng cộng</th>
                                    <th class="text-right v-align-middle"></th>
                                    <th class="text-right v-align-middle"><% summary.commission_sale | number:0 %></th>
                                    <th class="text-right v-align-middle"><% summary.diff_employee_amount | number:0 %></th>
                                    <th class="text-right v-align-middle"><% summary.commission_quarter_estimate | number:0 %></th>
                                    <th class="text-right v-align-middle"><% summary.commission_quater_real | number:0 %></th>
                                    <th class="text-right v-align-middle"><% summary.total | number:0 %></th>
                                    <th class="text-right v-align-middle"><% summary.overdue | number:0 %></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat-start="department in data track by $index">
                                    <th class="text-left v-align-middle text-bold"><% (current.page - 1) * per_page + $index + 1 %></th>
                                    <th class="text-left v-align-middle">
                                        <% department.department_name %>
                                    </th>
                                    <th class="text-right v-align-middle"></th>
                                    <th class="text-right v-align-middle"><% department.commission_sale | number:0 %></th>
                                    <th class="text-right v-align-middle"><% department.diff_employee_amount | number:0 %></th>
                                    <th class="text-right v-align-middle"><% department.commission_quarter_estimate | number:0 %></th>
                                    <th class="text-right v-align-middle"><% department.commission_quater_real | number:0 %></th>
                                    <th class="text-right v-align-middle"><% department.total | number:0 %></th>
                                    <th class="text-right v-align-middle"><% department.overdue | number:0 %></th>
                                </tr>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat-start="employee in department.employees track by $index">
                                    <th class="text-left v-align-middle"><% (current.page - 1) * per_page + ($parent.$parent.$index + 1) +'.'+ ($index + 1) %></th>
                                    <th class="text-left v-align-middle">
                                        <a class="text-primary" href="javascript:void(0)" ng-click="showDetail(employee.employee_id, form)">
                                            <% employee.employee_code %> - <% employee.employee_name %>
                                        </a>
                                    </th>
                                    <th class="text-right v-align-middle"></th>
                                    <th class="text-right v-align-middle"><% employee.commission_sale | number:0 %></th>
                                    <th class="text-right v-align-middle"><% employee.diff_employee_amount | number:0 %></th>
                                    <th class="text-right v-align-middle"><% employee.commission_quarter_estimate | number:0 %></th>
                                    <th class="text-right v-align-middle"><% employee.commission_quater_real | number:0 %></th>
                                    <th class="text-right v-align-middle"><% employee.total | number:0 %></th>
                                    <th class="text-right v-align-middle"><% employee.overdue | number:0 %></th>
                                </tr>

                                <tr ng-if="!loading.search && data && data.length && expand" ng-repeat="contract in employee.contracts track by $index">
                                    <td class="text-left v-align-middle">
                                        <% ($parent.$parent.$parent.$index + 1) +'.'+ ($parent.$parent.$index + 1) + '.' + ($index + 1) %>
                                    </td>
                                    <td class="text-left v-align-middle">
                                        <div ng-bind-html="trustAsHtml(getContractLink(contract))"></div>
                                    </td>
                                    <td class="text-left v-align-middle"><% contract.customer_name %></td>
                                    <td class="text-right v-align-middle"><% contract.commission_sale | number:0 %></td>
                                    <td class="text-right v-align-middle"><% contract.diff_employee_amount | number:0 %></td>
                                    <td class="text-right v-align-middle"><% contract.commission_quarter_estimate | number:0 %></td>
                                    <td class="text-right v-align-middle"><% contract.commission_quater_real | number:0 %></td>
                                    <td class="text-right v-align-middle"><% contract.total | number:0 %></td>
                                    <td class="text-right v-align-middle"><% contract.overdue | number:0 %></td>

                                </tr>

                                <tr ng-repeat-end></tr>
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

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-block">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label class=>Số hợp đồng</label>
                                                    <input class="form-control" ng-model="formDetail.contract_code">
                                                </div>
                                            </div>


                                        </div>

                                        <div class="text-right">
                                            <button class="btn btn-info" ng-click="filterDetail(1, employee_id)" ng-disabled="loading.searchDetail">
                                                <i ng-if="!loading.searchDetail" class="fa fa-filter"></i>
                                                <i class="fa fa-spinner fa-spin" ng-if="loading.searchDetail"></i>
                                                Lọc
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-block">
                                        <div class="basic-table">
                                            <table class="table table-bordered no-more-tables table-head-border">
                                                <thead>
                                                <tr>
                                                    <th style="width: 60px">STT</th>
                                                    <th style="min-width: 350px">Hợp đồng</th>
                                                    <th style="min-width: 350px">Khách hàng</th>
                                                    <th >DS tiêu chuẩn tính thưởng NS quý</th>
                                                    <th >Thưởng thực hiện hợp đồng</th>
                                                    <th >Thưởng năng suất quý theo dự toán</th>
                                                    <th >Thưởng năng suất quý thực tế</th>
                                                    <th >Tổng thưởng theo quý</th>
                                                    <th >Thưởng năng suất quý bị trừ quá hạn</th>
                                                </tr>
                                                </thead>
                                                <tbody>

                                                <tr ng-repeat="contract in details track by $index">
                                                    <td class="text-center text-bold" >
                                                        <% $index + 1 %>
                                                    </td>
                                                    <td class="text-left v-align-middle">
                                                        <div ng-bind-html="trustAsHtml(getContractLink(contract))"></div>
                                                    </td>
                                                    <td class="text-left v-align-middle"><% contract.customer_name %></td>
                                                    <td class="text-right v-align-middle"><% contract.commission_sale | number:0 %></td>
                                                    <td class="text-right v-align-middle"><% contract.diff_employee_amount | number:0 %></td>
                                                    <td class="text-right v-align-middle"><% contract.commission_quarter_estimate | number:0 %></td>
                                                    <td class="text-right v-align-middle"><% contract.commission_quater_real | number:0 %></td>
                                                    <td class="text-right v-align-middle"><% contract.total | number:0 %></td>
                                                    <td class="text-right v-align-middle"><% contract.overdue | number:0 %></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="text-right">
                                            <ul uib-pagination ng-change="pageChangedDetail()" total-items="total_detail_items" ng-model="current.detail.page" max-size="10"
                                                class="pagination-sm" boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›" first-text="«" last-text="»">
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>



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
    <script>
        let permissions = @json($permissions);
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Contract', function($scope) {
            $scope.loading = {};
            $scope.current = {page: 1, detail: {page: 1}};
            $scope.total_items = 0;
            $scope.per_page = 10;
            $scope.data = [];
            $scope.years = @json(\App\Model\Common\Company::getYears());
            $scope.months = @json(\App\Model\Common\Company::getMonths());
            $scope.expand = true;
            $scope.form = {
                company_id: '',
                department_id: '',
                part_id: '',
                employee_id: '',
                contract_code: '',
                year: '',
                month: '',
                date_from: '',
                date_to: '',
                period: '',
                money: '',
            };

            $scope.formDetail = {};

            $scope.errors = {};
            $scope.configs = @json(\App\Model\Common\Company::getAllPeriods());

            $scope.changePeriod = function () {
                let objIndex = $scope.periods.findIndex(val => val.period == $scope.form.period);
                let period = $scope.periods[objIndex];
                $scope.form.date_from = period ? period.date_from  : '';
                $scope.form.date_to = period ? period.date_to : "";

            }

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

            $scope.removeRangeTime = () => {
                $scope.form.date_from = '';
                $scope.form.date_to = '';
            }

            function reformatDateString(s) {
                var b = s.split(/\D/);
                return b.reverse().join('-');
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

            @include('partials.common-js.company-department-filter-singer-js')
                $scope.paramsToQueryString = (obj) => {
                let str = [];
                for (let p in obj)
                    if (obj.hasOwnProperty(p)) {
                        str.push(encodeURIComponent(p) + "=" + encodeURIComponent(obj[p]));
                    }
                return str.join("&");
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

            $scope.onClear = function () {
                for (const item in $scope.form) {
                    $scope.form[item] = '';
                }
                $('.select2').trigger('change');
                $('.select2-customers-all').trigger('change');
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
                    url: "{{ route('report.commissionQuarterSearchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                        date_from: moment($scope.form.date_from, 'DD/MM/YYYY').format('YYYY-MM-DD'),
                        date_to: moment($scope.form.date_to, 'DD/MM/YYYY').format('YYYY-MM-DD'),
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                    },
                    success: function(response) {
                        if (response.success ) {
                            $scope.data = response.data.data;
                            $scope.summary = response.summary;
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

            // $scope.filter(1);

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };

            $scope.pageChangedDetail = function() {
                $scope.filterDetail($scope.current.page);
            };

            $scope.filterDetail = function(page = 1, employee_id) {
                $scope.current.page = page;
                $scope.loading.searchDetail = true;

                let data = {
                    'employee_id': employee_id,
                    'date_from': moment($scope.form.date_from, 'DD/MM/YYYY').format('YYYY-MM-DD'),
                    'date_to': moment($scope.form.date_to, 'DD/MM/YYYY').format('YYYY-MM-DD'),
                    'contract_code': $scope.formDetail.contract_code,
                }

                $.ajax({
                    type: 'GET',
                    url: "{{ route('report.commissionQuarterSearchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...data,
                        per_page: $scope.per_page,
                        current_page: $scope.current.detail.page,
                        detail: 1
                    },
                    success: function(response) {
                        if (response.success ) {
                            $scope.details = response.data.data;
                            $scope.total_detail_items = response.data.total;
                            $scope.current.detail.page = response.data.current_page;
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.searchDetail = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.showDetail = function (employee_id, form) {
                $scope.filterDetail(1, employee_id);

                $scope.employee_id = employee_id;

                setTimeout(() => {
                    $("#detailModal").modal('show');
                });
            }

            $scope.parseNumber = function (number) {
                if (number != null) return Number(number);
                return null;
            }

            $scope.printURL = function() {
                let params = {
                    ...$scope.form,
                    date_from: moment($scope.form.date_from, 'DD/MM/YYYY').format('YYYY-MM-DD'),
                    date_to: moment($scope.form.date_to, 'DD/MM/YYYY').format('YYYY-MM-DD'),
                };
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                return `/admin/reports/commission-quarter/print?${$.param(params)}&per_page=99999999999999999`;
            }

            $scope.exportExcelURL = function() {
                let params = {
                    ...$scope.form,
                    date_from: moment($scope.form.date_from, 'DD/MM/YYYY').format('YYYY-MM-DD'),
                    date_to: moment($scope.form.date_to, 'DD/MM/YYYY').format('YYYY-MM-DD'),
                };
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                return `/admin/reports/commission-quarter/export?${$.param(params)}&per_page=99999999999999999`;
            }

        })
    </script>
@endsection
