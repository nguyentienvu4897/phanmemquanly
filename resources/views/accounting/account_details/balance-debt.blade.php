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
    </style>
@endsection
@section('title')
    Bảng cân đối phát sinh công nợ
@endsection
@section('content')
    <div class="row" ng-controller="AccountDetail" ng-cloak>
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="row search-column mb-2" data-select2-id="12">

                        @include('partials.common.company-department-filter-singer', ['object_name' => 'search', 'label' => 'disabled'])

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
                            <select class="form-control select2-customers-all" ng-model="search.customer_id">
                                <option value="">Chọn khách hàng</option>
                            </select>
                            <span class="text-danger">
                                <% errors.customer_id %>
                            </span>
                        </div>
{{--                        <div class="col-md-3 mb-1">--}}
{{--                            <select class="form-control select2" ng-model="search.supplier_id">--}}
{{--                                <option value="">Chọn nhà cung cấp</option>--}}
{{--                                <option ng-repeat="acc in suppliers track by $index" ng-value="acc.id">--}}
{{--                                    <% acc.name %>--}}
{{--                                </option>--}}
{{--                            </select>--}}
{{--                        </div>--}}
                        <div class="col-md-3 mb-1">
                            <select class="form-control select2" ng-model="search.currency_id">
                                <option value="1">VNĐ</option>
                                <option value="">Ngoại tệ</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-1">
                            <select class="form-control select2" ng-model="search.filter_money_by">
                                <option value="" >Chỉ tiêu</option>
                                <option value="1" ng-selected="search.filter_money_by == 1">Dư nợ đầu kỳ</option>
                                <option value="2" ng-selected="search.filter_money_by == 2">Dư có đầu kỳ</option>
                                <option value="3" ng-selected="search.filter_money_by == 3">Phát sinh nợ</option>
                                <option value="4" ng-selected="search.filter_money_by == 4">Phát sinh có</option>
                                <option value="5" ng-selected="search.filter_money_by == 5">Dư nợ cuối kì</option>
                                <option value="6" ng-selected="search.filter_money_by == 6">Dư có cuối kì</option>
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
                            <button class="btn btn-primary print-button"><i class ="fa fa-print"></i> In</button>
                            <button class="btn btn-primary export-button"><i class="fa fa-file-excel-o"></i> Xuất excel</button>
                        </div>
                    </div>
                    <div class="table-responsive basic-table">
                        <table class="table table-hover table-condensed table-bordered table-head-border no-footer">
                            <thead>
                            <tr>
                                <th rowspan="3">STT</th>
                                <th rowspan="3">Mã KH/NCC</th>
                                <th rowspan="3" style="white-space: normal; width: 20%">Tên KH/NCC</th>
                                <th rowspan="3">Loại tiền</th>
                                <th colspan="6" ng-if="search.currency_id != 1">Nguyên tệ</th>
                                <th colspan="6">VND</th>
                            </tr>
                            <tr>
                                <th colspan="2" ng-if="search.currency_id != 1">Số dư đầu kỳ</th>
                                <th colspan="2" ng-if="search.currency_id != 1">Phát sinh trong kỳ</th>
                                <th colspan="2" ng-if="search.currency_id != 1">Số dư cuối kỳ</th>
                                <th colspan="2">Số dư đầu kỳ</th>
                                <th colspan="2">Phát sinh trong kỳ</th>
                                <th colspan="2">Số dư cuối kỳ</th>
                            </tr>
                            <tr>
                                <th ng-if="search.currency_id != 1">Nợ</th>
                                <th ng-if="search.currency_id != 1">Có</th>
                                <th ng-if="search.currency_id != 1">Nợ</th>
                                <th ng-if="search.currency_id != 1">Có</th>
                                <th ng-if="search.currency_id != 1">Nợ</th>
                                <th ng-if="search.currency_id != 1">Có</th>
                                <th>Nợ</th>
                                <th>Có</th>
                                <th>Nợ</th>
                                <th>Có</th>
                                <th>Nợ</th>
                                <th>Có</th>
                            </tr>
                            </thead>
                            <tbody>

                            <tr ng-if="!loading && data.length" ng-repeat="detail in data track by $index">
                                <td><% $index + 1 %></td>
                                <td><a href="{{ route('account-detail.index') }}?type=customer&reload=1&<% stringParams %>&customer_id=<% detail.customer_id %>" target="_blank"><% detail.customer ? detail.customer.code : '' %></a></td>
                                <td style="white-space: normal; width: 20%"><% detail.customer ? detail.customer.fullname : '' %></td>
                                <td class="text-center"><% detail.currency.name %></td>
                                {{-- nguyen te--}}
                                {{-- no dau ky--}}
                                <td class="text-right" ng-if="search.currency_id != 1"><% (detail.remain_debt_begin > 0 && detail.currency_id != 1) ? (detail.remain_debt_begin | makePositive | number:0) : '-' %></td>
                                {{-- co dau ky--}}
                                <td class="text-right" ng-if="search.currency_id != 1"><% (detail.remain_debt_begin < 0 && detail.currency_id != 1) ? (detail.remain_debt_begin | makePositive | number:0) : '-' %></td>

                                <td class="text-right" ng-if="search.currency_id != 1"><% (detail.debt_in != 0 && detail.currency_id != 1) ? (detail.debt_in | makePositive | number:0) : '-' %></td>
                                <td class="text-right" ng-if="search.currency_id != 1"><% (detail.has_in != 0 && detail.currency_id != 1) ? (detail.has_in | makePositive | number:0) : '-' %></td>

                                <td class="text-right" ng-if="search.currency_id != 1"><% (detail.remain_debt > 0 && detail.currency_id != 1) ? (detail.remain_debt | makePositive | number:0) : '-' %></td>
                                <td class="text-right" ng-if="search.currency_id != 1"><% (detail.remain_debt < 0 && detail.currency_id != 1) ? (detail.remain_debt | makePositive | number:0) : '-' %></td>

                                {{-- vnd--}}
                                <td class="text-right"><% detail.remain_debt_begin_exchange > 0 ? (detail.remain_debt_begin_exchange | makePositive | number:0) : '-' %></td>
                                {{-- co dau ky--}}
                                <td class="text-right"><% detail.remain_debt_begin_exchange < 0 ? (detail.remain_debt_begin_exchange | makePositive | number:0) : '-' %></td>

                                <td class="text-right"><% detail.debt_in_exchange != 0 ? (detail.debt_in_exchange | makePositive | number:0) : '-' %></td>
                                <td class="text-right"><% detail.has_in_exchange != 0 ? (detail.has_in_exchange | makePositive | number:0) : '-' %></td>

                                <td class="text-right"><% detail.remain_debt_exchange > 0 ? (detail.remain_debt_exchange | makePositive | number:0) : '-' %></td>
                                <td class="text-right"><% detail.remain_debt_exchange < 0 ? (detail.remain_debt_exchange | makePositive | number:0) : '-' %></td>
                            </tr>
                            <tr ng-repeat="d in total track by $index">
                                <td colspan="3" class="text-center"><b>Tổng</b></td>
                                <td class="text-center"><b><% d.currency_name %></b></td>
                                <td class="text-right" ng-if="search.currency_id != 1"><b><% (d.sum_debt_begin > 0 && d.currency_id != 1) ? (d.sum_debt_begin | makePositive | number:0) : '-' %></b></td>
                                <td class="text-right" ng-if="search.currency_id != 1"><b><% (d.sum_debt_begin < 0 && d.currency_id != 1) ? (d.sum_debt_begin | makePositive | number:0) : '-' %></b></td>
                                <td class="text-right" ng-if="search.currency_id != 1"><b><% (d.sum_debt_in != 0 && d.currency_id != 1) ? (d.sum_debt_in | makePositive | number:0) : '-' %></b></td>
                                <td class="text-right" ng-if="search.currency_id != 1"><b><% (d.sum_has_in != 0 && d.currency_id != 1) ?  (d.sum_has_in | makePositive | number:0) : '-' %></b></td>
                                <td class="text-right" ng-if="search.currency_id != 1"><b><% (d.sum_debt > 0 && d.currency_id != 1) ? (d.sum_debt | makePositive | number:0) : '-' %></b></td>
                                <td class="text-right" ng-if="search.currency_id != 1"><b><% (d.sum_debt < 0 && d.currency_id != 1) ? (d.sum_debt | makePositive | number:0) : '-' %></b></td>

                                <td class="text-right"><b><% d.sum_debt_begin_exchange_a != 0 ? (d.sum_debt_begin_exchange_a | makePositive | number:0) : '-' %></b></td>
                                <td class="text-right"><b><% d.sum_debt_begin_exchange_b != 0 ? (d.sum_debt_begin_exchange_b | makePositive | number:0) : '-' %></b></td>
                                <td class="text-right"><b><% d.sum_debt_in_exchange != 0 ? (d.sum_debt_in_exchange | makePositive | number:0) : '-' %></b></td>
                                <td class="text-right"><b><% d.sum_has_in_exchange != 0 ?  (d.sum_has_in_exchange | makePositive | number:0) : '-' %></b></td>
                                <td class="text-right"><b><% d.sum_debt_exchange_a != 0 ? (d.sum_debt_exchange_a | makePositive | number:0) : '-' %></b></td>
                                <td class="text-right"><b><% d.sum_debt_exchange_b != 0 ? (d.sum_debt_exchange_b | makePositive | number:0) : '-' %></b></td>
                            </tr>
                            <tr ng-if="loading">
                                <td colspan="13"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                            </tr>
                            <tr ng-if="!loading && (!data || !data.length)">
                                <td colspan="13">Chưa có dữ liệu</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

