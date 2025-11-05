@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

@endsection

@section('title')
Phiếu xuất hàng mượn: {{ $data['code'] }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Thông tin chung</h4>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_time %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Phiếu yêu cầu xuất bán hàng mượn</label>
                                <input type="text" class="form-control" placeholder="Phiếu yêu cầu xuất bán hàng mượn..."
                                    value="<% form.parent.code %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Phiếu xuất mượn</label>
                                <div class="p-2 form-control d-flex flex-wrap align-items-center">
                                    <div ng-if="!form.product_export_requests || !form.product_export_requests.length">Chưa chọn phiếu xuất mượn</div>
                                    <div ng-if="form.product_export_requests" ng-repeat="item in form.product_export_requests"
                                        class="m-1 px-2 py-1 btn btn-secondary">
                                        <a target="_blank" class="text-light" href="/admin/warehouse/product_export_requests/<% item.id %>/show"><% item.code %></a>
                                    </div>
                                </div>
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
                    <div class="table-responsive">

                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th rowspan="2">STT</th>
                                <th rowspan="2">Tên hàng hóa</th>
                                <th rowspan="2">Đơn vị tính</th>
                                <th rowspan="2">Đơn giá bán</th>
                                <th rowspan="2">Đơn giá vốn</th>
                                <th rowspan="2">Số lượng</th>
                                <th colspan="2">Chi tiết</th>
                            </tr>
                            <tr>
                                <th style="min-width: 120px">Phiếu mượn</th>
                                <th style="min-width: 100px">Xuất</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat-start="product in form.products" ng-class="{'disabled': !product.can_export}">
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                    <td rowspan="<% product.rowspan %>">
                                        <div><% product.product_name %></div>
                                        <div><b>Model: </b><% product.model_name %></div>
                                        <div><b>Mã: </b><% product.code %></div>
                                        <div><b>Thương hiệu: </b><% product.brand_name %></div>
                                    </td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.unit_name %> <% product.unit_coefficient != 1 ? '(x' + product.unit_coefficient + ')' : '' %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.price | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.export_price | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.borrow_export_qty | number %></td>
                                    <td colspan="2" class="p-0" ng-if="product.details.length"></td>
                                    <td colspan="2" class="text-center v-align-middle" ng-if="!product.details.length">
                                        Chưa có phiếu mượn
                                    </td>
                                </tr>
                                <tr ng-repeat="d in product.details" ng-class="{'disabled': !product.can_export}">
                                    <td class="text-center v-align-middle">
                                        <a target="_blank" href="/admin/warehouse/product_export_requests/<% d.product_export_request.id %>/show">
                                            <% d.product_export_request.code %>
                                        </a>
                                    </td>
                                    <td class="text-center v-align-middle">
                                        <% d.qty %>
                                    </td>
                                </tr>
                                <tr ng-repeat-end></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr>
    <div class="text-right">
        <a href="{{ route('borrowExport.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>

</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.warehouse.BorrowExportProductDetail')
@include('partials.classes.warehouse.BorrowExportProduct')
@include('partials.classes.warehouse.BorrowExport')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.types = BORROW_SELL_TYPES;
    $scope.loading = {};
    $scope.form = new BorrowExport(@json($data), 'show');
})
</script>
@endsection
