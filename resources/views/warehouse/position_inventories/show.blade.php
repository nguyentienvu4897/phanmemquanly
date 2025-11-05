@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
Kế hoạch kiểm kê theo vị trí: {{ $object->code }}
@endsection

@section('content')
    <div ng-controller="Warehouse">
        @include('warehouse.position_inventories.form')
        <hr>
        <div class="text-right">
            <a href="{{ route('positionInventory.index') }}?type=all" class="btn btn-danger btn-cons">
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
    @include('partials.classes.warehouse.InventoryDetailHandle')
    @include('partials.classes.warehouse.PositionInventoryItemProductDetailResult')
    @include('partials.classes.warehouse.PositionInventoryItemProductDetail')
    @include('partials.classes.warehouse.PositionInventoryItemProductCompany')
    @include('partials.classes.warehouse.PositionInventoryItemProduct')
    @include('partials.classes.warehouse.PositionInventoryItem')
    @include('partials.classes.warehouse.PositionInventoryMember')
    @include('partials.classes.warehouse.PositionInventory')
    <script>
        app.controller('Warehouse', function($scope, $http, $location, $sce) {
            $scope.show = true;
            $scope.form = new PositionInventory(@json($data), {mode: 'show', scope: $scope});

            @include('warehouse.position_inventories.formJs')
        })
    </script>
@endsection
