@extends('layouts.app')
@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
        .select2-dropdown {
            z-index: 10000;
        }
        .basic-table {
            max-height: calc(100vh - 50px);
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
        .fix-footer {
            position: sticky;
            bottom: 0; /* Don't forget this, required for the stickiness */
            box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.4);
            background-color: #F9FAFB;
            z-index: 3;
        }
    </style>
@endsection
@section('title')
    Sổ chi tiết công nợ nhân viên
@endsection
@section('content')
    <div class="row" ng-controller="AccountDetail" ng-cloak>
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="row">

                        @include('partials.common.company-department-filter-singer', ['object_name' => 'search', 'label' => 'disabled'])

                        <div class="col-md-3 mb-1">
                            <select id="select_account_id" class="form-control select2" ng-model="search.account_id">
                                <option value="">Chọn tài khoản</option>
                                <option ng-repeat="acc in accounts track by $index" ng-selected="search.account_id == acc.id" ng-value="acc.id">
                                    <% acc.name %>
                                </option>
                            </select>
                            <span class="text-danger">
                                <% errors.account_id %>
                            </span>
                        </div>

                        <div class="col-md-3 mb-1">
                            <input type="text" class="form-control date" placeholder="Chọn ngày bắt đầu"
                                   ng-model="search.date_from"/>
                            <span class="text-danger">
                                <% errors.date_from %>
                            </span>
                        </div>
                        <div class="col-md-3 mb-1">
                            <input type="text" class="form-control date" placeholder="Chọn ngày kết thúc"
                                   ng-model="search.date_to"/>
                            <span class="text-danger">
                                <% errors.date_to %>
                            </span>
                        </div>
                        <div class="col-md-3 mb-1">
                            <select class="form-control select2" ng-model="search.account_ref_id">
                                <option value="">Chọn tài khoản đối ứng</option>
                                <option ng-repeat="acc in account_refs track by $index" ng-value="acc.id">
                                    <% acc.name %>
                                </option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-1">
                            <input type="text" class="form-control" placeholder="Đơn hàng/Hợp đồng"
                                   ng-model="search.contract_code"/>
                        </div>
                        <div class="col-md-3 mb-1">
                            <select class="form-control select2" multiple ng-model="search.invoiceable_types" data-placeholder="Loại chứng từ">
                                <option ng-repeat="i in invoiceable_types" ng-value="i.id" ng-selected="arrayInclude(search.invoiceable_types, i.id) ">
                                    <% i.name %>
                                </option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-1">
                            <input type="text" class="form-control" placeholder="Số chứng từ"
                                   ng-model="search.invoice"/>
                        </div>
                        <div class="col-md-3 mb-1">
                            <input type="text" class="form-control" placeholder="Ghi chú"
                                   ng-model="search.note"/>
                        </div>
                        <div class="col-md-3 mb-1">
                            <select class="form-control select2" ng-model="search.currency_id">
                                <option value="">Chọn loại tiền</option>
                                <option ng-repeat="c in currencies" ng-value="c.id" ng-selected="c.id == search.currency_id">
                                    <% c.name %>
                                </option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-1">
                            <select class="form-control select2" ng-model="search.type_report">
                                <option value="1">Mẫu VNĐ</option>
                                <option value="2">Mẫu Ngoại tệ</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-1">
                            <select class="form-control select2-customers-all" ng-model="search.customer_contract_id">
                                <option value="">Chọn khách hàng</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-1">
                            <select class="form-control select2" ng-model="search.type">
                                <option value="">Chọn chỉ tiêu tìm kiếm</option>
                                <option value="1">Nợ</option>
                                <option value="2">Có</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-1">
                            <select class="form-control select2" ng-model="search.work_id">
                                <option value="">Chọn mã vụ việc</option>
                                <option ng-repeat="w in works" ng-value="w.id"><% w.name %></option>
                            </select>
                        </div>

                        <div class="col-md-3 mb-1">
                            <input type="text" class="form-control" data-type="currency" placeholder="Số tiền từ"
                                   ng-model="search.money_from"/>
                        </div>
                        <div class="col-md-3 mb-1">
                            <input type="text" class="form-control" data-type="currency" placeholder="Số tiền đến"
                                   ng-model="search.money_to"/>
                        </div>
                        <div class="col-md-3 mb-1">
                            <button class="btn btn-primary search-button mr-1" ng-click="onSubmit()"><i
                                    class="fa fa-search"></i></button>
                            <button class="btn btn-success refresh-button mr-1" ng-click="onClear()"><i
                                    class="fa fa-refresh"></i></button>

                            <button class="btn btn-primary print-button"  data-href="{{route('account-detail.listDetailDebtEmployee.print')}}"><i class ="fa fa-print"></i> In</button>

                            <button class="btn btn-primary export-button" data-href="{{route('account-detail.listDetailDebtEmployee.export')}}">
                                <i class="fa fa-file-excel-o"></i>
                                Xuất excel
                            </button>

                        </div>
                    </div>

                </div>
            </div>
            <div class="card">
                <div class="card-block">
                    <div class="table-responsive basic-table">
                        <table class="table table-bordered no-more-tables table-head-border table-striped">
                            <thead>
                            <tr ng-if="search.type_report == 1">
                                <th rowspan="2">STT</th>
                                <th rowspan="2">Đơn hàng/Hợp đồng</th>
                                <th rowspan="2">Ngày hạch toán</th>
                                <th rowspan="2">Số chứng từ</th>
                                <th rowspan="2">Nhân viên</th>
                                <th rowspan="2">Phòng ban</th>
                                <th rowspan="2" style="min-width:200px; max-width: 250px;">Ghi chú</th>
                                <th rowspan="2">Phát sinh nợ</th>
                                <th rowspan="2">Phát sinh có</th>
                                <th colspan="2">Tài khoản đối ứng</th>
                            </tr>

                            <tr ng-if="search.type_report != 1">
                                <th rowspan="2">STT</th>
                                <th rowspan="2">Đơn hàng/Hợp đồng</th>
                                <th rowspan="2">Ngày hạch toán</th>
                                <th rowspan="2">Số chứng từ</th>
                                <th rowspan="2">Nhân viên</th>
                                <th rowspan="2">Phòng ban</th>
                                <th rowspan="2" style="min-width:200px; max-width: 250px;">Ghi chú</th>
                                <th rowspan="2">Loại tiền</th>
                                <th colspan="2">Số phát sinh ngoại tệ</th>
                                <th rowspan="2">Tỷ giá</th>
                                <th colspan="2">Số phát sinh VNĐ</th>
                                <th colspan="2">Tài khoản đối ứng</th>
                            </tr>
                            <tr ng-if="search.type_report == 1">
                                <th>Tài khoản</th>
                                <th>Tên tài khoản</th>
                            </tr>

                            <tr ng-if="search.type_report != 1">
                                <th>Nợ</th>
                                <th>Có</th>
                                <th>Nợ</th>
                                <th>Có</th>
                                <th>Tài khoản</th>
                                <th>Tên tài khoản</th>
                            </tr>
                            <tr>
                                <th colspan="7" class="text-right"><b>Số dư đầu kỳ</b></th>
                                <th colspan="4" ng-if="search.type_report != 1"></th>
                                <th class="text-right"><b><% dept_begin > 0 ? (dept_begin | makePositive | number:0) : '-'  %></b></th>
                                <th class="text-right"><b><% dept_begin < 0 ? (dept_begin | makePositive | number:0) : '-' %></b></th>
                                <th colspan="2"></th>
                            </tr>

                            <tr ng-if="search.type_report == 1">
                                <th colspan="7" class="text-right"><b>Tổng phát sinh</b></th>
                                <th class="text-right"><b><% total_dept_amount != 0 ? (total_dept_amount | number:0) : '-' %></b> </th>
                                <th class="text-right"><b><% total_has_amount != 0 ? (total_has_amount | makePositive | number:0) : '-' %></b></th>
                                <th colspan="2"></th>
                            </tr>

                            <!-- Chi tiết tổng phát sinh với từng tiền tệ -->
                            <tr ng-repeat="d in total_dept track by $index" ng-if="search.type_report != 1">
                                <th colspan="7" class="text-right">
                                    <b>Tổng phát sinh</b>
                                </th>
                                <th><% d.currency_name %></th>
                                <th class="text-right">
                                    <b><% ((d.total_dept_money - d.total_has_money) > 0 && d.currency_id != 1) ? ((d.total_dept_money - d.total_has_money) | number:0) : '-' %></b>
                                </th>
                                <th class="text-right">
                                    <b><% ((d.total_dept_money - d.total_has_money) < 0 && d.currency_id != 1) ? ( (d.total_dept_money - d.total_has_money) | makePositive | number:0) : '-' %></b>
                                </th>
                                <th></th>
                                <th class="text-right">
                                    <b><% (d.total_dept_money_exchange - d.total_has_money_exchange) > 0 ? ((d.total_dept_money_exchange - d.total_has_money_exchange) | number:0) : '-' %></b>
                                </th>
                                <th class="text-right">
                                    <b><% (d.total_dept_money_exchange - d.total_has_money_exchange) < 0 ? ( (d.total_dept_money_exchange - d.total_has_money_exchange) | makePositive | number:0) : '-' %></b>
                                </th>
                                <th colspan="2"></th>
                            </tr>
                            <tr>
                                <th colspan="7" class="text-right"><b>Số dư cuối kỳ</b></th>
                                <th colspan="4" ng-if="search.type_report != 1"></th>
                                <th class="text-right"><b><% dept_finish > 0 ? (dept_finish | makePositive | number:0) : '-' %></b></th>
                                <th class="text-right"><b><% dept_finish < 0 ? (dept_finish | makePositive | number:0) : '-' %></b></th>
                                <th colspan="2"></th>
                            </tr>
                            <tr ng-if="loading">
                                <td class="text-left" colspan="13"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                            </tr>
                            <tr ng-if="!loading && (!data || !data.length)">
                                <td class="text-left" colspan="13">Chưa có dữ liệu</td>
                            </tr>
                            </thead>
                            <tbody>

                            <tr ng-if="!loading && data.length" ng-repeat="detail in data track by $index">
                                <td><% (current.page - 1) * per_page + ($index + 1) %></td>
                                <td>
                                    <span ng-bind-html="trustAsHtml(getContractLink(detail))"></span>
                                </td>
                                <!-- Ngày hạch toán -->
                                {{--                            <td><% detail.invoiceable ? ((detail.invoiceable.date_accounting || detail.invoiceable.approved_time || detail.invoiceable.approved_at || detail.invoiceable.created_at) | toDate | date:'dd/MM/yyyy') : '' %></td>--}}
                                <td><span><% getDateAccounting(detail) %></span></td>
                                <!-- Số chứng từ -->
                                <td>
                                    <span ng-bind-html="trustAsHtml(getInvoiceLink(detail))"></span>
                                </td>
                                <!-- Nhân viên -->
                                <td><% detail.employee_name %></td>
                                <!-- Phòng ban -->
                                <td><% detail.department_name %></td>
                                <!-- Ghi chú -->
                                <td style="min-width:200px; max-width: 250px; white-space: normal;"><% detail.note %></td>
                                <!-- Loại tiền tệ -->
                                <td ng-if="search.type_report != 1"><% detail.currency_name %></td>
                                <!-- Phát sinh ngoại tệ - nợ -->
                                <td ng-if="search.type_report != 1" class="text-right">
                                    <% detail.type == 1 && detail.currency_id != 1 ? (detail.money_value | number:0) : '-' %>
                                </td>
                                <!-- Phát sinh ngoại tệ - có -->
                                <td ng-if="search.type_report != 1" class="text-right">
                                    <% detail.type == 2 && detail.currency_id != 1 ? (detail.money_value | number:0) : '-' %>
                                </td>
                                <!-- Tỷ giá -->
                                <td ng-if="search.type_report != 1" class="text-center"><% detail.exchange_rate | number:0 %></td>
                                <!-- Phát sinh VND 0 - nợ -->
                                <td class="text-right"><% detail.type == 1 ? (detail.money_value_exchange | number:0) : '-'%></td>
                                <!-- Phát sinh VND 0 - có -->
                                <td class="text-right"><% detail.type == 2 ? (detail.money_value_exchange | number:0) : '-'%></td>
                                <!-- Tài khoản đối ứng -->
                                <td>
                                   <% detail.ac_ref_number %>
                                </td>
                                <td>
                                    <% detail.ac_ref_name %>
                                </td>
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
@endsection

