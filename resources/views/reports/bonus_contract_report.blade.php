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
    BÁO CÁO THƯỞNG THEO HỢP ĐỒNG
@endsection

@section('content')
    <div ng-controller="Contract">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin chung</h4>
                        <div class="card-header-right">
                            <i class="fa fa-chevron-up" data-toggle="collapse" href="#filter" aria-expanded="true"></i>
                        </div>
                    </div>
                    <div class="card-block collapse show" id="filter">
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

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hợp đồng</label>
                                    <input class="form-control" ng-model="form.contract_code">
                                </div>
                            </div>

                            <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Khách hàng</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Khách hàng..."
                                        value="<% form.customer_fullname %>" disabled>
                                    <span class="input-group-btn">
                                        <button class="btn btn-default" type="button" ng-click="clearCustomerId()">
                                            <i class="fa fa-remove"></i>
                                        </button>
                                    </span>
                                    <span class="input-group-btn">
                                        <button class="btn btn-info" type="button"  ng-click="addCustomers()">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>


                        </div>
                        <hr>
                        <div class="text-right">
                            <button class="btn btn-primary" ng-click="filter(1)"  ng-disabled="loading.search || !(form.date_to && form.date_from)">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                                Lọc
                            </button>
                            <button class="btn btn-success refresh-button mr-1" ng-click="clear()" ng-disabled="loading.search"><i class="fa fa-refresh"></i></button>
                            <a href="<% (!loading.search && data && data.length) ? printURL() : 'javascript:void(0)' %>" target="_blank" class="btn btn-primary text-light" ng-disabled="loading.search  || !(data && data.length)">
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
                        <div class="basic-table">
                            <table class="table table-condensed table-bordered table-head-border table-striped">
                                <thead class="sticky-thead">
                                <tr>
                                    <th>STT</th>
                                    <th class="space-normal">Hợp đồng</th>
                                    <th class="space-normal" style="min-width:100px;">Khách hàng</th>
                                    <th class="space-normal">Phòng ban</th>
                                    <th class="space-normal" ng-click="sortTable('diff_employee')">
                                    Thưởng thực hiện hợp đồng  <i ng-if="sortColumn == 'diff_employee'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
                                    <i ng-if="sortColumn != 'diff_employee'" class="fa fa-sort" aria-hidden="true"></i></th>
                                    <th class="space-normal" ng-click="sortTable('commission_month')">
                                        Thưởng năng suất tháng <i ng-if="sortColumn == 'commission_month'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
                                    <i ng-if="sortColumn != 'commission_month'" class="fa fa-sort" aria-hidden="true"></i></th>
                                    <th class="space-normal" ng-click="sortTable('commission_quarter')">
                                    Thưởng năng suất quý <i ng-if="sortColumn == 'commission_quarter'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
                                    <i ng-if="sortColumn != 'commission_quarter'" class="fa fa-sort" aria-hidden="true"></i></th>
                                    <th class="space-normal" ng-click="sortTable('commission_transport')">
                                    Tiền vận chuyển còn lại <i ng-if="sortColumn == 'commission_transport'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
                                    <i ng-if="sortColumn != 'commission_transport'" class="fa fa-sort" aria-hidden="true"></i> </th>
                                    <th class="space-normal" ng-click="sortTable('total')">Tổng cộng
                                    <i ng-if="sortColumn == 'total'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
                                    <i ng-if="sortColumn != 'total'" class="fa fa-sort" aria-hidden="true"></i>
                                    </th>
                                    <th class="space-normal"  ng-click="sortTable('commission_sale')">Doanh số tiêu chuẩn
                                    <i ng-if="sortColumn == 'commission_sale'" class="fa" ng-class="sortOrder === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc'" aria-hidden="true"></i>
                                    <i ng-if="sortColumn != 'commission_sale'" class="fa fa-sort" aria-hidden="true"></i>
                                    </th>
                                </tr>
                                <tr class="text-bold-small">
                                    <th colspan="4" class="text-center v-align-middle">Tổng cộng</th>
                                    <th class="text-right v-align-middle"><% total.diff_employee | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total.commission_month | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total.commission_quarter | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total.commission_transport | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total.total | number:0  %></th>
                                    <th class="text-right v-align-middle"><% total.commission_sale | number:0 %></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat-start="(ck, contract) in data track by $index">
                                    <td class="text-left v-align-middle"><b><% (current.page - 1) * per_page + $index + 1 %></b></td>
                                    <td class="text-left v-align-middle">
                                        <a ng-if="contract.type == 1" href="/admin/sale/firm-contracts/<% contract.contractable_id %>" target="_blank">
                                        <% contract.contractable_code %>
                                        </a>
                                        <a ng-if="contract.type == 2" href="/admin/customer-care/warranty_repair_contracts/<% contract.contractable_id %>/show" target="_blank">
                                        <% contract.contractable_code %>
                                        </a>
                                    </td>
                                    <td class="text-left v-align-middle" style="width: 40% !important;"><b><% contract.customer_code %> - <% contract.customer_name %></b></td>
                                    <td class="text-left v-align-middle"><b><% contract.name %></b></td>
                                    <td class="text-right v-align-middle"><b><% contract.diff_employee != 0 ? (contract.diff_employee | number:0) : '-' %></b></td>
                                    <td class="text-right v-align-middle"><b><% contract.commission_month != 0 ? (contract.commission_month | number:0) : '-' %></b></td>
                                    <td class="text-right v-align-middle"><b><% contract.commission_quarter != 0 ? (contract.commission_quarter | number:0) : '-' %></b></td>
                                    <td class="text-right v-align-middle"><b><% contract.commission_transport != 0 ? (contract.commission_transport | number:0) : '-' %> </b></td>
                                    <td class="text-right v-align-middle"><b><% contract.total != 0 ? (contract.total | number:0) : '-' %></b></td>
                                    <td class="text-right v-align-middle"><b><% contract.commission_sale != 0 ? (contract.commission_sale | number:0) : '-' %></b></td>
                                </tr>
                                    <tr ng-if="!loading.search && data && data.length" ng-repeat="(ek, e) in contract.employee_dt">
                                        <td class="text-left v-align-middle"><% (current.page - 1) * per_page + (ck + 1) +'.'+ (ek + 1) %></td>
                                        <td class="text-left v-align-middle">
                                            <% e.fullname %>
                                        </td>
                                        <td class="text-left v-align-middle">

                                        </td>
                                        <td class="text-left v-align-middle">
                                            <% e.name %>
                                        </td>
                                        <td class="text-right v-align-middle"><% e.diff_employee != 0 ? (e.diff_employee | number:0) : '-' %></td>
                                        <td class="text-right v-align-middle"><% e.commission_month != 0 ? (e.commission_month | number:0) : '-' %></td>
                                        <td class="text-right v-align-middle"><% e.commission_quarter != 0 ? (e.commission_quarter | number:0) : '-' %></td>
                                        <td class="text-right v-align-middle"><% e.commission_transport != 0 ? (e.commission_transport | number:0) : '-' %></td>
                                        <td class="text-right v-align-middle"><% e.total != 0 ? (e.total | number:0) : '-' %></td>
                                        <td class="text-right v-align-middle"><% e.commission_sale != 0 ? (e.commission_sale | number:0) : '-' %></td>
                                    </tr>
                                <tr ng-repeat-end></tr>


                                <tr ng-if="loading.search">
                                    <td colspan="10"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!data || !data.length)">
                                    <td colspan="10">Chưa có dữ liệu</td>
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
        @include('partials.modals.searchCustomer')
        @include('partials.modals.searchEmployee')
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    @include('partials.classes.reports.BonusBusinessContractReport')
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
                customer_id: '',
                customer_fullname: '',
                employee_id: '',
                contract_code: '',
                date_from: '',
                date_to: '',
                money: ''
            };
            $scope.sortColumn = '';
            $scope.sortOrder = 'desc';
            $scope.errors = {};

            @include('partials.common-js.company-department-filter-singer-js')

            $scope.sortTable = function(column) {
                if ($scope.sortColumn === column) {
                    // Đảo ngược thứ tự sắp xếp nếu cùng cột đã được sắp xếp trước đó
                    $scope.sortOrder = $scope.sortOrder === 'asc' ? 'desc' : 'asc';
                } else {
                    // Sắp xếp theo cột mới
                    $scope.sortColumn = column;
                    $scope.sortOrder = 'asc';
                }
                $scope.filter(1);
            };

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
                    url: "{{ route('report.bonusContractReportSearchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                        sortColumn: $scope.sortColumn,
                        sortOrder: $scope.sortOrder,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                    },
                    success: function(response) {
                        if (response.success ) {
                            $scope.data = response.data.data.map(val => new BonusBusinessContractReport(val));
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
                // params.current_page =  $scope.current.page;
                // params.per_page = $scope.per_page;
                params.sortColumn = $scope.sortColumn;
                params.sortOrder = $scope.sortOrder;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                return `/admin/reports/bonus-contract-report/export?${$.param(params)}`;
            }

            $scope.printURL = function() {
                let params = $scope.form;
                // params.current_page = $scope.current.page;
                // params.per_page = $scope.per_page;
                params.sortColumn = $scope.sortColumn;
                params.sortOrder = $scope.sortOrder;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                return `/admin/reports/bonus-contract-report/print?${$.param(params)}`;
            }

            @include('partials.modals.js.locationJs')
            @include('partials.modals.js.searchCustomerJs')
            @include('partials.modals.js.searchEmployeeJs')

            $scope.setCurrent = function(customer) {
                $scope.current_customer = customer;
            }

            $scope.setCustomer = function(customer) {
                $scope.form.customer_fullname = customer.fullname;
                $scope.form.customer_id = customer.id;
            }

            $scope.clearCustomerId = function () {
                $scope.form.customer_fullname = '';
                $scope.form.customer_id = '';
            }

            $scope.clear = function () {
                $scope.form.date_to = null;
                $scope.form.date_from = null;
                $scope.form.company_id = null;
                $scope.form.department_id = null;
                $scope.form.part_id = null;
                $scope.form.employee_id = null;
                $scope.form.contract_code = null;
                $scope.form.customer_id = null;
                $scope.form.customer_fullname = null;
                setTimeout(function() {
                $('#select-company').val("").trigger('change');
                $('#select-department').val("").trigger('change');
                $('#select-part').val(null).trigger('change');
                $('#select-employee').val(null).trigger('change');
            }, 0);
            }
        })
    </script>
@endsection
