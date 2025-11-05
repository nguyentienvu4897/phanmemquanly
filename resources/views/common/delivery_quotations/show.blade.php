@extends('layouts.app')

@section('css')
@endsection

@section('title')
Mẫu báo giá vận chuyển {{ $object->code }}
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
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Ngày hiệu lực từ:</label>
                                <div class="input-group">
                                    <div class="input-group mb-0">
                                        <input class="form-control date" type="text"
                                               ng-model="form.date_valid_from" disabled>

                                        <span class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </span>
                                    </div>
                                </div>
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors['date_valid_from']">
                                            <strong><% errors['date_valid_from'][0] %></strong>
                            </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Ngày hiệu lực đến</label>
                                <div class="input-group">
                                    <div class="input-group mb-0">
                                        <input class="form-control date" type="text"
                                               ng-model="form.date_valid_to" disabled>
                                        <span class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </span>
                                    </div>
                                </div>
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors['date_valid_to']">
                                            <strong><% errors['date_valid_to'][0] %></strong>
                            </span>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Số Km tính cước vượt trội</label>
                                <input type="text" class="form-control" ng-model="form.km_actual" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['km_actual']">
                                            <strong><% errors['km_actual'][0] %></strong>
                            </span>
                        </div>


                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Áp dụng cho bảng giá hiệu lực</label>
                                <select class="form-control select2" ng-model="form.price_list_valid_id"  ng-change="changePriceListValid(form.price_list_valid_id)" disabled>
                                    <option value="">Chọn bảng giá hiệu lực</option>
                                    <option ng-repeat="l in priceListValid track by $index" ng-value="l.id"
                                            ng-selected="l.id == form.price_list_valid_id">
                                        <% l.code %>
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Ghi chú</label>
                                <textarea rows="3" class="form-control" ng-model="form.note" disabled></textarea>
                                <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.note[0] %></strong>
                            </span>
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
                                        <% v.vehicle_category.name%>
                                    </th>
                                </tr>
                                <tr>
                                    <th ng-repeat="p in form.payloads">
                                        <% p.vehicle_payload.name %>
                                    </th>
                                </tr>
                                <tr>
                                    <th>Giá cước vượt trội</th>
                                    <th>-</th>
                                    <th ng-repeat="p in form.payloads" class="text-right">
                                        <input class="form-control" disabled>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="r in form.roads">
                                    <td>
                                        <% r.road.name %>
                                    </td>
                                    <td class="text-center">
                                        <% r.km %>
                                    </td>
                                    <td ng-repeat="p in form.payloads" class="text-right">
                                        <input class="form-control" disabled>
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
        @if ($object->canSummaryCost())
        <a href="{{ route('DeliveryCostSummary.create') }}?delivery_quotation_id={{ $object->id }}" class="btn btn-success btn-cons">
            <i class="fa fa-check"></i> Tổng hợp giá đề xuất
        </a>
        @endIf
        <a href="{{ route('DeliveryQuotation.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
@include('partials.classes.common.DeliveryContract')
<script>
app.controller('Common', function($scope) {
    $scope.loading = {};
    $scope.form = new DeliveryContract(@json($object));
    @include('common.delivery_quotations.formJs')

    $scope.arrayInclude = arrayInclude;
})
</script>
@endsection
