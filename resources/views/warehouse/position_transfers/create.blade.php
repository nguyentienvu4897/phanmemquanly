@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Tạo phiếu điều chuyển vị trí
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.position_transfers.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-info btn-cons" ng-click="printExpect()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-print"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            In dự kiến
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit || form.is_invalid">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Điều chuyển
        </button>
        <a href="{{ route('positionTransfer.index') }}?type=all" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.PositionTransferProduct')
@include('partials.classes.warehouse.PositionTransfer')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.form = new PositionTransfer({}, $scope);

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('position_inventory_result_id')) {
        $scope.form.position_inventory_id = urlParams.get('position_inventory_result_id')
    } else if (urlParams.get('self_inventory_id')) {
        $scope.form.self_inventory_id = urlParams.get('self_inventory_id')
    }

    getParentInfo();

    function getParentInfo() {
        if ($scope.form.position_inventory_id) {
            if (!$scope.form.position_inventory_id) return;
            sendRequest({
                type: 'GET',
                url: "/admin/warehouse/position_inventory_results/" + $scope.form.position_inventory_id + "/getDataForPositionTransfer",
                success: function(response) {
                    if (response.success) {
                        $scope.form.warehouse_id = response.warehouse_id;
                        $scope.form.products = response.data;
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, $scope);
        } else if ($scope.form.self_inventory_id) {
            if (!$scope.form.self_inventory_id) return;
            sendRequest({
                type: 'GET',
                url: "/admin/warehouse/self_inventories/" + $scope.form.self_inventory_id + "/getDataForPositionTransfer",
                success: function(response) {
                    if (response.success) {
                        $scope.form.warehouse_id = response.warehouse_id;
                        $scope.form.products = response.data;
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, $scope);
        }
    }

    $scope.submit = function(status = 3) {
        $scope.loading.submit = true;
        $scope.$applyAsync();
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('positionTransfer.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('positionTransfer.index') }}?type=all";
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

    @include('warehouse.position_transfers.formJs')

})
</script>
@endsection
