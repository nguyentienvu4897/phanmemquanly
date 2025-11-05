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
    KPI cho PTKD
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
                                    <th>STT</th>
                                    <th class="td-width-300">Công ty</th>
                                    <th>Thời gian giao hàng</th>
                                    <th>Thời gian duyệt đơn</th>
                                    <th>Thời gian cần tổng hợp đơn hàng hỏi hãng</th>
                                    <th>Thời gian duyệt PI</th>
                                    <th>Tổng cộng</th>
                                    <th></th>
                                </tr>
                                <tr>
                                    <th colspan="2"></th>
                                    <th><i>Tính thời gian từ ngày PI được duyệt</i></th>
                                    <th><i>Thời gian duyệt 1 Yêu cầu đặt hàng của Kinh doanh tính từ ngày Nhập đơn</i></th>
                                    <th><i>Thời gian tính từ ngày tạo luồng mua hàng</i></th>
                                    <th><i>Ngày lập PI so với Ngày lập PO</i></th>
                                    <th></th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="loading.search">
                                    <td colspan="7"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && data && !data.length">
                                    <td colspan="7">Chưa có dữ liệu</td>
                                </tr>
                                <tr ng-repeat="s in data track by $index">
                                    <td class="v-align-middle"><% $index + 1 %></td>
                                    <td class="v-align-middle td-width-300"><% s.company_name %></td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="s.since_delivery_time"/>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="s.since_approved_time"/>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="s.since_PO_time"/>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="s.since_PI_time"/>
                                    </td>
                                    <td class="v-align-middle">
                                        <% getTotal(s) | number:0 %>
                                    </td>
                                    <td  class="text-center v-align-middle">
                                        <button type="button" class="btn btn-link" title="Cập nhật" ng-click="update(s)">
                                            <i ng-if="!loading.submit" class="fa fa-save"></i>
                                            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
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
                    url: "{{ route('Manufacture.kpiSale.searchData', $id) }}",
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

            $scope.getTotal = (s) => {
                return parseFloat(s.since_delivery_time || 0) + parseFloat(s.since_approved_time || 0) + parseFloat(s.since_PO_time || 0) + parseFloat(s.since_PI_time || 0);
            }

            $scope.update = function(company) {
                $scope.loading.submit = true;
                $scope.errors = null;
                $.ajax({
                    type: 'POST',
                    url: '{{ route('Manufacture.kpiSale.update', $id) }}',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: company,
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
