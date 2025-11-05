@extends('layouts.app')

@section('css')
@endsection

@section('title')
Công thức vận chuyển {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Common">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Thông tin chung</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Công ty</label>
                                <select class="form-control select2" ng-model="form.company_id" disabled>
                                    <option value="">Chọn công ty</option>
                                    <option ng-repeat="s in form.companies" ng-value="s.id" ng-selected="s.id == form.company_id">
                                        <% s.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Kho xuất phát</label>
                                <select class="form-control select2" ng-model="form.warehouses" multiple disabled>
                                    <option ng-repeat="w in form.all_warehouses" ng-value="w.id" ng-selected="arrayInclude(form.warehouses, w.id)">
                                        <% w.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Ghi chú</label>
                                <input type="text" class="form-control" ng-model="form.note" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block">
                    <div class="table-responsive w-100">
                        <table class="table table-bordered no-more-tables table-hover table-head-border">
                            <thead>
                                <tr>
                                    <th rowspan="2">Tuyến đường</th>
                                    <th rowspan="2">Số km</th>
                                    <th ng-repeat="v in form.vehicles" colspan="<% v.payloads.length %>">
                                        <% v.vehicle_category.name %>
                                    </th>
                                </tr>
                                <tr>
                                    <th ng-repeat="p in form.payloads">
                                        <% p.vehicle_payload.name %>
                                    </th>
                                </tr>
                                <tr>
                                    <th>Định mức công lái xe</th>
                                    <th>-</th>
                                    <th ng-repeat="p in form.payloads" class="text-right">
                                        <% p.driver_salary %>
                                    </th>
                                </tr>
                                <tr>
                                    <th>Định mức xăng</th>
                                    <th>-</th>
                                    <th ng-repeat="p in form.payloads" class="text-right">
                                        <% p.fuel %>
                                    </th>
                                </tr>
                                <tr>
                                    <th>Chi phí hao mòn</th>
                                    <th>-</th>
                                    <th ng-repeat="p in form.payloads" class="text-right">
                                        <% p.depreciation %>
                                    </th>
                                </tr>
                                <tr>
                                    <th>Định mức mãi lộ</th>
                                    <th>-</th>
                                    <th ng-repeat="p in form.payloads" class="text-right">
                                        <% p.bribery_cost %>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="r in form.roads">
                                    <td>
                                        <% r.road.name %>
                                    </td>
                                    <td class="text-right">
                                        <% r.km %>
                                    </td>
                                    <td ng-repeat="p in form.payloads" class="text-right">
                                        <% p.roads[$parent.$index].road_cost %>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr>
    <div class="text-right">
        <a href="{{ route('tanPhatDelivery.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
@include('partials.classes.common.TanPhatDelivery')
<script>
app.controller('Common', function($scope) {
    $scope.loading = {};
    $scope.form = new TanPhatDelivery(@json($object));
    $scope.form.warehouses = $scope.form.warehouses.map(val => val.id)
    $scope.arrayInclude = arrayInclude;
})
</script>
@endsection
