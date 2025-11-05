@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Kiểm kê kho {{ $data->code }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.accounting_inventories.form')
    <hr>
    <div class="text-right">
        <a href="{{ route('accountingInventory.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>

@include('warehouse.accounting_inventories.partials.AccountingInventoryProductPosition')
@include('warehouse.accounting_inventories.partials.AccountingInventoryProductWarehouse')
@include('warehouse.accounting_inventories.partials.AccountingInventoryProduct')
@include('warehouse.accounting_inventories.partials.AccountingInventoryEmployee')
@include('warehouse.accounting_inventories.partials.AccountingInventory')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.show = true;
    $scope.form = new AccountingInventory(@json($data), {scope: $scope, mode: 'show'});
    @include('warehouse.accounting_inventories.formJs')


})
</script>
@endsection
