@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Chi tiết thư yêu cầu hãng bảo hành {{$object->code}}
@endsection

@section('content')
<div ng-controller="Order">
    @include('orders.firm_warrantys.form')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert2.min.js') }}"></script>

@include('orders.firm_warrantys.partials.FirmWarrantyProductCost')
@include('orders.firm_warrantys.partials.FirmWarrantyProductItem')
@include('orders.firm_warrantys.partials.FirmWarrantyProduct')
@include('orders.firm_warrantys.partials.FirmWarranty')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.toggle = true;
    $scope.form = new FirmWarranty(@json($data), {mode: 'show', scope: $scope})
    $scope.show = true;
    @include('orders.firm_warrantys.formJs')

    $scope.getDeputy();

})
</script>
@endsection
