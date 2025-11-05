@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu điều chuyển kho: {{ $object->code }}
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
                                <label class="form-label">Phiếu đề nghị</label>
                                <input type="text" class="form-control" placeholder="Đề nghị xuất kho..."
                                    value="<% form.warehouse_export_request.code %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Người đề nghị</label>
                                <input class="form-control" ng-value="form.warehouse_export_request.employee_create.info.fullname" disabled>
                            </div>
                        </div>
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
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kho xuất</label>
                                <input class="form-control" ng-value="form.from_warehouse.name" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kho nhập</label>
                                <input class="form-control" ng-value="form.to_warehouse.name" disabled>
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
                        <table class="table table-bordered no-more-tables table-head-border table-hover">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th style="min-width: 200px">Tên hàng hóa</th>
                                <th>Mã hàng hóa</th>
                                <th>Đơn vị tính</th>
                                <th>SL điều chuyển</th>
                                <th class="text-center">Chi tiết xuất</th>
                                <th class="text-center">Chi tiết nhập</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="product in form.products">
                                    <td><% $index + 1 %></td>
                                    <td><% product.product_name %></td>
                                    <td><% product.code %></td>
                                    <td><% product.unit_name %></td>
                                    <td class="text-center"><% product.request_qty | number %></td>
                                    <td>
                                        <div class="d-flex justify-content-between align-items-center mb-2" style="width: 360px" ng-repeat="d in product.export_details">
                                            <div style="width: 100px">
                                                <b>Vị trí:</b> <% d.position_code %>
                                            </div>
                                            <div style="width: 160px">
                                                <b>Lô:</b> <% d.import_lot.lot_number %>
                                            </div>
                                            <div style="width: 80px" class="text-center">
                                                <b>SL</b>: <% d.qty %>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-between mb-2" style="width: 200px" ng-repeat="d in product.import_details">
                                            <div style="width: 100px">
                                                <b>Vị trí:</b> <% d.position_code %>
                                            </div>
                                            <div style="width: 80px" class="text-center">
                                                <b>SL</b>: <% d.qty %>
                                            </div>
                                        </div>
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
        @if ($object->canApprove())
        <a href="{{ route('productTransfer.create') }}?warehouse_transfer_id={{$object->id}}" class="btn btn-success btn-cons">
            <i class="fa fa-file-o"></i> Tạo phiếu điều chuyển hàng
        </a>
        @endIf
        <a href="{{ route('warehouseTransfer.index') }}" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.WarehouseTransferLotImport')
@include('partials.classes.warehouse.WarehouseTransferLotExport')
@include('partials.classes.warehouse.WarehouseTransferLot')
@include('partials.classes.warehouse.WarehouseTransfer')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = new WarehouseTransfer(@json($data));
})
</script>
@endsection
