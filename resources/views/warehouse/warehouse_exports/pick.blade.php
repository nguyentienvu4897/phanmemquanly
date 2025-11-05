@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    .arrange-group {
        min-height: 200px;
        height: 100%;
        padding: 0 10px 10px 10px;
    }

    .arrange-group div[dnd-list] .dndDraggingSource {
        display: none;
    }

    .arrange-group div[dnd-list] .dndPlaceholder {
        background-color: #ddd;
        display: block;
        min-height: 42px;
    }

    .arrange-group div[dnd-list] li.selected {
        background-color: #dff0d8;
        color: #3c763d;
    }
</style>
@endsection

@section('title')
Phiếu đi lấy hàng
@endsection

@section('breadcrumb')
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4><% form.type_name %></h4>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_time %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-3" ng-if="form.type == 18">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Loại yêu cầu</label>
                                <select class="form-control select2" ng-model="form.type" disabled>
                                    <option value="">Loại yêu cầu</option>
                                    <option ng-repeat="type in types" ng-value="type.id" ng-selected="form.type == type.id">
                                        <% type.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.type[0] %></strong>
                            </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Phiếu đề nghị xuất kho</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control"
                                        value="<% form.warehouse_export_request.code %>" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Người nhận hàng</label>
                                <input type="text" class="form-control" ng-model="form.receiver.info.fullname" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Kho xuất</label>
                                <input type="text" class="form-control" ng-model="form.warehouse.name" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Người đề nghị</label>
                                <input class="form-control" ng-value="form.warehouse_export_request.employee_create.info.fullname" disabled>
                            </div>
                        </div>
                        <div ng-class="{'col-md-9': form.type == 18, 'col-md-12': form.type != 18}">
                            <div class="form-group custom-group">
                                <label class="form-label">Ghi chú</label>
                                <input type="text" class="form-control" ng-model="form.note" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Các phiếu lấy hàng</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6 mb-2" ng-repeat="group in groups">
                            <div class="border arrange-group">
                                <div class="border-bottom py-2 mb-2 d-flex align-items-center">
                                    <b>Phiếu <% $index + 1 %></b>
                                    <div class="ml-3" style="width: 180px">
                                        <select class="form-control select2-dynamic" ng-model="group.employee_id">
                                            <option value="" ng-selected="!group.employee_id">Chọn người đi lấy</option>
                                            <option ng-repeat="e in employees" ng-value="e.id" ng-selected="e.id == group.employee_id">
                                                <% e.name %>
                                            </option>
                                        </select>
                                    </div>
                                    <div class="ml-3" style="width: 180px" ng-if="form.transition_type == 2">
                                        <select class="form-control select2-dynamic" ng-model="group.delivery_trip_id">
                                            <option value="" ng-selected="!group.delivery_trip_id">Chọn chuyến xe</option>
                                            <option ng-repeat="e in form.trips" ng-value="e.trip.id" ng-selected="e.trip.id == group.delivery_trip_id">
                                                <% e.trip.name %>
                                            </option>
                                        </select>
                                    </div>
                                    <a class="ml-auto btn btn-primary" ng-if="group.items.length && group.employee_id" target="_blank"
                                        href="<% printGroup($index, group) %>"
                                        ng-attr-title="<% !group.employee_id ? 'Chưa chọn người đi lấy' : '' %>">
                                        <i class="fa fa-print"></i> In
                                    </a>
                                </div>
                                <div dnd-list="group.items" class="h-100">
                                    <div class="border py-2 d-flex align-items-center cursor-move"
                                        dnd-draggable="item"
                                        dnd-moved="group.items.splice($index, 1)"
                                        dnd-effect-allowed="move"
                                        dnd-selected="models.selected = item"
                                        ng-class="{'selected': models.selected === item}"
                                        ng-repeat="item in group.items">
                                        <div style="width: 35%" class="border-right pl-2">
                                            <% item.parent.product_name %>
                                        </div>
                                        <div style="width: 25%" class="border-right pl-2">
                                            <% item.parent.code %>
                                        </div>
                                        <div style="width: 15%" class="border-right pl-2">
                                            <% item.position_code %>
                                        </div>
                                        <div style="width: 15%" class="border-right pl-2">
                                            <% item.import_lot.lot_number %>
                                        </div>
                                        <div style="width: 10%" class="pl-2">
                                            <% item.qty | number %> <% item.parent.unit_name %>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="border arrange-group d-flex justify-content-center align-items-center cursor-pointer"
                                ng-click="addGroup()">
                                <a href="javascript:void(0)" class="fa fa-plus fa-3x"></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="text-right">
        @if ($data->canEdit())
        <a href="{{ route('warehouseExport.edit', $data->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Xuất kho
        </a>
        @endIf
        <a href="{{ route('warehouseExport.index') }}" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.ActivityDeliveryTrip')
@include('partials.classes.warehouse.WarehouseExportLotDetail')
@include('partials.classes.warehouse.WarehouseExportLot')
@include('partials.classes.warehouse.WarehouseExportTabProduct')
@include('partials.classes.warehouse.WarehouseExportTab')
@include('partials.classes.warehouse.WarehouseExportArrangeDelivery')
@include('partials.classes.warehouse.WarehouseExportExecutor')
@include('partials.classes.warehouse.WarehouseExport')

<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = new WarehouseExport(@json($data));
    $scope.types = EXPORT_TYPES;
    $scope.employees = @json($employees);
    let items = @json($items);

    $scope.groups = items.reduce((acc, cur) => {
        if (!acc[cur.index]) acc[cur.index] = [];
        acc[cur.index].push(cur);
        return acc;
    }, []).filter(Boolean).map(val => ({
        employee_id: val[0].employee_id,
        delivery_trip_id: val[0].delivery_trip_id,
        items: val
    }))

    $scope.addGroup = function() {
        $scope.groups.push({
            employee_id: '',
            items: []
        });
    }

    $scope.models = {
        selected: null,
    }

    $scope.printGroup = function(index, group) {
        let item_ids = group.items.map(val => val.id).join(",");
        return `{{ route('warehouseExport.printPick', $data->id) }}?index=${index}&items=${item_ids}&employee_id=${group.employee_id}&delivery_trip_id=${group.delivery_trip_id ? group.delivery_trip_id : ''}`
    }
})
</script>
@endsection
