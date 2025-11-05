@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu điều chuyển hàng: {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Warehouse">

    @include('warehouse.product_transfers.form');
    <hr>

    <div class="text-right">
        @if (isset($object) && $object->canEdit())
        <a href="{{ route('productTransfer.edit', $object->id) }}" class="btn btn-success btn-cons">
            <i class="fa fa-edit"></i> Sửa
        </a>
        @endif
        <a href="{{ route('productTransfer.index') }}?type=all" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.ProductTransferDetail')
@include('partials.classes.warehouse.ProductTransfer')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.show = true;
    $scope.form = new ProductTransfer(@json($data), {mode: 'show'});
    @include('warehouse.product_transfers.formJs');
})
</script>
@endsection
