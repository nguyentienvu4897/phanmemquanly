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
    KPI cho XNK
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
                                <select class="form-control select2" id="company_id"  ng-model="search.company_id">
                                    <option value="">Chọn công ty</option>
                                    <option ng-repeat="s in companies" ng-value="s.id">
                                        <% s.name %>
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-1">
                                <button class="btn btn-primary search-button mr-1"><i class="fa fa-search" ng-click="filter()"></i></button>
                                <button class="btn btn-success refresh-button mr-1"><i class="fa fa-refresh" ng-click="refresh()"></i></button>
                            </div>
                            <div class="col-md-2 mb-1">
                            </div>
                        </div>
                        <div class="table-responsive mb-2">
                            <table class="table table-hover table-condensed table-bordered table-head-border">
                                <thead class="sticky-thead">
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2" class="td-width-300">Công ty</th>
                                    <th rowspan="2">Phương thức giao hàng</th>
                                    <th rowspan="2">Lập hợp đồng</th>
                                    <th colspan="2">Vận chuyển</th>
                                    <th rowspan="2">Dự kiến về cảng</th>
                                    <th rowspan="2">Dự kiến về kho</th>
                                    <th rowspan="2">Tổng cộng</th>
                                    <th rowspan="2">Hành động</th>
                                </tr>
                                <tr>
                                    <th>Nội địa</th>
                                    <th>Quốc tế</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="loading.search">
                                    <td colspan="10"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && data && !data.length">
                                    <td colspan="10">Chưa có dữ liệu</td>
                                </tr>
                                <tr ng-repeat-start="s in data track by $index">
                                    <td rowspan="<% s.kpi_orders.length + 1 %>" class="v-align-middle"><% $index + 1 %></td>
                                    <td rowspan="<% s.kpi_orders.length + 1 %>" class="v-align-middle td-width-300"><% s.name %></td>
                                    <td class="v-align-middle">
                                        <select class="form-control select2-method<% $index %>0" ng-select2 ng-model="s.kpi_orders[0].method">
                                            <option value="">Phương thức giao hàng</option>
                                            <option ng-repeat="c in shipping_methods" ng-value="c.id" ng-selected="c.id == s.kpi_orders[0].method">
                                                <% c.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['kpi_orders.' + 0 + '.method'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="s.kpi_orders[0].date_contract"/>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="s.kpi_orders[0].date_delivery_inland"/>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="s.kpi_orders[0].date_delivery_foreign"/>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="s.kpi_orders[0].date_expected_port"/>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="s.kpi_orders[0].date_expected_time"/>
                                    </td>
                                    <td>
                                        <button class="btn btn-link text-danger p-0" type="button" ng-click="removeKpiOrder($index, 0)">
                                            <i class="fa fa-remove"></i>
                                        </button>
                                    </td>

                                    <td rowspan="<% s.kpi_orders.length + 1 %>" class="text-center v-align-middle">
                                        <button type="button" class="btn btn-link" title="Cập nhật" ng-click="update(s)">
                                            <i ng-if="!loading.submit" class="fa fa-save"></i>
                                            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-repeat="p in s.kpi_orders track by $index" ng-if="$index > 0">
                                    <td class="v-align-middle">
                                        <select class="form-control select2-method<% $parent.$index %><% $index %>" ng-select2 ng-model="p.method">
                                            <option value="">Phương thức giao hàng</option>
                                            <option ng-repeat="c in shipping_methods" ng-value="c.id" ng-selected="c.id == p.method">
                                                <% c.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['kpi_orders.' + $index + '.method'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="p.date_contract"/>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="p.date_delivery_inland"/>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="p.date_delivery_foreign"/>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="p.date_expected_port"/>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="p.date_expected_time"/>
                                    </td>
                                    <td>
                                        <button class="btn btn-link text-danger p-0" type="button" ng-click="removeKpiOrder($parent.$parent.$index, $index)">
                                            <i class="fa fa-remove"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-repeat-end>
                                    <td colspan="7">
                                        <button class="btn btn-link p-0" ng-click="addKpiOrder($index)">
                                            <i class="fa fa-plus"></i> Thêm
                                        </button>
                                    </td>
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
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>

    <script>
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('DeclareLimitDebt', function ($scope) {
			$scope.companies = @json(App\Model\Common\Company::getForSelect());
            $scope.shipping_methods = SHIPPING_METHODS;
            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 15;
            let draw = 0;

            $scope.search = {
                company_id: '',
            }
            $scope.order = {};
            $scope.loading = {};
            $scope.errors = {};
            $scope.data = {};

            $scope.refresh = () => {
                $scope.search = {...$scope.search, company_id: ''}
                $('#company_id').val('').trigger('change');
                $scope.filter(1);
            }

            $scope.filter = function(page = 1) {
                draw++;
                $scope.current.page = page;
                $scope.loading.search = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('Manufacture.kpiOrder.searchData', $id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.search,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                        draw: draw,
                    },
                    success: function(response) {
                        if (response.success) {
                            $scope.data = response.data;
                            $scope.data.forEach( function (item, index) {
                                if (item.kpi_orders.length == 0) {
                                    item.kpi_orders.push({});
                                }
                                item.kpi_orders.forEach (function (val, index1) {
                                    setTimeout(() => {
                                        $(`.select2-method${index}${index1}`).val(val.method).trigger('change');
                                    }, 1);
                                })
                            })
                            $scope.$applyAsync();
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

            $scope.filter(1);

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };

            $scope.addKpiOrder = function (company_index) {
                console.log(company_index);
                $scope.data[company_index].kpi_orders.push({});
            }

            $scope.removeKpiOrder = function (company_index, kpi_index) {
                $scope.data[company_index].kpi_orders.splice(kpi_index, 1);
            }

            $scope.update = function(company) {
                $scope.loading.submit = true;
                $scope.errors = null;
                console.log(company.kpi_orders);
                $.ajax({
                    type: 'POST',
                    url: '{{ route('Manufacture.kpiOrder.update', $id) }}',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        company_id: company.id,
                        kpi_orders: company.kpi_orders
                    },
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