{{--        modal chọn kiểu in: vnđ, ngoại tệ--}}
        <div class="modal fade" id="selectTemplatePrint" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">In</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Mẫu in</label>
                            <select class="form-control" id="select2-print-template" ng-model="template_id">
                                <option value="">Chọn mẫu in</option>
                                <option ng-value="1">VNĐ</option>
                                <option ng-value="0">Ngoại tệ</option>
                            </select>
                        </div>

                        <div class="form-group" >
                            <button type="button" class="btn btn-success btn-cons" ng-click="handlePrint()">
                                <i class="fa fa-print"></i> IN
                            </button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <div class="modal fade" id="selectTemplateExport" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Xuất excel</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Mẫu xuất</label>
                            <select class="form-control" id="select2-print-template" ng-model="template_id">
                                <option value="">Chọn mẫu xuất </option>
                                <option ng-value="1">VNĐ</option>
                                <option ng-value="0">Ngoại tệ</option>
                            </select>
                        </div>

                        <div class="form-group" >
                            <button type="button" class="btn btn-success btn-cons" ng-click="handleExport()">
                                <i class="fa fa-print"></i> Xuất
                            </button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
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
        let permissions = @json($permissions);
        app.controller('AccountDetail', function ($scope, $http) {
            @include('partials.common-js.company-department-filter-singer-js', ['object_name' => 'search'])
            $scope.accounts = ACCOUNTS;
            $scope.type_moneys = TYPE_MONEYS;
            $scope.employees = EMPLOYEES;
            $scope.suppliers = SUPPLIERS;
            $scope.customers = [];
            $scope.data = [];
            $scope.loading = false;
            $scope.search = {
                account_id: '',
                supplier_id: '',
                customer_id: '',
                date_from: '',
                date_to: '',
                money_from: '',
                money_to: '',
                currency_id: 1,
                filter_money_by: ''
            };


            $scope.stringParams = '';
            $scope.errors = {};
            $scope.get_total = () => {
                $scope.total = [];
                $scope.data.forEach(function (item) {
                    let indexObj = $scope.total.findIndex(obj => obj.currency_id == item.currency_id);
                    if (indexObj !== -1) {
                        $scope.total[indexObj].sum_debt += parseFloat(item.remain_debt);
                        if (item.remain_debt_exchange > 0) {
                            $scope.total[indexObj].sum_debt_exchange_a += parseFloat(item.remain_debt_exchange)
                        } else {
                            $scope.total[indexObj].sum_debt_exchange_b += parseFloat(item.remain_debt_exchange)
                        }
                        $scope.total[indexObj].sum_debt_begin += parseFloat(item.remain_debt_begin)
                        if (item.remain_debt_begin_exchange > 0) {
                            $scope.total[indexObj].sum_debt_begin_exchange_a += parseFloat(item.remain_debt_begin_exchange)
                        } else {
                            $scope.total[indexObj].sum_debt_begin_exchange_b += parseFloat(item.remain_debt_begin_exchange)
                        }
                        $scope.total[indexObj].sum_debt_in += parseFloat(item.debt_in)
                        $scope.total[indexObj].sum_has_in += parseFloat(item.has_in)
                        $scope.total[indexObj].sum_debt_in_exchange += parseFloat(item.debt_in_exchange)
                        $scope.total[indexObj].sum_has_in_exchange += parseFloat(item.has_in_exchange)
                    } else {
                        $scope.total.push({
                            currency_id: item.currency_id,
                            currency_name: item.currency.name,
                            sum_debt: parseFloat(item.remain_debt),
                            sum_debt_exchange_a: parseFloat(item.remain_debt_exchange > 0 ? item.remain_debt_exchange : 0),
                            sum_debt_exchange_b: parseFloat(item.remain_debt_exchange < 0 ? item.remain_debt_exchange : 0),
                            sum_debt_begin: parseFloat(item.remain_debt_begin),
                            sum_debt_begin_exchange_a: parseFloat(item.remain_debt_begin_exchange > 0 ? item.remain_debt_begin_exchange : 0),
                            sum_debt_begin_exchange_b: parseFloat(item.remain_debt_begin_exchange < 0 ? item.remain_debt_begin_exchange : 0),
                            sum_debt_in: parseFloat(item.debt_in),
                            sum_has_in: parseFloat(item.has_in),
                            sum_debt_in_exchange: parseFloat(item.debt_in_exchange),
                            sum_has_in_exchange: parseFloat(item.has_in_exchange),
                        });
                    }
                });
            }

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

            $scope.onSubmit = () => {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                let objSearch = {...$scope.search};
                delete objSearch.customer_id
                $scope.stringParams = Object.keys(objSearch)
                    .map(key => `${key}=${$scope.search[key]}`)
                    .join('&');
                $scope.loading = true;
                $scope.$applyAsync();
                $.ajax({
                    url: "{{route('account-detail.searchDataBalance')}}?request_type=balance",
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
                            $scope.get_total();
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
                $('.select2-customers').trigger('change');
                $scope.$applyAsync();
            }

            $(document).on('click', '.export-button', function(event) {
                event.preventDefault();
                event.preventDefault();
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                $('#selectTemplateExport').modal('show');
            })

            $scope.handleExport= function () {
                if ($scope.template_id) {
                    let url = "{{route('account-detail.export.blancedebt')}}";
                    window.location.href = url + "?request_type=balance&currency="+$scope.template_id + "&" + $.param($scope.search);
                }
            }

            $scope.handlePrint = function () {
                if ($scope.template_id) {
                    let url = "{{route('account-detail.print.blancedebt')}}";
                    window.open(url + "?request_type=balance&currency="+$scope.template_id + "&" + $.param($scope.search), '_blank');
                }
            }

            $(document).on('click', '.print-button', function(event) {
                event.preventDefault();
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                $('#selectTemplatePrint').modal('show');
            })
        })



    </script>
@endsection
