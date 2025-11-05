@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu xuất hàng điều chỉnh kiểm kê {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.inventory_exports.form')
    <hr>
    <div class="text-right">
        <a href="{{ route('inventoryExport.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('warehouse.inventory_exports.partials.InventoryExportDetailAccountingWarehouse')
@include('warehouse.inventory_exports.partials.InventoryExportDetail')
@include('warehouse.inventory_exports.partials.InventoryExport')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.show = true;
    $scope.loading = {};
    $scope.employees = EMPLOYEES;
    $scope.form = new InventoryExport(@json($data), {mode: 'show', scope: $scope});
    @include('warehouse.inventory_exports.formJs')
    $scope.getFileName = getFileName;
    $scope.accounting_warehouses = @json(\App\Model\Warehouse\AccountingWarehouse::getForSelect());


})
</script>
@endsection
