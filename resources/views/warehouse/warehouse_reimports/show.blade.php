@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu nhập lại: {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Thông tin chung</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Phiếu xuất kho</label>
                                <div class="form-control">
                                    <a href="/admin/warehouse/warehouse_exports/<% form.warehouse_export.id %>/show" target="_blank">
                                        <% form.warehouse_export.code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kho</label>
                                <input type="text" class="form-control" ng-model="form.warehouse.name" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ngày lập</label>
                                <input class="form-control" ng-value="form.created_time" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Người lập</label>
                                <input class="form-control" ng-value="form.creator" disabled>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.has_contract">
                            <div class="form-group">
                                <label>Hợp đồng</label>
                                <input type="text" class="form-control" ng-model="form.contract.code" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Người nhận hàng</label>
                                <input type="text" class="form-control" ng-value="form.receiver.info.fullname" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ghi chú</label>
                                <input type="text" class="form-control" ng-value="form.note" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="row" ng-if="form.has_customer">
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Mã khách hàng: </b><% form.customer.code || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Khách hàng: </b><% form.customer_name || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Số điện thoại: </b><% form.customer_mobile || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Địa chỉ: </b><% form.customer_address || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.customer_type == 2">
                            <div class="form-group">
                                <b>Người liên hệ: </b><% form.customer_contact_name || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.customer_type == 2">
                            <div class="form-group">
                                <b>Điện thoại liên hệ: </b><% form.customer_contact_phone || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Điạ chỉ giao hàng: </b><% form.delivery_place || '_____' %>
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
                <table class="table table-bordered no-more-tables table-head-border table-hover" ng-if="form.warehouse_export.id">
                        <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">Tên hàng hóa</th>
                            <th rowspan="2">Model</th>
                            <th rowspan="2">Mã hàng hóa</th>
                            <th rowspan="2">Thương hiệu</th>
                            <th rowspan="2">Đơn vị tính</th>
                            <th rowspan="2">Tổng SL</th>
                            <th colspan="3">Chi tiết</th>
                        </tr>
                        <tr>
                            <th>Vị trí</th>
                            <th>Lô</th>
                            <th>SL</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat-start="product in form.products">
                                <td rowspan="<% product.rowspan_show %>"><% $index + 1 %></td>
                                <td rowspan="<% product.rowspan_show %>"><% product.product_name %></td>
                                <td rowspan="<% product.rowspan_show %>"><% product.model_name %></td>
                                <td rowspan="<% product.rowspan_show %>"><% product.code %></td>
                                <td rowspan="<% product.rowspan_show %>"><% product.brand_name %></td>
                                <td rowspan="<% product.rowspan_show %>"><% product.unit_name %></td>
                                <td rowspan="<% product.rowspan_show %>" class="text-center"><% product.qty %></td>
                                <td colspan="3" class="p-0"></td>
                            </tr>
                            <tr ng-repeat="d in product.details">
                                <td><% d.position.code %></td>
                                <td><% d.import_lot.lot_number %></td>
                                <td class="text-center"><% d.qty %></td>
                            </tr>
                            <tr ng-repeat-end>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="text-right">
        <a href="{{ route('warehouseReImport.all') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.warehouse.WarehouseReImportLotDetail')
@include('partials.classes.warehouse.WarehouseReImportLot')
@include('partials.classes.warehouse.WarehouseReImport')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = new WarehouseReImport(@json($data));
})
</script>
@endsection
