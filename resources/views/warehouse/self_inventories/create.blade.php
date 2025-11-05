@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Kiểm kê hàng hóa
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.self_inventories.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & gửi
        </button>
        <a href="{{ route('self_inventory.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
    @include('partials.modals.searchProduct')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

@include('partials.classes.warehouse.SelfInventoryProductPositionDetailResult')
@include('partials.classes.warehouse.SelfInventoryProductPositionDetail')
@include('partials.classes.warehouse.SelfInventoryProductPosition')
@include('partials.classes.warehouse.SelfInventoryProduct')
@include('partials.classes.warehouse.SelfInventoryOtherProduct')
@include('partials.classes.warehouse.SelfInventoryMember')
@include('partials.classes.warehouse.SelfInventory')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.has_checkbox_all = true;
    $scope.form = new SelfInventory({}, {mode: 'create', scope: $scope});

    @include('partials.modals.js.searchProductJs')

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('self_inventory_request_id')) {
        $scope.self_inventory_request_id = urlParams.get('self_inventory_request_id')
    } else if (urlParams.get('self_inventory_request_all_id')) {
        $scope.self_inventory_request_all_id = urlParams.get('self_inventory_request_all_id')
    }

    @include('warehouse.self_inventories.formJs')


    $scope.submit = function(status = 3) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        $.ajax({
            type: 'POST',
            url: "{{ route('self_inventory.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('self_inventory.index') }}?type=all";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                    if (Array.isArray($scope.errors)) {
                        $scope.form.products.forEach (function (pro) {
                            if ($scope.arrayInclude($scope.errors, pro.product_id)) {
                                pro.error = true;
                            }
                        });
                    }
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
})
</script>
@endsection
