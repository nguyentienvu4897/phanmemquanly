@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu nhập kho điều chỉnh kiểm kê {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.warehouse_inventory_imports.form')
    <hr>
    <div class="text-right">
        <a href="{{ route('warehouseInventoryImport.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('warehouse.warehouse_inventory_imports.partials.WarehouseInventoryImportDetail')
@include('warehouse.warehouse_inventory_imports.partials.WarehouseInventoryImport')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.show = true;
    $scope.form = new WarehouseInventoryImport(@json($data), {mode: 'show', scope: $scope});
    @include('warehouse.warehouse_inventory_imports.formJs')

})
</script>
@endsection
