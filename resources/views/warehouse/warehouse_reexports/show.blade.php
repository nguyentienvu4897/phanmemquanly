@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu xuất lại: {{ $object->code }}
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
                                <label class="form-label">Phiếu nhập kho</label>
                                <div class="form-control">
                                    <a href="/admin/warehouse/warehouse_imports/<% form.warehouse_import.id %>/show" target="_blank">
                                        <% form.warehouse_import.code %>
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
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Người giao hàng</label>
                                <input type="text" class="form-control" ng-value="form.warehouse_import.shipper" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ghi chú</label>
                                <input type="text" class="form-control" ng-value="form.note" disabled>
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
                <table class="table table-bordered no-more-tables table-head-border table-hover">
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
        <a href="{{ route('warehouseReExport.index') }}" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.WarehouseReExportLotDetail')
@include('partials.classes.warehouse.WarehouseReExportLot')
@include('partials.classes.warehouse.WarehouseReExport')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = new WarehouseReExport(@json($data));
})
</script>
@endsection
