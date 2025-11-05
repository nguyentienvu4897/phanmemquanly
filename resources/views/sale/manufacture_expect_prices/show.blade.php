@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection

@section('title')
Cập nhật giá theo hãng
@endsection

@section('content')
<div ng-controller="Sale">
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
                                <label>Hãng sản xuất</label>
                                <select class="form-control select2" ng-model="form.manufacture_id" disabled>
                                    <option value="">Chọn hãng</option>
                                    <option ng-repeat="m in form.manufactures" value="<% m.id %>" ng-selected="m.id == form.manufacture_id">
                                        <% m.name %>
                                    </option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Ngày hiệu lực</label>
                                <input class="form-control date" ng-model="form.effect_date" disabled>
                            </div>
                            <div class="form-group">
                                <label>Hàng hóa ngoại lệ</label>
                                <div class="form-control d-flex flex-wrap">
                                    <div class="btn btn-info mx-1 my-1" ng-repeat="p in form.except_products">
                                        <% p.code %> - <% p.name || p.product_name %>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-hover table-condensed table-bordered table-head-border">
                                <thead>
                                    <tr>
                                        <th>Loại giá</th>
                                        <th>Thay đổi (%)</th>
                                        <th>Định mức đàm phán giá (%)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="t in form.types track by $index">
                                        <td>
                                            <% t.name %>
                                        </td>
                                        <td class="text-center"><% t.change | number %></td>
                                        <td class="text-center"><% t.sale_max_percent | number %></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="text-right">
        <a href="{{ route('manufactureExpectPrice.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.sale.ManufactureExpectPriceType')
@include('partials.classes.sale.ManufactureExpectPrice')
<script>
app.controller('Sale', function($scope) {
    $scope.loading = {};
    $scope.form = new ManufactureExpectPrice(@json($object));
    $scope.arrayInclude = arrayInclude;
})
</script>
@endsection
