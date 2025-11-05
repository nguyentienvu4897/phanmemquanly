@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu xuất hàng điều chỉnh kiểm kê
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.inventory_exports.form')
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
            Lưu và duyệt
        </button>
        <a href="{{ route('inventoryExport.index') }}?type=all" class="btn btn-danger btn-cons">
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
@include('warehouse.inventory_exports.partials.InventoryExportDetailAccountingWarehouse')
@include('warehouse.inventory_exports.partials.InventoryExportDetail')
@include('warehouse.inventory_exports.partials.InventoryExport')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.form = new InventoryExport({}, {mode: 'create', scope: $scope});

    @include('warehouse.inventory_exports.formJs')

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('warehouse_inventory_export_id')) {
        $scope.form.warehouse_inventory_export_id = urlParams.get('warehouse_inventory_export_id')
    }

    $scope.getParentInfo = function () {
        if ($scope.form.warehouse_inventory_export_id) {
            if (!$scope.form.warehouse_inventory_export_id) return;
            sendRequest({
                type: 'GET',
                url: "/admin/warehouse/warehouse_inventory_exports/" + $scope.form.warehouse_inventory_export_id + "/getForInventoryExport",
                success: function(response) {
                    if (response.success) {
                        $scope.form = new InventoryExport(response.data, {mode: 'create', scope: $scope});

                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, $scope);

        }
    }
    $scope.getParentInfo();


    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('inventoryExport.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inventoryExport.index') }}?type=all";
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

})
</script>
@endsection