@section('script')
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>

    <script>
        let ACCOUNTS = @json(\App\Model\Accounting\Account::getForSelect(1));
        let permissions = @json($permissions);
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('AccountDetail', function ($scope, $sce) {
            @include('partials.common-js.company-department-filter-singer-js', ['object_name' => 'search'])

            $scope.accounts = ACCOUNTS;
            $scope.invoiceable_types = @json(\App\Model\Accounting\AccountDetail::getInvoiceableTypeForSelect());
            $scope.currencies = @json(\App\Model\Accounting\Currency::getForSelect());
            $scope.account_refs = @json(\App\Model\Accounting\Account::getForSelect());
            $scope.works = @json(\App\Model\Accounting\Work::getForSelect());

            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 500;

            $scope.customers = [];
            $scope.data = [];
            $scope.dept_begin = 0;
            $scope.dept_finish = 0;
            $scope.search = {
                ...$scope.search,
                account_id: '',
                contract_code: '',
                date_from: '',
                date_to: '',
                account_ref_id: '',
                invoice: '',
                invoiceable_types: [],
                money_from: '',
                money_to: '',
                currency_id: '',
                type_report: 1,
                type: '',
                note: '',
                customer_contract_id: '',
                work_id: ''
            };
            $scope.errors = {};
            $scope.total_dept = [];
            $scope.total_has = [];
            $scope.total_dept_amount = 0;
            $scope.total_has_amount = 0;


            $scope.checkConditionSearch = () => {
                $scope.errors = {};
                let status = true;
                let search_requires = ['account_id', 'date_from', 'date_to'];
                search_requires.forEach(function (item) {
                    if (!$scope.search[item]) {
                        $scope.errors[item] = 'Bắt buộc chọn';
                        status = false;
                    }
                })
                return status;
            }

            let reload = false;
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('reload')) {
                reload = true;
            }
            let arr = {...$scope.search};
            for (const item in arr) {
                if (urlParams.get(item)) {
                    $scope.search = {...$scope.search, [item]: urlParams.get(item)}
                }
            }
            triggerSelect2();
            $('#select_account_id').trigger('change');

            $scope.onSubmit = (page = 1) => {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                $scope.current.page = page;
                $scope.loading = true;
                $scope.$applyAsync();

                $.ajax({
                    url: "{{route('account-detail.searchDataDebtEmployee')}}",
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.search,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                        money_from: parseNumberString($scope.search.money_from),
                        money_to: parseNumberString($scope.search.money_to)
                    },
                    success: function (response) {
                        if (response.success) {
                            $scope.data = response.data.data;
                            $scope.dept_begin = response.dept_begin;
                            $scope.total_dept = response.total_dept;
                            $scope.total_dept_amount = response.total_dept_amount;
                            $scope.total_has_amount = response.total_has_amount;
                            $scope.dept_finish = response.debt_finish;
                            $scope.total_items = response.data.total;
                            $scope.current.page = response.data.current_page;
                            toastr.success(response.message);
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.loading = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.pageChanged = function() {
                $scope.onSubmit($scope.current.page);
            };


            $scope.onClear = () => {
                for (const item in $scope.search) {
                    $scope.search[item] = '';
                }
                $scope.errors = {};
                $('.select2').trigger('change');
                $('.select2-customers').trigger('change');
                $scope.$applyAsync();
            }

            $scope.trustAsHtml = function (html) {
                html = ("" + html).replace(/<a\s+href=/gi, '<a target="_blank" href=')
                return $sce.trustAsHtml(html);
            };

            $scope.getContractLink = function (contract) {
                if (contract.contractable_type == 'App\\Model\\Sale\\Firm\\Contract\\FirmContract') {
                    return `<a target="_blank" href="/admin/sale/firm-contracts/${contract.contractable_id}">${contract.contractable_code}</a>`;
                }
                if (contract.contractable_type == 'App\\Model\\Customers\\WrServiceContract') {
                    return `<a target="_blank" href="/admin/customer-care/warranty_repair_contracts/${contract.contractable_id}/show">${contract.contractable_code}</a>`;
                }
                return '';
            }

            $scope.getInvoiceLink = (contract) => {
                let link = '';
                if (contract.invoiceable_type == @json(\App\Model\Warehouse\ProductExport::class)) {
                    link = '/admin/warehouse/product_exports/' + contract.invoiceable_id + '/show';
                } else if (contract.invoiceable_type == @json(\App\Model\Warehouse\ProductImport::class)) {
                    link = '/admin/warehouse/product_imports/' + contract.invoiceable_id + '/show';
                } else if (contract.invoiceable_type == @json(\App\Model\IncomeExpenditure\BillIncome::class)) {
                    link = '/admin/income-expenditure/bill_incomes/' + contract.invoiceable_id + '/show';
                } else if (contract.invoiceable_type == @json(\App\Model\IncomeExpenditure\BillPaymentAuthorization::class)) {
                    link = '/admin/income-expenditure/bill_payment_authorizations/' + contract.invoiceable_id + '/show';
                } else if (contract.invoiceable_type == @json(\App\Model\IncomeExpenditure\BillIncomeReport::class)) {
                    link = '/admin/income-expenditure/bill_income_reports/' + contract.invoiceable_id + '/show';
                } else if (contract.invoiceable_type == @json(\App\Model\Warehouse\BorrowSell::class)) {
                    link = '/admin/warehouse/borrow_sells/' + contract.invoiceable_id + '/show';
                } else if (contract.invoiceable_type == @json(\App\Model\IncomeExpenditure\BillAdjustDept::class)) {
                    link = '/admin/income-expenditure/bill_adjust_dept/' + contract.invoiceable_id + '/show';
                } else if (contract.invoiceable_type == @json(\App\Model\IncomeExpenditure\BillPayment::class)) {
                    link = '/admin/income-expenditure/bill_payments/' + contract.invoiceable_id + '/show';
                } else if (contract.invoiceable_type == @json(\App\Model\Customers\WrAccountingService::class)) {
                    link = '/admin/customer-care/wr_accounting_services/' + contract.invoiceable_id + '/show';
                } else if (contract.invoiceable_type == @json(\App\Model\Sale\SettlementContract::class)) {
                    link = '/admin/sale/settlement_contracts/' + contract.invoiceable_id + '/show';
                }
                return `<a target="_blank" href="${link}">${contract.invoiceable_code}</a>`;
            }


            $scope.getDateAccounting = function (detail) {
                if (detail.invoiceable_date_accounting) {
                    return formatDate(detail.invoiceable_date_accounting, "YYYY-MM-DD", "DD/MM/YYYY");
                } else {
                    return '-';
                }
            };

            function formatDate(date, from, to) {
                if (!date) return null;
                return moment(date, from).format(to);
            }

            $(document).on('click', '.export-button', function (event) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.location.href = $(this).data('href') + "?" + $.param($scope.search);
            })


            $(document).on('click', '.print-button', function (event) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.open($(this).data('href') + "?" + $.param($scope.search), "_blank");
            })

            if  (reload) {
                $scope.onSubmit();
                reload = false;
            }

        })
    </script>
    @include('partials.confirm')
@endsection
