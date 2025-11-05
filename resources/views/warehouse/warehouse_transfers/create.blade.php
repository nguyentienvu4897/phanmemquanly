@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Tạo phiếu điều chuyển kho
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
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['warehouse_export_request_id']">
                                    <strong><% errors['warehouse_export_request_id'][0] %></strong>
                                </span>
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
                                <input class="form-control" ng-value="form.warehouse_export_request.warehouse.name" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kho nhập</label>
                                <input class="form-control" ng-value="form.warehouse_export_request.import_warehouse.name" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Ghi chú</label>
                                <input type="text" class="form-control" ng-model="form.note">
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['note']">
                                    <strong><% errors['note'][0] %></strong>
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
                                        <div class="d-flex justify-content-between align-items-center mb-2" style="width: 560px" ng-repeat="d in product.export_details">
                                            <div style="width: 160px">
                                                <div class="input-group mb-0">
                                                    <input type="text" class="form-control" placeholder="Chọn vị trí xuất..."
                                                        value="<% d.position.code %>" disabled>
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-secondary" type="button" ng-click="selectPosition(d, product.product_id, product.unit_id, form.warehouse_id, 'export')">
                                                            <i class="fa fa-search"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$index + '.export_details.' + $index + '.position_id'][0] %></strong>
                                                </span>
                                            </div>
                                            <div style="width: 200px">
                                                <div class="input-group mb-0">
                                                    <input type="text" class="form-control" placeholder="Chọn lô..."
                                                        value="<% d.import_lot.lot_number %>" disabled>
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-secondary" type="button" ng-disabled="!d.position || !d.position.id"
                                                            ng-click="selectImportLot(d, product.product_id, product.unit_id, d.position.id)">
                                                            <i class="fa fa-search"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$index + '.export_details.' + $index + '.import_lot_id'][0] %></strong>
                                                </span>
                                            </div>
                                            <div style="width: 45px">
                                                Tồn:
                                                <span ng-class="{'text-danger font-weight-bold': d.import_lot.unit_qty < d.qty}">
                                                    <% d.import_lot.unit_qty ? (d.import_lot.unit_qty | number) : '-' %>
                                                </span>
                                            </div>
                                            <div style="width: 120px">
                                                <input class="form-control" ng-model="d.qty" ng-blur="product.checkExportQty()">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$index + '.export_details.' + $index + '.qty'][0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-between mb-2" style="width: 300px" ng-repeat="d in product.import_details">
                                            <div style="width: 160px">
                                                <div class="input-group mb-0">
                                                    <input type="text" class="form-control" placeholder="Chọn vị trí nhập..."
                                                        value="<% d.position.code %>" disabled>
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-secondary" type="button" ng-click="selectPosition(d, product.product_id, product.unit_id, form.import_warehouse_id, 'import')">
                                                            <i class="fa fa-search"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$index + '.import_details.' + $index + '.position_id'][0] %></strong>
                                                </span>
                                            </div>
                                            <div style="width: 120px">
                                                <input class="form-control" ng-model="d.qty" ng-blur="product.checkImportQty()">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$index + '.import_details.' + $index + '.qty'][0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <span class="invalid-feedback d-block" role="alert"
                        ng-if="errors && errors['products']">
                        <strong><% errors['products'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>
    </div>
    @include('partials.modals.selectPositionModal')
    @include('partials.modals.selectImportLotModal')

    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Điều chuyển
        </button>
        <a href="{{ route('warehouseTransfer.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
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
    $scope.form = new WarehouseTransfer({warehouse_export_request: @json($data)}, 'init');
    var searchPositionType = 'export';

    const urlParams = new URLSearchParams(window.location.search);

    $scope.submit = function() {
        let data = $scope.form.submit_data;
        data.warehouse_export_request_id = urlParams.get('warehouse_export_request_id');
        $scope.loading.submit = true;
        $scope.$applyAsync();
        $.ajax({
            type: 'POST',
            url: "{{ route('warehouseTransfer.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('warehouseTransfer.index') }}";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.submit = false;
                $scope.$applyAsync();
            }
        });
    }

    @include('partials.modals.js.selectPositionModalJs')
    @include('partials.modals.js.selectImportLotModalJs')

    $scope.choosePosition = function(obj, position) {
        obj.position = position;
        $("#searchPosition").modal('hide');
    }

    $scope.chooseImportLot = function(obj, import_lot) {
        if (obj.lot.checkExistLot(obj.position.id, import_lot.id, obj)) {
            toastr.warning('Thông tin đã tồn tại');
            return;
        }
        if (!import_lot.unit_qty) {
            toastr.warning('Không có hàng hóa');
            return;
        }
        obj.import_lot = import_lot;
        $("#searchImportLot").modal('hide');
    }
})
</script>
@endsection
