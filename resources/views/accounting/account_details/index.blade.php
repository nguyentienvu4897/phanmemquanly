@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
        .select2-dropdown {
            z-index: 10000;
        }
        .basic-table {
            max-height: calc(100vh - 100px);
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
    Sổ chi tiết công nợ phải trả nhà cung cấp
@endsection
@section('content')
    <div class="row" ng-controller="AccountDetail" ng-cloak>
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
{{--                    <div class="button-tool padding-15 text-right">--}}
{{--                        <button class="btn btn-primary export-button" data-href="{{route('export.list_account_root')}}">--}}
{{--                            <i class="fa fa-file-excel-o"></i>--}}
{{--                            Xuất excel--}}
{{--                        </button>--}}
{{--                    </div>--}}
                    <div class="row search-column mb-2" data-select2-id="12">
                        @if (isset($permissions['is_all_company']) && $permissions['is_all_company'])
                            <div class="col-md-3 mb-1">
                                <select class="form-control select2" ng-model="search.company_id">
                                    <option value="">Công ty</option>
                                    <option ng-repeat="acc in companies track by $index" ng-selected="search.company_id == acc.id" ng-value="acc.id">
                                        <% acc.name %>
                                    </option>
                                </select>
                            </div>
                        @endif
                        <div class="col-md-3 mb-1">
                            <select class="form-control select2"  ng-model="search.account_id">
                                <option value="">Chọn tài khoản</option>
                                <option ng-repeat="acc in accounts track by $index" ng-value="acc.id">
                                    <% acc.name %>
                                </option>
                            </select>
                            <span class="text-danger">
                                <% errors.account_id %>
                            </span>
                        </div>
                        <div class="col-md-3 mb-1">
                            <select class="form-control select2" ng-model="search.supplier_id">
                                <option value="">Chọn nhà cung cấp</option>
                                <option ng-repeat="sup in suppliers" ng-value="sup.id">
                                    <% sup.name %>
                                </option>
                            </select>
                            <span class="text-danger">
                                <% errors.supplier_id %>
                            </span>
                        </div>
                        <div class="col-md-3 mb-1">
                            <input type="text" class="form-control date" placeholder="Chọn ngày bắt đầu" ng-model="search.date_from" />
                            <span class="text-danger">
                                <% errors.date_from %>
                            </span>
                        </div>
                        <div class="col-md-3 mb-1">
                            <input type="text" class="form-control date" placeholder="Chọn ngày kết thúc" ng-model="search.date_to" />
                            <span class="text-danger">
                                <% errors.date_to %>
                            </span>
                        </div>
                        <div class="col-md-3 mb-1">
                            <select class="form-control select2" ng-model="search.account_ref_id">
                                <option value="">Chọn tài khoản đối ứng</option>
                                <option ng-repeat="acc in accounts track by $index" ng-value="acc.id">
                                    <% acc.name %>
                                </option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-1">
                            <input type="text" class="form-control" placeholder="Đơn hàng/Hợp đồng" ng-model="search.contract_code" />
                        </div>
                        <div class="col-md-3 mb-1">
                            <input type="text" class="form-control" placeholder="Số chứng từ" ng-model="search.invoice" />
                        </div>
                        <div class="col-md-3 mb-1">
                            <select class="form-control select2" ng-model="search.employee_id">
                                <option value="">Chọn nhân viên</option>
                                <option ng-repeat="acc in employees track by $index" ng-value="acc.id">
                                    <% acc.name %>
                                </option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-1">
                            <select class="form-control select2" ng-model="search.currency_id">
                                <option value="1">VNĐ</option>
                                <option value="Currency">Ngoại tệ</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-1">
                            <input type="text" class="form-control" data-type="currency" placeholder="Số tiền từ" ng-model="search.money_from" />
                        </div>
                        <div class="col-md-3 mb-1">
                            <input type="text" class="form-control" data-type="currency" placeholder="Số tiền đến" ng-model="search.money_to" />
                        </div>
                        <div class="col-md-3 mb-1">
                            <button class="btn btn-primary search-button mr-1" ng-click="onSubmit()"><i class="fa fa-search"></i></button>
                            <button class="btn btn-success refresh-button mr-1" ng-click="onClear()"><i class="fa fa-refresh"></i></button>
                        </div>
                    </div>
                    <div class="table-responsive basic-table">
                        <table class="table table-bordered no-more-tables table-head-border table-striped">
                            <thead>
                            <tr ng-if="search.currency_id == 1">
                                <th rowspan="2">STT</th>
                                <th rowspan="2">Đơn hàng/Hợp đồng</th>
                                <th rowspan="2">Ngày hạch toán</th>
                                <th rowspan="2">Số chứng từ</th>
                                {{-- <th rowspan="2">Số tờ khai</th> --}}
                                <th rowspan="2">Nhân viên</th>
                                <th rowspan="2">Phòng ban</th>
                                <th rowspan="2">Ghi chú</th>
                                <th rowspan="2">Phát sinh nợ</th>
                                <th rowspan="2">Phát sinh có</th>
                                <th colspan="2">Tài khoản đối ứng</th>
                            </tr>
                            <tr ng-if="search.currency_id != 1">
                                <th rowspan="2">STT</th>
                                <th rowspan="2">Đơn hàng/Hợp đồng</th>
                                <th rowspan="2">Ngày hạch toán</th>
                                <th rowspan="2">Số chứng từ</th>
                                {{-- <th rowspan="2">Số tờ khai</th> --}}
                                <th rowspan="2">Nhân viên</th>
                                <th rowspan="2">Phòng ban</th>
                                <th rowspan="2">Ghi chú</th>
                                <th rowspan="2">Loại tiền</th>
                                <th colspan="2">Số phát sinh ngoại tệ</th>
                                <th rowspan="2">Tỷ giá</th>
                                <th colspan="2">Số phát sinh VNĐ</th>
                                <th colspan="2">Tài khoản đối ứng</th>
                            </tr>
                            <tr ng-if="search.currency_id == 1">
                                <th>Tài khoản</th>
                                <th>Tên tài khoản</th>
                            </tr>

                            <tr ng-if="search.currency_id != 1">
                                <th>Nợ</th>
                                <th>Có</th>
                                <th>Nợ</th>
                                <th>Có</th>
                                <th>Tài khoản</th>
                                <th>Tên tài khoản</th>
                            </tr>
                            </thead>
                            <tbody>

                            <tr ng-if="!loading && data.length" ng-repeat="detail in data track by $index">
                                <td><% $index + 1 %></td>
                                <td>
                                    <span ng-bind-html="trustAsHtml(detail.contractable.link)"
                                          ng-if="detail.contractable.link"></span>
                                        <span ng-if="!detail.contractable.link"> - </span>
                                    </td>
                                <td><span><% getDateAccounting(detail) %></span></td>
                                <td>
                                    <span ng-bind-html="trustAsHtml(detail.invoiceable_link)"></span>
                                </td>
                                {{-- <td></td> --}}
                                <!-- Nhân viên -->
                                <td><% detail.contractable ? detail.contractable.employee_create.info.fullname : '' %></td>
                                <!-- Phòng ban -->
                                <td><% detail.contractable ? detail.contractable.employee_create.info.department.name : '' %></td>
                                <td></td>
                                <!-- Loại tiền tệ -->
                                <td ng-if="search.currency_id != 1"><% detail.currency.name %></td>
                                <!-- Phát sinh ngoại tệ - nợ -->
                                <td ng-if="search.currency_id != 1" class="text-right">
                                    <% detail.type == 1 && detail.currency_id != 1 ? (detail.money_value | number ) : '-' %>
                                </td>
                                <!-- Phát sinh ngoại tệ - có -->
                                <td ng-if="search.currency_id != 1" class="text-right">
                                    <% detail.type == 2 && detail.currency_id != 1 ? (detail.money_value | number ) : '-' %>
                                </td>
                                <!-- Tỷ giá -->
                                <td ng-if="search.currency_id != 1" class="text-center"><% detail.exchange_rate | number  %></td>
                                <!-- Phát sinh VND 0 - nợ -->
                                <td class="text-right"><% detail.type == 1 ? (detail.money_value_exchange | number ) : '-'%></td>
                                <!-- Phát sinh VND 0 - có -->
                                <td class="text-right"><% detail.type == 2 ? (detail.money_value_exchange | number ) : '-'%></td>
                                <!-- Tài khoản đối ứng -->
                                <td>
                                    <span ng-repeat="ref in detail.refs track by $index">
                                        <% ref.identify_number %> <span ng-if="detail.refs.length - 1 != $index">,</span>
                                    </span>
                                </td>
                                <td>
                                    <span ng-repeat="ref in detail.refs track by $index">
                                        <% ref.name %> <span ng-if="detail.refs.length - 1 != $index">,</span>
                                    </span>
                                </td>
                            </tr>


                            </tbody>
                            <tbody class="fix-footer">
                            <tr>
                                <td colspan="7" class="text-right"><b>Số dư đầu kỳ</b></td>
                                <td ng-if="search.currency_id != 1"></td>
                                <td ng-if="search.currency_id != 1"><b><% dept_begin > 0 ? (dept_begin | makePositive | number ) : '-' %></b></td>
                                <td ng-if="search.currency_id != 1"><b><% dept_begin < 0 ? (dept_begin | makePositive | number ) : '-' %></b></td>
                                <td ng-if="search.currency_id != 1"></td>
                                <td class="text-right"><b><% dept_begin_exchange > 0 ? (dept_begin_exchange | makePositive | number ) : '-' %></b></td>
                                <td class="text-right"><b><% dept_begin_exchange < 0 ? (dept_begin_exchange | makePositive | number ) : '-' %></b></td>
                                <td colspan="2"></td>
                            </tr>
                            <tr ng-if="search.currency_id == 1">
                                <td colspan="7" class="text-right"><b>Tổng phát sinh nợ</b></td>
                                <td class="text-right"><b><% total_dept_amount ? (total_dept_amount | number ) : '-' %></b></td>
                                <td class="text-right">-</td>
                                <td colspan="2"></td>
                            </tr>

                            <tr ng-if="search.currency_id == 1">
                                <td colspan="7" class="text-right"><b>Tổng phát sinh có</b></td>
                                <td class="text-right">-</td>
                                <td class="text-right"><b><% total_has_amount ? (total_has_amount | number ) : '-' %></b></td>
                                <td colspan="2"></td>
                            </tr>
                            <!-- Chi tiết tổng phát sinh nợ với từng tiền tệ -->
                            <tr ng-repeat="d in total_dept track by $index" ng-if="search.currency_id != 1">
                                <td colspan="7" class="text-right">
                                    <b>Tổng phát sinh nợ</b>
                                </td>
                                <td><% d.currency_name %></td>
                                <td class="text-right">
                                    <b><% d.total_money && d.currency_id != 1 ? (d.total_money | number ) : '-' %></b></td>
                                <td class="text-right">-</td>
                                <td></td>
                                <td class="text-right">
                                    <b><% d.total_money_exchange ? (d.total_money_exchange | number ) : '-' %></b></td>
                                <td class="text-right">-</td>
                                <td colspan="2"></td>
                            </tr>
                            <!-- Chi tiết tổng phát sinh có với từng tiền tệ -->
                            <tr ng-repeat="d in total_has track by $index" ng-if="search.currency_id != 1">
                                <td colspan="7" class="text-right">
                                    <b>Tổng phát sinh có</b>
                                </td>
                                <td><% d.currency_name %></td>
                                <td class="text-right">-</td>
                                <td class="text-right">
                                    <b><% d.total_money && d.currency_id != 1 ? (d.total_money | number ) : '-' %></b></td>
                                <td></td>
                                <td class="text-right">-</td>
                                <td class="text-right"><b><% d.total_money_exchange ? (d.total_money_exchange | number ) : '-' %></b></td>
                                <td colspan="2"></td>
                            </tr>
                            <tr>
                                <td colspan="7" class="text-right"><b>Số dư cuối kỳ</b></td>
                                <td class="text-right" ng-if="search.currency_id != 1"></td>
                                <td class="text-right" ng-if="search.currency_id != 1"><b><% dept_finish > 0 ? (dept_finish | makePositive | number ) : '-' %></b></td>
                                <td class="text-right" ng-if="search.currency_id != 1"><b><% dept_finish < 0 ? (dept_finish | makePositive | number ) : '-' %></b></td>
                                <td class="text-right" ng-if="search.currency_id != 1"></td>
                                <td class="text-right"><b><% dept_finish_exchange > 0 ? (dept_finish_exchange | makePositive | number ) : '-' %></b></td>
                                <td class="text-right"><b><% dept_finish_exchange < 0 ? (dept_finish_exchange | makePositive | number ) : '-' %></b></td>
                                <td colspan="2"></td>
                            </tr>
                            <tr ng-if="loading">
                                <td colspan="15"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                            </tr>
                            <tr ng-if="!loading && (!data || !data.length)">
                                <td colspan="15">Chưa có dữ liệu</td>
                            </tr>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script>
        let ACCOUNTS = @json(\App\Model\Accounting\Account::getForSelect(1));
        let TYPE_MONEYS = @json(\App\Model\Accounting\Currency::getForSelect());
        let SUPPLIERS = @json(\App\Model\Sale\Supplier::getForSelect());
        app.controller('AccountDetail', function ($scope, $sce) {
            $scope.accounts = ACCOUNTS;
            $scope.type_moneys = TYPE_MONEYS;
            $scope.employees = EMPLOYEES;
            $scope.suppliers = SUPPLIERS;
            $scope.companies = @json(\App\Model\Common\Company::getForSelect());
            $scope.customers = [];
            $scope.data = [];
            $scope.dept_begin = 0;
            $scope.dept_begin_exchange = 0;
            $scope.dept_finish = 0;
            $scope.dept_finish_exchange = 0;
            $scope.search = {
                account_id: '',
                supplier_id: '',
                contract_code: '',
                date_from: '',
                date_to: '',
                account_ref_id: '',
                invoice: '',
                employee_id: '',
                department_id: '',
                company_id: '',
                money_from: '',
                money_to: '',
                currency_id: 1,
            };
            $scope.errors = {};
            $scope.total_dept = [];
            $scope.total_has = [];
            $scope.total_dept_amount = 0;
            $scope.total_has_amount = 0;

            $scope.get_total_dept = () => {
                $scope.total_dept = [];
                $scope.total_dept_amount = 0;
                $scope.data.forEach(function (item) {
                    if (item.type == 1) {
                        let indexObj = $scope.total_dept.findIndex(obj => obj.currency_id == item.currency_id);
                        if (indexObj !== -1) {
                            $scope.total_dept[indexObj].total_money += parseFloat(item.money_value);
                            $scope.total_dept[indexObj].total_money_exchange += parseFloat(item.money_value_exchange)
                        } else {
                            $scope.total_dept.push({
                                currency_id: item.currency_id,
                                currency_name: item.currency.name,
                                total_money: parseFloat(item.money_value),
                                total_money_exchange: parseFloat(item.money_value_exchange)
                            });
                        }
                        $scope.total_dept_amount += parseFloat(item.money_value_exchange);
                    }
                });
            }

            $scope.get_total_has = () => {
                $scope.total_has = [];
                $scope.total_has_amount = 0;
                $scope.data.forEach(function (item) {
                    if (item.type == 2) {
                        let indexObj = $scope.total_has.findIndex(obj => obj.currency_id == item.currency_id);
                        if (indexObj !== -1) {
                            $scope.total_has[indexObj].total_money += parseFloat(item.money_value);
                            $scope.total_has[indexObj].total_money_exchange += parseFloat(item.money_value_exchange)
                        } else {
                            $scope.total_has.push({
                                currency_id: item.currency_id,
                                currency_name: item.currency.name,
                                total_money: parseFloat(item.money_value),
                                total_money_exchange: parseFloat(item.money_value_exchange)
                            });
                        }
                        $scope.total_has_amount += parseFloat(item.money_value_exchange);
                    }

                });
            }

            $scope.get_dept_finish_exchange = () => {
                let dept = 0;
                let has = 0;
                $scope.data.forEach(function (item) {
                    if (item.type == 1) {
                        dept += parseFloat(item.money_value_exchange);
                    } else {
                        has += parseFloat(item.money_value_exchange);
                    }
                });
                $scope.dept_finish_exchange = $scope.dept_begin_exchange + parseFloat(dept) - parseFloat(has);
                console.log($scope.dept_finish_exchange);
            }
            $scope.get_dept_finish = () => {
                let dept = 0;
                let has = 0;
                $scope.data.forEach(function (item) {
                    if (item.type == 1) {
                        dept += parseFloat(item.money_value);
                    } else {
                        has += parseFloat(item.money_value);
                    }
                });
                $scope.dept_finish = $scope.dept_begin + parseFloat(dept) - parseFloat(has);
            }

            $scope.checkConditionSearch = () => {
                $scope.errors = {};
                let status = true;
                let search_requires = ['account_id', 'supplier_id', 'date_from', 'date_to'];
                search_requires.forEach(function (item) {
                    if (!$scope.search[item]) {
                        $scope.errors[item] = 'Bắt buộc chọn';
                        status = false;
                    }
                })
                return status;
            }

            $scope.trustAsHtml = function (html) {
                html = ("" + html).replace(/<a\s+href=/gi, '<a target="_blank" href=')
                return $sce.trustAsHtml(html);
            };

            $scope.getDateAccounting = function (detail) {
                if (detail.invoiceable) {
                    if (detail.invoiceable.date_accounting) {
                        return detail.invoiceable.date_accounting;
                    } else if (detail.invoiceable.approved_time) {
                        return formatDate(detail.invoiceable.approved_time, "YYYY-MM-DD", "DD/MM/YYYY");
                    } else if (detail.invoiceable.approved_at) {
                        return formatDate(detail.invoiceable.approved_at, "YYYY-MM-DD", "DD/MM/YYYY");
                    } else if (detail.invoiceable.created_at) {
                        return formatDate(detail.invoiceable.created_at, "YYYY-MM-DD", "DD/MM/YYYY");
                    }
                } else {
                    return '-';
                }
            };

            function formatDate(date, from, to) {
                if (!date) return null;
                return moment(date, from).format(to);
            }

            $scope.onSubmit = () => {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                $scope.loading = true;
                $scope.$applyAsync();
                $.ajax({
                    url: "{{route('account-detail.searchData')}}",
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {...$scope.search,
                        money_from: parseNumberString($scope.search.money_from),
                        money_to: parseNumberString($scope.search.money_to)
                    },
                    success: function (response) {
                        if (response.success) {
                            $scope.data = response.data;
                            $scope.dept_begin = response.dept_begin;
                            $scope.dept_begin_exchange = response.dept_begin_exchange;
                            $scope.get_total_dept();
                            $scope.get_total_has();
                            $scope.get_dept_finish_exchange();
                            $scope.get_dept_finish();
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

            $scope.onClear = () => {
                for(const item in $scope.search) {
                    $scope.search[item] = '';
                }
                $scope.errors = {};
                $('.select2').trigger('change');
                $scope.$applyAsync();
            }
        })
    </script>
@endsection
