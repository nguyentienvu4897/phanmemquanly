@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
        .classify-section {
            height: 300px;
            max-height: 300px;
            overflow: auto;
            border: 1px solid #ccc;
            padding: 5px;
        }
        #summary {
            background-color: #e0ffd9;
        }
    </style>
@endsection

@section('title')
    Bảng giá hiệu lực vận chuyển
@endsection

@section('content')
    <div ng-controller="Warehouse">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-block">
                        <ul class="nav nav-tabs tabs nav-quotation nav-quotation-detail" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#thong_tin_chung">
                                    <i class="fa fa-exclamation-circle"></i> Thông tin chung
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#bao_gia">
                                    <i class="fa fa-exclamation-circle"></i> Báo giá
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content p-2 border">
                            <div class="tab-pane p-0 active" id="thong_tin_chung">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label">Ngày hiệu lực từ: {{\Carbon\Carbon::parse($data->date_valid_from)->format('d/m/Y')}} -
                                                {{\Carbon\Carbon::parse($data->date_valid_to)->format('d/m/Y')}}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-9">
                                        <div class="form-group">
                                            <label class="form-label">Công ty áp dụng: {{\App\Model\Common\Company::find($data->company_id)->name}}</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label">Số km tính cước vượt trội: {{number_format($data->km_actual)}}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane p-0" id="bao_gia">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <table class="table table-bordered no-more-tables table-head-border">
                                                <thead>
                                                <tr>
                                                    <th style="width: 60px">STT</th>
                                                    <th style="min-width: 350px">Nhà cung cấp</th>
                                                    <th>File</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr ng-repeat="quotation in data.quotationsMap">
                                                    <td class="text-center"><% $index + 1 %></td>
                                                    <td ><% quotation.supplier.fullname %></td>
                                                    <td style="width: 20%" ng-bind-html="trustAsHtml(quotation.attachments)"></td>

                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



                <div class="card">
                    <div class="card-header">
                        <h4>Lọc tuyến đường</h4>
                        <div class="card-header-right">
                            <i class="fa fa-chevron-up" data-toggle="collapse" href="#filter" aria-expanded="true"></i>
                        </div>
                    </div>
                    <div class="card-block collapse show" id="filter">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label>Tuyến đường: </label>
                                    <select class="form-control select2" ng-model="road_ids" multiple>
                                        <option ng-repeat="road in data.all_roads" ng-value="road.id"><% road.name %></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="text-right">
                            <button class="btn btn-primary" ng-click="filter(1)" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                                Lọc
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4>Chi tiết</h4>
                    </div>
                    <div class="card-block collapse show" id="filter">
                        <table class="table table-hover table-condensed table-bordered table-head-border">
                            <thead>
                            <tr>
                                <th rowspan="2">Tuyến đường</th>
                                <th rowspan="2">Số km</th>
                                <th ng-repeat="v in data.vehicles" colspan="<% v.payloads.length %>">
                                    <% v.vehicle.name%>
                                </th>
                            </tr>
                            <tr>
                                <th ng-repeat="p in data.payloads">
                                    <% p.payload.name %>
                                </th>
                            </tr>
                            <tr>
                                <th>Giá cước vượt trội</th>
                                <th>-</th>
                                <th ng-repeat="p in data.payloads" class="text-right">
                                    <span><% p.extra_price %></span>
                                </th>
                            </tr>
                            </thead>

                            <tbody>
{{--                            <tr ng-repeat="r in data.roads">--}}
{{--                                <td>--}}
{{--                                    <% r.road.name %>--}}
{{--                                </td>--}}
{{--                                <td class="text-center">--}}
{{--                                    <% r.km %>--}}
{{--                                </td>--}}
{{--                                <td ng-repeat="p in data.payloads" class="text-right">--}}
{{--                                    <% p.roads[$parent.$index].cost %>--}}
{{--                                </td>--}}
{{--                            </tr>--}}
                            <tr ng-repeat="road in roads">
                                <td>
                                    <% road.name %>
                                </td>
                                <td class="text-center">
                                    <% road.km | number %>
                                </td>
                                <td ng-repeat="p in road.payloads" class="text-right">
                                    <% p.cost !=0 ? (p.cost | number) : '_' %>
                                </td>
                            </tr>

                            </tbody>
                        </table>

                        <div class="text-right">
                            <ul uib-pagination ng-change="pageChanged()" total-items="total_items" ng-model="current.page" max-size="10"
                                class="pagination-sm" boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›" first-text="«" last-text="»">
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('partials.modals.searchProduct')
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    @include('partials.classes.common.ListPriceDelivery')
    <script>
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Warehouse', function ($scope) {
            $scope.data = new ListPriceDelivery(@json($data));

            console.log($scope.data.payloads)
            $scope.arrayInclude = arrayInclude;

            $scope.current = {page: 1};
            $scope.loading = {};
            $scope.per_page = 20;
            let draw = 0;

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };

            $scope.filter = function(page = 1) {
                draw++;
                $scope.current.page = page;
                $scope.loading.search = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('price-list-valid-delivery.getRoadData', $data->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': "{{csrf_token()}}"
                    },
                    data: {
                        road_ids: $scope.road_ids,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                        draw: draw
                    },
                    success: function(response) {
                        if (response.success) {
                            $scope.roads = response.data.data;
                            $scope.total_items = response.data.total;
                            $scope.current.page = response.data.current_page;

                            console.log(response.data)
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
        })
    </script>
@endsection
