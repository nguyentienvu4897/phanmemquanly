@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <style>
        #search-header th {
            padding: 4px 6px!important;
        }
        .stick-column {
            left: 0;
            position: sticky;
        }
    </style>
@endsection
@section('title')
    Khai báo hạn mức công nợ khách hàng
@endsection

@section('breadcrumb')

@endsection
@section('content')
    <div ng-controller="DeclareLimitDebt">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-3 mb-1">
                                <select class="form-control select2-customers" id="customer_id" ng-model="search.customer_id">
                                    <option value="">Chọn khách hàng</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-1">
                                <button class="btn btn-primary search-button mr-1"><i class="fa fa-search" ng-click="filter()"></i></button>
                                <button class="btn btn-success refresh-button mr-1"><i class="fa fa-refresh" ng-click="refresh()"></i></button>
                            </div>
                        </div>
                        <div class="table-responsive mb-2">
                            <table class="table table-hover table-condensed table-bordered table-head-border">
                                <thead class="sticky-thead">
                                <tr>
                                    <th>STT</th>
                                    <th>Mã khách</th>
                                    <th>Tên khách</th>
                                    <th>MST/CMND</th>
                                    <th>Khai báo theo công ty</th>
                                    <th style="min-width: 300px;">Cách tính lãi</th>
                                    <th>Hạn mức công nợ tính lãi</th>
                                    <th>Hạn mức công nợ xuất hàng</th>
                                    <th>Hành động</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="loading.search">
                                    <td colspan="9"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && customers && !customers.length">
                                    <td colspan="9">Chưa có dữ liệu</td>
                                </tr>
                                <tr ng-repeat-start="customer in customers track by $index">
                                    <td rowspan="<% customer.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                    <td rowspan="<% customer.rowspan %>" class="text-left v-align-middle"><% customer.code %></td>
                                    <td rowspan="<% customer.rowspan %>" class="text-left v-align-middle"><% customer.fullname %></td>
                                    <td rowspan="<% customer.rowspan %>" class="v-align-middle"><% customer.identity_card_number %></td>

                                    <td colspan="4" class="p-0"></td>
                                    <td rowspan="<% customer.rowspan %>" class="text-center v-align-middle">
                                        <button type="button" class="btn btn-link" title="Cập nhật" ng-click="update(customer)">
                                            <i ng-if="!loading.submit" class="fa fa-save"></i>
                                            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-repeat="d in customer.declare_limit_debt track by $index">
                                    <td class="text-left v-align-middle"><% d.company_name %></td>
                                    <td class="text-left v-align-middle">
                                        <select class="form-control" ng-select2 ng-model="d.type_calculate_interest" ng-disabled="!d.canEdit">
                                            <option ng-value="1" ng-selected="d.type_calculate_interest == 1">Theo vượt hạn mức công nợ</option>
                                            <option ng-value="2" ng-selected="d.type_calculate_interest == 2">Theo thời gian thanh toán</option>
                                        </select>
                                    </td>
                                    <td class="text-center v-align-middle">
                                        <input class="form-control text-right" ng-model="d.limit_debt_interest" ng-disabled="!d.canEdit"/>
                                    </td>
                                    <td class="text-center v-align-middle">
                                        <input class="form-control text-right" ng-model="d.limit_debt_export" ng-disabled="!d.canEdit"/>
                                    </td>

                                </tr>
                                <tr ng-repeat-end></tr>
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
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script>
        let COMPANIES = @json($companies);
    </script>
    @include('partials.classes.sale.CustomerDeclareLimitDebt')
    <script>
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('DeclareLimitDebt', function ($scope) {
            $scope.companies = COMPANIES;
            $scope.rowspan = $scope.companies.length + 1;
            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 10;
            let draw = 0;

            $scope.search = {
                customer_id: '',
            }
            $scope.order = {};
            $scope.loading = {};
            $scope.errors = {};

            $scope.refresh = () => {
                $scope.search = {...$scope.search, customer_id: ''}
                $('#customer_id').val('').trigger('change');
                $scope.filter(1);
            }

            $scope.filter = function(page = 1) {
                draw++;
                $scope.current.page = page;
                $scope.loading.search = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('DeclareLimitDebt.searchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.search,
                        order: $scope.order,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                        draw: draw,
                    },
                    success: function(response) {
                        if (response.success && response.data.draw == draw) {
                            $scope.customers = response.data.customers.data.map(val => new CustomerDeclareLimitDebt(val));
                            console.log($scope.customers);
                            $scope.total_items = response.data.customers.total;
                            $scope.current.page = response.data.customers.current_page;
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

            $scope.orderColumn = function(col) {
                let value = 'asc';
                if ($scope.isOrdering(col)) value = $scope.order.value == 'asc' ? 'desc' : 'asc';
                this.order.name = col;
                this.order.value = value;
                $scope.filter();
            }

            $scope.isOrdering = function(col) {
                return $scope.order.name == col;
            }

            $scope.filter(1);

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };

            $scope.update = function(customer) {
                $scope.loading.submit = true;
                $scope.errors = null;
                $.ajax({
                    type: 'POST',
                    url: `/admin/accounting/declare-limit-debt/${customer.id}/update`,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: customer.submit_data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.submit = false;
                        $scope.$applyAsync();
                    }
                });
            }

        });
    </script>
    @include('partials.confirm')
@endsection
