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
    Danh mục chi phí đi lại
@endsection

@section('breadcrumb')

@endsection
@section('content')
    <div ng-controller="DeclareLimitDebt">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <div class="button-tool pb-3 text-right">
                            <a href="#import-excel" data-toggle="modal" class="btn btn-info"><i class="fa fa-upload"></i> Import Excel</a>
                            <a href="{{ route('TravelExpense.exportExcel') }}" class="btn btn-primary export-button"><i class="fa fa-file-excel-o"></i></i> Xuất Excel</a>
                        </div>
                        <div class="row">
                            <div class="col-md-3 mb-1">
                                <input type="text" class="form-control" placeholder="Tuyến đường"
                                   ng-model="search.road_name"/>
                            </div>
                            <div class="col-md-4 mb-1">
                                <button class="btn btn-primary search-button mr-1"><i class="fa fa-search" ng-click="filter()"></i></button>
                                <button class="btn btn-success refresh-button mr-1"><i class="fa fa-refresh" ng-click="refresh()"></i></button>
                            </div>
                            <div class="col-md-2 mb-1">
                            </div>
                            <div class="col-md-3 mb-1">
                                <div class="form-group custom-group">
                                    <label class="form-label">Điểm đầu</label>
                                    <select class="form-control" id="start_point_id" ng-model="search.start_point_id" ng-change="filter()">
                                        <option ng-repeat="start_point in delivery_start_points track by $index" ng-value="start_point.id" ng-selected="search.start_point_id == start_point.id">
                                            <% start_point.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive mb-2">
                            <table class="table table-hover table-condensed table-bordered table-head-border">
                                <thead class="sticky-thead">
                                <tr>
                                    <th>STT</th>
                                    <th>Tuyến đường</th>
                                    <th>Số Km</th>
                                    <th>Chi phí vé, xăng xe</th>
                                    <th>Lương đi lại</th>
                                    <th>Tổng chi phí</th>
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
                                <tr ng-repeat="r in roads track by $index">
                                    <td class="text-center v-align-middle"><% $index + 1 %></td>
                                    <td class="text-center v-align-middle"><% r.name %></td>
                                    <td class="text-center v-align-middle"><% r.km %></td>
                                    <td class="text-center v-align-middle">
                                        <input class="form-control text-right" ng-model="r.fuel_cost"/>
                                    </td>
                                    <td class="text-center v-align-middle">
                                        <input class="form-control text-right" ng-model="r.travel_cost"/>
                                    </td>
                                    <td class="text-center v-align-middle">
                                        <input class="form-control text-right" ng-model="r.total_cost" ng-disabled="true"/>
                                    </td>
                                    <td class="text-center v-align-middle">
                                        <button type="button" class="btn btn-link" title="Cập nhật" ng-click="update(r)">
                                            <i ng-if="!loading.submit" class="fa fa-save"></i>
                                            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                                        </button>
                                    </td>
                                </tr>
                                <!-- <tr ng-repeat-start="customer in customers track by $index">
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
                                <tr ng-repeat-end></tr> -->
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
@include('partials.modals.importExcel')
@endsection

@section('script')
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script>
        let DELIVERY_START_POINTS = @json($delivery_start_points);
        let START_POINT_ID = @json($start_point_id);
    </script>
    @include('partials.classes.sale.RoadTravelExpense')
    <script>
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('DeclareLimitDebt', function ($scope) {
            $scope.delivery_start_points = DELIVERY_START_POINTS;
            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 15;
            let draw = 0;

            $scope.search = {
                road_name: '',
                start_point_id: START_POINT_ID,
            }
            console.log($scope.delivery_start_points);
            console.log($scope.search);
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
                    url: "{{ route('TravelExpense.searchData') }}",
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
                        if (response.success && response.data.draw == draw) {
                            $scope.roads = response.data.roads.data.map(val => new RoadTravelExpense(val));
                            console.log($scope.roads);
                            $scope.total_items = response.data.roads.total;
                            $scope.current.page = response.data.roads.current_page;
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

            $scope.update = function(road) {
                $scope.loading.submit = true;
                $scope.errors = null;
                console.log(road.submit_data);
                $.ajax({
                    type: 'POST',
                    url: `/admin/sale/travel_expenses/${road.road_id}/update`,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: road.submit_data,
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

        app.controller('ImportExcel', function ($scope) {
            $scope.sample = "{{ asset('samples/ImportExcel_DanhMucChiPhiDiLai.xlsx') }}";
            $scope.import = function() {
                var url = "{!! route('TravelExpense.importExcel') !!}";
                var data = new FormData(document.getElementById('import-excel-form'));
                $scope.loading = true;
                $scope.errors = null;
                $scope.import_details = null;
                $.ajax({
                    type: 'POST',
                    url: url,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function(response) {
                        $scope.loading = false;
                        if (response.success) {
                            toastr.success(response.message);
                            $scope.import_details = response.details;
                        } else {
                            toastr.warning(response.message);
                            $scope.errors = response.errors;
                        }
                    },
                    error: function(error) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $('#import-excel').on('hidden.bs.modal', function (e) {
                document.getElementById('import-excel-form').reset();
                $scope.errors = null;
                $scope.import_details = null;
                $scope.$applyAsync();
            })
        });
    </script>
    @include('partials.confirm')
@endsection
