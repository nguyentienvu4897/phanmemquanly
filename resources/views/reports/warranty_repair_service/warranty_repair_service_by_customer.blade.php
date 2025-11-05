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
    Báo cáo số lượt sửa chữa - bảo dưỡng theo 1 khách hàng
@endsection

@section('content')
    <div ng-controller="warrantyRepairService">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Bộ lọc</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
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
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="required-label">Khách hàng</label>
                                    <select class="form-control select2-customers" ng-model="form.customer_id">
                                        <option value="">Chọn khách hàng</option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.customer_id %>
                                    </span>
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
                            <button class="btn btn-primary print-button" data-href="{{route('report.warrantyRepairServiceByCustomer.print')}}">
                                <i class ="fa fa-print"></i>
                                In
                            </button>
                            <button class="btn btn-primary export-button"
                                    data-href="{{route('report.warrantyRepairServiceByCustomer.export')}}">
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
                                    <th class="space-normal" rowspan="2">STT</th>
                                    <th class="space-normal" rowspan="2">Tên hàng</th>
                                    <th class="space-normal" rowspan="2">NCC</th>
                                    <th class="space-normal" rowspan="2">Serial dịch vụ</th>
                                    <th class="space-normal" colspan="2">Sữa chữa</th>
                                    <th class="space-normal" colspan="2">Bảo dưỡng</th>
                                </tr>
                                <tr>
                                    <th class="space-normal">SL</th>
                                    <th class="space-normal">Giá trị</th>
                                    <th class="space-normal">SL</th>
                                    <th class="space-normal">Giá trị</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr class="text-bold" ng-if="!loading.search && data && data.length" ng-repeat-start="(index, group) in data">
                                    <td class="text-left v-align-middle"><% group.index %></td>
                                    <td class="text-left v-align-middle" style="white-space: normal;" colspan="3"><% (group.group_code) +'-'+(group.group_name) %><span style="color: red;"> (<% (group.count_products) +' Thiết bị' %>)</span></td>
                                    <td class="text-right v-align-middle"><% group.repair_qty | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% group.repair_amount_after_discount | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% group.extend_qty | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% group.extend_amount_after_discount | numberOrHyphen %></td>
                                </tr>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat="(key, product) in group.products">
                                    <td class="text-left v-align-middle"><% product.index %></td>
                                    <td class="text-left v-align-middle" style="white-space: normal;"><% product.product_name %></td>
                                    <td class="text-left v-align-middle" style="white-space: normal;"><% product.product_type %></td>
                                    <td class="text-left v-align-middle" style="white-space: normal;" ng-bind-html="trustAsHtml(product.product_serial)"></td>
                                    <td class="text-right v-align-middle"><% product.repair_qty | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% product.repair_amount_after_discount | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% product.extend_qty | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% product.extend_amount_after_discount | numberOrHyphen %></td>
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
        app.controller('warrantyRepairService', function($scope) {
            $scope.loading = {};
            $scope.current = {page: 1, detail: {page: 1}};
            $scope.total_items = 0;
            $scope.total_item_details = 0;
            $scope.per_page = 10;

            $scope.number = function (x) {
                return Number(x);
            }

            $scope.form = {
                customer_id: '',
                date_from: '',
                date_to: '',
            };

            $scope.checkConditionSearch = () => {
                $scope.errors = {};
                let status = true;
                search_requires = ['date_from', 'date_to', 'customer_id'];
                search_requires.forEach(function (item) {
                    if (!$scope.form[item]) {
                        $scope.errors[item] = 'Bắt buộc chọn';
                        status = false;
                    }
                })
                if ($scope.form['date_from'] && $scope.form['date_to'] && moment($scope.form.date_from, "DD/MM/YYYY").format("YYYY-MM-DD") > moment($scope.form.date_to, "DD/MM/YYYY").format("YYYY-MM-DD")) {
                    $scope.errors['date_from'] = 'Chọn ngày chưa phù hợp';
                    $scope.errors['date_to'] = 'Chọn ngày chưa phù hợp';
                    status = false;
                }
                return status;
            }

            $scope.onClear = function () {
                for (const item in $scope.form) {
                    $scope.form[item] = '';
                }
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
                    url: "{{ route('report.warrantyRepairServiceByCustomer.searchData') }}",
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

            $scope.changeType = function () {
                $scope.data = [];
                $scope.total = [];
            }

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

            @include('partials.modals.js.searchProductQuotationJs')
        })
    </script>
@endsection
