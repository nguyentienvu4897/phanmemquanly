@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Chi tiết phiếu báo hàng về {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Order">
    @include('orders.inland_product_arrived_new.form')
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
@include('partials.classes.order.InlandProductArrivedNew')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.show = true;
    $scope.form = new InlandProductArrivedNew(@json($object), {mode: 'show', scope: $scope});
    $scope.getFileName = getFileName;
    @include('orders.inland_product_arrived_new.formJs')


})
</script>
@endsection
