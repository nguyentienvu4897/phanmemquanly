@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu nhập kho: {{ $import->code }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h4><% form.type_name %></h4>
                    <div ng-if="form.parent_warehouse_import" class="ml-1" style="margin-bottom: 3px">
                        (Nhập lại cho phiếu <a href="/admin/warehouse/warehouse_imports/<% form.parent_warehouse_import.id %>/show" target="_blank"><% form.parent_warehouse_import.code %></a>)
                    </div>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_time %>
                    </div>
                </div>
                <div class="card-block">
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#chung" role="tab" aria-expanded="true">
                                Thông tin chung
                            </a>
                        </li>
                        <li class="nav-item" ng-if="form.has_delivery && form.transition_type == 2">
                            <a class="nav-link" data-toggle="tab" href="#van_chuyen" role="tab" aria-expanded="false">
                                Vận chuyển
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#boc_xep" role="tab" aria-expanded="false">
                                Bốc xếp
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="chung">
                            <div class="row">
                                <div class="col-md-3" ng-if="form.has_request">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Phiếu đề nghị nhập kho</label>
                                        <div class="form-control">
                                            <a href="/admin/warehouse/warehouse_import_requests/<% form.warehouse_import_request.id %>/show" target="_blank"><% form.warehouse_import_request.code %></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Người giao hàng</label>
                                        <input type="text" class="form-control" ng-value="form.shipper" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Kho nhập </label>
                                        <input type="text" class="form-control" ng-model="form.warehouse.name" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="form.has_request">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Người đề nghị</label>
                                        <input class="form-control" ng-value="form.warehouse_import_request.employee_create.info.fullname" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6" ng-if="form.warehouse_transfer">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Ứng với phiếu điều chuyển kho</label>
                                        <div class="form-control">
                                            <a href="/admin/warehouse/warehouse_transfers/<% form.warehouse_transfer.id %>/show" target="_blank">
                                                <% form.warehouse_transfer.code %>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group custom-group mb-0">
                                        <label class="form-label">Ghi chú</label>
                                        <textarea class="form-control" ng-value="form.note" disabled></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group mb-0">
                                        <label>File đính kèm: </label>
                                        <div class="d-flex">
                                            <div class="document-item mb-0" ng-repeat="d in form.documents">
                                                <a href="<% d %>" target="blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                <a href="<% d %>" target="blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="van_chuyen" ng-if="form.has_delivery && form.transition_type == 2">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Tuyến đường</label>
                                        <input type="text" class="form-control" ng-model="form.road.name" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Số Km dự kiến</label>
                                        <input type="text" class="form-control" ng-model="form.total_km_expected" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Số Km chốt</label>
                                        <input type="text" class="form-control" ng-model="form.total_km_actual" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Ghi chú vận chuyển</label>
                                        <input type="text" class="form-control" ng-model="form.transition_note" disabled>
                                    </div>
                                </div>
                            </div>
                            <label>Chuyến xe</label>
                            <div class="row">
                                <div class="col-md-4" ng-repeat="t in form.trips">
                                    <div class="form-group">
                                        <div class="form-control">
                                            <a href="/admin/warehouse/delivery_trips/<% t.trip.id %>/show" target="_blank" ng-if="t.trip.status == 1">
                                                <% t.trip.name %>
                                            </a>
                                            <span ng-if="t.trip.status != 1"><% t.trip.name %></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="boc_xep">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Loại hình thuê</label>
                                        <select class="select2 form-control" ng-model='form.arrange_delivery.rent_type' disabled>
                                            <option value="">Loại hình thuê</option>
                                            <option value="1" ng-selected="form.arrange_delivery.rent_type==1">Công ty</option>
                                            <option value="2" ng-selected="form.arrange_delivery.rent_type==2">Thuê ngoài</option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['rent_type'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Nhà cung cấp</label>
                                        <select class="select2 form-control" ng-model="form.arrange_delivery.supplier_id" disabled>
                                            <option value="">Nhà cung cấp</option>
                                            <option ng-repeat="s in supplies" ng-value="s.id" ng-selected="s.id == form.arrange_delivery.supplier_id">
                                                <% s.code +' '+ s.fullname %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['supplier_id'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Loại bốc xếp</label>
                                        <select class="select2 form-control" ng-model="form.arrange_delivery.arrange_type" disabled>
                                            <option value="">Loại bốc xếp</option>
                                            <option ng-repeat="a in arrangeDeliveries" ng-value="a.id" ng-selected= "a.id == form.arrange_delivery.arrange_type">
                                                <% a.type_name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['arrange_type'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Khối lượng hàng (Tấn)</label>
                                        <input type="text" only-number decimal-upto-2="2" class="form-control text-right" ng-model="form.arrange_delivery.weight" disabled>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['weight'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Đơn giá bốc xếp</label>
                                        <input type="text" class="form-control text-right" ng-model="form.arrange_delivery.price" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Số tiền</label>
                                        <input type="text" class="form-control text-right" ng-model="form.arrange_delivery.total_money" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>VAT</label>
                                        <div class="input-group mb-0">
                                            <input class="form-control text-right" type="text" only-number decimal-upto="2" ng-model="form.arrange_delivery.vat" disabled>
                                            <span class="input-group-addon">%</span>
                                            <input class="form-control text-right" type="text" value="<% form.arrange_delivery.vat_price %>" disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Số tiền sau VAT</label>
                                        <input type="text" class="form-control text-right" ng-model="form.arrange_delivery.after_total_money" disabled>
                                    </div>
                                </div>
                            </div>

                            <div class="card-header d-flex align-items-center">
                                <h4>Bảng chi tiết người nhận việc</h4>
                            </div>
                            <div class="card-block">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th class="space-normal">STT</th>
                                            <th class="td-width-300">Nhân viên
                                                <span ng-if="!form.mode == show" class="text-primary cursor-pointer f-14" ng-click="form.chooseEmployee()"><i class="fa fa-plus"></i></span></th>
                                            <th class="space-normal">Số tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="item in form.executors">
                                            <td class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td class="v-align-middle">
                                                <% item.employee_name %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <input type="text" class="form-control" ng-model="item.employee_price" disabled/>
                                                <span class="invalid-feedback d-block" role="alert" >
                                                    <strong><% errors['executors.' + $index + '.employee_price'][0] %></strong>
                                                </span>
                                            </td>
                                        </tr>

                                        <tr ng-if="form.executors.length == 0">
                                            <td colspan="5">
                                                Không có dữ liệu
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['executors'][0] %></strong>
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
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                               role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}">
                                <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa <span class="text-danger">(*)</span>
                            </a>
                        </li>
                        <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                            <a class="nav-link" data-toggle="tab" href="#tab_product<% $index %>" role="tab" aria-expanded="true"
                               ng-class="{'active': form.active_product == $index}" >
                                <% tab.name %>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <table class="table table-bordered no-more-tables table-head-border table-hover">
                                <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2">Tên hàng hóa</th>
                                    <th rowspan="2">Model</th>
                                    <th rowspan="2">Mã hàng hóa</th>
                                    <th rowspan="2">Thương hiệu</th>
                                    <th rowspan="2">Đơn vị tính</th>
                                    <th rowspan="2">SL đề nghị</th>
                                    <th rowspan="2">SL thực nhập</th>
                                    <th colspan="2" class="text-center">Chi tiết</th>
                                </tr>
                                <tr>
                                    <th class="text-center">Vị trí</th>
                                    <th class="text-center">SL nhập</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat-start="product in form.products">
                                    <td rowspan="<% product.rowspan %>"><% $index + 1 %></td>
                                    <td rowspan="<% product.rowspan %>"><% product.product_name %></td>
                                    <td rowspan="<% product.rowspan %>"><% product.model_name %></td>
                                    <td rowspan="<% product.rowspan %>"><% product.code %></td>
                                    <td rowspan="<% product.rowspan %>"><% product.brand_name %></td>
                                    <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center"><% product.request_qty %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center"><% product.qty %></td>
                                    <td colspan="2" class="p-0"></td>
                                </tr>
                                <tr ng-repeat="d in product.details">
                                    <td><% d.position.code %></td>
                                    <td class="text-center"><% d.qty %></td>
                                </tr>
                                <tr ng-repeat-end></tr>
                                <tr>
                                    <td colspan="6" class="text-center"><b>Tổng cộng</b></td>
                                    <td class="text-center"><b><% form.sum_request_qty %></b></td>
                                    <td class="text-center"><b><% form.sum_qty %></b></td>
                                    <td></td>
                                    <td class="text-center"><b><% form.sum_qty %></b></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane p-0" id="tab_product<% $index %>" ng-repeat="tab in form.tabs track by $index">
                            <table class="table table-bordered no-more-tables table-head-border table-hover" ng-if="form.warehouse_import_request.id">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Thương hiệu</th>
                                    <th>Đơn vị tính</th>
                                    <th>SL đề nghị</th>
                                    <th>SL thực nhập</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="product in tab.products">
                                    <td><% $index + 1 %></td>
                                    <td><% product.contract_product.product_name %></td>
                                    <td><% product.contract_product.model_name %></td>
                                    <td><% product.contract_product.code %></td>
                                    <td><% product.contract_product.brand_name %></td>
                                    <td><% product.contract_product.unit_name %></td>
                                    <td class="text-center"><% product.qty | number %></td>
                                    <td class="text-center"><% product.qty | number %></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card" ng-if="form.comment">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <textarea class="form-control" rows="3" ng-model="form.comment" disabled></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="text-right">
        @if ($import->canApprove())
        <a href="#denyRequest" data-toggle="modal" class="btn btn-danger btn-cons">
            <i class="fa fa-times"></i> Không duyệt
        </a>
        <a href="{{ route('productImport.create') }}?warehouse_import_id={{$import->id}}" class="btn btn-success btn-cons">
            <i class="fa fa-sticky-note-o"></i> Tạo phiếu nhập hàng
        </a>
        @endIf
        @if ($import->canEdit())
        <a href="{{ route('warehouseImport.edit', $import->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Sửa
        </a>
        <a href="javascript:;" ng-click="cancel()" class="btn btn-danger btn-cons">
            <i class="fa fa-pencil"></i> Hủy
        </a>
        @endIf
        <a href="{{ route('warehouseImport.all') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
    <div class="modal fade" id="denyRequest" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Ghi chú duyệt</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <textarea rows="3" class="form-control" ng-model="comment"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.comment">
                            <strong><% errors.comment[0] %></strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" ng-click="deny()" ng-disabled="loading.deny">
                        <i ng-if="!loading.deny" class="fa fa-save"></i>
                        <i ng-if="loading.deny" class="fa fa-spinner fa-spin"></i>
                        Xác nhận
                    </button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>   Hủy</button>
                </div>
            </div>
        </div>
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
@include('partials.classes.warehouse.ActivityDeliveryTrip')
@include('partials.classes.warehouse.WarehouseImportLotDetail')
@include('partials.classes.warehouse.WarehouseImportLot')
@include('partials.classes.warehouse.WarehouseImportTabProduct')
@include('partials.classes.warehouse.WarehouseImportTab')
@include('partials.classes.warehouse.WarehouseImportArrangeDelivery')
@include('partials.classes.warehouse.WarehouseImportExecutor')
@include('partials.classes.warehouse.WarehouseImport')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = new WarehouseImport(@json($data), 'show');
    $scope.employees = @json($employees);
    $scope.arrangeDeliveries = @json($arrangeDeliveries);
    $scope.supplies = @json($supplies);

    console.log($scope.form);

    @include('warehouse.warehouse_imports.formJs')

    $scope.deny = function() {
        $scope.loading.deny = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('warehouseImport.deny', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                comment: $scope.comment
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('warehouseImport.forAccounting') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.deny = false;
                $scope.$applyAsync();
            }
        });
    }

    $scope.cancel = function() {
        $scope.loading.deny = true;
        $.ajax({
            type: 'GET',
            url: "{{ route('warehouseImport.cancel', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('warehouseImport.all') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.deny = false;
                $scope.$applyAsync();
            }
        });
    }
})
</script>
@endsection
