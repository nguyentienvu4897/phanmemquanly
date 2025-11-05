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
    </style>
@endsection

@section('title')
    Báo cáo theo dõi chỉ tiêu KD theo thời gian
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
                                    <label>Khách hàng</label>
                                    <select class="form-control select2-customers" ng-model="form.customer_id">
                                        <option value="">Chọn khách hàng</option>
                                    </select>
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

                        </div>
                        <div class="text-right">
                            <button class="btn btn-info" ng-click="filter(1, true)" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>
                            <button class="btn btn-primary print-button" data-href="{{route('report.revenue_contract.printRevenueContract')}}">
                                <i class="fa fa-print"></i>
                                In
                            </button>
                            <button class="btn btn-primary export-button"
                                    data-href="{{route('report.revenue_contract.exportRevenueContract')}}">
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
                                <thead class="sticky-thead">
                                <tr>
                                    <th class="head-col-1 space-normal">STT</th>
                                    <th class="head-col-2 space-normal">Đơn hàng/Hợp đồng</th>
                                    <th class="space-normal">Khách hàng</th>
                                    <th class="space-normal">NVKD</th>
                                    <th class="space-normal">Phòng ban</th>
                                    <th class="space-normal">DT hợp đồng hiệu lực trong kỳ</th>
                                    <th class="space-normal">DT tính HH tháng</th>
                                    <th class="space-normal">DT tính HH quý</th>
                                    <th class="space-normal">DT theo HĐ</th>
                                    <th class="space-normal">DT thực xuất</th>
                                    <th class="space-normal">Tạm thu tiền</th>
                                    <th class="space-normal">Số tiền thực thu</th>
                                    <th class="space-normal">DT thực thu</th>
                                </tr>
                                <tr class="text-bold-small" >
                                    <th class="head-col-1 space-normal"></th>
                                    <th class="head-col-2 space-normal"></th>
                                    <th class="text-right v-align-middle" colspan="3">Tổng cộng</th>
                                    <th class="text-right v-align-middle"><% total.revenue_contract_valid | number:0 %> (<% total.qty_record_contract ? total.qty_record_contract : '' %>)</th>
                                    <th class="text-right v-align-middle"><% total.revenue_calculate_commission_month | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total.revenue_calculate_commission_quarter | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total.revenue_contract | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total.revenue_real_export | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total.temporary_income | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total.real_income | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total.revenue_real_income | number:0 %></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="!loading.search && details && details.length" ng-repeat="detail in details">
                                    <td class="head-col-1 text-center v-align-middle"><% (current.page - 1) * per_page + $index + 1 %></td>
                                    <td class="head-col-2 text-left v-align-middle">
                                        <p class="mb-0" ng-bind-html="trustAsHtml(detail.contract_link)"></p>
                                        <p class="mb-0" ng-if="detail.export_id">
                                            <span ng-bind-html="trustAsHtml(detail.export_link)"></span>
                                            (<span ng-bind-html="trustAsHtml(detail.export_request_link)"></span>)
                                        </p>
                                    </td>
                                    <td class="text-left v-align-middle"><% detail.customer_code %> - <% detail.customer_name %></td>
                                    <td class="text-left v-align-middle"><% detail.nvkd %></td>
                                    <td class="text-left v-align-middle"><% detail.department_name %></td>
                                    <td class="text-right v-align-middle"><% detail.revenue_contract_valid != 0 ? (detail.revenue_contract_valid | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% detail.revenue_calculate_commission_month != 0 ? (detail.revenue_calculate_commission_month | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% detail.revenue_calculate_commission_quarter != 0 ? (detail.revenue_calculate_commission_quarter | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% detail.revenue_contract != 0 ? (detail.revenue_contract | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% detail.revenue_real_export != 0 ? (detail.revenue_real_export | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% detail.temporary_income != 0 ? (detail.temporary_income | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% detail.real_income != 0 ? (detail.real_income | number:0) : '-' %></td>
                                    <td class="text-right v-align-middle"><% detail.revenue_real_income != 0 ? (detail.revenue_real_income | number:0) : '-' %></td>
                                </tr>
                                <tr ng-if="loading.search">
                                    <td colspan="13"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!details || !details.length)">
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
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    @include('partials.classes.reports.SupplierDeliveryReport')
    <script>
        let permissions = @json($permissions);
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Contract', function($scope) {
            $scope.loading = {};

            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 10;
            $scope.errors = {};
            $scope.form = {
                company_id: '',
                department_id: '',
                part_id: '',
                employee_id: '',
                customer_id: '',
                contract_code: '',
                date_from: '',
                date_to: '',
                money_from: '',
                money_to: ''
            };

            @include('partials.common-js.company-department-filter-singer-js')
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
                    url: "{{ route('report.revenue_contract.searchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                        money_from: parseNumberString($scope.form.money_from),
                        money_to: parseNumberString($scope.form.money_to),
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                        reload: reload
                    },
                    success: function(response) {
                        console.log(response);
                        if (response.success ) {
                            $scope.details = response.data.data;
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

            // $scope.filter(1, true);

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };

            $(document).on('click', '.print-button', function (event) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.open($(this).data('href') + "?" + $.param($scope.form), "_blank");
            })

            $(document).on('click', '.export-button', function (event) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.location.href = $(this).data('href') + "?" + $.param($scope.form);
            })
        })
    </script>
@endsection
