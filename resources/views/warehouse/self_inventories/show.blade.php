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
        @if (isset($object) && $object->canUpdateResult())
        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-check"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Gửi duyệt
        </button>
        @endIf
        @if (isset($object) && $object->canApprove())
        <button type="button" class="btn btn-success btn-cons" ng-click="approve()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-check"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Duyệt
        </button>
        <button type="button" class="btn btn-danger btn-cons" ng-click="unApprove()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-times"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Không duyệt
        </button>
        @endif
        @if (isset($object) && $object->canHandle() && $object->canPositionTransfer())
        <a href="{{ route('positionTransfer.create') }}?self_inventory_id={{$object->id}}" class="btn btn-success btn-cons">
            Tạo phiếu điều chuyển vị trí
        </a>
        @endif
        @if (isset($object) && $object->canHandle() && $object->canInventoryImport())
        <a href="{{ route('warehouseInventoryImport.create') }}?self_inventory_id={{$object->id}}" class="btn btn-success btn-cons">
            Tạo phiếu nhập kho điều chuyển
        </a>
        @endif
        @if (isset($object) && $object->canHandle() && $object->canInventoryExport())
        <a href="{{ route('warehouseInventoryExport.create') }}?self_inventory_id={{$object->id}}" class="btn btn-success btn-cons">
            Tạo phiếu xuất kho điều chuyển
        </a>
        @endif
        <a href="{{ route('self_inventory.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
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
{{-- @include('partials.classes.warehouse.InventoryDetailHandle') --}}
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
    $scope.show = true;
    $scope.form = new SelfInventory(@json($data), {mode: 'show', scope: $scope});
    $scope.current_product = null;
    @include('partials.modals.js.searchProductJs')
    @include('warehouse.self_inventories.formJs')

    console.log($scope.form);

    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data_result;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('self_inventory.storeResult', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('self_inventory.index') }}";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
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

    $scope.approve = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data = jsonToFormData(data);
        // $scope.addition_attachments.forEach((val, index) => {
        //     data.append('attachments[]', $('#document' + index).get(0).files[0]);
        // });
        $.ajax({
            type: 'POST',
            url: "{{ route('self_inventory.approve', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('self_inventory.index') }}";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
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

    $scope.unApprove = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data = jsonToFormData(data);
        $.ajax({
            type: 'POST',
            url: "{{ route('self_inventory.unApprove', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('self_inventory.index') }}";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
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

    $scope.addition_attachments = [];

    $scope.addFile = function() {
        if (!$scope.addition_attachments) $scope.addition_attachments = [];
        $scope.addition_attachments.push({});
    }

    $scope.removeFile = function(index) {
        $scope.addition_attachments.splice(index, 1);
    }

    $(document).on('change', '.attachments', function (e) {
        let index = $(this).data('index');
        let filename = e.target.files[0].name;
        $scope.addition_attachments[index].name = filename;
        $scope.$apply();
    })
})
</script>
@endsection
