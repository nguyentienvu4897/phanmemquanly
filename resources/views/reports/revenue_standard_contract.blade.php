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
        .basic-table .head-col-1 {
            min-width: 60px;
            position: sticky;
            left: 0;
            z-index: 1;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
        }
        .basic-table .head-col-2 {
            position: sticky;
            left: 60px;
            z-index: 1;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
        }
    </style>
@endsection

@section('title')
    Báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng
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
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hợp đồng</label>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control" placeholder="Hợp đồng..."
                                               ng-model="form.contract_code" disabled>
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button" ng-click="searchContract.open()" ng-disabled="form.id">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>

                                </div>
                            </div>

                        </div>
                        <div class="text-right">
                            <button class="btn btn-info" ng-click="filter(1)" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>
                            <button class="btn btn-success refresh-button" ng-click="onClear()"><i
                                class="fa fa-refresh"></i></button>
                            <button class="btn btn-primary print-button" data-href="{{route('report.revenueStandardContract.print')}}" ng-disabled="loading.search || !(contract.data && contract.data.length)">
                                <i class ="fa fa-print"></i>
                                In
                            </button>
                            <button class="btn btn-primary export-button"
                                    data-href="{{route('report.revenueStandardContract.export')}}" ng-disabled="loading.search || !(contract.data && contract.data.length)">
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
                                    <th class="space-normal v-align-middle head-col-1">STT</th>
                                    <th class="space-normal v-align-middle td-width-350 head-col-2">Tên hàng/Dịch vụ</th>
                                    <th class="space-normal v-align-middle td-width-300">Mã hàng</th>
                                    <th class="space-normal v-align-middle">ĐVT</th>
                                    <th class="space-normal v-align-middle">Tính chất hàng hóa</th>
                                    <th class="space-normal v-align-middle">Đơn giá bán</th>
                                    <th class="space-normal v-align-middle">Đơn giá net</th>
                                    <th class="space-normal v-align-middle">Hệ số quy đổi giá bán</th>
                                    <th class="space-normal v-align-middle">Hệ số quy đổi tính chất hàng hóa</th>
                                    <th class="space-normal v-align-middle">Đơn giá tính DS tiêu chuẩn</th>
                                    <th class="space-normal v-align-middle">Số lượng</th>
                                    <th class="space-normal v-align-middle">Doanh số theo hợp đồng</th>
                                    <th class="space-normal v-align-middle">Doanh số net</th>
                                    <th class="space-normal v-align-middle">Doanh số tiêu chuẩn</th>
                                </tr>
                                <tr class="text-bold-small">
                                    <th colspan="11">Tổng cộng</th>
                                    <th class="space-normal v-align-middle text-right"><% getSumRevenueContract() | numberOrHyphenNotCommas %></th>
                                    <th class="space-normal v-align-middle text-right"><% getSumRevenueNet() | numberOrHyphenNotCommas %></th>
                                    <th class="space-normal v-align-middle text-right"><% getSumRevenueStandard() | numberOrHyphenNotCommas %></th>
                                </tr>
                                </thead>
                                <tbody>
                                {{-- hợp đồng --}}
                                <tr class="text-bold-small" style="font-size: 13px" ng-if="!loading.search && contract.data && contract.data.length">
                                    <td class="text-center v-align-middle head-col-1"><b>1</b></td>
                                    <td class="text-left v-align-middle head-col-2"><% contract.code %></td>
                                    <td colspan="9"></td>
                                    <td class="text-right v-align-middle"><% getTotalRevenueContract(contract.data) | numberOrHyphenNotCommas %></td>
                                    <td class="text-right v-align-middle"><% getTotalRevenueNet(contract.data) | numberOrHyphenNotCommas %></td>
                                    <td class="text-right v-align-middle"><% getTotalRevenueStandard(contract.data) | numberOrHyphenNotCommas %></td>
                                </tr>
                                <tr ng-class="{'text-danger': item.object_type == 'spa'}" ng-if="!loading.search && contract.data && contract.data.length" ng-repeat="(indexI, item) in contract.data track by $index">
                                    <td class="text-center v-align-middle head-col-1"><b>1.<% indexI + 1 %></b></td>
                                    <td class="text-left v-align-middle head-col-2">
                                       <% item.object_name %>
                                    </td>
                                    <td class="text-left v-align-middle"><% item.object_code %></td>
                                    <td class="text-left v-align-middle"><% item.unit_name %></td>
                                    <td class="text-left v-align-middle"><% product_types[item.product_type] %></td>
                                    <td class="text-right v-align-middle "><% item.price | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item.net_price | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item.price_type_coefficient | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item.product_type_coefficient | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item.standard_price | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item.qty | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle">
                                        <% getAmount(item.revenue_contract) %>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% getAmount(item.revenue_net) %>
                                    </td>
                                    <td class="text-right v-align-middle">
                                        <% getAmount(item.revenue_standard) %>
                                    </td>
                                </tr>
                                {{-- Phụ lục bổ sung --}}
                                <tr class="text-bold-small" style="font-size: 13px" ng-if="!loading.search && addition_annexs && addition_annexs.length">
                                    <td class="text-center v-align-middle head-col-1">2</td>
                                    <td class="text-left v-align-middle head-col-2">PL bổ sung</td>
                                </tr>

                                <tr class="text-bold-small" style="font-size: 13px" ng-repeat-start="(indexA, addition) in addition_annexs track by $index">
                                    <td class="text-center v-align-middle head-col-1"><b>2.<% indexA + 1 %></b></td>
                                    <td class="text-left v-align-middle head-col-2"><% addition.code %></td>
                                    <td colspan="9"></td>
                                    <td class="text-right v-align-middle"><% getTotalRevenueContract(addition.data) | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% getTotalRevenueNet(addition.data) | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% getTotalRevenueStandard(addition.data) | numberOrHyphen %></td>
                                </tr>
                                <tr ng-class="{'text-danger': item_add.object_type == 'spa'}" ng-repeat="(indexIA, item_add) in addition.data track by $index">
                                    <td class="text-center v-align-middle head-col-1"><b>2.<% indexA + 1 %>.<% indexIA + 1 %></b></td>
                                    <td class="text-left v-align-middle head-col-2">
                                        <span ng-class="{'text-danger': item_add.object_type == 'spa'}"><% item_add.object_name %></span>
                                    </td>
                                    <td class="text-left v-align-middle"><% item_add.object_code %></td>
                                    <td class="text-left v-align-middle"><% item_add.unit_name %></td>
                                    <td class="text-left v-align-middle"><% product_types[item_add.product_type] %></td>
                                    <td class="text-right v-align-middle"><% item_add.price | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item_add.net_price | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item_add.price_type_coefficient | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item_add.product_type_coefficient | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item_add.standard_price | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item_add.qty | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% getAmount(item_add.revenue_contract) %></td>
                                    <td class="text-right v-align-middle"><% getAmount(item_add.revenue_net) %></td>
                                    <td class="text-right v-align-middle"><% getAmount(item_add.revenue_standard) %></td>
                                </tr>
                                <tr ng-repeat-end></tr>

                                {{-- Phụ lục giảm --}}
                                <tr class="text-bold-small" style="font-size: 13px" ng-if="!loading.search && annexs && annexs.length">
                                    <td class="text-center v-align-middle head-col-1">3</td>
                                    <td class="text-left v-align-middle head-col-2">PL Giảm</td>
                                </tr>
                                <tr class="text-bold-small" style="font-size: 13px" ng-repeat-start="(indexAN, annex) in annexs track by $index">
                                    <td class="text-center v-align-middle head-col-1"><b>3.<% indexAN + 1 %></b></td>
                                    <td class="text-left v-align-middle head-col-2"><% annex.code %></td>
                                    <td colspan="9"></td>
                                    <td class="text-right v-align-middle"><% getTotalRevenueContract(annex.data) | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% getTotalRevenueNet(annex.data) | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% getTotalRevenueStandard(annex.data) | numberOrHyphen %></td>
                                </tr>
                                <tr ng-class="{'text-danger': item_annex.object_type == 'spa'}" ng-repeat="(indexIAN, item_annex) in annex.data track by $index">
                                    <td class="text-center v-align-middle head-col-1"><b>3.<% indexAN + 1 %>.<% indexIAN + 1 %></b></td>
                                    <td class="text-left v-align-middle head-col-2">
                                        <span ng-class="{'text-danger': item_annex.object_type == 'spa'}">
                                            <% item_annex.object_name %></td>
                                        </span>
                                    <td class="text-left v-align-middle"><% item_annex.object_code %></td>
                                    <td class="text-left v-align-middle"><% item_annex.unit_name %></td>
                                    <td class="text-left v-align-middle"><% product_types[item_annex.product_type] %></td>
                                    <td class="text-right v-align-middle"><% item_annex.price | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item_annex.net_price | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item_annex.price_type_coefficient | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item_annex.product_type_coefficient | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item_annex.standard_price | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item_annex.qty | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item_annex.revenue_contract | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item_annex.revenue_net | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item_annex.revenue_standard | numberOrHyphen %></td>
                                </tr>
                                <tr ng-repeat-end></tr>

                                {{-- Nhập trả lại --}}
                                <tr class="text-bold-small" style="font-size: 13px" ng-if="!loading.search && returns.data && returns.data.length">
                                    <td class="text-center v-align-middle head-col-1">4</td>
                                    <td class="text-left v-align-middle head-col-2">Nhập trả lại</td>
                                </tr>
                                <tr class="text-bold-small" style="font-size: 13px" ng-if="!loading.search && returns.data && returns.data.length">
                                    <td class="text-center v-align-middle head-col-1"><b>4.1</b></td>
                                    <td class="text-left v-align-middle head-col-2"><% returns.code %></td>
                                    <td colspan="9"></td>
                                    <td class="text-right v-align-middle"><% getTotalRevenueContract(returns.data) | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% getTotalRevenueNet(returns.data) | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% getTotalRevenueStandard(returns.data) | numberOrHyphen %></td>
                                </tr>
                                <tr ng-class="{'text-danger': item_return.object_type == 'spa'}" ng-repeat="(indexIR, item_return) in returns.data track by $index">
                                    <td class="text-center v-align-middle head-col-1"><b>4.1.<% indexIR + 1 %></b></td>
                                    <td class="text-left v-align-middle head-col-2">
                                        <span ng-class="{'text-danger': item_annex.object_type == 'spa'}">
                                            <% item_return.object_name %></td>
                                        </span>
                                    </td>
                                    <td class="text-left v-align-middle"><% item_return.object_code %></td>
                                    <td class="text-left v-align-middle"><% item_return.unit_name %></td>
                                    <td class="text-left v-align-middle"><% product_types[item_return.product_type] %></td>
                                    <td class="text-right v-align-middle"><% item_return.price | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item_return.net_price | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item_return.price_type_coefficient | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item_return.product_type_coefficient | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item_return.standard_price | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item_return.qty | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item_return.revenue_contract | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item_return.revenue_net | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% item_return.revenue_standard | numberOrHyphen %></td>
                                </tr>


                                <tr ng-if="loading.search">
                                    <td colspan="14"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!contract || !contract.data.length)">
                                    <td colspan="14">Chưa có dữ liệu</td>
                                </tr>
                                </tbody>
                            </table>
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
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        let permissions = @json($permissions);
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('commissionQuarter', function($scope) {
            $scope.loading = {};
            $scope.contract = {data: 0};
            $scope.returns = {data: 0};
            $scope.addition_annexs = [];
            $scope.annexs = [];
            $scope.form = {
                contract_code: '',
            };
            $scope.product_types = @json(App\Product::getProductTypes());
            $scope.product_types = {...$scope.product_types, service: 'Dịch vụ'}
            $scope.convertToRoman = convertToRoman;

            $scope.filter = function(page = 1) {
                if (!$scope.form.contract_code) {
                    toastr.warning('Chưa chọn hợp đồng');
                    return false;
                }
                $scope.loading.search = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('report.revenueStandardContract.searchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                    },
                    success: function(response) {
                        if (response.success ) {
                            $scope.contract = response.data.contract || {};
                            $scope.annexs = response.data.annexs;
                            $scope.addition_annexs = response.data.addition_annexs;
                            $scope.returns = response.data.returns || {};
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

            $scope.onClear = function () {
                for (const item in $scope.form) {
                    $scope.form[item] = '';
                }
                $scope.$applyAsync();
            }

            $scope.getTotalRevenueContract = function (data) {
                return (data || []).reduce((acc, cur) => {
                    if (cur.object_name == 'Chi phí dự phòng') {
                        return acc - Number(cur.revenue_contract);
                    }
                    return acc + Number(cur.revenue_contract);
                }, 0);
            }

            $scope.getTotalRevenueNet = function (data) {
                return (data || []).reduce((acc, cur) => {
                    if (cur.object_name == 'Chi phí dự phòng') {
                        return acc - Number(cur.revenue_net);
                    }
                    return acc + Number(cur.revenue_net);
                }, 0);
            }

            $scope.getTotalRevenueStandard = function (data) {
                return (data || []).reduce((acc, cur) => {
                    if (cur.object_name == 'Chi phí dự phòng') {
                        return acc - Number(cur.revenue_standard);
                    }
                    return acc + Number(cur.revenue_standard);
                }, 0);
            }

            // tổng cộng
            $scope.getSumRevenueContract = function () {
                console.log($scope.contract);
                let result = $scope.getTotalRevenueContract($scope.contract.data) + $scope.getTotalRevenueContract($scope.returns?.data);

                result += $scope.addition_annexs.reduce((acc, cur) => {
                    return acc + $scope.getTotalRevenueContract(cur.data);
                }, 0);

                result += $scope.annexs.reduce((acc, cur) => {
                    return acc + $scope.getTotalRevenueContract(cur.data);
                }, 0);

                return result;
            }

            $scope.getSumRevenueNet = function () {
                let result = $scope.getTotalRevenueNet($scope.contract.data) + $scope.getTotalRevenueNet($scope.returns?.data);

                result += $scope.addition_annexs.reduce((acc, cur) => {
                    return acc + $scope.getTotalRevenueNet(cur.data);
                }, 0);

                result += $scope.annexs.reduce((acc, cur) => {
                    return acc + $scope.getTotalRevenueNet(cur.data);
                }, 0);

                return result;
            }

            $scope.getSumRevenueStandard = function () {
                let result = $scope.getTotalRevenueStandard($scope.contract.data) - $scope.getTotalRevenueStandard($scope.returns?.data);

                result += $scope.addition_annexs.reduce((acc, cur) => {
                    return acc + $scope.getTotalRevenueStandard(cur.data);
                }, 0);

                result -= $scope.annexs.reduce((acc, cur) => {
                    return acc + $scope.getTotalRevenueStandard(cur.data);
                }, 0);

                return result;
            }

            $scope.getAmount = function (amount) {
                if (typeof amount == "undefined" || amount == 0) return '-';
                if (amount < 0) {
                    return `(${roundNumber(Math.abs(amount)).toLocaleString('en')})`;
                }
                return `${roundNumber(Math.abs(amount), 0).toLocaleString('en')}`;
            }

            $scope.clear = function () {
                $scope.errors = {};
                $scope.$applyAsync();
                $('.select2-customers-in-modal').trigger('change');
            }

            $scope.searchContract = new BaseSearchModal({
                title: "Đơn hàng/Hợp đồng",
                ajax: {
                    url: "{!! route('searchAllContract') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.permissions = permissions;
                        d.type = 'revenue_standard_contract';
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', orderable: false, title: "Số đơn hàng/Hợp đồng"},
                    {data: 'customer', orderable: false, title: "Khách hàng"},
                    {data: 'payed_cost', orderable: false, title: "Giá trị hợp đồng"},
                    {data: 'created_at', orderable: false, title: "Ngày lập"},
                    {data: 'created_by', orderable: false, title: "Nhân viên"},
                    {data: 'department_name', orderable: false, title: "Phòng ban"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Số đơn hàng/Hợp đồng"},
                ],
                search_by_info: true,
                in_modal: true
            }, function(obj) {
                $scope.form.contract_code = obj.code;
                $scope.searchContract.close();
                $scope.$applyAsync();
            }, {
                size: 'large'
            });


            $(document).on('click', '.print-button', function(event) {
                window.open($(this).data('href') + "?" + $.param($scope.form) + "&per_page=999999999999999999", '_blank') ;
            })

            $(document).on('click', '.export-button', function (event) {
                window.location.href = $(this).data('href') + "?" + $.param($scope.form) + "&per_page=999999999999999999";
            })
        })
    </script>
@endsection
